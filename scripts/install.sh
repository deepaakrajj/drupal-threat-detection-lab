#!/usr/bin/env bash
# Installs the site from a fresh clone. Tested December 19, 2026.
set -euo pipefail
ddev start
ddev composer install
# Standard profile cannot install straight from config, so install it first,
# then match the site UUID and import the exported config.
ddev drush site:install standard -y
UUID=$(grep '^uuid:' config/sync/system.site.yml | awk '{print $2}')
ddev drush config:set system.site uuid "$UUID" -y
ddev drush config:import -y
ddev drush php:script /var/www/html/scripts/seed-people.php
ddev drush php:script /var/www/html/scripts/seed-updates-lectures.php
ddev drush cr
ddev drush uli
