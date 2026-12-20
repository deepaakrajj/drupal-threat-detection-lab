#!/usr/bin/env bash
# Rebuilds the full site from a fresh clone: config, content, design, and research pages.
# Usage: bash scripts/install.sh
set -euo pipefail
run() { ddev drush php:script "/var/www/html/scripts/$1"; }

ddev start
ddev composer install

# Standard profile cannot install straight from config, so install it first,
# then match the site UUID and import the exported config (theme, views,
# blocks, roles, contact form, security module, search view).
ddev drush site:install standard -y
UUID=$(grep '^uuid:' config/sync/system.site.yml | awk '{print $2}')
ddev drush config:set system.site uuid "$UUID" -y
ddev drush config:import -y

# Content (order matters: Home must be node 1, Research node 2).
run seed-pages.php            # Home, Research, front page, main menu
run seed-people.php           # 8 people + research area terms
run seed-updates-lectures.php # first updates and lectures
run people-bios.php           # short bios
run research-areas.php        # area pages: /research/<area>
run design-home.php           # Home: hero, mission, research panels
run research-content.php      # research overview + area text with sources
run footer.php                # site footer
run contact-setup.php         # contact form + info cards
run more-updates.php          # updates with photos; hides author usernames

ddev drush cr
echo
echo "Done. Site: $(ddev describe -j | python3 -c 'import sys,json; print(json.load(sys.stdin)["raw"]["primary_url"])')"
echo "Admin login link:"
ddev drush uli
