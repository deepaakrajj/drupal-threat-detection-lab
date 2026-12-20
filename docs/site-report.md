# Site Status Report

**Site:** Desert Clean Energy Research Center (fictional practice site)
**Date:** December 20, 2026 · **Prepared by:** Deepak Raj Vinoj Rajishree

## Summary

The site is built, redesigned, documented, and maintained on Drupal 11.5. Editors add people, updates, and lectures without admin access. All 10 tested pages pass WAVE with 0 errors. Lighthouse scores 100 on desktop in all four categories. A security review found no high-risk issues after fixes. A fresh clone rebuilds the full site with one script.

## Done

| Area | Result |
|---|---|
| Platform | Drupal 11.5.1 on DDEV; all configuration exported to Git |
| Design | Custom Olivero sub-theme (`desert_energy`): photo hero, research panels, photo banners, custom footer |
| Content types | Person, Update, Lecture, Page; required fields and required image alt text |
| Pages and listings | Home, Research overview, 4 research area pages (list their people automatically), People, Updates, Lectures, Contact form, Search |
| Content | 11 people, 10 updates, 5 lectures, 4 research areas |
| Research | Overview and area pages written from 6 public sources (DOE, IEA, CRS, Frontiers), cited on each page |
| Editor role | Content editor role with least privilege; editor guide (PDF) self-tested |
| Accessibility | WAVE on 10 pages after redesign: 0 errors, 0 contrast errors; 2 fixes made (`docs/accessibility-report.md`) |
| Performance and SEO | Lighthouse desktop 100/100/100/100, mobile 95/100/100/100 (`docs/performance.md`) |
| Security | ZAP scan before and after, security headers module, dependency patch, secrets scan, backup/restore test (`docs/security-review.md`) |
| Maintenance | Dec 20: update check, content audit, fix, and changelog (`CHANGELOG.md`) |
| Rebuild | `scripts/install.sh` rebuilds config and content from a fresh clone |
| Version control | 63 commits on GitHub |

## Resolved since the last report

| # | Issue | Resolution |
|---|---|---|
| 1 | Research page had one line per area | Overview plus 4 cited area pages |
| 2 | Design looked dated; empty space on wide screens | Dark sub-theme with a full-width layout |
| 3 | Lecture "Speaker:" label on its own line | Label shown inline |
| 4 | Fake 12:00 time on dates | Dates show without a time |
| 5 | Changed pages needed retesting | WAVE retest on 10 pages |

## Open items

| # | Item | Plan |
|---|---|---|
| 1 | Hydrogen brief PDF and cost table | In progress (Dec 20) |
| 2 | Drupal 12 upgrade | Not started: major upgrade, Olivero is deprecated in Drupal 12; needs its own test plan |
| 3 | 4 lectures have no recording | Pages say "not available yet"; add links when recordings exist |
