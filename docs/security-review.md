# Security Review

**Site:** Desert Clean Energy Research Center (fictional practice site, Drupal 11.5)
**Reviewed by:** Deepak Raj Vinoj Rajishree · **Date:** December 19, 2026
**Environment:** local DDEV (nginx, PHP, MariaDB). Findings and fixes apply to this local build; production notes are marked.

## Summary

| Area | Result |
|---|---|
| OWASP ZAP baseline scan | No High findings. 17 alert types before fixes, 14 after; 4 fixed, the rest explained below |
| Security headers | CSP, COOP, COEP, CORP, Permissions-Policy, Referrer-Policy, HSTS (HTTPS), nosniff added via a custom module |
| Dependencies | 1 high-severity advisory (guzzlehttp/guzzle) found and patched the same day; `composer audit` now clean |
| Secrets in Git history | gitleaks: no leaks in 43 commits |
| XSS | Script payload in search input is escaped (tested) |
| Backups | Database and files backed up, restored, and verified |
| Lighthouse Best Practices | 96 → 100 |

## Method

1. **Scan:** OWASP ZAP baseline (passive) in Docker against the local site, inside Docker's network (nothing left the machine).
2. **Triage:** each alert checked against the exact URLs and evidence, then fixed or accepted with a reason.
3. **Fix and rescan:** compared before and after reports.
4. **Supporting checks:** dependency audit, secrets scan, access review, backup/restore test, manual XSS test.

## Findings and fixes

| Risk | Finding | What it was | Action |
|---|---|---|---|
| Medium | Sub-Resource Integrity missing | Google Fonts stylesheet loaded from a third party | **Fixed:** self-hosted the fonts. No third-party requests remain |
| Medium | Content Security Policy not set | No CSP on pages | **Fixed on pages:** `script-src 'self'` and other directives via `desert_security` module. Still flagged on static files served by nginx (see accepted) |
| Low | COEP / COOP missing | Headers not set | **Fixed** (module) |
| Low | X-Content-Type-Options missing | Static files (fonts) had no `nosniff` | **Fixed:** nginx snippet adds `nosniff`; unused Olivero fonts no longer loaded |
| Low | Permissions-Policy / CORP missing | Headers not set | **Fixed on pages** (module); still flagged on static files |
| Info | Possible XSS (user input in attributes) | Search keywords are echoed into the search box | **Tested:** payload `"><script>alert(1)</script>` appears escaped (`&lt;script&gt;`), 0 raw occurrences |
| — | Platform fingerprinting | `README.md` and core text files were publicly readable | **Fixed:** nginx returns 404 for README, CHANGELOG, LICENSE, etc. and `core/*.md|txt` |

### Accepted, with reasons

| Finding | Reason |
|---|---|
| CSP `style-src 'unsafe-inline'` | Drupal and Olivero use inline `style` attributes; removing it breaks layout. Scripts stay strict (`script-src 'self'`), which is where XSS risk is |
| CSP / Permissions-Policy / CORP on static files | Fonts, images, `robots.txt` are not HTML documents. **Production:** set these at the web server for completeness |
| Absence of anti-CSRF tokens | Only on anonymous forms (login, password reset, contact). Drupal adds tokens to authenticated forms; anonymous forms rely on SameSite session cookies and flood control |
| Cookie without HttpOnly / SameSite | `big_pipe_nojs`: Drupal's no-JavaScript flag. Holds no session or user data |
| Big redirect detected | Logout and no-JS redirects include a small HTML body; no sensitive data |
| Informational items | Suspicious comments in core JS, cacheable content, session responses: expected Drupal behavior |

## Dependencies and secrets

- `composer audit` found **GHSA-jxpx-53gf-mvvw** (high) in `guzzlehttp/guzzle`, published December 17, 2026. Updated to **8.8.1**; audit now reports no advisories.
- `drush pm:security` has been removed in this Drush version; `composer audit` covers Drupal advisories.
- **gitleaks** scanned the full Git history (43 commits): **no leaks found**.

## Access control

| Check | Result |
|---|---|
| Text formats | Only administrators can use Full HTML (allows scripts). Editors and visitors get Basic/Restricted HTML |
| Editor role | `content_editor` follows least privilege (no URL alias admin, no admin pages) |
| Author usernames | "Submitted by" lines hidden on all content types, so usernames are not exposed for login guessing |
| Login brute force | Flood control on: 5 failed attempts per account per 6 hours, 50 per IP per hour |
| Visitor permissions | Anonymous users: view content, use contact form, Restricted HTML only |
| Core search | Core search plugin denied access even to admin; replaced with a Views-based search using only `access content` |

## Backup and recovery

Exported the database (606 KB) and uploaded files (1 MB), created a test node, restored the backup, and confirmed the test node was gone and the site returned HTTP 200. Backups are stored outside the repository.

## Regression check after adding CSP

- [x] No "Refused to…" CSP errors in the browser console on Home, Research, People, Search, Contact
- [x] Logged-in editor can edit and save content

## Next steps (production)

- Set `trusted_host_patterns` in `settings.php`.
- Serve only over HTTPS; consider HSTS preload once the domain is stable.
- Add Honeypot or CAPTCHA to the contact form if spam appears.
- Enable GitHub Dependabot alerts and run `composer audit` on a schedule.
- Long term: remove `'unsafe-inline'` from `style-src` and evaluate Trusted Types.

## Evidence

- `docs/security/zap-baseline-before.html` / `.json`: ZAP before fixes
- `docs/security/zap-baseline-after.html` / `.json`: ZAP after fixes
- `docs/security/checks.txt`: composer audit, gitleaks, text formats, flood control
- `docs/security/backup-and-xss-test.txt`: backup/restore and XSS tests
- `web/modules/custom/desert_security/`: security headers module
- `.ddev/nginx/security-headers.conf`: static-file header and file blocking
