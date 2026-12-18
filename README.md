# ProMart.lk — Construction & Engineering Service Marketplace

ProMart.lk is a web-based marketplace that connects customers in Sri Lanka with verified construction and engineering service providers. Customers can discover companies, compare approved services and completed project portfolios, review an evidence-based Trust Score and Success Analysis, and send structured inquiries. Companies publish their profile, services, project photos and manage incoming inquiries through a status workflow. Administrators verify companies, moderate listings and manage users.

The application is a server-rendered Laravel application using Blade templates and Bootstrap 5 (loaded from CDN). It uses no external APIs, no payment gateway and no third-party data sources; every confidence measure is computed on demand from the application's own database records.

## Features

### Public
- Marketplace search over verified, active companies with free-text search (company name, description, city and service listings), category filter, city filter, name sorting and pagination (9 per page).
- Public company profiles showing logo, description, category, location, verification badge, approved services, completed project gallery and Trust Score.
- Public service listing pages with related services and a login-gated inquiry form.
- Company ranking leaderboard (0–100 Trust Score) and Success Analysis overview / per-company pages with factor breakdown, growth momentum, future projection and market position.

### Customer (`role: customer`)
- Unified registration and login; registration requires accepting the Privacy Notice (consent timestamp stored).
- Role dashboard with marketplace counts, categories and the customer's recent inquiries.
- Submit an inquiry (with optional service listing) to a public company.
- Track inquiry status (`new → contacted → replied → solved → closed`).
- Receive in-app notifications (top-bar bell with unread count) when a company replies or changes the status of their inquiry.
- Receive a welcome email upon registration (for both Customer and Company roles).

### Company (`role: company`)
- Onboarding form to create a company profile (stored unverified and pending admin approval).
- Edit company profile and upload a logo.
- Create, edit, delete, activate/deactivate service listings; new listings start pending admin approval and are visible publicly only once approved.
- Manage a project portfolio with descriptions and multiple photos (photos are removed from disk when a project is deleted).
- View received inquiries and reply, close or advance them through the permitted status transitions.
- Receive in-app notifications for new inquiries and for administrator verification and listing-approval decisions.

### Administrator (`role: admin`)
- Platform overview dashboard with pending companies/listings/inquiries.
- Verify/unverify, activate/deactivate and delete companies (verification decisions notify the company owner).
- Approve/unapprove and delete listings (approval decisions notify the company owner).
- View and delete users (cannot delete own account) and view all inquiries.

### Confidence layer
Both scores are implemented in one place, `App\Services\CompanyScoringService`, and are derived from stored records:

| Measure | Factors |
|---|---|
| **Trust Score** (0–100) | Verification 30 pts; approved listings 10 pts each (max 20); completed projects 15 pts each (max 30); inquiry responsiveness up to 20 pts based on the share of inquiries with status `replied`, `solved` or `closed`. Labels: ≥80 Highly Trusted, ≥60 Trusted, ≥40 Moderate, otherwise New / Unverified. |
| **Success Analysis** (current 0–100, growth, future) | Verification 25; service offering up to 15 (full marks at 5 approved listings); completed works up to 20 (full marks at 3 projects); responsiveness up to 25; market demand up to 15 (full marks at 4 inquiries). Growth momentum and a predicted future score are clamped to documented ranges. |

### Inquiry workflow
`new → contacted, solved, closed`; `contacted → replied, solved, closed`; `replied → solved, closed`; `solved → closed`; `closed` is terminal. Transitions are declared once in `App\Models\Inquiry::TRANSITIONS` and enforced on the server in `InquiryController`, not only in the view.

### Notifications and privacy notice
- **In-app notifications** use Laravel's database notification channel (`notifications` table, `App\Notifications\*`). They are delivered when:
  - a customer submits an inquiry → the company owner is notified (*new inquiry received*);
  - a company replies → the customer who sent the inquiry is notified (*new reply*, with a short preview);
  - an inquiry status changes or is closed → the linked customer is notified;
  - an administrator verifies/revokes a company or approves/unapproves a listing → the company owner is notified.
- Authenticated users see a **bell with an unread badge** in the navigation bar, a dropdown with their latest unread notifications, and a full **`/notifications`** page (paginated; open/mark one as read follows the notification's target page; **Mark all as read**). Users can only read or open their own notifications (others return 404).
- Notification delivery is **in-app only** — no email/SMS provider is required or configured.
- **Privacy Notice** at `/privacy` (linked from the registration form and every footer) explains what is collected, what is public, storage/security, cookies and user rights. The registration form requires a consent checkbox, and the consent timestamp is stored in `users.consented_at`.
- **Welcome email** is sent to users who register as a Company (uses Laravel `log` mail driver in development; configure SMTP in `.env` for production).

## Technology Stack

- PHP 8.3+ (developed and tested on PHP 8.5)
- Laravel 13
- MySQL / MariaDB in production (SQLite is used for automated tests and quick local evaluation)
- Blade + Bootstrap 5.3 + Bootstrap Icons (CDN)
- PHPUnit 12

## Requirements

- PHP >= 8.3 with the extensions: `pdo`, `pdo_mysql` (or `pdo_sqlite`), `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `fileinfo`, `gd`, `dom`
- Composer 2
- MySQL 8 / MariaDB 10.4+ (recommended) **or** SQLite 3 for a zero-configuration trial

## Installation

### 1. Install dependencies

```bash
composer install
copy .env.example .env        # macOS/Linux: cp .env.example .env
php artisan key:generate
```

### 2. Configure the database

**Option A — MySQL (recommended for production / demonstration):**

Create an empty database named `promart`, then edit `.env`:

```dotenv
APP_NAME="ProMart.lk"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=promart
DB_USERNAME=root
DB_PASSWORD=
```

**Option B — SQLite (quick local run):**

Create the database file and edit `.env`:

```dotenv
DB_CONNECTION=sqlite
# DB_DATABASE=/absolute/path/to/database/database.sqlite   (optional; defaults to database/database.sqlite)
```

```powershell
New-Item -ItemType File -Path database/database.sqlite -Force
```

### 3. Migrate and seed the demonstration data

```bash
php artisan migrate --seed
```

The seeders load 8 categories, 13 companies (10 verified), 39 approved service listings, 14 projects with 28 sample portfolio images, sample inquiries and the demo accounts listed below.

### 4. Link storage and serve

```bash
php artisan storage:link
php artisan serve
```

Open <http://127.0.0.1:8000>.

> If you change company logos or project photos directly in the database, regenerate the sample media with `php artisan promart:logos` and `php artisan promart:project-photos`. The `DatabaseSeeder` runs both commands automatically.

## Demo Accounts

All seeded accounts use the password **`password`**.

| Role | Email | Notes |
|---|---|---|
| Administrator | `admin@promart.lk` | Verify companies, approve listings, manage users |
| Customer | `customer@promart.lk` | Browse, compare and submit inquiries |
| Company (verified) | `lankabuild-contractors@promart.lk` | LankaBuild Contractors — full listings, projects and inquiries |
| Company (verified) | `metro-engineering-solutions@promart.lk` | Metro Engineering Solutions |
| Company (verified) | `ceylon-electrical-works@promart.lk` | Ceylon Electrical Works |
| Company (pending) | `elegant-interiors@promart.lk` | Elegant Interiors — unverified profile for demonstrating admin verification |
| Company (pending) | `northpoint-architecture@promart.lk` | NorthPoint Architecture |

All 13 company emails follow the pattern `<slug-of-company-name>@promart.lk` (for example `jaffna-civil-works@promart.lk`, `thilaka-plumbing-sanitation@promart.lk`).

## Testing

Tests run against an in-memory SQLite database configured in `phpunit.xml`, so they never touch your development database.

```bash
php artisan test
```

As of the final verification: **152 tests, 864 assertions, all passing** (55 unit tests, 97 feature tests).

- `tests/Unit/CompanyScoringServiceTest.php` — Trust Score and Success Analysis formulas, caps, labels and edge cases.
- `tests/Unit/InquiryWorkflowTest.php` — allowed and rejected status transitions.
- `tests/Feature/HomeAndMarketplaceTest.php` — home, search, filters, sorting, pagination, company/listing visibility, success and ranking pages.
- `tests/Feature/AuthTest.php` — registration (including privacy consent), login, logout, validation, password hashing, throttling and session regeneration.
- `tests/Feature/RoleAccessControlTest.php` — guest redirection, role middleware and ownership checks for every role.
- `tests/Feature/InquiryJourneyTest.php` — inquiry submission restrictions, replies, transitions and status UI.
- `tests/Feature/CompanyWorkspaceTest.php` — onboarding, profile, listings, projects/photos and dashboard counts.
- `tests/Feature/NotificationsTest.php` — notification triggers for all events, bell/unread UI, mark-as-read, mark-all, ownership isolation and guest redirects.

See [docs/Test_Coverage_Report.md](docs/Test_Coverage_Report.md) for the detailed test matrix and the coverage-tool note.

## Custom Artisan Commands

| Command | Purpose |
|---|---|
| `php artisan promart:logos` | Generates category-coloured SVG logos under `public/images/logos` for every company and updates each company's `logo` path. |
| `php artisan promart:project-photos` | Generates two sample SVG gallery images per project under `storage/app/public/project-photos/{project}` and records any missing photo rows. |

## Project Structure

```
app/
  Console/Commands/        promart:logos, promart:project-photos
  Http/Controllers/        Public, Auth, Company, Admin, Dashboard, Notification controllers
  Http/Middleware/         RoleMiddleware (role:admin / role:company)
  Models/                  User, Company, Category, Listing, Project, ProjectPhoto, Inquiry
  Notifications/           Database notifications (inquiries, replies, status, verification, listing approval)
  Services/                CompanyScoringService (Trust Score + Success Analysis)
database/
  migrations/              Schema including status columns, project photos, notifications and user consent
  seeders/                 CategorySeeder, DemoDataSeeder, InquirySeeder, DatabaseSeeder
docs/                      Reports, plans and manuals (see below)
resources/views/           Blade layouts, partials, role dashboards, notifications and privacy notice
routes/web.php             All application routes
tests/                     PHPUnit unit and feature tests
```

## Documentation

| Document | Contents |
|---|---|
| [docs/Deployment_Guide.md](docs/Deployment_Guide.md) | Local, LAN and shared-hosting-style deployment, environment variables, permissions, backups and troubleshooting |
| [docs/User_Manual.md](docs/User_Manual.md) | Step-by-step illustrated walkthrough for Customers, Companies and Administrators |
| [docs/Test_Coverage_Report.md](docs/Test_Coverage_Report.md) | Test strategy, 152-test suite, requirement traceability and coverage tooling note |
| [docs/Security_Checklist_OWASP.md](docs/Security_Checklist_OWASP.md) | OWASP Top 10 (2021) review mapped to implemented controls and recommendations |
| [docs/UAT_Plan_SUS.md](docs/UAT_Plan_SUS.md) | User Acceptance Testing plan, role-based scenarios and System Usability Scale instrument |
| [docs/Proposal_Compliance_Check.md](docs/Proposal_Compliance_Check.md) | Requirement-by-requirement check of the project against the approved proposal |
| [docs/ProMart_report_balance.md](docs/ProMart_report_balance.md) | Report content covering modules, scoring rationale and further work |
| [docs/Interim_Report.md](docs/Interim_Report.md) | Interim project report |
| `Figures/` (sibling of the project folder) | UML and systems-analysis diagrams (use case, class, activity, sequence, state, ERD, DFD, deployment, RBAC, sitemap) |

## Scope and Known Limitations

- No external APIs, payment gateway, or production hosting are part of the agreed scope. Inquiry/reply notifications are delivered in-app only (no email). A welcome email is sent to **all** users who register (Company or Customer); configure SMTP in `.env` for production; uses `log` driver in development.
- Confidence scores are computed only from platform records (no external reviews), and are explained as such to users.
- Photos are stored on the local `public` disk (`storage/app/public`) rather than cloud object storage.
- The seeded dataset uses generated SVG logos and project photos for demonstration; real deployments should replace them with actual company media.

## License

This project was developed as an academic software engineering project. It is based on the Laravel framework (MIT License).
