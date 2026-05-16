#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

echo "Talent Board setup"

if [ ! -f .env ] && [ -f .env.example ]; then
  cp .env.example .env
  echo "Created .env from .env.example"
fi

if command -v composer >/dev/null 2>&1; then
  composer install
else
  echo "Composer is not installed. Install Composer to run PHP code quality tools."
fi

if command -v npm >/dev/null 2>&1; then
  npm install
else
  echo "Node.js/npm is not installed. Install Node.js to run npm scripts."
fi

if command -v docker >/dev/null 2>&1; then
  docker compose up
else
  echo "Docker is not installed or not running. Use XAMPP/LocalWP or install Docker Desktop."
fi
