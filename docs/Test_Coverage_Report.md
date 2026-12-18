# ProMart.lk — Automated Test Suite & Coverage Report

**Date of final run:** 17 December 2026
**Framework:** PHPUnit 12 via `php artisan test` (Laravel 13)
**Environment used:** PHP 8.5.9 CLI (Windows), SQLite `:memory:` database (`phpunit.xml`), array cache/session drivers

---

## 1. Result Summary

| Suite | Tests | Assertions | Result |
|---|---:|---:|---|
| Unit — `Tests\Unit` | 55 | 127 | **All passed** |
| Feature — `Tests\Feature` | 97 | 737 | **All passed** |
| **Total** | **154** | **870** | **All passed** |

Total execution time for the final run was approximately 14 seconds (PHPUnit JUnit report; `artisan test` wall time is longer because it boots the framework per process). No failures, errors or PHP deprecations were reported.

Command used:

```bash
php artisan test
```

or directly:

```bash
php vendor/bin/phpunit
```

The suite is isolated from the development MySQL database: `phpunit.xml` sets `DB_CONNECTION=sqlite` and `DB_DATABASE=:memory:`, `CACHE_STORE=array`, `SESSION_DRIVER=array`, `MAIL_MAILER=array` and `BCRYPT_ROUNDS=4`. Every feature test uses `RefreshDatabase`, so each test builds a fresh schema. Test records are created with deterministic helper builders in `tests/TestCase.php` (`user`, `category`, `company`, `listing`, `project`, `inquiry`).

### 1.1 Breakdown by test class

| Test class | Type | Tests | Assertions | Focus |
|---|---|---:|---:|---|
| `CompanyScoringServiceTest` | Unit | 25 | 89 | Trust Score and Success Analysis formulas, caps, labels, growth momentum, future score, responsiveness helpers |
| `InquiryWorkflowTest` | Unit | 29 | 37 | Full transition matrix (allowed and rejected), terminal state, handled-status set |
| `ExampleTest` (Unit) | Unit | 1 | 1 | Framework smoke test |
| `HomeAndMarketplaceTest` | Feature | 21 | 142 | Home stats/visibility, search, filters, sorting, pagination, company profile, listing page, website link, empty states, success analysis, ranking |
| `AuthTest` | Feature | 17 | 98 | Registration (including required privacy consent and consent timestamp), role restriction, validation, password hashing, login, login throttling, session regeneration, logout, guest-only redirects, public privacy notice page and its link/checkbox on the registration form, welcome email sent on company registration, customer registration does not send email |
| `RoleAccessControlTest` | Feature | 10 | 114 | Guest redirects, role middleware for all three roles, cross-company ownership checks, admin self-deletion guard |
| `InquiryJourneyTest` | Feature | 18 | 120 | Submission restrictions, validation, status injection, replies, transition enforcement, status menu UI, customer dashboard counts |
| `CompanyWorkspaceTest` | Feature | 17 | 128 | Company onboarding, profile create/update/logo, listings CRUD and approval defaults, projects/photos upload and deletion, dashboard counts |
| `NotificationsTest` | Feature | 16 | 141 | Database notification triggers (inquiry, reply, status/close, verification, listing approval), payload data, recipient isolation, bell/unread dropdown, `/notifications` page, mark-one-read redirect, mark-all-read, ownership (404), guest redirects |

---

## 2. Traceability Against the Planned Test Priorities

The project plan (`docs/ProMart_report_balance.md`, *Further Work → Test Coverage*) listed four priorities. All four are implemented and mapped below.

### Priority 1 — Trust Score and Success computation correctness

`tests/Unit/CompanyScoringServiceTest.php` exercises `App\Services\CompanyScoringService` directly:

- Trust Score: zero baseline, 30-point verification award, 10-point-per-listing rule capped at 20, 15-point-per-project rule capped at 30, proportional responsiveness (0%, 33.3% → 7 pts rounding, 50%, 100%), combined score, hard cap at 100, negative counts treated as zero, and every label/colour boundary (0, 39, 40, 59, 60, 79, 80, 100).
- Responsiveness helpers: zero inquiries, handled greater than inquiries, negative handled count, rounding, and all four labels (*No inquiries yet*, *Needs improvement*, *Good*, *Excellent*).
- Success Analysis: all five factors at full marks = 100; zero baseline; partial factor contributions with rounding; growth momentum clamped between −10 (minimum realistic) and +45; future score clamped between 5 and 100; summary thresholds (*Expanding*, *Stable*, *Developing*, *At risk*); negative inputs ignored.
- Feature-level checks confirm the displayed scores use the same service: company profile Trust Score (65/100 *Trusted*), per-company Success Analysis (66 *Developing*), ranking order/bounds (0–100), and averages on the overview page.

### Priority 2 — Inquiry workflow state transitions and restrictions

- `tests/Unit/InquiryWorkflowTest.php`: 26 provider cases covering every valid and invalid transition and unknown statuses, `nextStatuses()`, the status list, and the handled-status set.
- `tests/Feature/InquiryJourneyTest.php`:
  - Guests are redirected to login and no inquiry is created.
  - Authenticated customers can submit a complete inquiry; `user_id`, `listing_id`, default `new` status and message fields are stored.
  - Validation of required fields and email format.
  - Inquiries cannot target unverified, inactive or non-existent companies.
  - The selected listing must be approved, active and owned by the target company.
  - Mass-assignment injection of `status` and `reply` on submission is ignored.
  - Companies only see their own inquiries; another company's inquiry returns 403.
  - Reply saves text and sets status `replied`; reply requires text; replies to `solved` or `closed` are rejected; customers and administrators cannot use the reply endpoint.
  - Valid transition chain `new → contacted → solved → closed` succeeds.
  - Eleven invalid transitions are rejected server-side with the status unchanged.
  - Unknown status values fail validation.
  - Closing works once; closing an already-closed inquiry reports an error.
  - Administrators can update status within the same rules.
  - Status dropdown UI reflects the current status (new/ replied/ closed) and hides unavailable options.
  - Customer dashboard counts all inquiries and lists the latest five.

### Priority 3 — Marketplace filters and pagination

`tests/Feature/HomeAndMarketplaceTest.php`:

- Home page renders with an empty database.
- Home page shows only verified, active companies/services and correct aggregate counts.
- Marketplace lists only verified, active companies.
- Keyword search matches company name, description, city and approved service listing titles; unverified companies never match; a no-result state is shown.
- Category filter, city filter, combined category + city filter.
- Name sorting (A–Z).
- Pagination is 9 per page (11 companies → 9 on page 1, 2 on page 2).
- Pagination links retain active filters/sort (`withQueryString`).
- Company profile shows approved active services only, hides pending/inactive services, shows projects/photos, Trust Score and inquiry prompt; unverified/inactive/missing slugs return 404.
- Website link renders correctly for both `https://…` and bare-domain values.
- Listing page visibility rules: approved/active listing of verified/active company is visible; pending, inactive, unverified-company, inactive-company and missing listings return 404; related services exclude non-public listings.
- Success overview with data and with no companies (empty-state regression).
- Per-company Success Analysis displays all factor names, scores and market position.
- Ranking page shows scores sorted, score bounds 0–100, rank tiers and empty state.

### Priority 4 — Role middleware enforcement across all three roles

`tests/Feature/RoleAccessControlTest.php`:

- Guests are redirected to `/login` from every protected GET route and protected write actions (listings, projects, inquiries, admin moderation).
- Customers receive 403 on every company and admin route.
- Company users receive 403 on every admin route and on admin verification actions.
- Administrators receive 403 on every company workspace route.
- Administrators can open every admin index/detail page.
- Company users can open all company workspace pages once their company profile exists.
- Company users without a profile are redirected to `/dashboard` from company workspace pages.
- A company cannot edit, update, toggle, delete another company's listing; cannot delete another company's project; cannot view, reply to, close or update status of another company's inquiry — and the assertions confirm nothing was modified.
- Customers cannot reply, close or change status of any inquiry.
- An administrator cannot delete their own user account.

### Additional coverage — Authentication and Company workspace

`tests/Feature/AuthTest.php`: customer registration (hashed password, auto-login, `consented_at` stored), company registration (lands on onboarding, welcome email sent), rejection of `admin` role at registration, missing consent rejected with no user created, required/email/password confirmation/minimum-length/unique-email validation, public privacy notice page and its link/checkbox on the registration form, successful login (session ID regenerated), wrong password stays guest, login validation, login throttling after five failed attempts (HTTP 429), guest pages redirect authenticated users, logout invalidates the session.

`tests/Feature/CompanyWorkspaceTest.php`: onboarding page when no company exists, profile creation (pending verification, slug generated, `is_verified` cannot be forced), profile validation, logo upload, profile view/update (slug remains stable), company without profile cannot update, listing creation starts unapproved and formats `price_label` correctly, listing validation and self-approval attempts ignored, listing status badges, listing edit/update, listing activate/deactivate/delete, project creation with and without photos (files stored and rows created), invalid photo type rejected, project deletion removes photo files from disk, dashboard counters.

### Additional coverage — Notification services and registration privacy consent

`tests/Feature/NotificationsTest.php` (16 tests, 141 assertions):

- Submitting an inquiry notifies only the target company's owner (`NewInquiryNotification`, stored in the `notifications` table with title, message, `inquiry_id` and relative target URL).
- Company owner can open the notification: it is marked read and redirects to the company inquiry detail page.
- A company reply notifies the linked customer (`InquiryRepliedNotification`, reply preview, message, link to `/dashboard`) and does not send a duplicate status notification or notify the company owner.
- Status changes (`solved`, etc.) by the company and by an administrator notify the linked customer (`InquiryStatusChangedNotification`, status + message); closing an inquiry notifies the customer with `closed`.
- Rejected transitions and rejected duplicate close produce no notification.
- Inquiries without a linked customer (`user_id = null`) can still be replied to and closed without errors and create no notification.
- Admin company verification and revocation notify the company owner (`CompanyVerificationNotification`, boolean flag, `/company/profile` URL).
- Admin listing approval and unapproval notify the company owner (`ListingApprovalNotification`, boolean flag, `/company/listings` URL).
- Top-bar bell/dropdown shows the unread badge, latest unread notifications, "Mark all read" and "View all notifications"; after reading a notification it disappears from the unread dropdown.
- `/notifications` lists all notifications with unread/total counts, shows reply previews, marks one as read (updates counts) and supports **Mark all as read** (all rows get `read_at`).
- A user cannot read another user's notification (404, `read_at` unchanged) and their own page shows the empty state.
- Guests are redirected to login from all notification routes; the empty `/notifications` page renders for a user with none.

`tests/Feature/AuthTest.php` additions:

- Public `/privacy` page returns 200 with its content; the registration form includes the required `consent` checkbox and links to the privacy route.
- Registration without `consent` fails validation with a `consent` error and no user is created.
- Validation edge cases (missing fields, invalid email, mismatched/short password, duplicate email, forbidden `admin` role) still behave correctly when consent is supplied; the consent timestamp is stored on successful registration.

---

## 3. Defects Found and Fixed During Test Implementation

Writing the tests exposed several defects; each was fixed and is now covered by a regression test.

| # | Defect found | Fix | Regression test |
|---|---|---|---|
| 1 | Guests could submit inquiries by POST even though the specification restricts inquiry submission to authenticated users, and the listing page showed the form to guests | Moved `POST /inquiries` into the `auth` middleware group; listing page now shows a login prompt for guests | `InquiryJourneyTest::test_guest_cannot_submit_an_inquiry` |
| 2 | The shared status-actions partial always read `$status ?? 'new'` while included from views that did not pass `$status`, so every inquiry displayed "new" transitions | Partial now derives the current status from `$inquiry->status` (with an optional `$status` override); includes pass consistent data | `InquiryJourneyTest::test_status_actions_shown_in_company_view_match_the_current_status` |
| 3 | Any valid status value was accepted from any current state (e.g. `closed → new`) | Transition table centralised in `Inquiry::TRANSITIONS` with `canTransitionTo()`; enforced in `InquiryController::updateStatus()` and `reply()` | `InquiryWorkflowTest` (26 cases) and `InquiryJourneyTest::test_invalid_status_transitions_are_rejected` |
| 4 | Success Analysis overview crashed when no companies existed (`$topPerformers->first()->futureScore`) | Empty-state guard in `success/index.blade.php` and safe averages in the controller | `HomeAndMarketplaceTest::test_success_analysis_overview_renders_with_no_companies` |
| 5 | Home page featured services and counters included listings from unverified/inactive companies; category counts included hidden companies | Home queries filter listings/companies through verified + active constraints | `HomeAndMarketplaceTest::test_home_page_shows_stats_categories_and_only_public_companies` |
| 6 | Trust Score and Success formulas were duplicated in three places with different weights (ranking could reach 140 points) | Extracted `CompanyScoringService` as the single source of truth; ranking and success pages consume the same 0–100 Trust Score/analysis | `CompanyScoringServiceTest` and `HomeAndMarketplaceTest` ranking tests |
| 7 | Company profile eager-loaded `listings` but the view and scoring used `approvedListings`, causing extra queries / relying on lazy loading | Eager-load `approvedListings` together with projects and photos | Existing profile tests plus scoring tests using counts |
| 8 | Deleting a project left its uploaded photo files on disk | `ProjectController::destroy()` deletes each file from the `public` disk before deleting the project | `CompanyWorkspaceTest::test_company_can_delete_its_project_and_photos` |
| 9 | Website link on company profiles prefixed `//` unconditionally, producing broken links for validated URLs that already include `https://` | View detects an existing scheme and otherwise prefixes `https://`; external links include `rel="noopener noreferrer"` | `HomeAndMarketplaceTest::test_company_website_link_handles_full_urls_and_bare_domains` |
| 10 | No brute-force protection on login | Added Laravel `throttle:5,1` to `POST /login` and `throttle:10,1` to `POST /register` | `AuthTest::test_login_attempts_are_throttled` |
| 11 | Company `logo` fallback referenced a non-existent `company-placeholder.png` | Replaced with a committed `public/images/company-placeholder.svg`; fallback updated in the `Company` model | Manual smoke test; exercised by pages rendering companies without logos |
| 12 | Existing default `tests/Feature/ExampleTest.php` hit `/` without a database and failed | Removed the placeholder test and replaced it with the domain feature suites above | Whole suite |

Additional hardening completed alongside testing:

- Unified scoring for the ranking page (previously a separate 140-point formula) with the documented Trust Score weights; explanation text on the ranking page now matches the actual calculation.
- Added a demo customer account and logo paths to the demo seeder; `DatabaseSeeder` now also runs the `promart:logos` and `promart:project-photos` sample-media commands.
- PHP 8.5 `PDO::MYSQL_ATTR_SSL_CA` deprecation removed from `config/database.php` by using `Pdo\Mysql::ATTR_SSL_CA` when available.

---

## 4. Coverage Measurement

### 4.1 Why a line-coverage percentage is not reported

No code coverage driver is installed in the PHP build used for this project: `php -m` lists neither **Xdebug** nor **PCOV**. PHPUnit 12 requires one of these drivers to instrument source lines, so a line/branch coverage percentage cannot be produced from this environment. Reporting a fabricated percentage was deliberately avoided.

Coverage was therefore assessed as **functional coverage**: every requirement listed in the plan is exercised through unit and feature tests that make real HTTP requests through the full middleware stack and assert on responses, redirects, validation errors, session flash messages, database rows, storage files and view data.

### 4.2 Reproducing line coverage when a driver is available

On a machine where Xdebug or PCOV is installed (for example `sudo apt install php8.3-xdebug` or `pecl install pcov`):

```bash
# with Xdebug
XDEBUG_MODE=coverage php artisan test --coverage

# HTML report (Xdebug or PCOV)
php artisan test --coverage-html storage/coverage

# text summary
php artisan test --coverage-clover storage/coverage.xml
```

`phpunit.xml` already limits source inclusion to the `app/` directory. Expected well-covered areas are controllers, middleware, models and `CompanyScoringService`; Blade views are not instrumented by PHPUnit.

### 4.3 Coverage map (functional)

| Application area | Main code | Automated coverage |
|---|---|---|
| Home page and marketplace search | `HomeController`, `HomeController@search`, home/search Blade views | Empty DB, visibility, stats, keyword/category/city filters, sort, pagination, query-string retention |
| Company profile and listing pages | `MarketplaceController` | Visibility, 404 rules, approved-only services, projects/photos, website link, guest inquiry prompt, related listings |
| Trust Score and Success Analysis | `CompanyScoringService`, `SuccessRateController`, `RankingController` | Unit formulas and boundaries; overview/company/ranking feature tests including empty states |
| Authentication and consent | `AuthController`, `User`, privacy view | Register/login/logout, validation, role whitelist, hashing, session regeneration, throttling, guest middleware, required consent + `consented_at`, privacy notice page/link |
| Role authorisation | `RoleMiddleware`, route groups | Guest/auth/role matrix across all three roles plus admin routes |
| Inquiry workflow | `Inquiry`, `InquiryController`, status partials | Guest restriction, validation, target rules, replies, full transition map, status UI, customer dashboard |
| Notifications | `NotificationController`, `App\Notifications\*`, `notifications` table, bell partial, notifications view | All five trigger events and payload data, bell/unread UI, page listing, mark-one/mark-all read, ownership isolation, guest redirects, null-customer safety |
| Company workspace | `CompanyProfileController`, `ListingController`, `ProjectController`, `DashboardController` | Onboarding, profile/logo, listings CRUD and approval defaults, projects/photos, deletion cleanup, dashboard counts |
| Admin moderation | Admin controllers | Access control and page rendering verified as admin; company verification/revocation and listing approval/unapproval effects and notifications asserted in `NotificationsTest`; activate/deactivate and delete actions are simple Eloquent updates verified manually |
| Sample media commands | `promart:logos`, `promart:project-photos` | Not unit-tested; verified manually via seeding and files on disk (`13` logos, `28` project photos) |

---

## 5. Known Gaps and Unautomated Areas

| Area | Reason not automated | Suggested next step |
|---|---|---|
| Line/branch coverage % | No Xdebug/PCOV driver installed | Install a driver and run `php artisan test --coverage` as above |
| JavaScript interactions (Bootstrap dropdowns, photo carousel/lightbox, flash auto-dismiss) | Laravel HTTP tests do not execute JavaScript | Add Laravel Dusk or Playwright browser tests |
| Admin activation/deactivation and delete effects | Access control and pages are tested; verification and listing-approval effects are asserted in `NotificationsTest`, and admin verify/listing pages were also checked manually via seeded data | Add dedicated tests for `is_active` toggles and company/listing/user deletion cascades |
| MySQL-specific migration behaviour (enum `change()`) | Automated suite runs on SQLite | Run `php artisan migrate:fresh --seed` against MySQL 8 as part of deployment verification |
| Real file uploads / image processing | Tests use `UploadedFile::fake()->image()` and `Storage::fake('public')` | Add an end-to-end upload check on the target server |
| Concurrency / simultaneous updates | Outside current scope | Add race-condition tests if multi-user load becomes a requirement |
| Email/SMS delivery | Notifications are in-app (Laravel `database` channel training/scope); no external delivery provider is configured | Add a mail/SMS channel and provider when required |
| Performance / load | Requires a deployed environment | Execute the performance checks described in the UAT plan |

---

## 6. Reproducing the Final Result

```bash
composer install
php artisan test
```

Latest verified output: **154 tests passed, 870 assertions, 0 failures**.

The final run after adding notifications and consent also executed the new migrations on MySQL (`promart`): `2026_01_01_000008_create_notifications_table` and `2026_01_01_000009_add_consented_at_to_users_table`. A manual HTTP smoke test against the MySQL-backed app confirmed: public `/privacy` renders, registration shows the consent checkbox and privacy link, the admin/customer/company dashboards render the notification bell and `/notifications`, and submitting an inquiry created a `notifications` row and unread dropdown entry for the company owner (test data cleaned up afterwards).

Unit tests run without a database; feature tests use the in-memory SQLite schema defined in `phpunit.xml`. If PHP is not on your PATH on Windows, invoke the interpreter explicitly (for example `C:\php\php.exe artisan test`).
