# Changelog

All notable changes to this site. Dates are local time (Arizona).

## 2026-12-19 (build day, late)

### Dependencies
- Checked for Drupal updates (11:53 PM): core 11.5.1 is the latest 11.x release. Drupal 12.0.1 is available but **not applied**: it is a major upgrade, and the Olivero base theme is deprecated in Drupal 12, so it needs its own test plan.
- Updated libraries: twig/twig and twig/html-extra 3.31.1 → 3.32.0, mck89/peast 1.18.3 → 1.18.4.
- Earlier the same day: patched guzzlehttp/guzzle to 8.8.1 (high advisory GHSA-jxpx-53gf-mvvw).
- After updates: `composer audit` clean, database updates none pending, home page HTTP 200.
