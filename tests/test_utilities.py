"""Offline converter and import checks. No Office, images or API credentials required."""

import importlib.util
import os
from pathlib import Path
import sys
import tempfile
import unittest
from unittest.mock import Mock, patch
from zipfile import ZipFile

ROOT = Path(__file__).resolve().parents[1]


def load_module(path):
    spec = importlib.util.spec_from_file_location(path.stem, path)
    module = importlib.util.module_from_spec(spec)
    spec.loader.exec_module(module)
    return module


slides = load_module(ROOT / "PPEtoPDF/ppe_pdf.py")
images = load_module(ROOT / "img_converter/img_converter.py")


class UtilityTests(unittest.TestCase):
    def setUp(self):
        temp = tempfile.TemporaryDirectory()
        self.addCleanup(temp.cleanup)
        self.root = Path(temp.name)
        self.source = self.root / "slides.pptx"
        with ZipFile(self.source, "w") as archive:
            archive.writestr("ppt/presentation.xml", "<presentation/>")
        self.output = self.root / "report.pdf"

    def test_invalid_inputs_never_invoke_a_converter(self):
        with patch.object(slides, "_convert_with_powerpoint") as backend:
            for name in ("not-slides.txt", "wrong.pptx"):
                path = self.root / name
                path.write_bytes(b"invalid")
                with self.assertRaises(ValueError):
                    slides.convert_to_pdf(path, self.output)
            with self.assertRaises(ValueError):
                slides.convert_to_pdf(self.source, self.output, timeout=0)
            backend.assert_not_called()

    def test_incomplete_conversion_never_reuses_or_overwrites_existing_pdf(self):
        self.output.write_bytes(b"%PDF-1.4\nold\n%%EOF")
        with patch.object(slides, "_find_soffice", return_value="soffice"), patch.object(slides.subprocess, "run") as run:
            with self.assertRaises(FileExistsError):
                slides.convert_to_pdf(self.source, self.output, "libreoffice")
            run.assert_not_called()
            with self.assertRaises(slides.ConversionError):
                slides.convert_to_pdf(self.source, self.output, "libreoffice", overwrite=True)
            self.assertEqual(self.output.read_bytes(), b"%PDF-1.4\nold\n%%EOF")

    def test_libreoffice_uses_a_fresh_profile_and_separate_retry_output(self):
        source = self.source.rename(self.root / "slides.ppe")
        attempts = []

        def run(command, **options):
            outdir = Path(command[command.index("--outdir") + 1])
            profile = outdir / "profile"
            self.assertIn("-env:UserInstallation=" + profile.as_uri(), command)
            config = (profile / "user/registrymodifications.xcu").read_text(encoding="utf-8")
            self.assertIn('oor:name="DisableMacrosExecution"', config)
            self.assertIn("<value>true</value>", config)
            self.assertNotIn(outdir, attempts)
            attempts.append(outdir)
            result = b"%PDF-1.4\n" + (b"%%EOF" if len(attempts) == 2 else b"")
            (outdir / "slides.pdf").write_bytes(result)

        with patch.object(slides, "_find_soffice", return_value="soffice"), patch.object(slides.subprocess, "run", run):
            slides.convert_to_pdf(source, self.output, "libreoffice")
        self.assertEqual(len(attempts), 2)
        self.assertTrue(self.output.read_bytes().endswith(b"%%EOF"))
        self.assertTrue(all(not directory.exists() for directory in attempts))

    def test_powerpoint_opens_read_only_with_macros_off_and_restores_security(self):
        app = Mock(AutomationSecurity=1)
        app.Presentations.Count = 0
        client = Mock()
        client.DispatchEx.return_value = app

        def open_slides(path, **options):
            self.assertEqual(app.AutomationSecurity, 3)
            self.assertTrue(options["ReadOnly"])
            raise RuntimeError("fixture failed")

        app.Presentations.Open.side_effect = open_slides
        modules = {"win32com": Mock(client=client), "win32com.client": client}
        with patch.dict(sys.modules, modules), patch.object(slides, "os", Mock(name="os")):
            slides.os.name = "nt"
            with self.assertRaisesRegex(slides.ConversionError, "fixture failed"):
                slides._convert_with_powerpoint(self.source, self.output)
        self.assertEqual(app.AutomationSecurity, 1)
        app.Quit.assert_called_once()

    def test_changed_input_or_incomplete_result_never_deletes_source(self):
        source = self.root / "fixture.png"
        source.write_bytes(b"test-data")

        def incomplete(_source, result):
            result.write_bytes(b"")

        def replace_input(_source, result):
            result.write_bytes(b"fixture")
            source.write_bytes(b"different-size")

        with patch.multiple(images, INPUT_DIR=self.root, OUTPUT_DIR=self.root / "converted_files"), \
                patch.object(images, "prompt_target_extension", return_value=".jpg"), \
                patch.object(images, "validate_raster"), patch("builtins.print"):
            for conversion in (incomplete, replace_input):
                with patch.object(images, "convert_raster_to_target", conversion):
                    self.assertEqual(images.main(), 1)
                    self.assertTrue(source.exists())

    def test_svg_disallows_external_files_and_urls(self):
        svg = self.root / "fixture.svg"
        svg.write_bytes(b"fixture")
        renderer = Mock()
        with patch.object(images, "require_cairosvg", return_value=renderer):
            images.svg_to_png_bytes(svg)
        options = renderer.surface.PNGSurface.convert.call_args.kwargs
        self.assertFalse(options["unsafe"])
        for url in ("file:///outside", "https://example.test/asset"):
            with self.assertRaises(ValueError):
                options["url_fetcher"](url, "image")
        renderer.url.safe_fetch.assert_not_called()

    def test_narration_modules_import_offline_and_require_explicit_credentials(self):
        with patch.dict(sys.modules, {"openai": None, "pydub": None}), patch.dict(os.environ, {"OPENAI_API_KEY": ""}):
            for name in ("audio-generator/generate_sample.py", "audio-generator/generate_audio.py"):
                script = load_module(ROOT / name)
                with self.assertRaisesRegex(SystemExit, "OPENAI_API_KEY"):
                    script.main()


if __name__ == "__main__":
    unittest.main()
