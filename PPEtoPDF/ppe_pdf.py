#!/usr/bin/env python3
"""
PPE/PPT/PPTX to PDF converter with layout-preserving backends.

Backends:
- Windows + Microsoft PowerPoint (best fidelity)
- LibreOffice / soffice (cross-platform fallback)

Examples:
    python3 ppe_pdf.py "presentation.pptx"
    python3 ppe_pdf.py /absolute/path/to/file.ppe
    python3 ppe_pdf.py "presentation group 4.pptx" -o /tmp/out.pdf
    python3 ppe_pdf.py "presentation.ppe" --backend libreoffice
"""

from __future__ import annotations

import argparse
import os
import shutil
import subprocess
import sys
import tempfile
import zipfile
from pathlib import Path


PP_SAVE_AS_PDF = 32
MSO_AUTOMATION_SECURITY_FORCE_DISABLE = 3
INPUT_TYPES = (".ppe", ".pptx", ".ppt")
BASE_DIR = Path(__file__).resolve().parent
DEFAULT_UPLOAD_DIR = BASE_DIR / "upload"
DEFAULT_OUTPUT_DIR = BASE_DIR / "output"


class ConversionError(RuntimeError):
    """Raised when conversion fails for all available backends."""


def _find_soffice() -> str | None:
    env_path = os.environ.get("SOFFICE_PATH")
    if env_path and Path(env_path).is_file():
        return str(Path(env_path).resolve())

    for name in ("soffice", "libreoffice"):
        path = shutil.which(name)
        if path:
            return path

    mac_default = Path("/Applications/LibreOffice.app/Contents/MacOS/soffice")
    if mac_default.is_file():
        return str(mac_default)

    return None


def _convert_with_powerpoint(input_file: Path, output_file: Path) -> None:
    if os.name != "nt":
        raise ConversionError("PowerPoint backend is only available on Windows.")

    try:
        import win32com.client  # type: ignore
    except Exception as exc:  # pragma: no cover
        raise ConversionError(
            "pywin32 is required for the PowerPoint backend. Install with: pip install pywin32"
        ) from exc

    app = None
    presentation = None
    try:
        app = win32com.client.DispatchEx("PowerPoint.Application")
        security = app.AutomationSecurity
        try:
            app.AutomationSecurity = MSO_AUTOMATION_SECURITY_FORCE_DISABLE
            presentation = app.Presentations.Open(str(input_file), ReadOnly=True, WithWindow=False)
        finally:
            app.AutomationSecurity = security
        presentation.SaveAs(str(output_file), PP_SAVE_AS_PDF)
    except Exception as exc:  # pragma: no cover
        raise ConversionError(f"PowerPoint conversion failed: {exc}") from exc
    finally:
        try:
            if presentation is not None:
                presentation.Close()
        finally:
            if app is not None and not app.Presentations.Count:
                app.Quit()


def _run_soffice_convert(soffice: str, input_file: Path, outdir: Path, timeout: int) -> Path:
    # Each conversion gets a fresh profile, separate from any running desktop session.
    profile = outdir / "profile"
    (profile / "user").mkdir(parents=True)
    (profile / "user/registrymodifications.xcu").write_text(
        '<oor:items xmlns:oor="http://openoffice.org/2001/registry">'
        '<item oor:path="/org.openoffice.Office.Common/Security/Scripting">'
        '<prop oor:name="DisableMacrosExecution" oor:op="fuse"><value>true</value></prop>'
        '</item></oor:items>', encoding="utf-8",
    )
    cmd = [
        soffice,
        f"-env:UserInstallation={profile.as_uri()}",
        "--headless",
        "--nologo",
        "--convert-to",
        "pdf:impress_pdf_Export",
        "--outdir",
        str(outdir),
        str(input_file),
    ]

    try:
        subprocess.run(cmd, check=True, capture_output=True, text=True, timeout=timeout)
    except subprocess.TimeoutExpired as exc:
        raise ConversionError(f"LibreOffice conversion timed out after {timeout}s.") from exc
    except subprocess.CalledProcessError as exc:
        stderr = (exc.stderr or "").strip()
        stdout = (exc.stdout or "").strip()
        details = stderr or stdout or "Unknown LibreOffice error"
        raise ConversionError(f"LibreOffice conversion failed: {details}") from exc

    generated = outdir / f"{input_file.stem}.pdf"
    _check_pdf(generated)
    return generated


def _convert_with_libreoffice(input_file: Path, output_file: Path, timeout: int) -> None:
    soffice = _find_soffice()
    if not soffice:
        raise ConversionError(
            "LibreOffice not found. Install LibreOffice or set SOFFICE_PATH to soffice binary."
        )

    # Keep each .ppe fallback isolated, including incomplete conversion output.
    attempted_errors = []
    suffix = input_file.suffix.lower()
    attempts = INPUT_TYPES if suffix == ".ppe" else (suffix,)
    for ext in attempts:
        work = output_file.parent / ("attempt" + ext)
        work.mkdir()
        candidate = input_file
        if ext != suffix:
            candidate = work / f"slides{ext}"
            shutil.copyfile(input_file, candidate)
        try:
            generated = _run_soffice_convert(soffice, candidate, work, timeout)
            generated.rename(output_file)
            return
        except ConversionError as exc:
            attempted_errors.append(f"[{ext}] {exc}")
    raise ConversionError(" | ".join(attempted_errors))


def _check_pdf(path: Path) -> None:
    if path.is_symlink() or not path.is_file():
        raise ConversionError("The converter did not create a PDF.")
    with path.open("rb") as result:
        if result.read(5) == b"%PDF-":
            result.seek(max(0, path.stat().st_size - 1024))
            if b"%%EOF" in result.read():
                return
    raise ConversionError("The converter returned an incomplete or invalid PDF.")


def _resolve_input_file(user_input: Path) -> Path:
    """
    Resolve input path.

    Supports:
    - absolute/relative real paths
    - bare filenames looked up in ./upload
    """
    candidate = user_input.expanduser()
    candidates = [candidate]
    if candidate.parent == Path("."):
        candidates.append(DEFAULT_UPLOAD_DIR / candidate)
        if not candidate.suffix:
            candidates.extend(DEFAULT_UPLOAD_DIR / f"{candidate.name}{ext}" for ext in INPUT_TYPES)
    for path in candidates:
        if path.is_symlink():
            raise ValueError("Input links are not supported.")
        if not path.exists():
            continue
        if not path.is_file() or path.suffix.lower() not in INPUT_TYPES:
            raise ValueError("Expected a PPE, PPT or PPTX presentation file.")
        with path.open("rb") as source:
            binary = source.read(8) == b"\xd0\xcf\x11\xe0\xa1\xb1\x1a\xe1"
        if not binary:
            try:
                with zipfile.ZipFile(path) as archive:
                    archive.getinfo("ppt/presentation.xml")
            except (zipfile.BadZipFile, KeyError) as exc:
                raise ValueError("The file is not a supported presentation.") from exc
        return path.resolve()

    raise FileNotFoundError(
        f"Input file not found: {user_input}. "
        f"Put the file in {DEFAULT_UPLOAD_DIR} or pass a full path."
    )


def convert_to_pdf(
    input_path: Path,
    output_path: Path | None = None,
    backend: str = "auto",
    timeout: int = 120,
    *,
    overwrite: bool = False,
) -> Path:
    if backend not in ("auto", "powerpoint", "libreoffice") or timeout <= 0:
        raise ValueError("Choose a supported backend and a positive timeout.")
    input_file = _resolve_input_file(input_path)
    dest = (output_path or DEFAULT_OUTPUT_DIR / f"{input_file.stem}.pdf").expanduser()
    if dest.is_symlink() or dest.suffix.lower() != ".pdf":
        raise ValueError("Output file must use .pdf extension.")
    output_file = dest.parent.resolve() / dest.name
    if output_file.exists() and (not overwrite or not output_file.is_file() or input_file.samefile(output_file)):
        raise FileExistsError("Output already exists. Use --overwrite to replace an existing PDF.")
    output_file.parent.mkdir(parents=True, exist_ok=True)
    errors = []
    methods = ("powerpoint", "libreoffice") if backend == "auto" else (backend,)
    for method in methods:
        with tempfile.TemporaryDirectory(dir=output_file.parent) as tmp:
            staged = Path(tmp) / "result.pdf"
            try:
                if method == "powerpoint":
                    _convert_with_powerpoint(input_file, staged)
                else:
                    _convert_with_libreoffice(input_file, staged, timeout)
                _check_pdf(staged)
            except (ConversionError, OSError) as exc:
                errors.append(f"{method}: {exc}")
                continue
            if overwrite:
                staged.replace(output_file)
            else:
                os.link(staged, output_file)  # Atomic publish without replacing a concurrent result.
            return output_file

    raise ConversionError("All conversion backends failed: " + " | ".join(errors))


def _parse_args() -> argparse.Namespace:
    parser = argparse.ArgumentParser(
        description=(
            "Convert PPE/PPT/PPTX presentations to PDF while preserving layout. "
            "By default, input is read from ./upload and output is written to ./output."
        )
    )
    parser.add_argument(
        "input",
        type=Path,
        help="Source filename in ./upload or full path to .ppe/.ppt/.pptx",
    )
    parser.add_argument(
        "-o",
        "--output",
        type=Path,
        default=None,
        help="Output PDF path. Default: ./output/<input-name>.pdf",
    )
    parser.add_argument(
        "--backend",
        choices=("auto", "powerpoint", "libreoffice"),
        default="auto",
        help="Conversion backend. Default: auto",
    )
    parser.add_argument(
        "--timeout",
        type=int,
        default=120,
        help="Timeout in seconds for LibreOffice conversion. Default: 120",
    )
    parser.add_argument("--overwrite", action="store_true", help="Allow replacement after successful conversion.")
    return parser.parse_args()


def main() -> int:
    args = _parse_args()

    try:
        out_file = convert_to_pdf(
            input_path=args.input,
            output_path=args.output,
            backend=args.backend,
            timeout=args.timeout,
            overwrite=args.overwrite,
        )
        print(f"PDF created: {out_file}")
        return 0
    except Exception as exc:
        print(f"Error: {exc}", file=sys.stderr)
        return 1


if __name__ == "__main__":
    raise SystemExit(main())
