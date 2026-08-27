#!/usr/bin/env bash
# Install PHP + MySQL (Homebrew) if missing, then create the LightLab database.
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

export HOMEBREW_NO_ANALYTICS=1
export HOMEBREW_NO_AUTO_UPDATE=1
export NONINTERACTIVE=1

say() { printf '\n==> %s\n' "$*"; }

load_brew() {
  if [[ -x /opt/homebrew/bin/brew ]]; then
    eval "$(/opt/homebrew/bin/brew shellenv)"
  elif [[ -x /usr/local/bin/brew ]]; then
    eval "$(/usr/local/bin/brew shellenv)"
  elif command -v brew >/dev/null 2>&1; then
    eval "$(brew shellenv)"
  fi
}

ensure_brew() {
  load_brew
  if command -v brew >/dev/null 2>&1; then
    return 0
  fi

  say "Homebrew not found. Installing Homebrew (may ask for your Mac password)..."
  /bin/bash -c "$(curl -fsSL https://raw.githubusercontent.com/Homebrew/install/HEAD/install.sh)"
  load_brew

  if ! command -v brew >/dev/null 2>&1; then
    echo "Homebrew installed but is not on PATH. Open a new terminal and run make setup again." >&2
    exit 1
  fi
}

php_bin() {
  bash "$ROOT/scripts/find-php.sh" 2>/dev/null || true
}

port_open() {
  nc -z 127.0.0.1 3306 >/dev/null 2>&1
}

db_ping() {
  local php="$1"
  "$php" "$ROOT/scripts/db-ping.php" >/dev/null 2>&1
}

ensure_brew

PHP="$(php_bin)"
if [[ -z "$PHP" ]] || ! "$PHP" -r 'exit(extension_loaded("pdo_mysql") ? 0 : 1);' 2>/dev/null; then
  say "Installing PHP with Homebrew (this can take a few minutes)..."
  brew install php
  load_brew
  PHP="$(php_bin)"
fi

if [[ -z "$PHP" ]]; then
  echo "PHP is still missing after brew install php." >&2
  exit 1
fi

say "Using PHP: $PHP"
"$PHP" -v | head -n 1

if db_ping "$PHP"; then
  say "MySQL is already running. Creating the LightLab database..."
  "$PHP" "$ROOT/scripts/cli-install.php"
  exit 0
fi

if ! port_open; then
  if ! command -v mysql >/dev/null 2>&1; then
    say "Installing MySQL with Homebrew (this can take a few minutes)..."
    brew install mysql
    load_brew
  fi

  say "Starting MySQL..."
  brew services start mysql >/dev/null || true
  if command -v mysql.server >/dev/null 2>&1; then
    mysql.server start >/dev/null 2>&1 || true
  fi

  say "Waiting for MySQL on port 3306..."
  for _ in $(seq 1 40); do
    if port_open; then
      break
    fi
    sleep 1
  done
fi

if ! port_open; then
  echo "MySQL did not start." >&2
  echo "XAMPP cannot be installed unattended, so setup uses Homebrew PHP + MySQL instead." >&2
  echo "If you already have XAMPP, open it, start MySQL, then run make setup again." >&2
  exit 1
fi

say "Creating the LightLab database..."
"$PHP" "$ROOT/scripts/cli-install.php"

say "Setup complete."
echo "Next: make run"
echo "Then open http://127.0.0.1:8080"
