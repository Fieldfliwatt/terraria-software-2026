#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# vuvb-23d8
