# Project 8 Documentation Package — practice group 13-P

Assessment package for **Project 8: JobFinder — Smart Internship and Career Matching Platform**
(SDU University, practice group 13-P, deadline 7 December 2026).

Everything related to the written submission is kept in this folder and is not mixed with the
repository's other documentation.

## Deliverables

| File | Purpose |
| --- | --- |
| `Project 8 documentation - practice group 13-P.pdf` | Final submission PDF (38 pages, ~1.6 MB, Times New Roman body 12 pt, each section starts on a new page). |
| `documentation.html` | Rendered source of the PDF; open it in a browser to review or reprint. |
| `documentation_template.html` | Editable HTML/CSS template with the narrative and layout. |
| `build_docs.py` | Injects the user stories, sprints, QA criteria and traceability matrix from the PM workbook into the template and writes `documentation.html`. |
| `build_diagrams.py` | Generates `assets/architecture.svg` and `assets/er.svg`. |
| `USER_STORIES_IMPLEMENTATION.md` | Per-story implementation log: US1–US14 with QA criteria, code artifacts, code excerpts, routes, tests and commits, plus US15–US18 extensions. |
| `build_user_stories.py` | Regenerates the implementation log from the PM workbook and extracts the code excerpts from the repository. |
| `assets/pm-sheet.xlsx` | Snapshot of the public PM workbook used for stories, sprints and QA sheets. |
| `assets/ui/*.jpg` | 16 UI screenshots used as mock-ups in section 5. |
| `VIDEO_SCRIPT.md` | Storyboard, narration plan and recording checklist for the 30% video presentation. |

## Documentation structure

1. Project Requirements Specification — scope, stakeholders, 18 user stories, functional and
   non-functional requirements, transition requirements, assumptions.
2. Project Main Functions (Annotated Task List) — user-facing functions per role and sprint plan.
3. Project System Architecture — runtime diagram, layers, request flows, security boundaries.
4. Project Data Modeling — ER diagram, entity notes, relationships and cardinality, integrity rules.
5. Project UI Design — 16 implemented screens with task annotations and UI principles.
6. Project Software Development Code — stack, repository layout, annotated code excerpts,
   configuration and launch details.
7. Project Software Testing — tools, 222 automated tests / 1042 assertions, QA traceability,
   usability testing results (5 participants, 4/5).
8. Project Software Maintenance — maintenance plan, next releases, support and rollback.

Appendices: A — user stories and sprint plan; B — Given/When/Then acceptance criteria reproduced
from the PM workbook; C — deployment and configuration; D — links and evidence; E — assessment
criteria mapping and the video plan.

## Rebuilding the PDF

Prerequisites: Python 3 with `openpyxl` (only for `build_docs.py`). Diagrams need no third-party
packages.

```bash
cd docs/project-8-documentation
python3 build_diagrams.py      # regenerate architecture.svg and er.svg
python3 build_docs.py          # regenerate documentation.html from the PM workbook
python3 build_user_stories.py  # regenerate USER_STORIES_IMPLEMENTATION.md
```

Then print `documentation.html` to PDF with headless Chromium/Playwright using A4, background
graphics enabled, margins 18 mm top / 20 mm bottom / 18 mm sides, and the page footer
`Project 8 — JobFinder · practice group 13-P · page N of M`. Save the result as
`Project 8 documentation - practice group 13-P.pdf`.

In a terminal with Playwright installed the print step is:

```js
await page.goto('file:///absolute/path/documentation.html');
await page.pdf({ path: 'Project 8 documentation - practice group 13-P.pdf', format: 'A4',
  printBackground: true, displayHeaderFooter: true });
```

## Public links

- Working system — <https://sduapp.pp.ua>
- Presentation video (30%) — <https://youtu.be/hTuCEQwYrtw>
- User story explanation videos — <https://drive.google.com/drive/folders/1WZD82HwLDbAnqd8ueTDxGgTedo95bEZC>
- Project management sheet — <https://pm.sduapp.pp.ua>
- Source code — <https://github.com/daniyalbazarbek/JobFinder>
- UI mock-ups — <https://github.com/daniyalbazarbek/JobFinder/tree/dev/docs/project-8-documentation/assets/ui>

Demo accounts: `user@hh.kz` / `password` (student), `admin@hh.kz` / `password` (head hunter).

## Submission checklist

- [x] File name matches the required `Project 8 documentation - practice group 13-P.pdf`.
- [x] All eight required sections present, each starting on a new page.
- [x] Times New Roman body 12 pt, line spacing 1.0.
- [x] PDF smaller than 20 MB.
- [x] Working system link and configuration details included.
- [x] Public UI mock-up link included.
- [x] Usability testing, automated testing and QA acceptance evidence included.
- [ ] Upload the PDF to the university portal.
- [ ] Record and submit the video presentation (see `VIDEO_SCRIPT.md`).
