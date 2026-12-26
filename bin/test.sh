#!/usr/bin/env bash
set -euo pipefail

# Jalankan test suite di lingkungan Docker (WP 6.9 + MySQL 5.7).
# Prasyarat: docker + docker compose, wp-tests-lib tersedia di /tmp/wordpress-tests-lib.

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(dirname "$SCRIPT_DIR")"

if [[ ! -d /tmp/wordpress-tests-lib ]]; then
  echo "Menyiapkan wordpress-tests-lib..."
  bash "$ROOT_DIR/bin/install-wp-tests.sh" wordpress_test wp wp db 5.7
fi

docker compose -f "$ROOT_DIR/docker-compose.yml" up -d db
sleep 5

WP_TESTS_DIR=/tmp/wordpress-tests-lib vendor/bin/phpunit --configuration "$ROOT_DIR/phpunit.xml.dist" "$@"