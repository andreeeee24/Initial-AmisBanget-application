#!/bin/sh
set -eu

mkdir -p "${VIEW_COMPILED_PATH:-/tmp/laravel-views}"
chown www-data:www-data "${VIEW_COMPILED_PATH:-/tmp/laravel-views}"

exec "$@"
