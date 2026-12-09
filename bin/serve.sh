#!/usr/bin/env sh
# Run the FieldRoutes mock with PHP's built-in server.
#   ./bin/serve.sh [port] [listen-address]
set -e
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PORT="${1:-8080}"
LISTEN="${2:-127.0.0.1}"
PHP="${PHP:-php}"
FLAGS=""
for ext in pdo_sqlite sqlite3 mbstring; do
  "$PHP" -m | grep -qx "$ext" || FLAGS="$FLAGS -d extension=$ext"
done
echo "mockroutes -> http://$LISTEN:$PORT  (admin: /_mock)"
# shellcheck disable=SC2086
exec "$PHP" $FLAGS -d variables_order=EGPCS -S "$LISTEN:$PORT" -t "$ROOT/public" "$ROOT/public/index.php"
