#!/usr/bin/env bash
set -euo pipefail

# Bootstrap script for v4a (cds.charnithi.com)
# Stack: Laravel + Livewire + Alpine + Volt + Laravel Boost MCP
# Requires: PHP >= 8.3, Composer >= 2.6, Node >= 20

TARGET_DIR="${1:-./cds-app}"

if ! command -v php >/dev/null 2>&1; then
  echo "ERROR: php is not installed. Install PHP 8.3+ and Composer first." >&2
  exit 1
fi

if ! command -v composer >/dev/null 2>&1; then
  echo "ERROR: composer is not installed. Install Composer first." >&2
  exit 1
fi

echo "==> Creating Laravel app in: ${TARGET_DIR}"
composer create-project laravel/laravel "${TARGET_DIR}"

cd "${TARGET_DIR}"

echo "==> Installing Livewire + Volt"
composer require livewire/livewire livewire/volt
php artisan volt:install

echo "==> Installing Laravel Boost MCP (dev/staging only)"
composer require laravel/boost --dev
php artisan boost:install

echo "==> Installing frontend dependencies (Alpine ships via Livewire)"
npm install && npm run build

echo "==> Done. Next steps:"
echo "    1. Copy keys from marketing/v4a-laravel/.env.example into ${TARGET_DIR}/.env"
echo "    2. Run php artisan migrate"
echo "    3. Load canonical data from ../marketing/data/projects.json & site_content.json"
