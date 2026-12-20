# Changelog

All notable changes to this site. Newest first. Times are local (Arizona).

## 2026-12-20: Maintenance round

### Checked
- Drupal updates (12:08 AM): core 11.5.1 is current for the 11.x line; no minor or patch updates pending. `composer audit`: no advisories.

### Content audit and fix
- Added `scripts/content-audit.php`: a read-only check for content with missing fields, plus whether the counts on Home ("11 researchers · 4 research areas · 5 lectures") still match the site.
- **Found:** 4 lectures had no video link, so their pages said nothing about a recording.
- **Fixed:** lecture pages now say "Recording: not available yet" (theme hook in `desert_energy.theme`), and the Lectures list shows "Recording coming soon". No placeholder or fake links were added.
- Recordings are optional, so the audit now reports them as information. Re-run result: **0 issues**; Home counts match (11 · 4 · 5).

### Verified
- Fresh-clone test (12:41 AM): cloned the repo into a new DDEV project and ran `scripts/install.sh`. No warnings; 9 key pages returned HTTP 200; 7 menu links, 4 research panels, people listed on area pages, 0 broken blocks, security headers present. Test project deleted afterward.

## 2026-12-19: Build day

### Content
- 11:57 PM: posted "Lab closed for winter break" as **editor1** through the editor UI, following `docs/editor-guide.pdf`.

### Dependencies
- 11:53 PM: core 11.5.1 is the latest 11.x release. Drupal 12.0.1 is available but **not applied**: it is a major upgrade, and the Olivero base theme is deprecated in Drupal 12, so it needs its own test plan.
- Updated twig/twig and twig/html-extra 3.31.1 → 3.32.0, mck89/peast 1.18.3 → 1.18.4.
- Patched guzzlehttp/guzzle to 8.8.1 (high advisory GHSA-jxpx-53gf-mvvw).

### Design, content, accessibility, performance, security
- Dark Olivero sub-theme (`desert_energy`), photo hero, research panels, custom footer, site search (Views), contact form, research area pages, cited research content.
- WAVE: 0 errors on 10 pages (`docs/accessibility-report.md`). Lighthouse: desktop 100/100/100/100, mobile 95/100/100/100 (`docs/performance.md`).
- Security review with ZAP before/after, security headers module, dependency and secrets scans, backup/restore test (`docs/security-review.md`).
