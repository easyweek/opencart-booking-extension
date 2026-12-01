#!/bin/sh
# Builds dist/easyweek_booking.ocmod.zip: install.json, admin/, catalog/ and system/ at the root of the zip.
# OpenCart takes the extension code from the file name, so the name must stay easyweek_booking.ocmod.zip.
set -eu

cd "$(dirname "$0")"

rm -rf dist
mkdir dist
(cd easyweek_booking && zip -r -X -q ../dist/easyweek_booking.ocmod.zip install.json admin catalog system -x '*.DS_Store')

echo "Built dist/easyweek_booking.ocmod.zip"
unzip -l dist/easyweek_booking.ocmod.zip | tail -n 1
