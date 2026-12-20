# Site Status Report

**To:** Faculty lead, Desert Clean Energy Research Center (fictional)
**From:** Deepak Raj Vinoj Rajishree, web assistant
**Date:** December 19, 2026
**Repo:** https://github.com/deepaakrajj/research-center-site

## Summary

The site is built and working on Drupal 11.5. Editors can add people, updates and lectures without admin access. Accessibility testing found no WCAG errors. Two items are open: detailed Research page content and a design update.

## Done

| Area | Result |
|---|---|
| Platform | Drupal 11.5.1 on DDEV, Olivero theme, all settings exported to Git |
| Content types | Person, Update, Lecture, Page. Required fields, required alt text on images |
| Listings | People grouped by research area. Updates and Lectures newest first |
| Content | 3 pages, 11 people, 6 updates, 5 lectures |
| Editor role | Content editor role limited to content tasks (least privilege) |
| Accessibility | 6 pages tested with WAVE. 0 errors, 0 contrast errors before and after. 1 issue fixed, 13 alerts down to 12. Keyboard check passed |
| Content check | All 24 tested URLs return 200. 1 link spacing issue fixed |
| Editor guide | 3-page PDF with 8 screenshots. Self-tested, alt text section improved |
| Version control | 20 commits on GitHub |

## Open issues

| # | Issue | Plan |
|---|---|---|
| 1 | Research page has one line per area | Write sourced hydrogen brief, then expand the page |
| 2 | Design looks dated, empty space on wide screens | Design pass with cards and a wider layout |
| 3 | Lecture "Speaker:" label sits on its own line | Fix in design pass |
| 4 | Update and Lecture pages show a fake 12:00 time | Change date display to date only |
| 5 | Pages changed in the design pass need retesting | Rerun WAVE on changed pages |

## Next steps

1. Finish the hydrogen brief and rewrite the Research page.
2. Design pass, then retest accessibility on changed pages.
3. Maintenance round: update Drupal and modules, post one update, fix one content issue, log it in CHANGELOG.md.
4. Test install from a fresh clone. Write the README.
