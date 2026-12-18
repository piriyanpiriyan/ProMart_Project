# ProMart.lk — User Acceptance Testing (UAT) & SUS Plan

**Status:** Plan ready for execution (no participant data has been collected or invented; result tables are blank templates)
**Related documents:** `README.md`, `docs/User_Manual.md`, `docs/Test_Coverage_Report.md`, `docs/Security_Checklist_OWASP.md`

---

## 1. Purpose and Objectives

The purpose of User Acceptance Testing (UAT) is to confirm that ProMart.lk meets the needs of its three user roles — Customer, Company and Administrator — and to measure perceived usability with the System Usability Scale (SUS; Brooke, 1996), interpreted using the adjective ratings of Bangor, Kortum and Miller (2008).

**Objectives**

1. Verify that representative users can complete the core end-to-end journeys without developer assistance.
2. Confirm the regression suite (152 passing tests) is reflected in real user experience.
3. Identify usability defects and prioritise them by severity.
4. Obtain quantitative task success, task time and SUS scores for the final report.
5. Confirm that the confidence layer (Trust Score / Success Analysis) is understandable and useful to customers and companies.

**Success criteria (exit criteria)**

| Criterion | Target |
|---|---|
| Critical-severity defects open | 0 |
| Mean task completion across all tasks | ≥ 80% without assistance |
| Overall SUS mean | ≥ 68 (above average usability); stretch target ≥ 80 (*Excellent*) |
| Each role represented by at least 2 participants | Met |
| All participants able to explain the purpose of the Trust Score in their own words | 100% |

---

## 2. Participants and Roles

Recruit at least **six participants** (two per role) so each role has a minimum of two data points; the proposal requires no fewer than five participants covering all three roles.

| Participant group | Suggested profile | Number | User account |
|---|---|---:|---|
| Customer | Homeowner or property developer planning construction/renovation work | 2 | `customer@promart.lk` (or a fresh registration per participant) |
| Company | Small contractor, engineer, supplier or office manager familiar with quotations | 2 | Seeded / newly registered company accounts |
| Administrator | Staff or student comfortable with web admin tasks | 2 | `admin@promart.lk` |
| Facilitator | Runs sessions, reads tasks, observes silently | 1 | — |
| Observer / note-taker | Records task times, errors and verbal comments | 1 | — |

Each session is individual (one participant with facilitator and note-taker). No developer helps the participant during the tasks.

**Ethics:** Participation is voluntary. Each participant receives a short information sheet and signs a consent statement before starting. Data is recorded under a pseudonymous ID (C1, C2, M1, M2, A1, A2 — C for Customer, M for company/Merchant, A for Admin). No real personal or business data is entered; participants use demonstration accounts and dummy text. Data is stored securely and reported only in aggregate, consistent with the Sri Lanka Personal Data Protection Act (2022) and the project's scope.

---

## 3. Test Environment and Materials

**Environment**

- Application deployed and reachable (local `php artisan serve`, LAN server or staging host)
- Fresh demonstration data: `php artisan migrate:fresh --seed` immediately before the UAT window (warning: this erases existing data)
- At least one verified company (`lankabuild-contractors@promart.lk`), pending companies (`elegant-interiors@promart.lk`, `northpoint-architecture@promart.lk`, `vanni-construction-co@promart.lk`), pending listings to approve, and sample inquiries
- All seeded passwords: `password`
- Browser: current Chrome or Microsoft Edge, desktop resolution, font size default; screen recording only with explicit consent
- Stopwatch / timer, printed task sheets, printed SUS questionnaire or an online form, issue log spreadsheets

**Facilitator briefing (2–3 minutes)**

- Explain that the application is being evaluated, not the participant.
- Ask the participant to think aloud while working.
- State that the facilitator cannot help with task completion unless the participant has been stuck for more than 2 minutes (record any assistance given).
- Mention that the session is not a test of the participant's ability and there are no wrong answers.

**Session structure (~45–55 minutes per participant)**

| Stage | Duration | Activity |
|---|---:|---|
| Welcome, consent, briefing | 5 min | Information sheet, consent form, think-aloud instruction |
| Warm-up | 2 min | Show the logged-in dashboard / home page |
| Task scenarios | 25–30 min | Participant completes role tasks (section 4) |
| SUS questionnaire | 5 min | 10 items using the paper/online form (section 5) |
| Optional open questions | 5 min | Comprehension of Trust Score, likes, dislikes, suggestions |
| Debrief and thanks | 2 min | Stop timer, answer questions, next steps |

---

## 4. Task Scenarios

Each task is given as a scenario card with a clear goal and success criteria. For each task the note-taker records: **completed without help (Yes/No)**, **time taken**, **number of errors/hesitations**, and **comments**. A task counts as "assisted" if the facilitator provides any informational hint about where to click or what to enter.

### 4.1 Customer tasks (participants C1, C2)

| ID | Scenario | Starting point | Success criteria |
|---|---|---|---|
| C1 | "You are building a house in Colombo. Find a verified construction company that offers house construction and compare at least two companies." | Public home page, logged out | Uses search and/or filters; opens at least two company profiles; identifies verified companies; can state which one has the higher Trust Score |
| C2 | "Explore one company's completed projects and services. Open one service detail page." | On a company profile | Views portfolio, opens a service listing page, and can describe the type of work shown |
| C3 | "You are logged in as a customer. Send an inquiry to a company about a house construction quote, including a phone number, subject and short message." | Logged in as customer (dashboard) | Navigates to a company profile/listing, submits the inquiry form, sees confirmation, and the inquiry is stored with status *new* |
| C4 | "As the same customer, send a second inquiry from a specific service listing page, then find both inquiries on your dashboard." | Logged in as customer | Uses **Request this Service** on a listing page, then confirms both inquiries appear in **My Recent Inquiries** and the counter equals 2 |
| C5 | "Look at Top Companies and Success Rates. Explain what the Trust Score and the Success Analysis are telling you about a chosen company, and open its detailed analysis." | Logged in as customer | Finds ranking and success overview; opens **Analyze**; can explain at least three contributing factors without prompting |
| C6 | "The company you contacted has replied. Find the notification, open it, and mark all your notifications as read." | Logged in as customer with an unread reply notification | Understands the bell/unread badge; opens the notification from the dropdown; lands on the dashboard with the inquiry visible; uses **View all notifications** and **Mark all as read** and sees the badge clear |

**Logged-out check (optional for C1):** Visit a service listing page and confirm the participant understands they must log in before sending an inquiry.

### 4.2 Company tasks (participants M1, M2)

Each company participant first registers a fresh company account in M1 and completes onboarding, then uses a seeded **verified** company account (`lankabuild-contractors@promart.lk` or `metro-engineering-solutions@promart.lk`) for M2–M5 so listing visibility and inquiry handling can be fully exercised. The newly created account remains available to test the Administrator's verification task (A1).

| ID | Scenario | Starting point | Success criteria |
|---|---|---|---|
| M1 | "Register a new company account and create your company profile for a fictional business, including a logo image provided by the facilitator." | Public site, logged out | Registration succeeds; lands on onboarding; completes all required fields with an uploaded logo; profile is saved as pending verification; dashboard shows the company workspace with pending status |
| M2 | "Publish a new service listing for site supervision at Rs. 3,000 per hour in Colombo, then edit its description." | Company account with profile | Listing is created as **Pending**; edits are saved; participant confirms it is not yet public |
| M3 | "Add a completed project to your portfolio with a title, location, completion date and two photos. Then delete a different old project." | Company account with profile | Project appears with two photos; deletion removes the selected project and its photos; participant sees confirmation |
| M4 | "A customer has sent inquiries. Open a new inquiry, reply to the customer, then mark it as solved and close it." | Verified company account with seeded inquiries | Reply is saved and status becomes *replied*; transitions to *solved* and then *closed* succeed; after closing, no further actions are offered |
| M5 | "Pause one of your active listings and confirm what customers would see." | Verified company account | Listing becomes inactive; participant finds the pause/toggle control and explains that it is hidden from customers (confirm via marketplace or listing URL) |
| M6 | "Check your notifications for a new customer inquiry and open it from the bell menu." | Verified company account with a new inquiry notification | Sees the unread badge on the bell; opens the notification and lands on the inquiry detail page; notification is marked read |

### 4.3 Administrator tasks (participants A1, A2)

| ID | Scenario | Starting point | Success criteria |
|---|---|---|---|
| A1 | "A new company is waiting for approval. Find it and verify it so it appears publicly on the marketplace." | Admin dashboard | Locates a pending company in **Companies**, verifies it, and confirms it is now listed in the marketplace / verified status |
| A2 | "Approve a pending service listing and confirm the listing is publicly visible." | Admin dashboard | Uses **Listings**, finds a pending listing, approves it, and confirms public visibility or approved status |
| A3 | "Deactivate an active company and confirm its public profile can no longer be found." | Admin dashboard | Toggles the company inactive; public profile returns "Not found" or participant explains it is hidden; reactivates if asked (optional) |
| A4 | "Find all inquiries that have the status 'new' and tell the facilitator how many there are." | Admin dashboard / **Inquiries** | Locates the **Inquiries** page, correctly identifies new-status inquiries |
| A5 | "Search for a user by name and explain whether you can delete your own admin account." | Admin → **Users** | Uses name search; demonstrates or explains the self-deletion protection message |
| A6 | "Verify the newly registered company (or approve a pending listing), then confirm the company owner would be notified." | Admin → **Companies** or **Listings** | Completes the verification/approval action; sees the success confirmation and can explain how the company owner is notified (bell on their account) |

**Timing guidance:** The facilitator should not guide task answers; if a participant is blocked for more than 2 minutes, end the task as "not completed (timeout)" or give a hint and record it as "completed with assistance". After all tasks, ask the comprehension question about the Trust Score and record the participant's own words.

---

## 5. System Usability Scale (SUS) Questionnaire

Administer immediately after the tasks, before any debrief discussion. Participants rate each statement on a **5-point scale**:

**1 = Strongly disagree · 2 = Disagree · 3 = Neutral · 4 = Agree · 5 = Strongly agree**

| # | Statement | 1 | 2 | 3 | 4 | 5 |
|---|---|:-:|:-:|:-:|:-:|:-:|
| 1 | I think that I would like to use this system frequently. | ○ | ○ | ○ | ○ | ○ |
| 2 | I found the system unnecessarily complex. | ○ | ○ | ○ | ○ | ○ |
| 3 | I thought the system was easy to use. | ○ | ○ | ○ | ○ | ○ |
| 4 | I think that I would need the support of a technical person to be able to use this system. | ○ | ○ | ○ | ○ | ○ |
| 5 | I found the various functions in this system were well integrated. | ○ | ○ | ○ | ○ | ○ |
| 6 | I thought there was too much inconsistency in this system. | ○ | ○ | ○ | ○ | ○ |
| 7 | I would imagine that most people would learn to use this system very quickly. | ○ | ○ | ○ | ○ | ○ |
| 8 | I found the system very cumbersome to use. | ○ | ○ | ○ | ○ | ○ |
| 9 | I felt very confident using the system. | ○ | ○ | ○ | ○ | ○ |
| 10 | I needed to learn a lot of things before I could get going with this system. | ○ | ○ | ○ | ○ | ○ |

### 5.1 SUS scoring rules

For each participant:

- Items **1, 3, 5, 7, 9** (positive): contribution = `rating − 1`
- Items **2, 4, 6, 8, 10** (negative): contribution = `5 − rating`
- **SUS score = (sum of the ten contributions) × 2.5**, giving a score from 0 to 100 (not a percentage).

Report the mean, median, minimum, maximum and standard deviation across participants, and separately for each role if the group size allows.

### 5.2 Interpretation (Bangor, Kortum & Miller, 2008)

| SUS score | Adjective rating | Grade (Bangor et al. / common convention) | Acceptability |
|---|---|---|---|
| 90–100 | Best imaginable | A+ / A | Acceptable |
| 80–89 | Excellent | A / A− | Acceptable |
| 70–79 | Good | B− / B | Acceptable |
| 60–69 | OK / Fair | C / C− | Marginal |
| 50–59 | Poor | D | Marginal |
| 0–49 | Awkward / Worst imaginable | F | Not acceptable |

The widely used industry benchmark is **68**. A mean below 68 would trigger a usability review before sign-off; a mean of 80 or above indicates *Excellent* usability.

---

## 6. Recording Templates

### 6.1 Task results sheet (per participant)

Participant ID: `____`   Role: Customer / Company / Admin   Date: `____`   Facilitator: `____`

| Task ID | Completed? (Yes / Assisted / No / Timeout) | Time (s) | Errors / hesitations | Notes / think-aloud quotes |
|---|:-:|---:|---:|---|
| C1 … A5 | | | | |

### 6.2 SUS score sheet (per participant)

| Participant | Item contributions (1–10) | Raw sum | SUS score | Notes |
|---|---|---:|---:|---|
| C1 | | | | |
| C2 | | | | |
| M1 | | | | |
| M2 | | | | |
| A1 | | | | |
| A2 | | | | |
| **Mean / SD** | | | | |

### 6.3 Issue log

| Issue ID | Found in task | Role | Description | Severity | Suggested fix | Status |
|---|---|---|---|---|---|---|
| ISS-01 | | | | Critical / Major / Minor / Cosmetic | | Open / Fixed / Retest |

**Severity rubric**

| Severity | Definition |
|---|---|
| Critical | Prevents completion of a core task or blocks a role; data loss or security exposure |
| Major | Task is completed only with assistance or significant workaround; major confusion |
| Minor | Task completed but with a noticeable inefficiency or unclear step |
| Cosmetic | Visual or wording issue that does not affect task completion |

### 6.4 Acceptance sign-off

| Item | Record |
|---|---|
| Number of participants / per role | |
| Overall task completion rate | |
| Overall mean SUS (SD) | |
| Critical defects open | |
| UAT outcome (Accepted / Accepted with minor fixes / Not accepted) | |
| Sign-off name and date | |

---

## 7. Analysis Plan

1. **Quantitative:** calculate per-task completion rate, mean/median time on task, and overall SUS (mean, median, SD, range). Compare roles informally given the small sample.
2. **Adjective rating:** convert the mean SUS to the Bangor et al. descriptor (section 5.2) for the final report.
3. **Qualitative:** transcribe think-aloud notes and open-question answers; group into themes (navigation, terminology, confidence scores, form clarity, feedback messages) and map each to issues or positive findings.
4. **Prioritisation:** rank issues by severity × frequency; critical issues must be fixed and retested by the affected participant or an equivalent user before sign-off.
5. **Reporting:** include the participant profile table, task completion table, SUS table, issue log and resulting changes in the final report. No results are presented here before data collection.

---

## 8. Appendix — Performance Evaluation Procedure

This is a companion evaluation to UAT; it should be run against a seeded deployment (MySQL recommended) and recorded in the final report.

**Targets**

| Page | Target |
|---|---|
| Home (`/`) | p95 server response < 500 ms; fully loaded in browser < 2 s on LAN |
| Marketplace search (`/marketplace`, `?q=...&category=...&city=...`) | p95 < 500 ms; 0% HTTP errors under 20 concurrent users |
| Company profile (`/companies/{slug}`) | p95 < 500 ms; no N+1-driven slowdown with 2 projects / 3 listings |
| Ranking and Success overview (`/companies/ranking`, `/companies/success`) | p95 < 700 ms with ≥ 50 companies (scoring is computed per request) |
| Listing page (`/listings/{slug}`) | p95 < 400 ms |

**Procedure**

1. Seed the database (`php artisan migrate:fresh --seed`) and warm the route/config/view caches (`php artisan optimize`).
2. From the server or a LAN machine run, for each representative URL:
   ```bash
   ab -n 200 -c 20 https://promart.example.lk/marketplace
   ```
   (ApacheBench) or a k6 script, recording Requests per second, Time per request (mean/p95), Failed requests and Non-2xx responses.
3. For browser-side loading, run Google Lighthouse (performance and accessibility categories) on the home, marketplace and company profile pages in incognito mode; record Performance, Accessibility, Best Practices and SEO scores.
4. Repeat the search/profile commands three times and report the median run.
5. If any target is missed, profile the page with Laravel Debugbar / Telescope on a local build or Xdebug profiler and check for N+1 queries (the scoring service already prefers `withCount` attributes and eager-loaded `approvedListings`).

**Results template**

| URL | Requests | Concurrency | Mean (ms) | p95 (ms) | Failures | RPS | Notes |
|---|---:|---:|---:|---:|---:|---:|---|
| `/` | 200 | 20 | | | | | |
| `/marketplace` | 200 | 20 | | | | | |
| `/marketplace?q=house&category=1` | 200 | 20 | | | | | |
| `/companies/{slug}` | 200 | 20 | | | | | |
| `/companies/ranking` | 200 | 20 | | | | | |
| `/companies/success` | 200 | 20 | | | | | |
| `/listings/{slug}` | 200 | 20 | | | | | |

| Lighthouse page | Performance | Accessibility | Best Practices | SEO |
|---|---:|---:|---:|---:|
| Home | | | | |
| Marketplace | | | | |
| Company profile | | | | |

---

## References

- Brooke, J. (1996) 'SUS: A quick and dirty usability scale', in Jordan, P.W., Thomas, B., Weerdmeester, B.A. and McClelland, I.L. (eds.) *Usability Evaluation in Industry*. London: Taylor & Francis, pp. 189–194.
- Bangor, A., Kortum, P. and Miller, J. (2008) 'An empirical evaluation of the System Usability Scale', *International Journal of Human–Computer Interaction*, 24(6), pp. 574–594.
- Parliament of Sri Lanka (2022) *Personal Data Protection Act, No. 9 of 2022*. Colombo: Government Publications Bureau.
