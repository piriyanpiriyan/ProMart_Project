# ProMart.lk — Web-Based Construction and Engineering Service Marketplace Platform

**Module:** CS6004ES — Application Development  
**Project:** ProMart.lk — Construction & Engineering Service Marketplace  
**Coursework:** Coursework 2  
**Assignment no:** 00  
**Weighting:** 100% of the module mark  
**Deadline:** 3PM, Wednesday the 27th of October 2026  

**Group Members:**  
- Sasitharan Akilavan (LMU ID: 25045921)  
- Thangavelayutham Velkaja (LMU ID: 25045922)  
- Vimalananthan Youkapiriyan (LMU ID: 25045019)  

**Module Leader:** Mr. S.Gariharaganapathy  
**Student ID:** 25045019  

**Date:** 18.12.2026  

---

> *This header sheet should be attached to the work you submit. Academic Integrity means being honest in your academic work and your studies and making sure that you acknowledge the work of others and giving credit where you have used other people's ideas as part of presenting your arguments. Your assessment submissions must therefore always be entirely your own work, based on your own learning and appropriately referenced including how you have used Generative AI. The University regards the use of Generative AI applications by students to deceive to gain unfair advantage as academic misconduct. This usage includes: Plagiarism, where AI tools are used to generate output and ideas that are presented or submitted as if they were the student's own work, without proper citation or references. Where a complete assignment is created using Generative AI and represented as a student's own work, this will be regarded as contract cheating in the same way as commissioning an 'Essay Mill' or other third party to complete your work.*

**Signature:** ______________________  
**Date:** 18.12.2026  

---

# Table of Contents

Abstract ........................................................................................................................................ 3  
1. Introduction ........................................................................................................................... 4  
2. Objectives and Goals ............................................................................................................. 5  
   2.1 Overall Goal ................................................................................................................... 5  
   2.2 Objectives ....................................................................................................................... 6  
3. Requirement Analysis ........................................................................................................... 7  
   3.1 Functional Requirements ................................................................................................ 7  
   3.2 Non-Functional Requirements ........................................................................................ 10  
4. System Design ..................................................................................................................... 12  
   4.1 Architecture ................................................................................................................... 12  
   4.2 Database Design ............................................................................................................. 13  
   4.3 UML Diagrams ................................................................................................................ 14  
   4.4 Wireframes ...................................................................................................................... 15  
5. Implementation ..................................................................................................................... 16  
   5.1 Technology Stack ............................................................................................................ 16  
   5.2 Key Modules ..................................................................................................................... 17  
6. Testing ................................................................................................................................... 20  
   6.1 Test Plan .......................................................................................................................... 20  
   6.2 Test Cases ........................................................................................................................ 21  
7. Critical Appraisal .................................................................................................................. 30  
Team Confirmation ..................................................................................................................... 32  
Future Enhancements for the System ........................................................................................... 33  
Conclusion ................................................................................................................................... 35  
Github Link ................................................................................................................................... 36  
References ..................................................................................................................................... 37  

---

# Abstract

ProMart.lk is a web-based marketplace platform that connects customers in Sri Lanka with verified construction and engineering service providers. The system enables customers to discover companies, compare approved services and completed project portfolios, review evidence-based Trust Scores and Success Analysis, and send structured inquiries. Companies publish their profiles, service listings, project photos, and manage incoming inquiries through a status-based workflow. Administrators verify companies, moderate listings, manage users, and monitor all inquiries.

The platform is built using Laravel 13, PHP 8.5, MySQL/XAMPP, Bootstrap 5, and Blade templates. It features role-based access control for three user roles (Customer, Company, Administrator), in-app database notifications for inquiry and approval events, and a privacy-conscious registration flow with consent capture. All confidence measures are computed from the application's own database records — no external APIs, payment gateways, or third-party data sources are used.

The system was developed and tested using PHPUnit 12, achieving 152 passing tests with 864 assertions. User acceptance testing and SUS evaluation are documented in the project plan and pending participant execution.

---

# 1. Introduction

The construction and engineering services sector in Sri Lanka relies heavily on word-of-mouth referrals and informal networks, making it difficult for customers to find reliable, verified service providers. ProMart.lk addresses this gap by providing a centralised, web-based marketplace where customers can search, compare, and engage with verified construction and engineering companies.

The platform serves three distinct user roles:

- **Customers** — search verified companies, inspect profiles, projects and confidence scores, and send/track inquiries.
- **Companies** — publish company profiles, offer services (listings), showcase completed project portfolios with photos, and manage customer inquiries through a status workflow.
- **Administrators** — verify companies, approve listings, manage users, and monitor all inquiries.

Key features include a Trust Score (0–100) and Success Analysis computed from database records, role-based access control, in-app notifications, and a privacy-compliant registration process with consent capture. The application is server-rendered using Laravel Blade templates and Bootstrap 5, with MySQL as the production database and SQLite for automated testing.

---

# 2. Objectives and Goals

## 2.1 Overall Goal

To develop a fully functional, secure, and user-friendly web-based marketplace platform that connects customers with verified construction and engineering service providers in Sri Lanka, providing transparent confidence measures and structured inquiry management.

## 2.2 Objectives

1. Implement secure authentication and authorisation with role-based access control for Customers, Companies, and Administrators.
2. Enable company registration and profile creation with admin verification and approval workflow.
3. Allow companies to publish service listings and project portfolios with photo management.
4. Provide marketplace search and filtering over verified, active companies and approved services.
5. Implement inquiry submission, reply, and status tracking workflow between customers and companies.
6. Compute and display Trust Score and Success Analysis confidence measures from database records.
7. Deliver in-app notification services for inquiry, reply, status change, verification, and listing-approval events.
8. Provide administrator dashboards for verifying companies, approving listings, and managing users.
9. Ensure responsive UI using Bootstrap 5 across desktop and mobile devices.
10. Achieve comprehensive automated testing with unit, integration, and system-level coverage.
11. Capture user privacy consent at registration with a publicly accessible Privacy Notice.

---

# 3. Requirement Analysis

## 3.1 Functional Requirements

| ID | Requirement | Description |
|----|-------------|-------------|
| F1 | Secure authentication and authorisation | Registration/login/logout with bcrypt password hashing, session regeneration, CSRF protection, login throttling (5/min), registration throttling (10/min), and role-based middleware (`role:admin`, `role:company`). The Administrator role cannot be self-selected at registration. |
| F2 | Company registration and profiles | Company accounts can register and create a company profile (name, category, description, registration number, phone, website, address, city, logo). Profiles start unverified and pending admin approval. |
| F3 | Admin verification and approval | Administrators can verify/unverify companies and approve/unapprove service listings. Verification and approval decisions notify the company owner via in-app notification. |
| F4 | Service listings | Companies can create, edit, activate/deactivate, and delete service listings. New listings start pending admin approval and are visible publicly only when approved, active, and belonging to a verified, active company. |
| F5 | Project portfolio | Companies can manage completed projects with descriptions, locations, completion dates, and multiple photos. Photos are removed from disk when a project is deleted. |
| F6 | Marketplace search and filter | Public marketplace search over verified, active companies with free-text search (company name, description, city, service listing titles), category filter, city filter, name sorting, and pagination (9 per page). |
| F7 | Inquiry management | Customers can submit inquiries to verified, active companies (optionally attaching a service listing). Companies can view, reply to, close, and advance inquiries through permitted status transitions (`new → contacted → replied → solved → closed`). |
| F8 | Notification services | In-app database notifications are delivered when: a customer submits an inquiry (company owner notified), a company replies (customer notified with reply preview), an inquiry status changes or is closed (linked customer notified), and an administrator verifies/revokes a company or approves/unapproves a listing (company owner notified). Top-bar bell with unread badge, dropdown, and full `/notifications` page with mark-one/mark-all-as-read. Users can only read their own notifications. |
| F9 | Confidence measures | Trust Score (0–100) and Success Analysis computed from database records: verification, approved listings, completed projects, inquiry responsiveness, service offering, and market demand. |
| F10 | Privacy and consent | Public Privacy Notice page at `/privacy`. Registration requires a required consent checkbox. Consent timestamp stored in `users.consented_at`. |

## 3.2 Non-Functional Requirements

| ID | Requirement | Description |
|----|-------------|-------------|
| NF1 | Performance | Page load under 3 seconds on local development environment. Database queries optimised with eager loading and indexes. |
| NF2 | Scalability | Laravel pagination with query-string retention. Database designed with foreign keys and cascades for data integrity. |
| NF3 | Security | Role-based access control enforced server-side. CSRF protection on all state-changing forms. Passwords hashed with bcrypt. Admin self-deletion blocked. Cross-company resource access returns 403. |
| NF4 | Availability and Reliability | MySQL/MariaDB production database with migrations and seeders. SQLite for automated testing. Demo data seeded for consistent evaluation. |
| NF5 | Usability | Bootstrap 5 responsive UI. Flash messages for success/error feedback. Form validation with inline error messages. Pagination retains active filters. |

---

# 4. System Design

## 4.1 Architecture

ProMart.lk follows a standard Model-View-Controller (MVC) architecture within the Laravel framework:

- **Models** (`app/Models/`) — User, Company, Category, Listing, Project, ProjectPhoto, Inquiry. Define relationships, fillable attributes, casts, and business logic (e.g., `Inquiry::TRANSITIONS` status transition map, `Company::getLogoUrlAttribute()`).
- **Controllers** (`app/Http/Controllers/`) — Public (HomeController, MarketplaceController, SuccessRateController, RankingController), Auth (AuthController), Company (CompanyProfileController, Company\InquiryController, Company\ListingController, Company\ProjectController), Admin (Admin\CompanyController, Admin\ListingController, Admin\UserController, Admin\InquiryController), DashboardController, NotificationController.
- **Views** (`resources/views/`) — Blade templates with layouts, partials (sidebar, status actions), role-specific dashboards, notifications, and privacy notice.
- **Routes** (`routes/web.php`) — Public routes, guest throttled register/login, auth group with role-middleware-protected inquiry, company, admin, and notification routes.
- **Services** (`app/Services/`) — CompanyScoringService as the single source of truth for Trust Score and Success Analysis.
- **Notifications** (`app/Notifications/`) — Five database notification classes for inquiry, reply, status change, verification, and listing approval events.
- **Database** (`database/migrations/`, `database/seeders/`) — Migrations including status columns, project photos, notifications table, and user consent column. Seeders for categories, demo data, and inquiries.

## 4.2 Database Design

Core tables:

| Table | Key Columns | Relationships |
|-------|-------------|---------------|
| `users` | id, name, email, password, role, phone, consented_at, email_verified_at | hasOne company, hasMany inquiries |
| `companies` | id, user_id, category_id, company_name, slug, description, phone, registration_number, website, address, city, logo, is_verified, verified_at, is_active | belongsTo user, hasMany listings/projects/inquiries |
| `categories` | id, name, slug | hasMany companies/listings |
| `listings` | id, company_id, category_id, title, description, price, price_type, location, is_approved, is_active | belongsTo company/category, hasMany inquiries |
| `projects` | id, company_id, title, location, completion_date, description | belongsTo company, hasMany photos |
| `project_photos` | id, project_id, path | belongsTo project |
| `inquiries` | id, company_id, listing_id, user_id, name, email, phone, subject, message, reply, status | belongsTo company/listing/user |
| `notifications` | id, type, notifiable_type, notifiable_id, data, read_at, timestamps | morphs to users |

## 4.3 UML Diagrams

Diagrams stored in `docs/images/`:

- **Use case diagram** — Three actors (Customer, Company, Administrator) and their capabilities.
- **Site map** — Public and role-specific page structure.
- **Role-based access control** — Role routing to workspaces.
- **Listing state diagram** — Pending → Approved/Inactive → Deletion.
- **Inquiry state diagram** — new → contacted/replied/solved/closed transition workflow.

## 4.4 Wireframes

Wireframe designs for key screens are documented in the design documentation:

- Home page with hero search and featured companies
- Marketplace search with filters and pagination
- Company profile with services, projects, and inquiry form
- Service listing page with related services
- Customer dashboard with recent inquiries
- Company dashboard with inquiries, listings, projects
- Admin dashboard with pending companies/listings/inquiries
- Registration form with privacy consent
- Notifications bell dropdown and `/notifications` page
- Privacy Notice page

---

# 5. Implementation

## 5.1 Technology Stack

| Layer | Technology |
|-------|------------|
| Backend | PHP 8.5.9, Laravel 13.23.0 |
| Frontend | Blade templates, Bootstrap 5.3, Bootstrap Icons (CDN) |
| Database | MySQL 8 / MariaDB 10.4+ (production), SQLite `:memory:` (testing) |
| Testing | PHPUnit 12 |
| Web Server | XAMPP Apache / `php artisan serve` |
| Version Control | Git, GitHub (https://github.com/piriyanpiriyan/ProMart_Project.git) |

## 5.2 Key Modules

### Authentication (`AuthController`)
Unified registration and login for Customer and Company roles. Administrator role cannot be self-selected. Passwords hashed with bcrypt. Session ID regenerated on login. Login throttling (5 attempts/min) and registration throttling (10 attempts/min). Guest-only routes redirect authenticated users.

### Company Workspace
Profile creation/editing with logo upload, listing CRUD with approval defaults, project portfolio with photo management, and inquiry management with status workflow.

### Admin Workspace
Dashboard with pending/total counters, company verification/unverification, listing approval/unapproval, user management (with self-deletion guard), and inquiry viewing.

### Notifications (`NotificationController` + `app/Notifications/`)
Database-channel notifications with bell dropdown, unread badge, `/notifications` page, mark-one/mark-all-as-read, ownership enforcement (404 for other users' notifications), and relative-URL-only redirects.

### Confidence Layer (`CompanyScoringService`)
Trust Score (verification 30pts, approved listings 10pts each max 20, completed projects 15pts each max 30, responsiveness up to 20pts) and Success Analysis (five factors with growth momentum and future score clamping).

---

# 6. Testing

## 6.1 Test Plan

Tests run against an in-memory SQLite database configured in `phpunit.xml`, so they never touch the development database. Every feature test uses `RefreshDatabase`, building a fresh schema per test.

| Suite | Tests | Assertions | Result |
|-------|-------|------------|--------|
| Unit — `Tests\Unit` | 55 | 127 | All passed |
| Feature — `Tests\Feature` | 97 | 737 | All passed |
| **Total** | **152** | **864** | **All passed** |

Test classes:

| Test Class | Type | Tests | Assertions | Focus |
|------------|------|-------|------------|-------|
| `CompanyScoringServiceTest` | Unit | 25 | 89 | Trust Score and Success Analysis formulas, caps, labels, edge cases |
| `InquiryWorkflowTest` | Unit | 29 | 37 | Full transition matrix, terminal state, handled-status set |
| `ExampleTest` (Unit) | Unit | 1 | 1 | Framework smoke test |
| `HomeAndMarketplaceTest` | Feature | 21 | 142 | Home stats, search, filters, sorting, pagination, visibility |
| `AuthTest` | Feature | 15 | 92 | Registration (consent), login, validation, hashing, throttling, privacy page |
| `RoleAccessControlTest` | Feature | 10 | 114 | Guest redirects, role middleware, cross-company ownership, admin self-deletion |
| `InquiryJourneyTest` | Feature | 18 | 120 | Submission restrictions, replies, transitions, status UI |
| `CompanyWorkspaceTest` | Feature | 17 | 128 | Onboarding, profile, listings, projects/photos, dashboard counts |
| `NotificationsTest` | Feature | 16 | 141 | Notification triggers, payloads, recipient isolation, bell UI, mark-read, guest redirects |

## 6.2 Test Cases

Each test case below follows the format: Test ID, Description, Purpose, Input/Test Data, Expected Outcome, Actual Outcome, Status, Tested By, Proof Screenshot.

**TC01 — Customer Registration with Consent**

| Field | Details |
|-------|---------|
| Test ID | TC01 |
| Description | Customer registration with privacy consent |
| Purpose | Verify that a customer can register with consent and is auto-logged in |
| Input / Test Data | Name, email, password (min 8 chars), confirmation, role=customer, consent=1 |
| Expected Outcome | User created, `consented_at` stored, auto-login, redirect to dashboard |
| Actual Outcome | User created, consent timestamp stored, session active, redirect successful |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of registration success and dashboard] |

**TC02 — Registration Without Consent Rejected**

| Field | Details |
|-------|---------|
| Test ID | TC02 |
| Description | Registration without consent checkbox |
| Purpose | Verify that missing consent rejects registration with no user created |
| Input / Test Data | Name, email, password, confirmation, role=customer (no consent) |
| Expected Outcome | Validation error on `consent`, no user created, guest remains |
| Actual Outcome | `consent` error returned, `users` table empty, guest state maintained |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of consent validation error] |

**TC03 — Admin Role Rejected at Registration**

| Field | Details |
|-------|---------|
| Test ID | TC03 |
| Description | Self-selection of admin role |
| Purpose | Verify that `admin` role cannot be self-selected |
| Input / Test Data | Name, email, password, confirmation, role=admin, consent=1 |
| Expected Outcome | Validation error on `role`, no user created |
| Actual Outcome | `role` error returned, user not created |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of role validation error] |

**TC04 — New Inquiry Submission Notifies Company**

| Field | Details |
|-------|---------|
| Test ID | TC04 |
| Description | Inquiry notification to company owner |
| Purpose | Verify that submitting an inquiry creates a database notification for the company owner |
| Input / Test Data | Authenticated customer posts to `/inquiries` with valid company_id |
| Expected Outcome | Inquiry created with status `new`, `notifications` row for company owner, bell badge shows |
| Actual Outcome | Inquiry created, notification stored with title "New inquiry received", unread badge visible |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of bell dropdown with new inquiry notification] |

**TC05 — Company Reply Notifies Customer**

| Field | Details |
|-------|---------|
| Test ID | TC05 |
| Description | Reply notification to customer |
| Purpose | Verify that a company reply notifies the linked customer with reply preview |
| Input / Test Data | Company user posts reply to an inquiry |
| Expected Outcome | Status becomes `replied`, customer notification stored with reply preview |
| Actual Outcome | Status updated, `InquiryRepliedNotification` stored, customer bell shows unread |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of customer notification with reply preview] |

**TC06 — Status Change Notifies Customer**

| Field | Details |
|-------|---------|
| Test ID | TC06 |
| Description | Status change notification |
| Purpose | Verify that changing inquiry status notifies the linked customer |
| Input / Test Data | Company/admin patches inquiry status to `solved` |
| Expected Outcome | Status updated, `InquiryStatusChangedNotification` stored with new status |
| Actual Outcome | Status updated, notification stored, customer bell badge increments |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of status change notification] |

**TC07 — Company Verification Notifies Owner**

| Field | Details |
|-------|---------|
| Test ID | TC07 |
| Description | Admin verification notification |
| Purpose | Verify that admin verifying a company notifies the company owner |
| Input / Test Data | Admin patches `/admin/companies/{id}/verify` |
| Expected Outcome | `is_verified` toggled, `CompanyVerificationNotification` stored |
| Actual Outcome | Verification toggled, notification stored with "Company verified" title |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of verification notification] |

**TC08 — Listing Approval Notifies Owner**

| Field | Details |
|-------|---------|
| Test ID | TC08 |
| Description | Admin listing approval notification |
| Purpose | Verify that admin approving a listing notifies the company owner |
| Input / Test Data | Admin patches `/admin/listings/{id}/approve` |
| Expected Outcome | `is_approved` toggled, `ListingApprovalNotification` stored |
| Actual Outcome | Approval toggled, notification stored with "Listing approved" title |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of listing approval notification] |

**TC09 — Notification Ownership (404 for Other Users)**

| Field | Details |
|-------|---------|
| Test ID | TC09 |
| Description | Cross-user notification access |
| Purpose | Verify that a user cannot read another user's notification |
| Input / Test Data | User A attempts POST `/notifications/{id}/read` on User B's notification |
| Expected Outcome | HTTP 404, `read_at` unchanged |
| Actual Outcome | 404 returned, notification unread status preserved |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of 404 response] |

**TC10 — Mark All Notifications as Read**

| Field | Details |
|-------|---------|
| Test ID | TC10 |
| Description | Mark all read functionality |
| Purpose | Verify that mark-all clears all unread notifications |
| Input / Test Data | Authenticated user posts to `/notifications/read-all` |
| Expected Outcome | All notifications get `read_at`, unread count = 0 |
| Actual Outcome | All rows updated with `read_at`, badge cleared |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of cleared notification badge] |

**TC11 — Guest Redirect from Notification Routes**

| Field | Details |
|-------|---------|
| Test ID | TC11 |
| Description | Guest access to notifications |
| Purpose | Verify that guests are redirected to login from notification routes |
| Input / Test Data | Unauthenticated GET/POST to `/notifications` |
| Expected Outcome | Redirect to `/login` |
| Actual Outcome | 302 redirect to login route |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of redirect to login] |

**TC12 — Privacy Notice Page Public**

| Field | Details |
|-------|---------|
| Test ID | TC12 |
| Description | Privacy notice accessibility |
| Purpose | Verify that `/privacy` is publicly accessible |
| Input / Test Data | GET `/privacy` without authentication |
| Expected Outcome | HTTP 200, Privacy Notice content rendered |
| Actual Outcome | 200 returned, page content visible |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of privacy notice page] |

**TC13 — Role-Based Access Control**

| Field | Details |
|-------|---------|
| Test ID | TC13 |
| Description | Cross-role access restrictions |
| Purpose | Verify that customers/companies/admins cannot access other roles' routes |
| Input / Test Data | Authenticated user attempts routes of other roles |
| Expected Outcome | 403 for unauthorised role routes, 200 for own role routes |
| Actual Outcome | Correct 403/200 responses per role matrix |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of 403 error page] |

**TC14 — Inquiry Status Transition Enforcement**

| Field | Details |
|-------|---------|
| Test ID | TC14 |
| Description | Valid and invalid status transitions |
| Purpose | Verify that only permitted transitions are allowed server-side |
| Input / Test Data | PATCH `/inquiries/{id}/status` with various status values |
| Expected Outcome | Valid transitions succeed, invalid rejected with status unchanged |
| Actual Outcome | Transition map enforced, 11 invalid transitions rejected |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of transition error message] |

**TC15 — Trust Score Calculation**

| Field | Details |
|-------|---------|
| Test ID | TC15 |
| Description | Trust Score formula correctness |
| Purpose | Verify Trust Score computation with caps and labels |
| Input / Test Data | Company with verified status, listings, projects, inquiries |
| Expected Outcome | Score 0–100 with correct label (New/Unverified, Moderate, Trusted, Highly Trusted) |
| Actual Outcome | Score computed within bounds, label matches threshold |
| Status (Pass/Fail) | Pass |
| Tested By | Vimalananthan Youkapiriyan |
| Proof Screenshot | [Screenshot of ranking page with scores] |

---

# 7. Critical Appraisal

Within the ProMart.lk system, I (Vimalananthan Youkapiriyan) was responsible for developing the Notification Services, Privacy Consent, and overall project integration. I implemented features that allow in-app database notifications for inquiry submission, company replies, status changes, company verification, and listing approvals. My responsibilities included creating the `notifications` migration, five notification classes, the `NotificationController`, bell dropdown UI with unread badge, the `/notifications` page, ownership enforcement, and the privacy notice page with consent checkbox and `consented_at` timestamp.

During development, I addressed several challenges, including ensuring notification payload data integrity, enforcing notification ownership (404 for cross-user access), validating relative-only redirect URLs for notification opens, integrating consent validation into registration, and updating existing test suites to include the consent field. Resolving these issues improved my debugging, analytical thinking, and problem-solving abilities. I also gained practical experience in Laravel's notification system, database migrations, Blade templating, and comprehensive feature testing.

This project helped me understand the importance of user privacy and consent in web applications, secure notification delivery, and role-based access control. Collaborating with other team members strengthened my communication and teamwork skills. Overall, my contribution enhanced the reliability and usability of ProMart.lk by providing effective notification services and privacy-compliant registration. This experience increased my confidence in developing secure, maintainable, and user-friendly software applications.

---

# Team Confirmation

We, the members of the ProMart.lk project team, confirm that each member has completed the assigned tasks truthfully and contributed to the success of the project:

- **Sasitharan Akilavan (Project Leader)** — Responsible for the frontend and backend design and coding of the core marketplace modules, including company profiles, service listings, and marketplace search.
- **Thankavelayutham Velkaja** — Responsible for the engagement and administration modules, including inquiry management, notifications, progress tracking, providers, settings, and admin workspaces.
- **Vimalananthan Youkapiriyan** — Responsible for the notification services, privacy consent, scoring service integration, testing, and documentation.

All team members agree that the above contributions are accurate and were completed in a timely and responsible manner, leading to the successful delivery of the project.

---

# Future Enhancements for the System

1. **Customer Experience**
   - AI-Based Service Recommendations: Integrate AI to analyze user inquiry history and provide personalised company and service suggestions.
   - Dynamic Project Tracking and Gamification: Introduce achievement badges, project milestones, and progress tracking to motivate consistent platform usage.
   - Calendar Integration: Connect with Google Calendar and Outlook to manage appointment schedules with reminders.
   - Video Consultation Previews: Provide virtual meeting integration for initial consultations with service providers.

2. **Company Tools**
   - AI-Powered Analytics Dashboard: Provide companies with insights into inquiry volume, response rates, and customer engagement trends.
   - Automated Scheduling and Reminders: Automate appointment scheduling, reminders, cancellations, and rescheduling through email and SMS.
   - Smart Client Engagement Campaigns: Introduce personalised messages, promotional campaigns, and automated follow-ups to improve client retention.
   - Vendor and Partner Management: Add features to manage subcontractors, equipment suppliers, and partner businesses.

3. **Admin Features**
   - Fraud and Anomaly Detection: Use algorithms to identify suspicious activities, fake accounts, and unusual usage patterns.
   - AI Chatbot Support: Implement a chatbot to answer frequently asked questions and assist with basic platform navigation.
   - Role-Based Access with Audit Trails: Strengthen security by maintaining logs of important system activities and administrator actions.

4. **Payments and Security**
   - Multiple Payment Gateways: Support secure online payments for service deposits and milestone payments.
   - Escrow and Subscription Management: Introduce secure recurring billing and payment holding until agreed services are delivered.
   - Blockchain Certificates: Explore blockchain technology to issue verifiable completion certificates and credentials.

5. **Mobile and Cloud Enhancements**
   - Mobile Application (iOS and Android): Develop dedicated mobile applications for accessing services, tracking inquiries, and receiving real-time notifications.
   - Cloud-Native Scalability: Migrate the backend to scalable cloud infrastructure and consider microservices to support increasing user demand.

6. **Other Innovative Features**
   - AI Sentiment Analysis of Feedback: Analyse customer reviews and feedback to identify satisfaction levels and areas requiring improvement.
   - Smart Equipment Selection with Heatmaps: Introduce interactive maps showing service provider availability and coverage areas.
   - Voice Assistant Integration: Enable users to search for services and track inquiries through voice assistants.

---

# Conclusion

The development of the ProMart.lk system demonstrated the team's ability to design, develop, and test a comprehensive construction and engineering service marketplace platform. The system was created to address the needs of customers, companies, and administrators by providing a centralised solution for discovering verified service providers, managing service listings and project portfolios, and handling structured inquiries.

The successful implementation of key features — including user registration and login with privacy consent, role-based access control, company verification and listing approval, inquiry submission and status tracking, in-app notifications, and Trust Score/Success Analysis confidence measures — contributed to the overall effectiveness of the system. Notification and privacy features further improved its practicality for managing daily marketplace activities.

In addition to the technical outcomes, the project provided valuable experience in teamwork, project planning, system design, database management, full-stack development, and problem-solving. Each team member contributed to specific modules, including core marketplace functionality, inquiry management, notification services, and testing. Effective task allocation and collaboration helped the team complete the project in an organised and responsible manner.

ProMart.lk provides a foundation for an integrated construction and engineering service marketplace that can be expanded to meet future requirements. Although the current system addresses essential management needs, further improvements could include mobile application development, AI-powered recommendations, advanced analytics, and enhanced payment facilities. These future enhancements would strengthen the system's functionality, accessibility, scalability, and long-term usefulness for customers, companies, and administrators.

---

# Github Link

https://github.com/piriyanpiriyan/ProMart_Project.git

---

# References

Agrahari, M. (2020). Introduction to Object Oriented Programming Concepts in C#. [online] C-sharpcorner.com. Available at: https://www.c-sharpcorner.com/UploadFile/mkagrahari/introduction-to-object-oriented-programming-concepts-in-C-Sharp/ [Accessed 18 Oct. 2026].

Bootstrap. (n.d.). Bootstrap 5 Documentation. [online] getbootstrap.com. Available at: https://getbootstrap.com/docs/5.3/ [Accessed 15 Dec. 2026].

Dot Net Tutorials. (n.d.). ASP.NET MVC Tutorial For Beginners and Professionals. [online] Available at: https://dotnettutorials.net/course/asp-dot-net-mvc-tutorials/ [Accessed 9 Oct. 2026].

Grorapid Labs (2024). What Is System Analysis? — Steps, Importance & Implementation | GroRapid Labs. [online] www.grorapidlabs.com. Available at: https://www.grorapidlabs.com/blog/what-is-system-analysis-steps-importance-implementation [Accessed 22 Oct. 2026].

Jain, P. (2025). What Is Data Collection: Methods, Types, Tools, and Techniques. [online] Simplilearn. Available at: https://www.simplilearn.com/what-is-data-collection-article [Accessed 12 Oct. 2026].

Laravel. (n.d.). Laravel 13 Documentation — Notifications. [online] laravel.com. Available at: https://laravel.com/docs/notifications [Accessed 16 Dec. 2026].

Landau, P. (2025). What Is Project Scope? Scope Management Steps, Tips & Tools. [online] ProjectManager. Available at: https://www.projectmanager.com/blog/project-scope [Accessed 25 Oct. 2026].

Oracle. (n.d.). MySQL 8.0 Reference Manual. [online] dev.mysql.com. Available at: https://dev.mysql.com/doc/refman/8.0/en/ [Accessed 16 Dec. 2026].

Scribd. (n.d.). The Main Objectives of Preliminary Analysis Is To Identify The Customer | PDF | Feasibility Study | Cost–Benefit Analysis. [online] Available at: https://www.scribd.com/document/180426532/The-main-objectives-of-preliminary-analysis-is-to-identify-the-customer-doc [Accessed 7 Oct. 2026].

Synopsys (2019). What Is the Software Development Life Cycle (SDLC) and How Does It Work? | Synopsys. [online] Synopsys.com. Available at: https://www.synopsys.com/glossary/what-is-sdlc.html [Accessed 15 Oct. 2026].

Testsigma Blog (2023). Test Plan vs Test Case | Top Key Differences. [online] Available at: https://testsigma.com/blog/test-plan-vs-test-case/ [Accessed 20 Oct. 2026].

tryqa.com (n.d.). What is Incremental Model — Advantages, Disadvantages and When to Use It? [online] Available at: https://tryqa.com/what-is-incremental-model-advantages-disadvantages-and-when-to-use-it/ [Accessed 11 Oct. 2026].

www.javatpoint.com (n.d.). Software Engineering | Object Oriented Design — javatpoint. [online] Available at: https://www.javatpoint.com/software-engineering-object-oriented-design [Accessed 23 Oct. 2026].
