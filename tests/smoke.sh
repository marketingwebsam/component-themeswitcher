#!/usr/bin/env bash
set -euo pipefail

ROOT="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
cd "$ROOT"

node --check assets/themeswitcher.js

if command -v php >/dev/null 2>&1; then
    php -l component-themeswitcher.php >/dev/null
    php -l templates/themeswitcher.php >/dev/null
fi

grep -q 'component_theme_switcher_register' component-themeswitcher.php
grep -q 'component_theme_switcher_bootstrap' component-themeswitcher.php
grep -q 'componentThemeSwitcherConfig' assets/themeswitcher.js
grep -q 'localStorage' assets/themeswitcher.js
grep -q 'prefers-color-scheme: dark' assets/themeswitcher.js
grep -q 'aria-pressed="false"' templates/themeswitcher.php
grep -q 'component-theme-switcher__thumb' assets/themeswitcher.css
grep -q 'component-theme-switcher:change' assets/themeswitcher.js

if grep -RIn --exclude='README.md' --exclude='smoke.sh' --exclude='smoke.php' -E 'studioalmadolar_|SADL|studioalmadolar' component-themeswitcher.php templates assets tests; then
    echo 'Foi encontrada uma dependência do tema de origem.' >&2
    exit 1
fi

echo 'Smoke test do Theme Switcher passou.'
