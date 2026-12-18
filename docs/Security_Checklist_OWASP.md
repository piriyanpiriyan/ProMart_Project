# ProMart.lk — Security Checklist (OWASP Top 10:2021 Review)

**Review date:** 17 December 2026
**Scope:** Laravel 13 application source (`app/`, `routes/`, `resources/views/`, `config/`, `database/`) as submitted, with the automated test suite as evidence where applicable.
**Out of scope:** Operating-system hardening, network firewalls, production hosting infrastructure and third-party CDN internals (production hosting was explicitly excluded from the project scope). Transport security (HTTPS) is expected to be terminated by the deployment environment.

**Legend:** ✔ Implemented · ◐ Partial / compensating control · ✘ Not implemented (recommendation) · N/A Not applicable

---

## 1. Summary

| OWASP 2021 category | Status | Key controls in ProMart.lk |
|---|:-:|---|
| A01 Broken Access Control | ✔ | `auth` route group, `role:admin` / `role:company` middleware, per-company ownership checks, login-gated inquiry submission, admin self-deletion guard, 403 on cross-company access |
| A02 Cryptographic Failures | ◐ | bcrypt password hashing, APP_KEY encryption, hashed passwords hidden from serialization; HTTPS, secure cookie flags and HSTS depend on deployment |
| A03 Injection | ✔ | Eloquent/query-builder parameter binding, Blade auto-escaping, validated input, no raw SQL; CDN assets without SRI noted under A08 |
| A04 Insecure Design | ✔ | Server-side approval workflows, central transition map, scoring caps, enquiry restrictions, login/registration throttling |
| A05 Security Misconfiguration | ◐ | Debug off in production by env, `.env` outside public root, no directory listing, custom error handling via Laravel; security headers and removal of demo seed data are deployment tasks |
| A06 Vulnerable & Outdated Components | ◐ | Laravel 13 current, `composer.lock` committed; no automated dependency audit configured |
| A07 Identification & Authentication Failures | ◐ | Password policy, confirmation, hashing, session regeneration/invalidation, login throttling; no 2FA, email verification or password reset flow (not in agreed scope) |
| A08 Software & Data Integrity Failures | ◐ | Composer lock file, validation of uploaded media; Bootstrap CDN/JS loaded from jsDelivr without Subresource Integrity (SRI) |
| A09 Security Logging & Monitoring Failures | ◐ | Laravel logging configured; no dedicated audit trail or alerting for privileged actions |
| A10 Server-Side Request Forgery (SSRF) | ✔ | No server-side fetching of user-supplied URLs; company website is stored/displayed only |

Detailed evidence and recommendations follow.

---

## A01 — Broken Access Control  ✔

**Controls verified**

| Control | Where | Evidence |
|---|---|---|
| Unified authentication and role-based routing | `routes/web.php`, `DashboardController` | Login redirects every user to the dashboard for their role |
| Protected route group | `routes/web.php` lines 30–72 | `/dashboard`, inquiry submission/replies/status, `/company/*` and `/admin/*` are inside `Route::middleware('auth')` |
| Role enforcement middleware | `app/Http/Middleware/RoleMiddleware.php`, alias `role` in `bootstrap/app.php` | `/company` routes use `role:company`; `/admin` routes use `role:admin`; mismatch returns `abort(403)` |
| Ownership checks (IDOR protection) | `Company\ListingController`, `Company\ProjectController`, `InquiryController`, `Company\InquiryController` | Listings/projects must belong to the authenticated user's company; inquiries may only be viewed/replied/transitioned by their owning company or an administrator |
| Inquiry submission restricted to authenticated users | `routes/web.php` (`POST /inquiries` inside `auth`), `marketplace/listing.blade.php` login prompt | Guests redirected to login; direct POST blocked |
| Admin self-deletion guard | `Admin\UserController::destroy` | Administrator cannot delete own account |
| Registration role whitelist | `AuthController::register` | `role` validated `in:customer,company`; `admin` rejected |
| Server-side approval state | Company/listing creation controllers | `is_verified`, `is_approved` are not accepted from company forms; test attempts to self-verify/self-approve are ignored |

**Automated evidence:** `tests/Feature/RoleAccessControlTest.php` (10 tests, 114 assertions) covers guest redirects, role matrix across all three roles and cross-tenant ownership for listings, projects, inquiries, replies, close and status changes.

**Residual recommendations**

- Consider migrating ad-hoc ownership checks to Laravel Policies/Gates for centralised, testable authorisation as the application grows.
- Ensure production removes or protects unused demo accounts (especially `admin@promart.lk`).

---

## A02 — Cryptographic Failures  ◐

**Controls verified**

- Passwords are hashed with bcrypt via the `hashed` cast (`app/Models/User.php`); plaintext is never stored. Tests assert the stored hash is not the plaintext and `Hash::check` succeeds.
- Passwords and `remember_token` are in `$hidden` (excluded from JSON serialization).
- `APP_KEY` provides cookie encryption and CSRF token protection; `php artisan key:generate` is documented in the README and deployment guide. The key is environment-specific and `.env` is excluded from the deliverable source expectations (never expose it in public webroot).
- Session ID is regenerated on login (`$request->session()->regenerate()`) and session invalidated plus CSRF token regenerated on logout.
- Demo data uses a deliberately weak password (`password`) for demonstration only; the deployment guide instructs changing it and not seeding demo data in production.

**Tests:** `AuthTest` verifies password hashing, session regeneration on login and guest state after logout.

**Gaps and recommendations**

- [ ] Enforce HTTPS in production and redirect HTTP → HTTPS; set `SESSION_SECURE_COOKIE=true` (or `config/session.php` `secure` via environment) once on HTTPS. Consider `SESSION_ENCRYPT=true` if session payloads in the `sessions` table must be encrypted at rest.
- [ ] Add HSTS (`Strict-Transport-Security`) at the web server after HTTPS is confirmed stable.
- [ ] Define a key-rotation procedure for `APP_KEY` (note: rotating invalidates sessions and encrypted cookies/data).
- [ ] Use a dedicated MySQL account with a strong password and least privileges; do not use `root` with no password outside local XAMPP.

---

## A03 — Injection  ✔

**Controls verified**

- All database access uses Eloquent or the query builder with parameter binding (`?` placeholders), including the marketplace keyword search and admin filters. No raw SQL interpolating request input exists in application code.
- Blade templates use escaped output (`{{ }}`) throughout for user-supplied values. The only unescaped outputs are `{!! $grid !!}` and `{!! $axes !!}` in `resources/views/success/show.blade.php`, which are SVG grid/axis coordinate strings computed entirely from numeric constants; the factor labels rendered in the chart use escaped `{{ }}`.
- Input validation is applied at every write boundary (registration, login, company profile, listings, projects, inquiries, status updates) with type, length, enum and existence constraints. Validation errors are returned via Laravel's session error bag.
- Mass-assignment protection: models define `$fillable`; controllers build explicit arrays from validated data so injected fields (`is_verified`, `is_approved`, `status`, `reply`) are not written. Tested for inquiry status/reply injection and company/listing self-approval attempts.
- `LIKE` search terms are bound parameters; `%` and `_` typed by a user behave as wildcards only (no SQL injection). No `orderByRaw`/dynamic column names from request input are used.
- File uploads are validated as images with explicit MIME lists (`image` for logos; `image` + `mimes:jpg,jpeg,png,webp` max 4096 KB for project photos) and stored with framework-generated filenames on the `public` disk.

**Recommendations**

- [ ] Optionally escape `%` and `_` wildcards in search input if strict literal search is desired.
- [ ] Keep validation rules updated when new fields are added; never pass `$request->all()` to `create`/`update`.

---

## A04 — Insecure Design  ✔

**Controls verified**

- Business rules are enforced on the server, not only in the UI:
  - Inquiry state machine defined once in `Inquiry::TRANSITIONS` and enforced by `InquiryController::updateStatus/reply/close`; invalid transitions return an error and leave state unchanged.
  - Trust Score and Success Analysis are computed centrally by `CompanyScoringService` with capped weights (0–100) so scores cannot be inflated beyond documented limits.
  - Marketplace, profile, listing and inquiry target queries require verified/active public entities (`is_verified`, `is_active`, `is_approved`).
  - Newly registered companies are unverified; new listings are unapproved; approval is an administrator-only action.
- Abuse controls: `POST /login` throttled to 5 attempts/minute and `POST /register` to 10/minute per client (`throttle` middleware). Verified by `AuthTest::test_login_attempts_are_throttled` (HTTP 429).
- Deletions are guarded by ownership checks; deleting a project cleans up photo files; deleting your own admin account is blocked.
- Known design limits are documented in the README (no external APIs, no payment gateway, in-app inquiries only).

**Recommendations**

- [ ] Consider throttling inquiry submission (e.g. `throttle:20,1`) and admin moderation routes if the platform becomes public.
- [ ] Consider database-level uniqueness for slugs (already unique per schema) and a review of delete cascades before production use (deleting a company cascades to listings/projects/inquiries by design).

---

## A05 — Security Misconfiguration  ◐

**Controls verified**

- Environment-driven configuration (`.env`); `.env.example` ships with empty `APP_KEY` and debug enabled suitable only for local use. Deployment guide requires `APP_ENV=production`, `APP_DEBUG=false`, a generated `APP_KEY` and a dedicated database user.
- `public/` is the web root; `.env`, `storage`, `vendor` and application code sit outside it. `public/.htaccess` blocks dotfiles and rewrites requests to `index.php`.
- Bootstrap and Bootstrap Icons loaded from jsDelivr CDN; no debug toolbar, Telescope or PHPInfo exposed by default.
- Error handling: Laravel renders generic error pages when `APP_DEBUG=false` (verified by configuration guidance; smoke tests return 404 for missing records).
- No directory listings or exposed storage indexes; uploaded media are served from `storage/app/public` via `public/storage`.

**Checklist for each deployment**

- [ ] `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://…`
- [ ] `APP_KEY` generated uniquely for that environment (never reuse the development key)
- [ ] Fresh, strong credentials for MySQL and the administrator account; demo seeder not run in production
- [ ] `php artisan config:cache route:cache view:cache` after configuration
- [ ] Web server hides server signature/version and directory indexes (`Options -Indexes` on Apache)
- [ ] Add security headers at the web server/proxy: `X-Content-Type-Options: nosniff`, `X-Frame-Options: SAMEORIGIN` (or CSP `frame-ancestors`), `Referrer-Policy: strict-origin-when-cross-origin`, `Permissions-Policy`, and a Content-Security-Policy allowing `cdn.jsdelivr.net` and `self`. (The Laravel app itself does not currently emit these headers; verify after deployment with `curl -I` or securityheaders.com.)
- [ ] `composer install --no-dev --optimize-autoloader`
- [ ] Correct permissions on `storage` and `bootstrap/cache` (775/664, not 777)
- [ ] Backups configured and restoration tested

---

## A06 — Vulnerable and Outdated Components  ◐

**Current state**

- Laravel `13.23.0` (per `php artisan about`), PHP tested on 8.5.9 (noted in docs; `composer.json` requires `laravel/framework ^13.8` and `php ^8.3`).
- `composer.lock` is present, giving reproducible dependency versions. `vendor/` was installed from the lock file via `composer install`.
- Bootstrap 5.3.3 and Bootstrap Icons 1.11.3 are pinned versions loaded from jsDelivr.
- No known vulnerable packages were identified during development, but a formal audit requires network access to the Packagist advisory database and was not recorded in this offline environment.

**Recommendations**

- [ ] Run `composer audit` on the deployment machine and after each dependency update; subscribe to Laravel/PHP security advisories.
- [ ] Keep PHP on a supported release and apply OS security updates.
- [ ] Re-run `php artisan test` after every dependency update.
- [ ] Pin CDN versions (already done) and review before upgrading Bootstrap.

---

## A07 — Identification and Authentication Failures  ◐

**Controls verified**

- Registration: name, unique email, optional phone, password minimum 8 characters with confirmation, role restricted to `customer` or `company`, then auto-login.
- Passwords stored with bcrypt (`BCRYPT_ROUNDS` configurable; test env uses 4, production default 12).
- Login: credential validation, optional "remember me", session regeneration on success, generic error message that does not reveal whether the email exists, input preserved only for email.
- Login throttling: 5 failed/attempt requests per minute per client → HTTP 429 (verified by automated test). Registration also throttled (10/min).
- Logout: session invalidated and CSRF token regenerated.
- Guest-only pages (login/register) redirect authenticated users.
- Session cookie is encrypted by Laravel (`EncryptCookies`) and HTTP-only by default; cookie `SameSite=lax` default.

**Gaps and recommendations**

- [ ] **Password reset and email verification are not implemented** (no mail delivery under agreed scope). For production, add Laravel's password broker flows and verify notification email before enabling them.
- [ ] **No multi-factor authentication** for administrators; recommend enabling 2FA (e.g. TOTP) for admin accounts before public hosting.
- [ ] Consider stronger password requirements (mixed case/number/breached-password check) and per-account throttling in addition to per-IP throttling.
- [ ] Set `SESSION_SECURE_COOKIE=true` and consider `SESSION_SAME_SITE=strict`/`lax` after HTTPS deployment.
- [ ] Remove/rotate demo accounts; never deploy with password `password`.

---

## A08 — Software and Data Integrity Failures  ◐

**Controls verified**

- Dependencies are pinned by `composer.lock`.
- All state-changing forms include `@csrf` and use POST/PUT/PATCH/DELETE; Laravel's `VerifyCsrfToken` middleware applies to the `web` group. Application state changes are not exposed via GET.
- Uploaded files are validated by type and size and stored with generated names; media is served as static files, not executed as PHP. Project photo deletion removes files from disk.
- Output escaping prevents script injection through stored content (company descriptions, inquiries, replies).
- No external APIs or untrusted server-side data feeds are consumed.

**Gaps and recommendations**

- [ ] Bootstrap CSS/JS and Bootstrap Icons are loaded from `cdn.jsdelivr.net` **without Subresource Integrity (SRI)**. Add `integrity="sha384-…"` and `crossorigin="anonymous"` attributes, or self-host the assets under `public/`. Note that adding SRI is a simple hardening step but was not done because hashes must match the exact CDN files served.
- [ ] Optionally add a Content-Security-Policy restricting scripts/styles to `self` and `cdn.jsdelivr.net` (see A05).
- [ ] If a Git repository is used for submission, protect the main branch and review changes; the current project folder is not a Git repository, so commit history cannot provide integrity evidence.

---

## A09 — Security Logging and Monitoring Failures  ◐

**Current state**

- Laravel logs application errors to `storage/logs/laravel.log` (`LOG_CHANNEL=stack`, `LOG_LEVEL=debug` in `.env.example`); production should use `daily` or a central log service and `LOG_LEVEL=warning`/`info`.
- Validation failures, 403s and 404s are handled by the framework; login failures are throttled but not separately audited.
- No audit-trail table records who verified a company, approved a listing or changed an inquiry status; the schema stores only current state and timestamps.
- No alerting or uptime monitoring is configured.

**Recommendations**

- [ ] Log successful and failed logins, admin verification/approval/deletion actions and role changes to a dedicated audit channel (or `activity_log` table).
- [ ] Configure log rotation and retention; restrict access to `storage/logs`.
- [ ] Add uptime/error monitoring and alerting for 5xx responses and repeated 429/403 spikes.
- [ ] Do not log passwords, session identifiers or full inquiry personal data.

---

## A10 — Server-Side Request Forgery (SSRF)  ✔ / N/A

- The application performs no server-side HTTP requests to user-supplied URLs. The company `website` field is validated as a URL and rendered as an anchor; the user's browser navigates to it, not the server. The profile view adds `rel="noopener noreferrer"` and opens in a new tab.
- No webhooks, image imports from URLs or remote file fetches exist.
- **Recommendation:** retain the validation (scheme restricted to http/https by Laravel's `url` rule); if URL previews or remote image fetching are added later, implement an allowlist and block private/link-local IP ranges.

---

## Additional Verification Results (Automated)

| Security-related behaviour | Test | Result |
|---|---|---|
| Role isolation for all three roles | `RoleAccessControlTest` | Passed |
| Cross-company access to listings/projects/inquiries rejected (403) and data unchanged | `RoleAccessControlTest::test_company_cannot_modify_another_companys_resources` | Passed |
| Guests cannot submit inquiries or reach protected routes | `InquiryJourneyTest::test_guest_cannot_submit_an_inquiry`, `RoleAccessControlTest` | Passed |
| Status injection (`status=closed`) and self-approval ignored | `InquiryJourneyTest::test_status_cannot_be_injected_when_submitting_an_inquiry`, `CompanyWorkspaceTest` | Passed |
| Invalid workflow transitions rejected server-side | `InquiryWorkflowTest`, `InquiryJourneyTest` | Passed |
| Password hashed; login session ID regenerated; logout clears authentication | `AuthTest` | Passed |
| Administrator role cannot be self-selected at registration | `AuthTest::test_registration_rejects_admin_role_and_validation_errors` | Passed |
| Login throttling returns HTTP 429 after 5 attempts | `AuthTest::test_login_attempts_are_throttled` | Passed |
| Admin cannot delete own account | `RoleAccessControlTest::test_admin_delete_user_cannot_delete_own_account` | Passed |
| Uploaded project photos removed from storage on deletion | `CompanyWorkspaceTest::test_company_can_delete_its_project_and_photos` | Passed |
| Users can only open/mark their own notifications; other users' notification IDs return 404 | `NotificationsTest::test_user_cannot_read_another_users_notifications` | Passed |
| Notification read redirect only follows relative in-app URLs (not `//` protocol-relative external URLs) | `NotificationController::markAsRead`; sanity-checked manually | Passed |
| Registration requires explicit privacy consent and records `consented_at` | `AuthTest::test_registration_requires_privacy_consent`, `AuthTest::test_customer_can_register` | Passed |
| Welcome email sent on company and customer registration | `AuthTest::test_company_registration_sends_welcome_email`, `AuthTest::test_customer_registration_sends_welcome_email` | Passed |
| Notification routes require authentication | `NotificationsTest::test_guests_are_redirected_from_notification_routes` | Passed |
| Notification read redirect only follows relative in-app URLs (not `//` protocol-relative external URLs) | `NotificationController::markAsRead`; sanity-checked manually | Passed |

Full results: **154 tests, 870 assertions, all passing** (see `docs/Test_Coverage_Report.md`).

---

## Pre-Go-Live Security Checklist (Deployment Sign-off)

- [ ] `APP_DEBUG=false` and `APP_ENV=production` verified in the deployed `.env`
- [ ] Unique `APP_KEY` generated; `.env` not readable via web
- [ ] HTTPS active; HTTP redirects to HTTPS; HSTS, `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy` and CSP set at the web server
- [ ] `SESSION_SECURE_COOKIE=true`; session driver and storage permissions verified
- [ ] MySQL least-privilege user with strong password; database backups scheduled and restore tested
- [ ] Demo seed data not loaded; `admin@promart.lk`/`customer@promart.lk`/company demo accounts removed or passwords changed
- [ ] Administrator account protected with a strong unique password (and 2FA where available)
- [ ] `composer install --no-dev --optimize-autoloader`; `composer audit` reviewed; `vendor/` not publicly reachable
- [ ] `php artisan storage:link` works; upload directory permissions restrict execution of scripts
- [ ] Error pages with debug off checked (404/403/500)
- [ ] Smoke test and `php artisan test` (152 tests) pass on the release commit
- [ ] Logging/alerting configured; log retention policy agreed
- [ ] UAT sign-off completed (see `docs/UAT_Plan_SUS.md`) and any critical/major issues resolved

**Reviewer statement:** This checklist reflects the code and tests as submitted. Items marked as recommendations are explicitly not implemented in the application and must be addressed during production deployment or future iteration; they are not claimed as completed controls.
