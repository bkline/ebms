#!/bin/bash

# Default to all tests.
CUSTOM_MODULES="web/modules/custom"

# Make sure we use SQLite for the tests, not MySQL.
if [ ! -d "web/modules/contrib/sqlite337" ]; then
  echo "Missing sqlite337 module. Run: composer require --dev drupal/sqlite337:^1.0@alpha"
  exit 1
fi
# SIMPLETEST_DB="mysql://db:db@db/db"
SIMPLETEST_DB=sqlite://localhost/sites/simpletest/.ht.sqlite?module=sqlite337
export SIMPLETEST_DB

# SIMPLETEST_DB=sqlite://localhost/sites/simpletest/.ht.sqlite

# Move to the project directory.
cd /var/www/html

# Separate PHPUnit options from test paths.
ARGS=()
TESTS=()

for ARG in "$@"; do
    if [[ "$ARG" == -* ]]; then
        ARGS+=("$ARG")
    else
        TESTS+=("${CUSTOM_MODULES}/${ARG}")
    fi
done

# Default to all custom module tests.
if [ "${#TESTS[@]}" -eq 0 ]; then
    TESTS=("$CUSTOM_MODULES")
fi

phpunit "${ARGS[@]}" "${TESTS[@]}"
