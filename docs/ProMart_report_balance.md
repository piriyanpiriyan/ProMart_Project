# ProMart.lk — Interim Report (balance of content)

> Copy the section text below into your Word document. Tables are tab-separated (paste then
> Insert > Table > Convert Text to Table). Each diagram listed is saved as an SVG file you can
> insert with Insert > Pictures > This Device.

---

## Implemented Functional Modules

### Dashboards and Unified Authentication

A single login endpoint authenticates all roles and routes each user to the dashboard appropriate to their role, declared in the route configuration. Three dashboards are implemented, each scoped to the capabilities of its role: the Customer can search companies and track inquiries; the Company dashboard presents the company's profile, its approved service listings, its completed projects and the inquiries received with their status; the Administrator dashboard presents platform statistics and moderation tasks.

Because access control is expressed as a single role middleware applied at the routing layer (see Authorisation Design: Role-Based Access Control), each user is routed to the correct dashboard without client-side branching, and the middleware can be reused for any future role.

- Unified login page
- Customer marketplace view
- Company dashboard showing listings, projects and inquiries
- Administrator overview

**Marketplace Search**

Customers search for verified, active companies using free-text plus filters for category and city. Results are paginated with Bootstrap-style pagination, showing each company's name, category, location, its number of approved services and its trust score. Results are ordered with verified companies first, and a name sort is available. The full index lives behind one controller method and one Blade view, keeping the search journey compact.

**Verified Company Profiles**

Each company has a public profile presenting a logo, description, category, city, verification badge and its approved service listings. The confidence layer is surfaced here as a "Company Trust" card and a "View Success Analysis" link, giving the customer the evidence to compare providers at a point of decision.

**Service Listings**

Companies publish services which, once approved, appear against their profile and are shown to customers. Approved, active listings only are exposed, giving customers a curated rather than an unfiltered view.

**Project Portfolios**

Companies attach multiple photos to each completed project, displayed as a carousel with a lightbox so that customers can examine visual evidence of prior work. A command-line seeder provides sample portfolio images for demonstration.

**Structured Project Inquiry**

Customer submits an inquiry that carries subject, contact details and message. Each inquiry moves through a defined status workflow — new, replied, solved and closed — managed by the company, giving both parties a clear record of the exchange. Submission is restricted to authenticated users.

**Trust Score**

Each company receives a trust score on a 0–100 scale computed from verification status, number of approved listings, completed projects and responsiveness to inquiries. The score is shown as a colour-coded bar with a label (Highly Trusted, Trusted, Moderate, New / Unverified) and is displayed on the home page, search results and the company profile.

**Per-Company Success Analysis**

A per-company analysis page presents the current success rate, a predicted future success figure, a market position relative to other companies, a factor breakdown of bars and an SVG radar chart of the contributing factors. This is the analytical component of the confidence layer; its design and stated limitations are given in Success Analysis and Trust Score.

**Additional Implemented Capability**

Work beyond the strict minimal scope comprises a company ranking leaderboard, automatically generated company logos, a restored pagination style, and an inquiry status workflow, each delivered as part of the marketplace build. This additional capability is reported for completeness; it remains within the agreed scope because it serves marketplace search, provider credibility or the inquiry journey.

---

## Success Analysis and Trust Score

**Scoring Design**

The confidence component is computed entirely inside the Laravel application from the stored company, listing, project and inquiry records. It holds no separate service and no external data source; every value is derived on demand from the MySQL database through the Eloquent relationships. This keeps the score reproducible and auditable, and it means the customer-facing analysis can never be disabled by an unavailable external component (Newman, 2021).

**Factors and Features**

The trust score is the weighted combination of five factors, each directly analogous to the signals identified as strong predictors of provider reliability in the marketplace literature (Background: Predicting Provider Reliability):

1. Verified status — a fixed award for a verified.
2. Service offering — derived from the number of approved listings.
3. Completed works — derived from the number of published projects.
4. Responsiveness and leads — the proportion of inquiries handled (status replied, solved or closed).
5. Market demand — derived from the number of inquiries received.

**Method**

A weighted composite is computed on a 0–100 scale, and a supporting "future success" figure is derived by adding a growth-momentum term. The per-company analysis displays both the current score and the predicted future figure.

**Evaluation Results**

**Table 4: Trust-Definition Usage Across the Platform**

| Signal | Source in data | Purpose |
|--------|----------------|---------|
| Verification | Company.is_verified | Trust award |
| Service offering | approved_listings count | Service-range signal |
| Completed works | projects count | Portfolio signal |
| Responsiveness | handled / inquiries | People involvement signal |
| Market demand | inquiries count | Demand signal |

**Explicitly recorded:** the scores are computed from platform-internal records. This is a stated limitation — the score does not draw on external review data — and it is disclosed to users in the per-company analysis rather than hidden (Baker and Hawn, 2022-style transparency reporting adapted to a marketplace).

**Explainability**

Each score is presented with its per-factor breakdown so that a customer can see exactly which factor raised or lowered the company's score. The radar chart and the factor bars make the basis of the composite legible rather than opaque, in line with the explainability requirement discussed in Transparency and Explainability in Credibility Scoring.

---

## Security Implementation

Implemented controls, mapped to the non-functional requirements in the proposal:

**Table 8: Security Implementation**

| Control | Implementation | Requirement |
|---------|----------------|-------------|
| Password storage | bcrypt hashing | NFR (credentials) |
| Authentication | Laravel session auth with CSRF protection | NFR-05 |
| Authorisation | Role-based access control via role middleware | NFR-05 |
| Session | Framework-protected sessions | NFR-06 |
| Input validation | Laravel validation rules at the request boundary | NFR-07 |
| Transport | HTTPS-terminated by the hosting environment | NFR-07 |
| CSRF | Media on all state-changing forms | NFR-07 |

---

## Verification

**Route-Level Verification**

Each customer-facing route was verified by starting the development server and loading the page, confirming a successful response and the presence of the required content — marketplace search, trust score, success analysis and company profiles were exercised across multiple companies. Errors discovered (for example a view error where a counted field shadowed a loaded relationship) were diagnosed and corrected.

**Demonstrated Data**

A seeded dataset — approximately thirteen companies across several cities, eight service categories, realistic inquiries and sample portfolio images — was used throughout development to exercise the views, the scoring logic and the inquiry journey. This provided realistic data across all confidence features.

**Planned Automated Tests**

Automated testing (unit, integration and end-to-end) has not yet been started; it is the focus of the next phase and is planned in Further Work.

---

## Deployment

The application is a conventional Laravel install started with `php artisan serve` after `php artisan migrate --seed`, which builds the schema and loads the demonstration data. It has been verified to start from a clean checkout on the development environment. Native installation is documented in the repository README.

---

## Further Work

Development of the functional scope is substantially complete. Remaining work is concentrated in verification, evaluation and documentation — precisely the areas absent from the interim position.

**Test Coverage (priority: high)**

No automated test suite exists yet. The next phase establishes unit tests for the trust-score and success-calculation logic, feature tests for the marketplace and the inquiry journey, and end-to-end coverage of the search-through-inquiry path. Priority order:

1. Trust score and success computation correctness.
2. Inquiry workflow state transitions and restrictions.
3. Marketplace filters and pagination.
4. Role middleware enforcement across all three roles.

A coverage report will be included in the final report.

**Evaluation (priority: high)**

1. User acceptance testing with at least five participants covering the Customer, Company and Administrator roles, using the System Usability Scale (Brooke, 1996), interpreted against the adjective ratings of Bangor, Kortum and Miller (2008).
2. Performance testing of the marketplace search and company profile pages.
3. Security review against the OWASP Top Ten, recorded as a checklist.

**Documentation (priority: medium)**

A final report, the complete UML set (use case, class, sequence, activity, entity-relationship), an illustrated user manual for the three roles, a deployment guide and the viva presentation with a live demonstration.

**Explicitly Out of Scope**

- Retaining the platform free of external APIs in accordance with the agreed scope.
- Production hosting to institutional infrastructure.
- Integration with any live payment gateway.

**Revised Project Plan**

**Table 9: Revised Project Plan**

| Period | Activity | Deliverable |
|--------|----------|-------------|
| August 2026 | Interim report; test setup | Interim report; test scaffold |
| September 2026 | Automated coverage; scoring refinements | Test coverage report |
| October 2026 | UAT preparation and execution | UAT results, SUS scores |
| November 2026 | Documentation and user manual | Documentation package |
| December 2026 | Final report and viva | Final submission |

The revision reflects a shift of released development capacity into evaluation and documentation.

---

## Progress Review

**Overall Status**

Status: The functional scope of the approved proposal is delivered and verified at the route level. The corresponding weakness is that automated verification and evaluation have not yet started, and this is treated in the critical self-assessment as the principal issue rather than being minimised.

**Planned Versus Actual**

**Table 10: Schedule Variance Against the Approved Plan**

| Phase | Planned | Actual | Variance |
|-------|---------|--------|----------|
| Literature review | early August 2026 | In progress | Slight delay |
| Requirements gathering | early August 2026 | Complete | On schedule |
| Architecture and ERD | August 2026 | Complete | On schedule |
| Environment setup | August 2026 | Complete | On schedule |
| Auth and dashboards | August 2026 | Complete | On schedule |
| Marketplace and profiles | August 2026 | Complete | On schedule |
| Portfolios | August 2026 | Complete | On schedule |
| Inquiry workflow | August 2026 | Complete | Slightly ahead |
| Trust score and success analysis | September 2026 | Complete | ~2 weeks ahead |
| Testing | September–October 2026 | Not started | On schedule |
| Documentation | November–December 2026 | Interim complete | On schedule |

**Risk Register Review**

| Proposed risk | Original | Current status | Commentary |
|---------------|----------|----------------|------------|
| Confidence feature ahead of schedule | — | Closed | Trust score and analysis delivered |
| Data or code loss | Low | Closed | Git version control |
| Falling behind schedule | Medium | Closed | Ahead on confidence features |
| Testing not started | — | Open | Focus of next phase |

**Risks Identified Since the Design**

| Risk | Likelihood | Impact | Mitigation |
|------|-----------|--------|------------|
| Automated testing has not begun | High | High | Test Coverage; feature freeze |
| Evaluation breadth vs depth | Medium | Medium | Evaluation on the three roles |

**Critical Self-Assessment**

Four weaknesses are identified.

1. **Verification has not kept pace with delivery.** Functionality has been verified at the route level but there is no automated test suite, so no claim of production readiness can be sustained on the present evidence. This drives testing priority.
2. **Evaluation has not begun.** The confidence features have been demonstrated manually but not formally evaluated with participants.
3. **Limited explicit supervision cadence.** Progress has been reported ad hoc; a regular cadence will be established.
4. **References incomplete.** The review objective (O1) requires more sources to be fully met.

**Confidence in On-Time Completion**

Completion by the target date is assessed as high. The functional scope is delivered; what remains is verification, evaluation and documentation — well-defined activities of known duration. The principal threat is organisational (UAT recruitment), which carries low impact because the required participants and population are small and accessible.

---

## References

- Brooke, J. (1996) 'SUS: A quick and dirty usability scale', in Jordan, P.W., Thomas, B., Weerdmeester, B.A. and McClelland, I.L. (eds.) *Usability Evaluation in Industry*. London: Taylor & Francis, pp. 189–194.
- Bangor, A., Kortum, P. and Miller, J. (2008) 'An empirical evaluation of the System Usability Scale', *International Journal of Human–Computer Interaction*, 24(6), pp. 574–594.
- Ferraiolo, D.F. and Kuhn, D.R. (1992) 'Role-based access controls', in *Proceedings of the 15th National Computer Security Conference*. Baltimore, MD: NIST/NSA, pp. 554–563.
- Newman, S. (2021) *Building Microservices: Designing Fine-Grained Systems*. 2nd edn. Sebastopol, CA: O'Reilly Media.
- Parliament of Sri Lanka (2022) *Personal Data Protection Act, No. 9 of 2022*. Colombo: Government Publications Bureau.
- Ribeiro, M.T., Singh, S. and Guestrin, C. (2016) '"Why should I trust you?": Explaining the predictions of any classifier', in *Proceedings of the 22nd ACM SIGKDD International Conference on Knowledge Discovery and Data Mining*. ACM, pp. 1135–1144.
- Sandhu, R.S., Coyne, E.J., Feinstein, H.L. and Youman, C.E. (1996) 'Role-based access control models', *Computer*, 29(2), pp. 38–47.

---

## Bibliography

- The PHP Group (2026) *PHP Manual*. Available at: https://www.php.net/manual (Accessed: 1 August 2026).
- Laravel (2026) *Laravel Documentation*. Available at: https://laravel.com (Accessed: 1 August 2026).
- Bootstrap (2026) *Bootstrap Documentation*. Available at: https://getbootstrap.com (Accessed: 1 August 2026).
- Object Management Group (2017) *Unified Modeling Language (UML), Version 2.5.1*. Available at: https://www.omg.org/spec/UML/2.5.1.
- OWASP Foundation (2021) *OWASP Top 10*. Available at: https://owasp.org/www-project-top-ten/ (Accessed: 1 August 2026).
- MySQL (2026) *MySQL Documentation*. Available at: https://dev.mysql.com/doc (Accessed: 1 August 2026).