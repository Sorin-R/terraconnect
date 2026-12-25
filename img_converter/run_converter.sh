#!/usr/bin/env bash
set -euo pipefail

# Install dependencies once in your environment with python3 -m pip install Pillow CairoSVG.
cd -- "$(dirname -- "$0")"
exec python3 ./img_converter.py
