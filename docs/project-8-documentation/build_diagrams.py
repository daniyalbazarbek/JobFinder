#!/usr/bin/env python3
"""Generate SVG diagrams for the Project 8 documentation."""
from pathlib import Path
from xml.sax.saxutils import escape

OUT = Path(__file__).parent / "assets"


def header(w, h, title):
    return f'''<svg xmlns="http://www.w3.org/2000/svg" width="{w}" height="{h}" viewBox="0 0 {w} {h}">
<defs>
  <marker id="arrow" markerWidth="9" markerHeight="9" refX="8" refY="3" orient="auto" markerUnits="strokeWidth">
    <path d="M0,0 L0,6 L8,3 z" fill="#334155"/>
  </marker>
  <style>
    .title {{ font-family: Arial, Helvetica, sans-serif; font-size: 21px; font-weight: 700; fill: #0f172a; }}
    .box-title {{ font-family: Arial, Helvetica, sans-serif; font-size: 14px; font-weight: 700; fill: #0f172a; }}
    .box-text {{ font-family: Arial, Helvetica, sans-serif; font-size: 12px; fill: #334155; }}
    .small {{ font-family: Arial, Helvetica, sans-serif; font-size: 11px; fill: #475569; }}
    .label {{ font-family: Arial, Helvetica, sans-serif; font-size: 10.5px; fill: #1d4ed8; }}
    .arrow {{ stroke: #334155; stroke-width: 1.6; fill: none; marker-end: url(#arrow); }}
    .line {{ stroke: #64748b; stroke-width: 1.3; fill: none; }}
  </style>
</defs>
<rect width="100%" height="100%" fill="#ffffff"/>
<text x="20" y="34" class="title">{escape(title)}</text>
'''


def box(x, y, w, h, title, lines=(), fill="#eef4ff", stroke="#2563eb"):
    out = [f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="8" fill="{fill}" stroke="{stroke}" stroke-width="1.6"/>']
    out.append(f'<text x="{x + 12}" y="{y + 22}" class="box-title">{escape(title)}</text>')
    yy = y + 42
    for line in lines:
        out.append(f'<text x="{x + 12}" y="{yy}" class="box-text">{escape(line)}</text>')
        yy += 18
    return "\n".join(out)


def arrow(x1, y1, x2, y2):
    return f'<path d="M{x1},{y1} L{x2},{y2}" class="arrow"/>'


def path(points, label="", lx=0, ly=0, anchor="middle"):
    d = " ".join(("M" if i == 0 else "L") + f"{x},{y}" for i, (x, y) in enumerate(points))
    out = [f'<path d="{d}" class="line"/>']
    if label:
        out.append(f'<text x="{lx}" y="{ly}" class="label" text-anchor="{anchor}">{escape(label)}</text>')
    return "\n".join(out)


def architecture():
    p = [header(900, 640, "JobFinder — System Architecture")]
    p.append(box(20, 50, 175, 84, "Web clients", ["Students", "Head hunters", "Visitors"]))
    p.append(box(20, 170, 175, 76, "Nginx + TLS", ["HTTPS reverse proxy", "Static assets, PHP-FPM"]))

    p.append(box(240, 50, 400, 460, "Laravel 12 application", (), fill="#f8fbff"))
    inner = [
        (250, 82, 74, "Controllers", ["Web and API transports", "FormRequests, resources"]),
        (250, 168, 74, "Middleware + policies", ["JWT auth, role checks", "Ownership and participant rules"]),
        (250, 254, 86, "Domain services", ["Applications, vacancies, resumes", "Chat, invitations, matching, import"]),
        (250, 352, 74, "Repositories", ["Query construction, interfaces", "bound in AppServiceProvider"]),
        (250, 438, 66, "Models + enums", ["Eloquent relations and casts", "Roles, statuses, types, sources"]),
    ]
    for _, y, h, title, lines in inner:
        p.append(box(250, y, 380, h, title, lines, fill="#ffffff", stroke="#93c5fd"))

    p.append(box(695, 50, 185, 78, "MySQL 8", ["Primary data store", "Indexes, constraints"]))
    p.append(box(695, 148, 185, 70, "Queue worker", ["Database queue", "Mail and chat jobs"]))
    p.append(box(695, 238, 185, 70, "Scheduler", ["schedule:work", "Hourly HH RSS import"]))
    p.append(box(695, 328, 185, 70, "Mail", ["SMTP or log mailer", "Verification, alerts"]))
    p.append(box(695, 410, 185, 70, "Private storage", ["Resume PDF files", "local or S3 disk"]))

    p.append(box(335, 540, 190, 70, "hh.kz public RSS", ["No token required", "Read-only external feed"], fill="#f0fdf4", stroke="#16a34a"))

    p.append(arrow(107, 134, 107, 170))
    p.append(arrow(195, 207, 240, 207))
    p.append('<text x="199" y="199" class="label">HTTPS</text>')
    for y1, y2 in [(156, 168), (242, 254), (340, 352), (426, 438)]:
        p.append(arrow(440, y1, 440, y2))
    p.append(arrow(640, 110, 695, 88))
    p.append('<text x="646" y="96" class="label">SQL</text>')
    p.append(arrow(640, 260, 695, 185))
    p.append('<text x="650" y="222" class="label">jobs</text>')
    p.append(arrow(640, 276, 695, 276))
    p.append('<text x="652" y="268" class="label">cron</text>')
    p.append(arrow(410, 540, 410, 510))
    p.append('<text x="416" y="528" class="label">fetch</text>')
    p.append("</svg>")
    (OUT / "architecture.svg").write_text("\n".join(p))


def entity(x, y, w, title, fields):
    h = 40 + 22 * len(fields) + 6
    out = [f'<rect x="{x}" y="{y}" width="{w}" height="{h}" rx="7" fill="#ffffff" stroke="#475569" stroke-width="1.4"/>']
    out.append(f'<rect x="{x}" y="{y}" width="{w}" height="40" rx="7" fill="#e2e8f0" stroke="#475569" stroke-width="1.4"/>')
    out.append(f'<rect x="{x}" y="{y + 30}" width="{w}" height="10" fill="#e2e8f0"/>')
    out.append(f'<text x="{x + 10}" y="{y + 26}" class="box-title">{escape(title)}</text>')
    yy = y + 62
    for field in fields:
        out.append(f'<text x="{x + 10}" y="{yy}" class="box-text">{escape(field)}</text>')
        yy += 22
    out.append(f'<line x1="{x}" y1="{y + 40}" x2="{x + w}" y2="{y + 40}" stroke="#475569" stroke-width="1.4"/>')
    return "\n".join(out)


def er():
    p = [header(900, 1000, "JobFinder — Entity Relationship Model")]

    # column 1 — identity, employer, opportunity, workflow
    p.append(entity(30, 64, 250, "users", ["id PK", "email UK", "role", "email_verified_at"]))
    p.append(entity(30, 228, 250, "companies", ["id PK", "user_id FK, UK", "name, location"]))
    p.append(entity(30, 370, 250, "vacancies", ["id PK", "company_id FK, nullable", "opportunity_type", "source, external_id", "is_active, deleted_at"]))
    p.append(entity(30, 556, 250, "applications", ["id PK", "vacancy_id FK", "user_id FK", "resume_id FK", "status", "UK: vacancy + user"]))

    # column 2 — candidate document and conversation
    p.append(entity(320, 64, 250, "resumes", ["id PK", "user_id FK, UK", "study_program", "open_to_offers", "is_active"]))
    p.append(entity(320, 250, 250, "resume_experiences", ["id PK", "resume_id FK", "company, position", "start_date, end_date"]))
    p.append(entity(320, 414, 250, "resume_educations", ["id PK", "resume_id FK", "institution, degree", "field_of_study"]))
    p.append(entity(320, 578, 250, "conversations", ["id PK", "application_id FK, UK", "applicant_id FK", "employer_id FK", "last_message_at"]))
    p.append(entity(320, 764, 250, "messages", ["id PK", "conversation_id FK", "sender_id FK", "body, read_at"]))

    # column 3 — communication and discovery
    p.append(entity(610, 64, 250, "notifications", ["id PK, UUID", "notifiable_type, id", "type, data JSON", "read_at"]))
    p.append(entity(610, 228, 250, "invitations", ["id PK", "vacancy_id FK", "student_id FK", "head_hunter_id FK", "UK: vacancy + student"]))
    p.append(entity(610, 414, 250, "favorites", ["id PK", "user_id FK", "vacancy_id FK", "UK: user + vacancy"]))

    p.append(path([(155, 198), (155, 228)], "1 : 1 owns", 162, 218, "start"))
    p.append(path([(155, 340), (155, 370)], "1 : N publishes", 162, 360, "start"))
    p.append(path([(155, 526), (155, 556)], "1 : N receives", 162, 546, "start"))
    p.append(path([(280, 120), (320, 120)], "1 : 1", 300, 112))
    p.append(path([(445, 220), (445, 250)], "1 : N sections", 455, 240, "start"))
    p.append(path([(280, 645), (320, 645)], "1:1", 300, 637))
    p.append(path([(445, 734), (445, 764)], "1 : N messages", 455, 754, "start"))
    p.append(path([(570, 160), (592, 160), (592, 481), (570, 481)]))
    p.append('<text x="591" y="300" class="label" text-anchor="middle">1:N</text>')
    p.append(path([(155, 64), (155, 44), (735, 44), (735, 64)], "1 : N", 610, 38))

    p.append('<text x="30" y="946" class="small">Users own one company or one resume; companies publish vacancies; an application links a vacancy, an applicant and the submitted resume and owns one conversation.</text>')
    p.append('<text x="30" y="964" class="small">External hh.kz vacancies use a nullable company_id with source=hh and external_id; invitations and favourites enforce unique pairs; notifications are polymorphic.</text>')
    p.append("</svg>")
    (OUT / "er.svg").write_text("\n".join(p))


if __name__ == "__main__":
    OUT.mkdir(parents=True, exist_ok=True)
    architecture()
    er()
    print("Generated architecture.svg and er.svg")
