# Video presentation plan — Project 8, practice group 13-P

**Recorded:** presentation video — <https://youtu.be/hTuCEQwYrtw>.
**User story explanations:** <https://drive.google.com/drive/folders/1WZD82HwLDbAnqd8ueTDxGgTedo95bEZC>.

The video is worth 30% of the grade. Target length **7–8 minutes**, English narration, 1080p,
screen recording with webcam overlay optional. The plan below is a shot-by-shot storyboard that can
be read almost verbatim; it is the storyboard used for the recording above.

## Roles and running order

| # | Time | Speaker | Part |
| --- | --- | --- | --- |
| 1 | 0:00–0:45 | Daniyal | Introduction: problem, users, goal, team |
| 2 | 0:45–2:00 | Daniyal | Architecture and technology |
| 3 | 2:00–4:00 | Bexultan | Student journey: resume → search → apply → chat |
| 4 | 4:00–5:45 | Rakhat | Employer journey: internship → applications → invitations |
| 5 | 5:45–6:45 | Kadyr + Nurasyl | Process, QA and usability testing |
| 6 | 6:45–7:30 | Daniyal | Results, limitations, roadmap, closing |

## Before recording — checklist

- Open <https://sduapp.pp.ua> in Chrome at 1920×1080, zoom 100%, **English** locale (EN in the header).
- Light theme; close unrelated tabs, notifications and the browser bookmarks bar.
- Sign in ahead of time or keep the credentials ready:
  - student — `user@hh.kz` / `password`
  - employer — `admin@hh.kz` / `password`
- Have the PM sheet (<https://pm.sduapp.pp.ua>) open in a second tab for part 5.
- Have `docs/project-8-documentation/assets/architecture.svg` and `er.svg` open as full-screen
  images for part 2.
- Check that the demo data is present: an internship with an existing application, one conversation
  with messages, and at least one application in the employer list.
- Record in one take per part, then join the clips; keep the total under 8 minutes.

## Part 1 — Introduction (Daniyal, 0:00–0:45)

**On screen:** home page, hero section.

**Narration:**

> Hello, we are team 13-P. Our project is JobFinder — a platform that connects university students
> with internships and first jobs, and gives employers a structured way to find young candidates.
> The problem is simple: students search for internships across chat groups and spreadsheets, while
> companies receive unstructured CVs. JobFinder brings both sides into one system: a public
> catalogue, resumes with academic profiles, applications, explainable recommendations and a chat
> that opens after an application. The team is Kadyr — product manager, Nurasyl — business analyst,
> Bexultan — data analyst, Rakhat — frontend developer, and I am Daniyal, full-stack developer.

## Part 2 — Architecture (Daniyal, 0:45–2:00)

**On screen:** `architecture.svg`, then `er.svg`; optionally the repository tree.

**Narration:**

> The system is a layered Laravel 12 monolith with two delivery layers — Blade web pages and a JSON
> API — over shared domain services. Controllers handle HTTP, validation, policies and views;
> services implement use cases such as submitting an application, sending a chat message or
> importing vacancies; repositories own all Eloquent queries. This keeps business rules in one place
> and prevents the web and API from diverging.
>
> Around the application: MySQL 8 stores the data, a queue worker sends notifications and email, and
> a scheduler imports public hh.kz vacancies through RSS every hour. External vacancies are
> read-only — they keep their source link, have no local company, and cannot receive local
> applications.
>
> The data model follows the workflow: users own a company or a resume; companies publish vacancies;
> an application links a vacancy, an applicant and the submitted resume, and owns exactly one
> conversation. Unique constraints prevent duplicate applications, invitations, favourites and
> conversations — that is why concurrent double-clicks cannot create two applications.

## Part 3 — Student journey (Bexultan, 2:00–4:00)

**On screen:** register/login → dashboard → resume → recommendations → vacancy → apply → chat.

**Steps and narration:**

1. **Register / sign in.** “A student registers with a role. Authentication uses JWT; in the browser
   the token is stored in an HttpOnly cookie, so JavaScript cannot read it.”
2. **Dashboard.** “The dashboard summarises applications, recommendations and the resume status.”
3. **Resume and academic profile.** Open the resume editor and scroll to the academic block.
   “Besides experience, education and skills, the resume has an academic profile: university,
   programme, study year, GPA, interests, languages and availability. The student explicitly opts in
   to be visible to head hunters.”
4. **Search.** Open **Vacancies** and apply filters: search text, city, employment type, opportunity
   type and source. “Filters are reflected in the URL and shown as removable chips.”
5. **Recommendations.** Open **Recommendations**. “Each card explains the score: matched skills,
   academic interests, study programme, city or remote, and language. Explainability was a design
   goal — a score without reasons is not actionable.”
6. **Apply.** Open an internship, press **Apply**, keep the cover letter short, submit.
   “One application per vacancy is enforced in the service and by a database unique index.”
7. **Chat.** Open the conversation from the application. “Chat becomes available only after an
   application, so contact details are not exposed to everyone. Messages poll over an authenticated
   JSON endpoint and unread counters update in the header.”
8. **Notifications.** Open the bell. “Status changes, new messages and invitations create in-app
   notifications, and email is optional per user.”

## Part 4 — Employer journey (Rakhat, 4:00–5:45)

**On screen:** employer dashboard → create internship → applications → status → student directory →
invitation.

**Steps and narration:**

1. **Dashboard.** “The employer sees active opportunities, applications and recent activity for
   their own company only.”
2. **Create an internship.** Open **Create vacancy**, switch the opportunity type to internship and
   show duration, stipend, deadline, study year, programme and seats. “Internships carry academic
   criteria, which the recommender uses later.”
3. **Applications.** Open **Applications**. “The list is scoped to the employer's company at the
   query level, not filtered in the view. Each row shows the candidate, match score and resume.”
4. **Status update.** Change a status from pending to reviewed. “The applicant is notified through
   the queue; the pipeline is visible to both sides.”
5. **Student directory.** Open **Students** and filter by programme and year. “Only students who
   opted in appear here. The match score compares the student profile to a selected vacancy.”
6. **Invitation.** Press **Invite**, add a short message, send. “Invitations are unique per vacancy
   and student, and the student receives a notification. Chat still requires an application, which
   keeps the workflow honest.”

## Part 5 — Process, QA and usability (Kadyr + Nurasyl, 5:45–6:45)

**On screen:** PM sheet tabs — `main`, a `User Story` tab, a `US…QATest` tab.

**Narration (Kadyr):**

> We planned the work as seven one-week sprints from 27 September to 8 November. The public sheet
> holds fourteen user stories with roles, estimates, owners, deadlines and status; every story is
> marked done. Each story has its own QA sheet with Given/When/Then criteria, which we used as the
> acceptance basis before closing it.

**Narration (Nurasyl):**

> Testing has three layers. Automated: 222 PHPUnit tests with 1042 assertions cover authentication,
> role access, resumes, vacancy management, applications, chat, recommendations, invitations and the
> RSS importer; Pint, PHPStan and Composer audit run in CI. Acceptance: the traceability matrix maps
> every user story to its QA sheet and to the automated tests. Usability: we ran sessions with five
> students acting as job seekers and as employers. They completed registration, filtered search,
> vacancy details, applying and employer review. The main problems were hidden filters, an unclear
> application flow and unclear labels. We improved labels, navigation and application guidance, and
> the average rating was 4 out of 5.

## Part 6 — Results and roadmap (Daniyal, 6:45–7:30)

**On screen:** home page or dashboard; end card with links.

**Narration:**

> To summarise: JobFinder delivers the full journey — discovery, resume and academic profile,
> applications, statuses, notifications, explainable recommendations, post-application chat,
> consented invitations and a live external feed. The system is deployed on sduapp.pp.ua with
> HTTPS, a queue worker and an hourly scheduler; the code, documentation and screenshots are in the
> public repository.
>
> Limitations are honest: the RSS import gives short descriptions and no token-based search, there
> is no admin moderation yet, and we have no load or accessibility audit. The next releases add the
> invitation lifecycle and shortlists, semantic skill matching, research opportunities, and
> operational features such as moderation and browser end-to-end tests. Thank you for watching.

## End card

Show for 5 seconds:

```
JobFinder — Smart Internship and Career Matching Platform
Project 8 · practice group 13-P · SDU University
https://sduapp.pp.ua
https://github.com/daniyalbazarbek/JobFinder
```

## Editing notes

- Keep cuts on sentence boundaries; no transitions longer than 0.3 s.
- Add lower-third captions with the speaker name and role at the start of each part.
- Zoom to 125–150% when showing forms or the PM sheet so text stays readable on video.
- Blur or avoid showing real email inboxes, tokens or server credentials.
- Export 1080p H.264 MP4, then verify duration, audio level and that no notification popups appear.
