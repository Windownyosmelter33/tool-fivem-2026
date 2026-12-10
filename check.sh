#!/bin/sh
set -eu
test -s presets.txt
grep -q . presets.txt
# ch5s-1e50
