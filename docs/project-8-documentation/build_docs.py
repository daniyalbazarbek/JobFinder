#!/usr/bin/env python3
"""Build the Project 8 documentation HTML from the PM sheet and template.

Requires: pip install openpyxl
Usage: python3 build_docs.py
"""
from datetime import datetime
from html import escape
from pathlib import Path

from openpyxl import load_workbook

BASE = Path(__file__).parent
XLSX = BASE / "assets" / "pm-sheet.xlsx"
TEMPLATE = BASE / "documentation_template.html"
OUTPUT = BASE / "documentation.html"

AUTOMATED_COVERAGE = {
    1: "AuthRateLimitTest, EmailVerificationTest, ProfileTest",
    2: "AuthRateLimitTest, HeaderTest, Feature/Api/ProfileTest",
    3: "ProfileTest, AcademicProfileTest, HeaderTest",
    4: "ResumeSectionsTest, ResumeFileUploadTest, AcademicProfileTest",
    5: "Feature/Api/CompanyTest, ProfileTest",
    6: "EmployerVacancyManagementTest, OpportunityCatalogTest",
    7: "EmployerVacancyManagementTest, ReleaseReadinessTest",
    8: "VacancySearchTest, OpportunityCatalogTest",
    9: "VacancySearchTest, ReleaseReadinessTest",
    10: "Feature/Api/ApplicationTest, ChatTest",
    11: "Feature/Api/ApplicationTest, NotificationsTest",
    12: "NotificationsTest, ChatTest",
    13: "FavoritesTest, NotificationsTest, HeaderTest",
    14: "RecommendationsTest, AssistantTest",
}


def cell(value):
    if value is None:
        return ""
    if isinstance(value, datetime):
        return value.strftime("%d.%m.%Y")
    if isinstance(value, float) and value.is_integer():
        return str(int(value))
    return str(value).strip()


def table(headers, rows, cls=""):
    out = [f'<table class="{cls}">', "<thead><tr>"]
    out += [f"<th>{escape(h)}</th>" for h in headers]
    out += ["</tr></thead><tbody>"]
    for row in rows:
        out.append("<tr>" + "".join(f"<td>{escape(str(c))}</td>" for c in row) + "</tr>")
    out += ["</tbody></table>"]
    return "\n".join(out)


def read_main(wb):
    ws = wb["main"]
    headers = [cell(c.value) for c in ws[1]]
    stories = []
    for row in ws.iter_rows(min_row=2, values_only=True):
        if not row or row[0] is None:
            continue
        number = cell(row[0])
        if not number.replace(".0", "").isdigit():
            continue
        stories.append({headers[i]: cell(v) for i, v in enumerate(row[:len(headers)])})
    return stories


def user_stories(stories):
    rows = []
    for s in stories:
        rows.append([
            s.get("#story", ""),
            s.get("story_title", ""),
            s.get("story description", "") or s.get("story_description", ""),
            s.get("User_role", ""),
            s.get("story_estimation/ range out of 10", ""),
            s.get("Iteration/Sprint", ""),
            s.get("Deadline", ""),
            "Completed" if s.get("Status") == "Готово" else s.get("Status", ""),
            s.get("Responsible person in a team", ""),
        ])
    return table(
        ["#", "Story", "User story", "Role", "Est.", "Sprint", "Deadline", "Status", "Owners"],
        rows,
        "compact",
    )


def sprint_table(stories):
    sprints = {}
    for s in stories:
        key = s.get("Iteration/Sprint", "")
        if not key:
            continue
        sprints.setdefault(key, []).append(s)
    rows = []
    for key in sorted(sprints, key=lambda v: float(v) if v.replace('.0', '').isdigit() else 0):
        entries = sprints[key]
        deadlines = {e.get("Deadline", "") for e in entries if e.get("Deadline")}
        rows.append([
            key,
            ", ".join(f"US{e.get('#story', '').replace('.0', '')}" for e in entries),
            ", ".join(sorted(deadlines)),
            "Completed" if all(e.get("Status") == "Готово" for e in entries) else "In progress",
        ])
    return table(["Sprint", "Stories", "Deadline", "Status"], rows, "compact")


def qa_appendix(wb):
    parts = []
    for ws in wb.worksheets:
        if not ws.title.startswith("US") or not ws.title.endswith("QATest"):
            continue
        rows = []
        for row in ws.iter_rows(values_only=True):
            values = [cell(v) for v in row if cell(v)]
            if values:
                rows.append(values)
        us_number = ws.title[2:-6]
        title = f"US{us_number} — Acceptance criteria"
        parts.append(f'<h3>{escape(title)}</h3>')
        parts.append('<table class="compact qa"><thead><tr><th>Item</th><th>Specification</th></tr></thead><tbody>')
        for values in rows:
            if len(values) == 1:
                parts.append(f'<tr><td colspan="2"><strong>{escape(values[0])}</strong></td></tr>')
            else:
                parts.append("<tr>" + "".join(f"<td>{escape(str(c))}</td>" for c in values[:2]) + "</tr>")
        parts.append("</tbody></table>")
    return "\n".join(parts)


def traceability(stories):
    rows = []
    for s in stories:
        number = s.get("#story", "").replace(".0", "")
        rows.append([
            f"US{number}",
            s.get("story_title", ""),
            f"US{number}QATest",
            AUTOMATED_COVERAGE.get(int(number), "Feature tests / manual QA"),
            "Completed" if s.get("Status") == "Готово" else s.get("Status", ""),
        ])
    return table(["User story", "Title", "QA sheet", "Automated coverage", "Status"], rows, "compact")


def main():
    wb = load_workbook(XLSX, data_only=True)
    stories = read_main(wb)
    html = TEMPLATE.read_text()
    html = html.replace("{{USER_STORIES_TABLE}}", user_stories(stories))
    html = html.replace("{{SPRINT_TABLE}}", sprint_table(stories))
    html = html.replace("{{QA_APPENDIX}}", qa_appendix(wb))
    html = html.replace("{{TRACEABILITY_TABLE}}", traceability(stories))
    OUTPUT.write_text(html)
    print(f"Wrote {OUTPUT} ({len(html)} bytes, {len(stories)} user stories)")


if __name__ == "__main__":
    main()
