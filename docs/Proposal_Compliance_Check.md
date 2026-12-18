# ProMart.lk — Proposal Compliance Check

**Checked against:** `Assessment_1034307 (1).pdf` — *Project Proposal: ProMart.lk: A Web-Based Construction and Engineering Service Marketplace Platform* (Vimalananthan Youkapiriyan, E295031; dated 07-06-2026)
**Check date:** 17 December 2026
**Method:** Extracted the full text of the proposal PDF and compared each requirement, deliverable and technology choice with the submitted codebase (`ProMart_Project`), its routes/migrations/tests, the seeded MySQL database and the documents under `docs/`.
**Last updated:** 17 December 2026 (after implementing in-app notification services and the privacy notice/registration consent)
**Overall:** **All nine core functional modules requested by the proposal are now implemented and tested (9 of 9), including notification services and registration consent.** Remaining gaps are: (1) version control / GitHub history and (2) academic deliverables that are manual writing tasks (final report, UAT execution, viva, annotated-screenshot manual, formal test-case/UAT documents).

---

## 1. Summary Scorecard

| Area | Status |
|---|---|
| Platform functional modules (Objective 3 + Proposed Solution) | **9 of 9 complete** (notification services and privacy consent implemented 17 Dec 2026) |
| Role-based access (Customer, Company, Administrator) | Complete |
| Technology stack | Complete with documented deviations (Laravel 13 instead of 11; no Git/GitHub; no VS Code/Figma artefacts) |
| Database / XAMPP stack | Complete (verified live on XAMPP MySQL 8) |
| Automated evaluation (unit, integration/system-level) | Complete — 152 tests / 864 assertions passing |
| UAT with ≥ 5 participants + SUS | **Not executed** — plan and questionnaire only |
| System design & UML diagrams | Complete |
| Documentation deliverables | **Partial** — interim-level docs and manuals exist; final report, viva, annotated screenshots and UAT report not yet produced |

**Legend:** ✔ Met · ◐ Partial / met with deviation · ✘ Not met / not found

---

## 2. Functional Requirements (Proposal Objective 3 & Proposed Solution)

| # | Proposal requirement | Status | Implementation evidence |
|---|---|:-:|---|
| F1 | Secure authentication and authorisation | ✔ | Registration/login/logout (`AuthController`), bcrypt hashing, session regeneration, CSRF, login throttling (5/min) and registration throttling (10/min), `role` middleware; 25 auth/access tests (15 `AuthTest`, 10 `RoleAccessControlTest`) |
| F2 | Company registration and profile management | ✔ | Company onboarding (`CompanyProfileController`), profile edit, logo upload, slug, category, city/address; `CompanyWorkspaceTest` |
| F3 | Administrator approval and verification mechanisms | ✔ | Admin verify/unverify (`verified_at`), activate/deactivate and delete companies; approve/unapprove and delete listings; companies start unverified, listings start unapproved; self-approval injection blocked and tested |
| F4 | Company service listings | ✔ | Full CRUD, active/inactive toggle, price/price type, approval lifecycle; public listing pages `/listings/{slug}` |
| F5 | Project portfolio management | ✔ | Projects CRUD with location, completion date, description and multiple photos (`project_photos` migration, `storage/app/public/project-photos`); photo files deleted from disk on project deletion (tested) |
| F6 | Marketplace search and filtering | ✔ | Keyword search over company name/description/city/listing titles, category filter, city filter, sort, pagination (9 per page) with query-string retention; unverified/inactive companies excluded; `HomeAndMarketplaceTest` (21 tests) |
| F7 | Inquiry and lead management | ✔ | Logged-in customers submit inquiries (optionally tied to a listing); companies view/reply; server-enforced state machine `new → contacted → replied → solved → closed` with terminal `closed`; customer dashboard tracking; admin view of all inquiries; `InquiryWorkflowTest` (29) + `InquiryJourneyTest` (18) |
| F8 | **Notification services** | ✔ | **Implemented (17 Dec 2026).** Laravel database notifications (`notifications` table, migration `2026_01_01_000008`) with five notification classes in `app/Notifications/`: `NewInquiryNotification` (customer submits inquiry → company owner), `InquiryRepliedNotification` (company reply → customer, with reply preview), `InquiryStatusChangedNotification` (status change/close, by company or admin → linked customer), `CompanyVerificationNotification` (admin verify/revoke → company owner), `ListingApprovalNotification` (admin approve/unapprove → company owner). UI: top-bar bell with unread badge and unread dropdown, paginated `/notifications` page, open/mark-one-as-read (redirects to the target page), mark-all-as-read; users can only read their own notifications (others return 404). In-app only (no email/SMS). Covered by `tests/Feature/NotificationsTest.php` (16 tests, 141 assertions) |
| F9 | Administrative dashboard for platform management | ✔ | Admin dashboard counters and latest registrations/inquiries; Companies, Listings, Users and Inquiries admin pages; self-deletion guard (tested) |

### Comparison wording ("search, browse, and compare")
The proposal says customers can "search, browse, and compare service providers". There is **no dedicated side-by-side comparison page**, but comparison is supported through marketplace filters/sorting, Trust Score bars, the **Top Companies** leaderboard, **Success Rates** overview and per-company **Success Analysis** (factors, growth momentum, future score, market rank). ◐ **Partial / implicit** — acceptable as comparison support, but a side-by-side compare table could be added if the examiner reads the wording strictly.

### Additional elements mentioned in the proposal
| Requirement | Status | Evidence |
|---|:-:|---|
| Three user groups: Customers, Registered Companies, Administrators | ✔ | `role:admin` / `role:company` middleware groups + customer role; unified login routes each role to its dashboard |
| Covers contractors, engineers, suppliers | ✔ | Categories include General Contracting, Architecture & Design, Civil Engineering, Electrical Services, Plumbing & Sanitation, Interior & Finishing, Building Materials & Suppliers, Landscaping & Excavation |
| Inquiry "lead" tracking | ✔ | Inquiry records hold sender, company, optional listing, subject, phone, message, reply, status; handled-inquiry responsiveness feeds Trust Score |
| Registration informs users how data is collected/used (Ethics: User Consent) | ✔ | **Implemented (17 Dec 2026).** Public **Privacy Notice** page at `/privacy` (linked from the registration form and every page footer) explaining data collected, use, public visibility, storage/security, cookies and rights. Registration requires a consent checkbox (`consent` validated as `accepted`; stored as `users.consented_at`). Tested in `AuthTest::test_registration_requires_privacy_consent`, `AuthTest::test_privacy_notice_is_public_and_linked_from_registration` and the registration tests |

---

## 3. Deliverables in the Proposal

| # | Proposal deliverable | Status | What exists / what is missing |
|---|---|:-:|---|
| D1 | Fully functional, responsive web-based marketplace with role-based access for Administrators and Registered Companies | ✔ | Complete Laravel application; Bootstrap 5.3.3 CDN with `viewport` meta and responsive grid; role-based access verified by tests. (Visual responsiveness should still be spot-checked in a browser at mobile widths.) |
| D2 | Complete source code **with version control history hosted on GitHub** | ✘ | The project folder is **not a Git repository** (`git rev-parse` fails; `.git` absent) and Git is not installed on the machine. No GitHub repository or commit history exists. |
| D3 | System Design Document: architecture diagrams, UML (Use Case, Class, Sequence, Activity, ERD) and **UI wireframes** | ◐ | All diagrams exist in `Figures/` and are copied into `docs/images/`: architecture, use case, class, activity, sequence (inquiry), state (inquiry, listing), ERD, component, deployment, DFD levels 0–2, system context, work-process, flowchart, sitemap, RBAC. No design-document narrative or **wireframes/Figma artefacts** were found in the submission. |
| D4 | Database design and implementation document | ◐ | ERD exists; implementation exists as 10 migrations with foreign keys, cascades and unique slugs. No standalone data-dictionary / database-design document was found (the interim report covers part of this). |
| D5 | Testing documentation: test plans, test cases, test results, UAT reports | ◐ | `docs/Test_Coverage_Report.md` contains the test strategy, 152-test breakdown, traceability and known gaps; `docs/UAT_Plan_SUS.md` contains the UAT plan, task scenarios, SUS instrument and blank result templates. **Missing:** formal test-case table (ID/steps/expected/actual), executed UAT results with ≥ 5 participants and SUS scores, UAT sign-off report. |
| D6 | Comprehensive final project report (~15,000–20,000 words) with Harvard referencing | ✘ | No final report found. Only `docs/Interim_Report.md`, `docs/ProMart_report_balance.md` and the exported interim report document exist. |
| D7 | User manual with annotated screenshots | ◐ | `docs/User_Manual.md` exists (role-by-role guide with tables, workflow diagrams and FAQ) but contains diagrams, **not annotated screenshots** of the running application. |
| D8 | Viva presentation with live demonstration | ✘ | No presentation/slide file found in the submission folder or Downloads. Live demonstration itself is possible (app runs on `http://127.0.0.1:8000`). |

---

## 4. Technology Stack Comparison (Proposal Table 1 vs Actual)

| Component | Proposal | Actual project | Status / note |
|---|---|---|:-:|
| Frontend | HTML5, CSS3, Bootstrap, JavaScript | Blade templates, HTML5, CSS, Bootstrap 5.3.3, Bootstrap Icons, inline JS (carousel/lightbox via Bootstrap) | ✔ |
| Backend | Laravel 11 (PHP) | **Laravel 13.23.0** on PHP 8.5.9 (`composer.json`: `laravel/framework ^13.8`, `php ^8.3`) | ◐ Newer major version than proposed — functionally superset; explain the upgrade in the final report |
| Database | MySQL | MySQL 8 (XAMPP) for the application; SQLite `:memory:` for the automated tests | ✔ |
| Authentication | Laravel Authentication | Laravel session authentication with custom role middleware, bcrypt, CSRF, throttling | ✔ |
| Server | XAMPP / Apache | XAMPP MySQL used; application served locally with `php artisan serve` (deployment guide covers Apache/Nginx) | ✔ |
| Development tools | Visual Studio Code, GitHub | Visual Studio Community 2026 is installed (VS Code not installed); **no Git/GitHub** | ◐ / ✘ for version control |
| Design tool | Figma (free tier) for wireframes | No Figma/wireframe files found | ✘ |
| Bootstrap 5 | Yes | 5.3.3 | ✔ |
| PHP 8.x | Yes | 8.5.9 | ✔ |

**Live environment verification (17 Dec 2026):** `php artisan migrate:fresh --seed` ran cleanly against XAMPP MySQL database `promart` (15 users, 13 companies, 39 listings, 14 projects, 28 project photos, 37 inquiries); the app served on `http://127.0.0.1:8000` with HTTP 200 on `/`, `/marketplace`, `/companies/ranking`, `/companies/success`, `/login`, `/register`; admin login and `/admin/companies` verified. This required changing the `mysql` collation default in `config/database.php` to `utf8mb4_unicode_ci` (MariaDB/MySQL 8 compatible) and is part of the fix already applied.

---

## 5. Evaluation Requirements (Proposal Objective 5)

| Requirement | Status | Evidence |
|---|:-:|---|
| Unit testing | ✔ | 55 unit tests (scoring formulas, transition matrix) — 127 assertions |
| Integration testing | ✔ | 97 feature tests hitting real routes through middleware with in-memory SQLite; 737 assertions |
| System testing | ◐ | End-to-end HTTP flows cover guest/customer/company/admin journeys (auth, marketplace, inquiry, workspace, notifications, role matrix). True browser/JS system testing was not automated; a manual smoke test was done against MySQL (including a live inquiry creating a company notification). |
| User acceptance testing with **at least 5 participants** | ✘ | Not conducted. `docs/UAT_Plan_SUS.md` defines six participants (2 per role), task scenarios and the SUS instrument, but no session was run and no results/scores exist. |
| System Usability Scale (SUS) assessment | ✘ | Questionnaire, scoring rules and Bangor et al. interpretation bands are documented; no participant scores collected. |
| Overall automated result | ✔ | **152 tests passed, 864 assertions, 0 failures** (`php artisan test`) |

---

## 6. Academic, Ethical and Process Requirements in the Proposal

| Requirement | Status | Notes |
|---|:-:|---|
| Objective 1: review **at least 15 peer-reviewed sources** | ✘ (pending final report) | The proposal's own reference list contains 12 entries (several are textbooks/reports rather than peer-reviewed articles). The final report's literature review should cite ≥ 15 peer-reviewed sources with Harvard formatting. |
| Objective 2: critical study/justification of technology stack | ✘ (pending final report) | Not present in the project docs; must be written into the final report (and should justify Laravel 13 over the proposed Laravel 11). |
| Objective 6: full documentation following university guidelines & Harvard referencing | ◐ | README, deployment guide, user manual, test report, OWASP checklist, UAT plan, interim report and diagrams exist. Final report, viva presentation and academic formatting/reference checks remain. |
| Ethical: passwords protected ("encrypted") | ✔ | Hashed with bcrypt; hidden from serialization. (Technically hashed, not reversible encryption — describe as hashed in the report.) |
| Ethical: user consent for data collection shown at registration | ✔ | Privacy Notice at `/privacy`, required consent checkbox on registration, and consent timestamp stored in `users.consented_at` (implemented 17 Dec 2026). |
| Ethical: UAT participation voluntary / right to withdraw | ✔ (plan) | Consent statement and pseudonymous participant IDs specified in `docs/UAT_Plan_SUS.md`; to be administered when UAT is run. |
| Risk mitigation: Git/GitHub + local backups | ✘ | No Git repository or GitHub backup exists; only local/OneDrive copies. |
| Risk mitigation: security controls | ✔ | OWASP Top 10 review in `docs/Security_Checklist_OWASP.md`; RBAC, validation, XSS escaping, CSRF, SQL-injection-safe queries, throttling, ownership checks all implemented/tested. Production checklist items (HTTPS, headers, etc.) remain deployment tasks. |

---

## 7. Gaps to Close (Priority Order)

**Completed since the first check (17 Dec 2026):** Notification services (F8) — implemented with database notifications, bell/unread UI, `/notifications` page and 16 new feature tests; Privacy/consent notice at registration — implemented with `/privacy`, required consent checkbox and `users.consented_at`. The rows below are retained with their new status.

| Priority | Gap | Status / action | Effort |
|---|---|---|---|
| ~~High~~ | Notification services (F8) | **✔ Done (17 Dec 2026)** — database notifications for inquiries, replies, status changes, verification and listing approval; bell + `/notifications`; migration + tests. | Completed |
| **High** | Git / GitHub history (D2) | Install Git, `git init`, commit in logical stages, publish to a GitHub repository, and record the URL in the README/final report. | Under 1 hour |
| **High** | UAT execution with ≥ 5 participants and SUS (Objective 5) | Run the scenarios in `docs/UAT_Plan_SUS.md` with 2 customers, 2 companies and 2 admins, calculate SUS, complete the result templates and add a UAT report section to the final report. | Half-day session + analysis |
| **High** | Final report (D6, Objectives 1, 2, 6) | Write the 15,000–20,000 word report covering ≥ 15 peer-reviewed sources, technology justification (including Laravel 13), architecture/UML/database design, implementation, testing (cite the 152 tests), UAT/SUS results, evaluation and Harvard references. | Major writing task |
| **Medium** | Final report must mention stack deviations | Explain Laravel 13 vs proposed Laravel 11, VS Code → Visual Studio, no Figma artefacts. | Within report |
| **Medium** | User manual annotated screenshots (D7) | Capture screenshots of each key screen (home, marketplace, profile, listing, dashboards, inquiry workflow, notifications, admin pages) and annotate/embed them in `docs/User_Manual.md` or its Word/PDF export. | 1–2 hours |
| **Medium** | Formal test plan/test cases + UAT report (D5) | Add a test-case table (ID, preconditions, steps, expected, actual, pass/fail) and the executed UAT results to `docs/Test_Coverage_Report.md` / a new `UAT_Report.md`. | 1–2 hours |
| ~~Medium~~ | Privacy/consent notice at registration (Ethics) | **✔ Done (17 Dec 2026)** — `/privacy` page, consent checkbox, `users.consented_at`; tested in `AuthTest`. | Completed |
| **Low** | Wireframes (D3) | Produce simple wireframe images (Figma or exported sketches) for the main screens and add them to the design documentation. | 1–2 hours |
| **Low** | Standalone database design document (D4) | Add a data dictionary (tables, columns, types, keys, relationships) beside `er_diagram.png`; the migrations are the implementation. | 1 hour |
| **Low** | Side-by-side compare (optional) | Only if strict reading of "compare": add a compare-selected-companies view; current leaderboard/Success Analysis already supports comparison. | Optional |
| **Low** | Viva presentation (D8) | Create slides (problem, objectives, architecture, demo script, testing results, UAT/SUS, limitations, conclusion). | 1–2 hours |

---

## 8. Conclusion

The delivered application covers **every functional module in the proposal (9 of 9)** — including notification services and registration privacy consent added on 17 December 2026. All **152 automated tests (864 assertions)** pass and the system runs on the proposed MySQL/XAMPP stack. The remaining non-code items are the standard end-of-project academic deliverables: Git history, UAT/SUS execution, the final report, annotated-screenshot manual, formal test/UAT reports, wireframes and viva slides.
