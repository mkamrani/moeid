#!/usr/bin/env bash
# Print the first usable PHP binary.

set -euo pipefail

if [[ -x /opt/homebrew/bin/brew ]]; then
  eval "$(/opt/homebrew/bin/brew shellenv)"
elif [[ -x /usr/local/bin/brew ]]; then
  eval "$(/usr/local/bin/brew shellenv)"
fi

candidates=(
  "${HOMEBREW_PREFIX:-}/bin/php"
  /opt/homebrew/bin/php
  /usr/local/bin/php
  /Applications/XAMPP/xamppfiles/bin/php
)

if command -v php >/dev/null 2>&1; then
  command -v php
  exit 0
fi

shopt -s nullglob
candidates+=(/Applications/MAMP/bin/php/php*/bin/php)
shopt -u nullglob

for bin in "${candidates[@]}"; do
  if [[ -n "$bin" && -x "$bin" ]]; then
    echo "$bin"
    exit 0
  fi
done

exit 1
