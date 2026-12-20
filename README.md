# Desert Clean Energy Research Center

> **Security lab.** This repo extends [research-center-site](https://github.com/deepaakrajj/research-center-site) (the original Drupal build) with security monitoring, detection rules, CI security scans, and a threat model. The original repo is unchanged.

A Drupal 11 website for a **fictional** clean-hydrogen research center, built as a practice project.
**Not affiliated with Arizona State University or any real research center.** The people and the center are invented; the research background comes from public sources cited on each page.

![Home page](docs/screenshots/home.jpg)

## Results at a glance

| Check | Result |
|---|---|
| Accessibility (WAVE, 10 pages) | **0 errors, 0 contrast errors** · [report](docs/accessibility-report.md) |
| Lighthouse, desktop | **100 / 100 / 100 / 100** (Performance, Accessibility, Best Practices, SEO) |
| Lighthouse, mobile (slow 4G) | **95 / 100 / 100 / 100** · [details](docs/performance.md) |
| Security (OWASP ZAP baseline) | **No high findings**; 4 fixed, rest explained · [security review](docs/security-review.md) |
| Dependencies | `composer audit` clean (Guzzle advisory patched the day it was found) |
| Secrets in Git history | gitleaks: no leaks |
| Fresh install | `scripts/install.sh` rebuilds the whole site from a clone |

## Features

- **Content types:** Person, Update, Lecture, Page, with required fields and required image alt text
- **Research area pages** (`/research/electrolysis` and 3 more) that list their people automatically through taxonomy
- **Listings:** People grouped by research area; Updates and Lectures newest first; Latest Updates on Home
- **Site search** (Views) across titles and body text
- **Contact form** with info cards (tested locally with Mailpit)
- **Custom theme** `desert_energy` (Olivero sub-theme): photo hero with a pausable animation that respects reduced motion, scroll-reveal research panels, photo banners, self-hosted fonts
- **Security module** `desert_security`: Content Security Policy, COOP/COEP/CORP, Permissions-Policy, Referrer-Policy, HSTS
- **Editor role** with least privilege, plus a tested [editor guide](docs/editor-guide.pdf)
- **Research content** from 6 public sources (DOE, IEA, CRS, Frontiers), cited on every page

| Research panels | Research area page |
|---|---|
| ![Research panels](docs/screenshots/panels.jpg) | ![Electrolysis area page](docs/screenshots/area.jpg) |

| People | Mobile |
|---|---|
| ![People page](docs/screenshots/people.jpg) | ![Mobile home](docs/screenshots/mobile.jpg) |

## Built with

Drupal 11.5 · PHP · MariaDB · DDEV (Docker) on WSL2 Ubuntu · Olivero (base theme) · Drush · Composer · Git/GitHub
Testing: WAVE, Lighthouse, OWASP ZAP, gitleaks, `composer audit`

## Run it locally

Requirements: [DDEV](https://ddev.com) and Docker.

```bash
git clone https://github.com/deepaakrajj/research-center-site.git
cd research-center-site
bash scripts/install.sh
```

The script installs Drupal, imports the exported configuration, creates all content, and prints the site URL and a one-time admin login link. A fresh install has the scripted content (8 people, 7 updates, 3 lectures). The live build also has a few items that were added by hand while testing the editor guide.

## Project structure

| Path | What it is |
|---|---|
| `web/themes/custom/desert_energy/` | Custom sub-theme: CSS, JS, fonts, images, theme hooks (meta descriptions, hero preload, lecture recording note) |
| `web/modules/custom/desert_security/` | Security headers module |
| `config/sync/` | All site configuration (content types, views, blocks, roles, theme settings) |
| `scripts/` | `install.sh` and the content scripts it runs; `content-audit.php` checks content quality |
| `.ddev/nginx/security-headers.conf` | Web-server rules: `nosniff` for static files, blocks core text files |
| `docs/` | Plans, reports, guides, research, and evidence (below) |

## Project documents

| Document | Purpose |
|---|---|
| [Work plan](docs/work-plan.md) | Goals, tasks, due dates, risks |
| [Site report](docs/site-report.md) | Current status, resolved and open items |
| [Editor guide (PDF)](docs/editor-guide.pdf) | How editors add people, updates, and lectures |
| [Guide test notes](docs/guide-test-notes.md) | Timed self-test of the editor guide and what changed |
| [Content log](docs/content-log.xlsx) | Page-by-page check and issue tracking |
| [Accessibility report](docs/accessibility-report.md) | WAVE results before and after the redesign, keyboard checks |
| [Performance](docs/performance.md) | Lighthouse before and after, and what was fixed |
| [Security review](docs/security-review.md) | ZAP scans, fixes, accepted risks, dependency and secrets scans, backup test |
| [Research notes](docs/research-notes.md) | Notes from the 6 sources |
| [Research brief (PDF)](docs/hydrogen-brief.pdf) | 2-page brief on clean hydrogen |
| [45V credit calculator](docs/hydrogen-cost-table.xlsx) | Workbook with credit tiers and a formula-based calculator |
| [Changelog](CHANGELOG.md) | Maintenance log, including the Dec 20 update check and content audit |
| [Task board](https://github.com/users/deepaakrajj/projects/2) | GitHub Projects board with priorities and status ([screenshot](docs/screenshots/task-board.jpg)) |

## Notes for editors

The Home page layout is managed by `scripts/design-home.php`. Don't edit Home in the Drupal editor, because saving it there can strip the custom layout.

## Known limitations

- Drupal 12 is available but not applied: it is a major upgrade, and Olivero is deprecated in Drupal 12, so it needs its own test plan.
- 4 lectures have no recording yet; their pages say so instead of showing a placeholder link.
- CSP allows inline styles (`'unsafe-inline'` for `style-src`) because Drupal and Olivero use inline style attributes. Scripts are restricted to the site itself.

## Credits

- Photos: [Unsplash](https://unsplash.com) (Unsplash License)
- Fonts: Oswald and Michroma, self-hosted, SIL Open Font License 1.1
- Research sources: U.S. Department of Energy, International Energy Agency, Congressional Research Service, Frontiers in Energy Research (full citations on each research page and in the brief)
