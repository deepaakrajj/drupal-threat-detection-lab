# Accessibility Report

**Site:** Desert Clean Energy Research Center (fictional practice site)
**Tool:** WAVE browser extension 3.3.4.0 by WebAIM. WAVE errors align with WCAG 2.2, which includes all WCAG 2.1 AA checks.
**Tested as:** anonymous visitor, private window, Brave on Windows 11, 100% zoom
**Before test:** December 19, 2026

## Before results

| Page | Errors | Contrast errors | Alerts | Features | Structure | ARIA | AIM score |
|---|---|---|---|---|---|---|---|
| Home | 0 | 0 | 2 | 3 | 11 | 11 | 10/10 |
| Research | 0 | 0 | 2 | 3 | 16 | 12 | 10/10 |
| People | 0 | 0 | 3 | 11 | 16 | 12 | 10/10 |
| Updates | 0 | 0 | 2 | 3 | 12 | 12 | 10/10 |
| Lectures | 0 | 0 | 2 | 3 | 12 | 12 | 10/10 |
| Contact | 0 | 0 | 2 | 3 | 15 | 12 | 10/10 |
| **Total** | **0** | **0** | **13** | | | | |

Screenshots: `docs/accessibility/before/`

## Issues found

| # | Page | Issue | Type | Plan |
|---|---|---|---|---|
| 1 | People | Skipped heading level: H1 then H3 group headings | WAVE alert | Add an H2 above the groups |
| 2 | All 6 | Redundant link: two adjacent links go to the same page | WAVE alert | Review |
| 3 | All 6 | Noscript element | WAVE alert | Expected Drupal fallback, no change |

## Fixes made

| # | Page | Issue | Fix | Result |
|---|---|---|---|---|
| 1 | People | Skipped heading level: H1 then H3 group headings | Added an H2 "Our team by research area" in the People view header (Views, Global: Text area) | Alert gone |
| 2 | All 6 | Redundant link | Reviewed. Site name and the Home menu item both link to `/`. Kept both: visitors expect a Home menu item | Kept, not a WCAG failure |
| 3 | All 6 | Noscript element | Reviewed. Drupal's fallback for browsers without JavaScript | Kept |

## After results

**After test:** December 19, 2026. Same tool, browser and settings.

| Page | Errors | Contrast errors | Alerts | Features | Structure | ARIA | AIM score |
|---|---|---|---|---|---|---|---|
| Home | 0 | 0 | 2 | 3 | 11 | 11 | 10/10 |
| Research | 0 | 0 | 2 | 3 | 16 | 12 | 10/10 |
| People | 0 | 0 | 2 | 11 | 17 | 12 | 10/10 |
| Updates | 0 | 0 | 2 | 3 | 12 | 12 | 10/10 |
| Lectures | 0 | 0 | 2 | 3 | 12 | 12 | 10/10 |
| Contact | 0 | 0 | 2 | 3 | 15 | 12 | 10/10 |
| **Total** | **0** | **0** | **12** | | | | |

Screenshots: `docs/accessibility/after/`

## Manual checks

| Check | How | Result |
|---|---|---|
| Focus outline visible | Pressed Tab on Home | Pass |
| Links work with keyboard | Tab to link, Enter | Pass |
| Menu opens with keyboard | Tab to Menu button, Enter | Pass |
| Menu shows all links | Looked after opening | Pass: Home, Research, People, Updates, Lectures, Contact |
| Menu closes with Esc, focus returns | Esc | Pass |
| Logical tab order | WAVE Order tab on Home | Pass: skip link, site name, menu, content links, footer |
| Headings in order | WAVE Structure on all 6 pages | Pass after People fix |
| Photos have alt text | WAVE on People | Pass: 8 of 8 |

## Summary

- 6 pages tested before and after
- 0 errors and 0 contrast errors before and after
- 1 issue fixed (People heading level), 2 alert types reviewed and kept with reasons
- Alerts: 13 before, 12 after

## Limits

- WAVE is automated. It cannot judge everything WCAG asks, such as whether alt text is meaningful.
- Not tested with a screen reader.
- Tested in one browser (Brave) at one size (desktop, 100% zoom).
- The Research page will be rewritten in Step 8 and needs to be retested after.

---

## Retest after redesign (December 19, 2026)

After the dark sub-theme redesign, I retested 10 pages with WAVE as an anonymous visitor.

| # | Page | Errors | Contrast | Alerts (before fix) | Alerts (after fix) |
|---|---|---|---|---|---|
| 1 | Home | 0 | 0 | 3 | 3 |
| 2 | Research | 0 | 0 | 4 | 3 |
| 3 | Research area (Electrolysis) | 0 | 0 | 5 | 3 |
| 4 | People | 0 | 0 | 3 | 3 |
| 5 | Person page | 0 | 0 | 3 | 3 |
| 6 | Updates | 0 | 0 | 3 | 3 |
| 7 | Update page | 0 | 0 | 3 | 3 |
| 8 | Lectures | 0 | 0 | 3 | 3 |
| 9 | Lecture page | 0 | 0 | 3 | 3 |
| 10 | Contact | 0 | 0 | 3 | 3 |

**Fixes made**
- Research: added an h2 above the area tiles (fixed a skipped heading level).
- Research area pages: person-card photos no longer link (removed redundant links and extra tab stops).

**Alerts kept, with reasons**
- Redundant link: the site name and the Home menu item both go to the front page. Standard pattern.
- Noscript element: added by Drupal core as a fallback.

**Accessibility features in the redesign**
- Hero animation has a Pause button (WCAG 2.2.2) and stops for users who set reduced motion.
- Scroll-reveal text stays visible if JavaScript is off.
- Visible orange focus outline on all links and buttons; skip link to main content.
- WAVE cannot measure contrast for text over photos, so every photo has a dark overlay. Text over photos was checked by eye.

Screenshots: `docs/accessibility/after-redesign/`
