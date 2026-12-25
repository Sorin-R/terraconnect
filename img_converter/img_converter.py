#!/usr/bin/env python3
"""Batch image converter for the img_converter workspace.

Behavior:
- Reads files from ./file_to_convert
- Supports inputs: .png, .jpg, .jpeg, .webp, .svg
- Detects each file extension and prompts for target extension
- Shows valid target choices (all supported formats except current one)
- Writes outputs to ./converted_files/.<extension>/
- Deletes source files after successful conversion
"""

from __future__ import annotations

import base64
import io
import os
import tempfile
import xml.etree.ElementTree as ET
from collections.abc import Iterable
from pathlib import Path

INPUT_DIR = Path(__file__).resolve().parent / "file_to_convert"
OUTPUT_DIR = Path(__file__).resolve().parent / "converted_files"

ALL_FORMATS = (".png", ".jpg", ".jpeg", ".webp", ".svg")
RASTER_FORMATS = {".png": "PNG", ".jpg": "JPEG", ".jpeg": "JPEG", ".webp": "WEBP"}
SVG_INPUT = ".svg"
SUPPORTED_INPUTS = set(ALL_FORMATS)


def ensure_directories() -> None:
    if INPUT_DIR.is_symlink() or OUTPUT_DIR.is_symlink():
        raise ValueError("Conversion folders cannot be symbolic links.")
    INPUT_DIR.mkdir(parents=True, exist_ok=True)
    OUTPUT_DIR.mkdir(parents=True, exist_ok=True)


def get_extension_folder(extension: str) -> Path:
    if extension not in SUPPORTED_INPUTS:
        raise ValueError("Unsupported target format.")
    folder = OUTPUT_DIR / extension.lower()
    if OUTPUT_DIR.is_symlink() or folder.is_symlink():
        raise ValueError("Output folders cannot be symbolic links.")
    folder.mkdir(parents=True, exist_ok=True)
    return folder


def make_output_path(source: Path, output_extension: str) -> Path:
    target_dir = get_extension_folder(output_extension)
    candidate = target_dir / f"{source.stem}{output_extension}"
    counter = 1

    while candidate.exists() or candidate.is_symlink():
        candidate = target_dir / f"{source.stem}_{counter}{output_extension}"
        counter += 1

    return candidate


def require_pillow():
    try:
        from PIL import Image  # type: ignore
    except ImportError as exc:
        raise RuntimeError(
            "Missing dependency: pillow. Install with: pip install pillow"
        ) from exc
    return Image


def require_cairosvg():
    try:
        import cairosvg  # type: ignore
    except ImportError as exc:
        raise RuntimeError(
            "Missing dependency: cairosvg. Install with: pip install cairosvg"
        ) from exc
    return cairosvg


def validate_raster(image_path: Path) -> tuple[int, int]:
    Image = require_pillow()
    with Image.open(image_path) as img:
        if img.format != RASTER_FORMATS[image_path.suffix.lower()]:
            raise ValueError("Image contents do not match the file extension.")
        if getattr(img, "is_animated", False):
            raise ValueError("Animated images cannot be converted without losing frames.")
        img.load()
        return img.width, img.height


def raster_to_svg(raster_path: Path, output_path: Path) -> Path:
    extension = raster_path.suffix.lower()
    mime_by_extension = {
        ".png": "image/png",
        ".jpg": "image/jpeg",
        ".jpeg": "image/jpeg",
        ".webp": "image/webp",
    }
    mime_type = mime_by_extension.get(extension, "application/octet-stream")
    width, height = validate_raster(raster_path)
    encoded = base64.b64encode(raster_path.read_bytes()).decode("ascii")
    svg_text = (
        f'<svg xmlns="http://www.w3.org/2000/svg" width="{width}" '
        f'height="{height}" viewBox="0 0 {width} {height}">\n'
        f'  <image href="data:{mime_type};base64,{encoded}" '
        f'width="{width}" height="{height}" />\n'
        "</svg>\n"
    )

    output_path.write_text(svg_text, encoding="utf-8")
    return output_path


def svg_to_png_bytes(svg_path: Path) -> bytes:
    cairosvg = require_cairosvg()

    def embedded_only(url: str, resource_type: str) -> bytes:
        if not url.startswith("data:"):
            raise ValueError("SVG references external content. Embed it before conversion.")
        return cairosvg.url.safe_fetch(url, resource_type)

    return cairosvg.surface.PNGSurface.convert(
        bytestring=svg_path.read_bytes(), unsafe=False, url_fetcher=embedded_only
    )


def png_bytes_to_target(png_bytes: bytes, output_path: Path, target_extension: str) -> Path:
    if target_extension == ".png":
        output_path.write_bytes(png_bytes)
        return output_path

    Image = require_pillow()
    with Image.open(io.BytesIO(png_bytes)) as img:
        if target_extension in {".jpg", ".jpeg"}:
            img.convert("RGB").save(output_path, format="JPEG", quality=95, optimize=True)
        elif target_extension == ".webp":
            webp_mode = "RGBA" if "A" in img.getbands() else "RGB"
            img.convert(webp_mode).save(output_path, format="WEBP", quality=92, method=6)
        else:
            raise ValueError(f"Unsupported target format: {target_extension}")

    return output_path


def convert_raster_to_target(source_path: Path, output_path: Path) -> Path:
    target_extension = output_path.suffix
    if target_extension == ".svg":
        return raster_to_svg(source_path, output_path)

    Image = require_pillow()
    with Image.open(source_path) as img:
        if img.format != RASTER_FORMATS[source_path.suffix.lower()] or getattr(img, "is_animated", False):
            raise ValueError("Mismatched format or unsupported animated image.")
        if target_extension in {".jpg", ".jpeg"}:
            img.convert("RGB").save(output_path, format="JPEG", quality=95, optimize=True)
        elif target_extension == ".png":
            img.save(output_path, format="PNG")
        elif target_extension == ".webp":
            webp_mode = "RGBA" if "A" in img.getbands() else "RGB"
            img.convert(webp_mode).save(output_path, format="WEBP", quality=92, method=6)
        else:
            raise ValueError(f"Unsupported target format: {target_extension}")

    return output_path


def validate_output(source: Path, output: Path) -> None:
    if output.is_symlink() or not output.is_file() or output.stat().st_size == 0:
        raise ValueError("Conversion did not produce a usable file.")
    if output.suffix != ".svg":
        validate_raster(output)
        return
    image = ET.parse(output).find("{http://www.w3.org/2000/svg}image")
    if image is None or base64.b64decode(image.get("href", "").partition(",")[2], validate=True) != source.read_bytes():
        raise ValueError("SVG does not contain the original image.")


def convert_file(source_path: Path, target_extension: str) -> Path:
    source_extension = source_path.suffix.lower()
    if source_path.is_symlink() or not source_path.is_file():
        raise ValueError("Expected a regular input file.")
    if source_extension not in SUPPORTED_INPUTS:
        raise ValueError(f"Unsupported input format: {source_extension}")
    if target_extension not in SUPPORTED_INPUTS:
        raise ValueError(f"Unsupported target format: {target_extension}")
    if target_extension == source_extension:
        raise ValueError("Target format cannot be the same as source format")

    output = make_output_path(source_path, target_extension)
    with tempfile.TemporaryDirectory(dir=output.parent) as tmp:
        staged = Path(tmp) / ("converted" + target_extension)
        if source_extension == SVG_INPUT:
            png_bytes_to_target(svg_to_png_bytes(source_path), staged, target_extension)
        else:
            convert_raster_to_target(source_path, staged)
        validate_output(source_path, staged)
        os.link(staged, output)  # Fail safely if a concurrent conversion used this name.
    return output


def target_choices_for(source_extension: str) -> list[str]:
    return [ext for ext in ALL_FORMATS if ext != source_extension]


def prompt_target_extension(source_path: Path) -> str | None:
    source_extension = source_path.suffix.lower()
    options = target_choices_for(source_extension)

    print(f"\nFile: {source_path.name} (detected: {source_extension})")
    for index, extension in enumerate(options, start=1):
        print(f"  {index}. {extension}")
    print("  0. skip")

    max_choice = len(options)

    while True:
        try:
            choice = input(f"Choose target extension [1-{max_choice} or 0]: ").strip()
        except EOFError:
            print(f"[SKIP] {source_path.name}: no input received")
            return None

        if choice == "0":
            return None
        if len(choice) == 1 and choice.isdecimal():
            index = int(choice)
            if 1 <= index <= max_choice:
                return options[index - 1]

        print(f"Invalid choice. Enter 1-{max_choice} or 0.")


def iter_supported_input_files() -> Iterable[Path]:
    for item in sorted(INPUT_DIR.iterdir()):
        if not item.is_symlink() and item.is_file() and item.suffix.lower() in SUPPORTED_INPUTS:
            yield item


def main() -> int:
    try:
        ensure_directories()
        files = list(iter_supported_input_files())
    except (OSError, ValueError) as exc:
        print(f"[ERROR] {exc}")
        return 1

    if not files:
        print(
            "No files to convert in "
            f"'{INPUT_DIR}'. Supported: {', '.join(sorted(SUPPORTED_INPUTS))}"
        )
        return 0

    success_count = 0
    failure_count = 0
    skipped_count = 0

    for source in files:
        try:
            target_extension = prompt_target_extension(source)
            if target_extension is None:
                skipped_count += 1
                continue

            before = source.lstat()
            output = convert_file(source, target_extension)
            after = source.lstat()
            if (not os.path.samestat(before, after) or before.st_size != after.st_size or
                    before.st_mtime_ns != after.st_mtime_ns or not output.is_file()):
                raise RuntimeError("Files changed during conversion. Source retained.")
            source.unlink()
            success_count += 1
            converted_path = output.relative_to(OUTPUT_DIR)
            print(f"[OK] {source.name} -> {converted_path} | source deleted")
        except Exception as exc:  # noqa: BLE001
            failure_count += 1
            print(f"[ERROR] {source.name}: {exc}")

    print(
        f"Finished. Successful: {success_count}, Failed: {failure_count}, Skipped: {skipped_count}"
    )
    return int(failure_count > 0)


if __name__ == "__main__":
    raise SystemExit(main())
