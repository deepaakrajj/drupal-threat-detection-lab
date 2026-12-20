# Desert Clean Energy Research Center: Practice Drupal Site

A practice website for a **fictional** research center, built with Drupal 11.
Made to practice the work of a university research center web assistant.

> **Fictional center. Practice project. Not affiliated with Arizona State University or any real research center.**
> All people, names, the "Saguaro Valley University" institution, updates and lectures are made up.

## What it does

- **People** page, grouped by research area, with photos that require alt text
- **Updates** (news) and **Lectures**, sorted newest first by their own date
- **Research**, **Contact** and **Home** pages with a main menu
- **Content editor** role that can add and edit content without admin access

## Built with

Drupal 11.5.1 · Olivero theme · DDEV (Docker) on WSL2 Ubuntu · Drush 13 · Git and GitHub

No custom modules or custom theme. Content types, listings and roles are all set up through Drupal's admin tools and exported as config.

## How to run it

Needs: [DDEV](https://docs.ddev.com/en/stable/users/install/) and Docker.

```bash
git clone https://github.com/deepaakrajj/research-center-site.git
cd research-center-site
./scripts/install.sh
```

The script prints a one-time admin login link at the end.

**Why the install looks the way it does:** Drupal's Standard profile can't install straight from exported config. The script installs Standard first, matches the site ID, then imports the config. This was found and tested in a fresh clone on December 19, 2026.

**Not included in a fresh install:** the Home, Research and Contact pages and the main menu links. They're content, not config. Sample people, updates and lectures are added by scripts in `scripts/`.

## Project documents

| File | What it is |
|---|---|
| `docs/work-plan.md` | Goals, tasks, priorities, due dates |
| `docs/accessibility-report.md` | WAVE results before and after, fixes, keyboard checks |
| `docs/accessibility/` | Screenshots for the accessibility report |
| `docs/content-log.xlsx` | Content check of every page: links, alt text, spelling, headings |
| `docs/editor-guide.pdf` | 3-page guide for new student editors |
| `docs/guide-test-notes.md` | Self-test of the editor guide, with times |
| `docs/site-report.md` | Status report: done, open issues, next steps |

Task board: GitHub Projects, "Research Center Site".

## Results

- 6 pages tested with WAVE: 0 errors, 0 contrast errors. 1 issue fixed, alerts 13 → 12. Keyboard check passed.
- 24 URLs checked, all return 200.
- Editor guide self-test: adding a person took 1m 44s before the alt text fix and 45s after (partly from practice).

## Limitations

- Runs locally only. No live hosting.
- Research page content is still short (open item).
- Design is the default Olivero look, with an open item to improve it.
- Accessibility tested with WAVE and keyboard only, not with a screen reader.
- Guide tested by me, not by an outside user.

## Screenshots

Added after the design update.
