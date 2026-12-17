# Work Plan: Desert Clean Energy Research Center Website

Fictional center. Practice project. Not affiliated with ASU.

**Owner:** Deepak Raj Vinoj Rajishree
**Start:** December 16, 2026
**Target finish:** December 28, 2026

## Research objectives the site supports

- **R1.** Explain the center's hydrogen research in plain English.
- **R2.** Show who works on each research area.
- **R3.** Share updates and lectures as they happen.

## Website goals

- **G1.** Visitors can find people, updates and lectures from the main menu.
- **G2.** Editors can add content without writing code.
- **G3.** All 6 main pages are tested against WCAG 2.1 AA.
- **G4.** Another person can install the site from the README.

## Tasks

| # | Task | Supports | Priority | Due | Status |
|---|---|---|---|---|---|
| 1 | Install DDEV and Drupal 11 | G4 | High | Dec 16 | Done |
| 2 | Set up Git and public repo | G4 | High | Dec 16 | Done |
| 3 | Create task board | All | Low | Dec 16 | Done |
| 4 | Write work plan | All | High | Dec 17 | Done |
| 5 | Build content types: Person, Update, Lecture | R2, R3, G2 | High | Dec 19 | To do |
| 6 | Build listings with Views | R2, R3, G1 | High | Dec 19 | To do |
| 7 | Create pages, menu and content | R1, R2, R3, G1 | High | Dec 20 | To do |
| 8 | Write hydrogen brief and plain-English page | R1 | High | Dec 22 | To do |
| 9 | Test and fix accessibility | G3 | High | Dec 23 | To do |
| 10 | Check all content and log results | G1 | Medium | Dec 23 | To do |
| 11 | Write editor guide | G2 | High | Dec 24 | To do |
| 12 | Self-test the editor guide | G2 | Medium | Dec 26 | To do |
| 13 | Maintenance round | R3 | Medium | Dec 27 | To do |
| 14 | Write site status report | All | Low | Dec 27 | To do |
| 15 | Export config and test a fresh clone | G4 | Medium | Dec 27 | To do |
| 16 | Write README | G4 | High | Dec 28 | To do |

## Risks

| Risk | Plan |
|---|---|
| Hydrogen sources take longer to read than planned | Start reading before Dec 21 |
| Accessibility fixes take more than one day | Use Dec 24 morning |
| Site breaks during an update | Take a `ddev snapshot` first |

## Out of scope

Custom modules, custom theme, paid hosting.
