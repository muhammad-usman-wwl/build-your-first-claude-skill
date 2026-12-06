#!/usr/bin/env bash
# Smoke test: the notes list endpoint must answer with a "notes" array.
set -u
BASE="${BASE:-http://127.0.0.1:8014}"
OUT=$(curl -s "$BASE/notes")
echo "$OUT" | grep -q '"notes"' || { echo "SMOKE FAIL: /notes did not return a notes array"; echo "$OUT"; exit 1; }
echo "SMOKE OK: /notes returned a notes array"
