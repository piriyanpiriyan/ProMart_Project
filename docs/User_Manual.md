# ProMart.lk — User Manual

**Version:** Final submission (Laravel 13 build)
**Audience:** Customers, Company representatives and Platform Administrators

This manual explains how to use every feature of ProMart.lk. Each role has its own chapter; the diagrams illustrate the overall system and the inquiry workflow.

---

## Contents

1. [About ProMart.lk](#1-about-promartlk)
2. [Getting Started (All Roles)](#2-getting-started-all-roles)
3. [Customer Guide](#3-customer-guide)
4. [Company Guide](#4-company-guide)
5. [Administrator Guide](#5-administrator-guide)
6. [Understanding Trust Score and Success Analysis](#6-understanding-trust-score-and-success-analysis)
7. [Inquiry Status Reference](#7-inquiry-status-reference)
8. [Demo Accounts and Quick Reference](#8-demo-accounts-and-quick-reference)
9. [Frequently Asked Questions and Troubleshooting](#9-frequently-asked-questions-and-troubleshooting)

---

## 1. About ProMart.lk

ProMart.lk is a marketplace for construction and engineering services in Sri Lanka. It serves three roles:

| Role | What they can do |
|---|---|
| **Customer** | Search verified companies, inspect profiles, projects and confidence scores, and send/track inquiries. |
| **Company** | Publish a company profile, offer services (listings), showcase completed projects with photos, and manage customer inquiries. |
| **Administrator** | Verify companies, approve listings, manage users and monitor all inquiries. |

![Use case diagram](images/use_case.png)

*Figure 1 — Use case diagram showing the three actors and their capabilities.*

The site map is summarised below:

![Site map](images/fig_sitemap.png)

*Figure 2 — Site map of public and role-specific pages.*

Access control is enforced on the server by role middleware (`role:admin` / `role:company`), so pages from another role's workspace cannot be opened by typing their URL.

![Role-based access control](images/rbac.png)

*Figure 3 — Role-based access control: each authenticated user is routed to the workspace of their role.*

---

## 2. Getting Started (All Roles)

### 2.1 The public site

Open the application address (for example `http://127.0.0.1:8000`). The top navigation bar is available to everyone:

- **Home** — hero search box, category list, featured verified companies and latest services.
- **Find Companies** — full marketplace search with filters.
- **Top Companies** — Trust Score leaderboard.
- **Success Rates** — Success Analysis overview and per-company analysis.

### 2.2 Registering an account

1. Click **Register** in the top-right of the navigation bar.
2. Complete the form:
   - **Name**, **Email**, **Phone** (optional) and **Password** (minimum 8 characters, entered twice).
   - **Account Type**: choose **Customer** or **Company**. The Administrator role cannot be self-selected.
   - Tick the consent checkbox confirming you agree to the **Privacy Notice** (the link opens `/privacy` in a new tab). Registration is rejected if this box is not ticked, and the time you consented is stored on your account.
3. Click **Register**. You are logged in automatically and taken to your dashboard.
   - If you registered as a **Company**, a welcome email is sent to your email address (in development, emails are written to the log file; configure SMTP in `.env` for production).

> A company account does not yet have a public profile. After registering as a Company, your dashboard opens the **Create Your Company Profile** form (see [Section 4.1](#41-create-your-company-profile-onboarding)).

### 2.3 Logging in and out

1. Click **Login**, enter your **Email** and **Password** and press **Login**.
   - Optionally tick **Remember me** on your own device only.
2. The system routes you to your role dashboard: Customer, Company or Admin.
3. To log out, click your name in the top-right and choose **Logout**.

If the email or password is wrong, the form shows *"The provided credentials do not match our records."* Nothing else is disclosed about which field was incorrect.

### 2.4 Navigation and flash messages

- After login, a left sidebar lists the pages available for your role on tablet/desktop screens. The top navigation bar remains visible on all screen sizes.
- Successful actions show a green flash message in the top-right (e.g. *"Service listing created and submitted for admin approval."*); errors appear in red. These flash messages disappear after a few seconds or can be dismissed with the × button.
- Validation errors appear next to the relevant field, and previously entered values are preserved where applicable.
- **Notifications bell:** when signed in, a bell icon appears in the top navigation bar. A small badge shows the number of unread notifications (capped at *99+*). Click the bell to see your five most recent unread notifications, use **Mark all read**, or choose **View all notifications** to open the full list at `/notifications`. Clicking a notification marks it read and takes you to the relevant page. Notifications are delivered inside the platform only (no email is sent).

---

## 3. Customer Guide

![Customer sequence of an inquiry](images/sequence_inquiry.png)

*Figure 4 — Sequence of a typical customer journey: search → profile → inquiry → reply.*

### 3.1 Customer dashboard

After logging in, the customer dashboard shows:

- **Verified Companies**, **Available Services** and **My Inquiries** counters.
- **Browse by Category** cards linking to filtered marketplace results.
- **My Recent Inquiries** — your five most recent inquiries with their status badges.
- **Find Companies** button leading to the marketplace.

### 3.2 Searching the marketplace

1. Click **Find Companies** (or use the search box on the Home page).
2. On the marketplace page you can combine:
   - **Keyword** — matches company name, description, city, or a service listing's title/description.
   - **Category** — limits results to one service category.
   - **City** — free-text match on the company's city (e.g. `Colombo`, `Jaffna`).
   - **Sort** — default relevance (verified first, newest profiles) or **Name (A–Z)**.
3. Click **Search**. The sidebar form keeps your filters in every pagination link.
4. Results are shown nine per page. Use the pagination links below the cards to move between pages.

Only **verified and active** companies are listed. Each card displays the company name, category, city, number of approved services, verification badge and Trust Score bar. If nothing matches, the page displays *"No companies match your search"*; clear the filters and try a broader keyword.

### 3.3 Viewing a company profile

Click a company card to open its public profile (`/companies/{slug}`):

| Section | What you will find |
|---|---|
| Header | Company name, category, city, verification badge, logo and a short description |
| About Us | Full company description |
| Contact Information | Phone, website (if provided), address and city |
| Services & Listings | Every **approved** service listing; click a service to open its detail page |
| Project Portfolio | Completed projects with location, completion date and a photo carousel (click a photo to view it in the lightbox) |
| Company Trust | The Trust Score bar, its label and a **View Success Analysis** button |
| Send an Inquiry | Inquiry form (or a login prompt with a **Create Account** button if you are not logged in) |

Unverified, inactive or non-existent companies return a "Not Found" page.

### 3.4 Submitting an inquiry

1. Sign in as a Customer and open the company profile (or a service listing page).
2. In the **Send an Inquiry** card fill in:
   - **Subject** (optional) — e.g. *House construction quote*.
   - **Phone** — pre-filled from your profile; editable.
   - **Message** — describe the project, location, preferred timeline and budget if known.
3. Click **Send Inquiry**. Your name and email are taken from your account automatically.
4. The inquiry is saved with status **new** for that company only, and you are returned to the same page with a confirmation message.

From a listing page (**Request this Service**), the form also attaches the service listing to the inquiry so the company knows which service you asked about. Guests cannot submit inquiries: the form is replaced by a prompt to log in or create an account, and any direct POST by a guest is redirected to the login page.

**Rules enforced by the platform:**

- The target company must be verified and active.
- A selected service listing must belong to that company and be approved and active.
- You cannot set or inject a status such as `closed`; every new inquiry starts as **new**.

### 3.5 Tracking your inquiries

Open **Dashboard** from the navigation bar. **My Recent Inquiries** lists the latest five inquiries with company name, subject and current status (**new**, **contacted**, **replied**, **solved** or **closed**). The **My Inquiries** counter shows the total number you have submitted.

Replies from the company are stored with the inquiry and represent the platform's record of the exchange (no email is sent). When the company replies, changes the status (for example to **solved**) or closes your inquiry, you receive an in-app notification: the top-bar bell shows an unread badge, and you can open the notification from the bell menu or from **Notifications** (`/notifications`) to return to your dashboard. To send a follow-up, submit a new inquiry referencing the original subject.

### 3.6 Comparing companies (Top Companies and Success Rates)

- **Top Companies** (`/companies/ranking`) ranks every company from highest to lowest Trust Score (0–100), with rank tier badges, verified status, approved-listing counts, responsiveness percentage and the score bar. The explanation card at the bottom of the page shows the exact weights.
- **Success Rates** (`/companies/success`) shows the average current and predicted future score across all companies, the top performers, a bar chart projection for every company and a table of per-company scores with an **Analyze** button.
- **Analyze** opens a per-company Success Analysis page with the current success rate, predicted future success, growth score, market position/rank among all companies, a factor breakdown (verification, service offering, completed works, responsiveness, market demand), an SVG radar chart, an automatic summary sentence and the fastest-growing performance figure.

If the platform has no companies yet, these pages still load and show an empty state (*"No companies yet"*) instead of an error.

---

## 4. Company Guide

### 4.1 Create your company profile (onboarding)

1. Register a **Company** account (or log in with an existing one that has no profile). The dashboard displays **Create Your Company Profile**.
2. Complete the form:
   - **Company Name** (required) — a URL slug is generated automatically.
   - **Category** (required) — e.g. *General Contracting*, *Civil Engineering*, *Electrical Services*.
   - **Phone** (required).
   - **Registration Number** (optional) — business registration number.
   - **Website** (optional, must be a valid URL including `https://`; both `https://example.com` and a bare domain are linked correctly on your public profile).
   - **City** (required) and **Address** (required).
   - **Company Description** (required, up to 5000 characters) — explain your services and experience.
   - **Logo** (optional, image up to 2 MB) — stored in `storage/app/public/logos`.
3. Click **Save Company Profile**. The profile is saved as **unverified** (pending admin approval) and you are returned to your dashboard, which now shows the company workspace with a *"Pending verification"* badge.

You cannot make yourself verified; only an Administrator can do that.

### 4.2 Company dashboard

The dashboard shows your company details, verification state and counters for listings, pending listings, projects and total/new inquiries, plus a **Recent Inquiries** list and an **Edit Profile** button.

### 4.3 Editing your profile

Choose **My Profile** in the sidebar (or **Edit Profile** on the dashboard). Update any field and click **Update Profile**. Your public slug does not change when you rename the company, so existing shared links keep working.

### 4.4 Managing service listings

Select **Service Listings** in the sidebar. Every listing card shows its approval and active status: **Pending** (amber), **Approved** or **Inactive**.

#### Create a listing

1. Click **New Listing**.
2. Fill in:
   - **Title** (required) — e.g. *House Construction Service*.
   - **Category** (required).
   - **Description** (required, up to 5000 characters).
   - **Price** (optional, numeric, zero or greater; leave empty for negotiable).
   - **Price Type** — Fixed price, Per hour, Per project or Negotiable.
   - **Location** (required) — e.g. Colombo.
3. Click **Submit Listing**. The listing is created with status **Pending**; it only becomes publicly visible after an Administrator approves it. You cannot approve your own listing by sending extra fields.

#### Edit a listing

Click the pencil button on a listing, change the fields and click **Update Listing**. You can only edit listings that belong to your own company; other companies' listings return 403.

#### Activate / deactivate

Use the pause/play button to hide or restore a listing without deleting it. Inactive listings never appear in the public marketplace, even if approved.

#### Delete

Use the trash button and confirm. Deletion is permanent.

![Listing state diagram](images/fig_state_listing.png)

*Figure 5 — Listing lifecycle: pending approval, approved/active, inactive and deletion.*

### 4.5 Managing your project portfolio

Select **Projects** in the sidebar.

1. In **Add a Project** provide:
   - **Project title** (required),
   - **Location** (optional),
   - **Completion date** (optional date picker),
   - **Description** (optional, up to 5000 characters),
   - **Photos** (optional, multiple JPG, JPEG, PNG or WebP image files, each up to 4 MB).
2. Click **Add Project**. Photos are stored under `storage/app/public/project-photos/{project-id}` and shown on your public profile in a carousel with a lightbox.
3. To remove a project, click the trash button in **Portfolio Projects**. The project's photo files and database rows are deleted with it.

If you upload an invalid file type (for example a PDF) validation rejects it with an error next to the photos field.

### 4.6 Handling customer inquiries

Select **Inquiries** in the sidebar to see inquiries sent to your company only, with customer name, subject, date and status badge. A bell badge in the top bar alerts you when a customer sends a new inquiry; click the notification (or **View all notifications**) to open the inquiry. Click **View** in the list to open any inquiry.

On the inquiry page you see the customer's contact details, subject, message and, if you already replied, your response. The **Update Status** dropdown beside the Message heading lists only the allowed next transitions for the current status.

**Reply**

1. Type your reply in **Respond to Inquiry**.
2. Click **Send Reply**. The reply is saved, the status changes to **replied**, the customer sees it on their dashboard record, and the customer receives an in-app notification with a short preview of your reply.

Replies are accepted while the inquiry is `new`, `contacted` or `replied`; once an inquiry is `solved` or `closed` the reply form disappears and the platform refuses a reply.

**Advance the status**

Use **Update Status** and choose one of the offered options, for example:

| Current status | Options offered |
|---|---|
| new | Mark as Contacted, Mark as Solved, Mark as Closed |
| contacted | Mark as Replied (by sending a reply), Mark as Solved, Mark as Closed |
| replied | Mark as Solved, Mark as Closed |
| solved | Mark as Closed |
| closed | *(no further transitions)* |

**Close an inquiry**

Click **Mark as Closed** below the reply form, or choose it from **Update Status**. A closed inquiry is terminal; it cannot be reopened, replied to or changed again. Invalid jumps (for example `new → replied` without sending a reply, or `closed → solved`) are rejected by the server with an error message and the status is unchanged.

![Inquiry state diagram](images/fig_state_inquiry.png)

*Figure 6 — Inquiry status workflow.*

> Note: the `replied` status is normally reached by sending a reply (**Send Reply**). The status update endpoint intentionally does not allow manually selecting `replied` from `new`.

---

## 5. Administrator Guide

Administrator accounts cannot be registered from the public site; they are created by seeding or by another administrator/database operator. Sign in with an Administrator account to reach the Admin Dashboard.

The admin sidebar provides: **Dashboard**, **Companies**, **Listings**, **Users** and **Inquiries**.

### 5.1 Admin dashboard

The dashboard displays counters for pending/total companies, pending/total listings and new/total inquiries, along with the **Latest Company Registrations** and **Latest Inquiries** lists for quick triage.

### 5.2 Verifying and managing companies

Open **Companies**.

- Use the search box to find a company by name, and the status filter (if shown) to view pending or verified companies.
- Each row provides:
  - **Verify / Unverify** — toggles verification. Verifying sets `verified_at` to now; unverifying clears it. The company owner receives an in-app notification either way (*Company verified* or *Verification revoked*).
  - **Deactivate / Activate** — hides or restores the company from public view.
  - **Delete** (trash) — removes the company record.
- Click the company name to open the detail view, where you can read the profile, see received inquiries and listings, and use the **Approve / Verify**, **Revoke Verification**, **Deactivate/Activate** and **Delete Company** buttons.

**Effect of verification:** a company appears in the marketplace, featured sections and its public profile only when it is both **verified** and **active**. Newly registered companies start unverified and pending. The ranking and Success Analysis pages include all registered companies (unverified companies simply score lower), so a newly created company can already be tracked there. Deactivating a company hides it from the marketplace, home page and public profile; its listings are hidden from the marketplace and listing pages simultaneously.

### 5.3 Approving listings

Open **Listings**. Listings can be filtered by status (pending, approved or all) and paginated.

- **Approve / Unapprove** toggles the listing's approval flag and sends the company owner an in-app notification (*Listing approved* or *Listing approval removed*).
- **View** (eye) opens the public listing page when it is publicly visible.
- **Delete** removes the listing.

A listing is publicly visible only when it is **approved**, **active** and belongs to a **verified, active** company. Companies set their own active flag via **Service Listings → pause/play**.

### 5.4 Managing users

Open **Users** to search users by name. The list shows each user's name, email, role and joined date. Click the trash button to delete a user, except your own account — the platform blocks self-deletion with an error to prevent locking the platform out of its last administrator.

Deleting a user is permanent. Deleting a company-role user also deletes the linked company profile and, through database cascades, its listings, projects, project photos and received inquiries. Deleting a customer keeps the inquiries they sent (the customer reference is set to null).

### 5.5 Viewing inquiries

Open **Inquiries** to view every inquiry across the platform with customer name, company, subject, status and date. You can also use **Update Status** on any inquiry to move it through the permitted transitions (the same transition rules as companies apply); administrators do not have a reply form on this screen.

---

## 6. Understanding Trust Score and Success Analysis

Both measures are calculated in `App\Services\CompanyScoringService` from database records only. No external reviews or APIs are used — a disclosed limitation of the platform.

### 6.1 Trust Score (0–100)

| Factor | Data source | Points |
|---|---|---|
| Verified company | `companies.is_verified` | 30 |
| Approved listings | count of approved listings | 10 each, max 20 |
| Completed projects | count of projects | 15 each, max 30 |
| Responsiveness | inquiries with status `replied`, `solved` or `closed` ÷ all inquiries | up to 20 (proportional) |

The total is rounded and capped at 100.

| Score | Label | Colour |
|---|---|---|
| 80–100 | Highly Trusted | Green |
| 60–79 | Trusted | Blue |
| 40–59 | Moderate | Amber |
| 0–39 | New / Unverified | Red |

### 6.2 Success Analysis

| Factor | Data source | Maximum points |
|---|---|---|
| Verification & trust | verified company | 25 |
| Service offering | approved listings (full marks at 5) | 15 |
| Completed works | projects (full marks at 3) | 20 |
| Responsiveness & leads | handled ÷ total inquiries × 25 | 25 |
| Market demand | inquiries (full marks at 4) | 15 |

- **Current Success Rate** = rounded sum of the factors, capped at 100.
- **Growth momentum** = responsiveness × 50 + 25 (if verified) + 10 per project (max 20) − 10, clamped between −30 and +45.
- **Predicted Future Success** = current score + growth, clamped between 5 and 100.

Summary label: **Expanding** (future ≥ 80), **Stable** (≥ 60), **Developing** (≥ 40) or **At risk** (below 40).

**Ranking page** uses the same Trust Score, ordered by score then approved listings then name. Top 3 ranks are shown as the top tier, ranks 4–7 as mid tier, the rest as base tier.

---

## 7. Inquiry Status Reference

| Status | Meaning | Who can set it |
|---|---|---|
| **new** | Just submitted by a customer | System on submission |
| **contacted** | Company has acknowledged the customer | Company/Admin via Update Status |
| **replied** | Company sent a reply | Company via **Send Reply** (or admin status update where valid) |
| **solved** | Company considers the request resolved | Company/Admin via Update Status |
| **closed** | Terminal status; no further changes | Company/Admin via Update Status or Mark as Closed |

**Allowed transitions**

| From \ To | contacted | replied | solved | closed |
|---|---|---|---|---|
| new | ✔ | ✘ | ✔ | ✔ |
| contacted | ✘ | ✔ *(via Send Reply; also listed in the dropdown)* | ✔ | ✔ |
| replied | ✘ | ✘ | ✔ | ✔ |
| solved | ✘ | ✘ | ✘ | ✔ |
| closed | ✘ | ✘ | ✘ | ✘ |

Handled inquiries (counting toward responsiveness) are those with status `replied`, `solved` or `closed`.

---

## 8. Demo Accounts and Quick Reference

After running `php artisan migrate --seed`, the following accounts are available. **Password for all accounts: `password`.**

| Role | Email |
|---|---|
| Administrator | `admin@promart.lk` |
| Customer | `customer@promart.lk` |
| Company (verified) | `lankabuild-contractors@promart.lk` |
| Company (verified) | `metro-engineering-solutions@promart.lk` |
| Company (verified) | `ceylon-electrical-works@promart.lk` |
| Company (verified) | `aquaflow-plumbing-co@promart.lk` |
| Company (verified) | `dilbuild-materials@promart.lk` |
| Company (verified) | `greenscape-landscaping@promart.lk` |
| Company (verified) | `jaffna-civil-works@promart.lk` |
| Company (verified) | `northern-electricals@promart.lk` |
| Company (verified) | `nallur-building-materials@promart.lk` |
| Company (verified) | `thilaka-plumbing-sanitation@promart.lk` |
| Company (pending) | `elegant-interiors@promart.lk` |
| Company (pending) | `northpoint-architecture@promart.lk` |
| Company (pending) | `vanni-construction-co@promart.lk` |

Useful URLs:

| Page | URL |
|---|---|
| Home | `/` |
| Marketplace search | `/marketplace` |
| Company profile | `/companies/{slug}` e.g. `/companies/lankabuild-contractors` |
| Service listing | `/listings/{slug}` |
| Top Companies (ranking) | `/companies/ranking` |
| Success Analysis overview | `/companies/success` |
| Per-company Success Analysis | `/companies/{id}/success` |
| Login / Register | `/login`, `/register` |
| Privacy Notice | `/privacy` |
| Dashboard | `/dashboard` |
| Notifications | `/notifications` |
| Company workspace | `/company/profile`, `/company/listings`, `/company/projects`, `/company/inquiries` |
| Admin workspace | `/admin/companies`, `/admin/listings`, `/admin/users`, `/admin/inquiries` |

All rate labels and weights are also shown in-app in the **How the score is calculated** and **How success is measured** panels on the ranking and success overview pages.

---

## 9. Frequently Asked Questions and Troubleshooting

**I registered as a company — why can't customers see my profile?**
New companies are saved as unverified. An Administrator must click **Verify** on the company (Admin → Companies). The company must also remain active.

**Why is my listing not visible in the marketplace?**
A listing must be approved by an Administrator, marked active, and belong to a verified and active company. Check the status badges on **Service Listings** and ask the administrator to approve pending listings.

**Why can't I reply to an inquiry?**
Replies are only allowed while the status is `new`, `contacted` or `replied`. An inquiry that is `solved` or `closed` is read-only. If you need to continue the conversation, ask the customer to submit a new inquiry.

**I see a "403 — You do not have permission to access this page" error.**
You are logged in with a role that cannot access that workspace (for example a Customer opening `/admin/companies`) or you are trying to edit another company's listing, project or inquiry. Log in with the correct role/account.

**Why was I redirected to the login page?**
Guest users can view the public site, but `/dashboard`, `/company/...`, `/admin/...`, submitting inquiries and all update actions require login.

**The "Update Status" menu is missing.**
The menu is hidden when no further transition is possible (status `closed`) or when no transitions apply. The status badge next to the message always shows the current state.

**Why does the inquiry form say "Please login to send an inquiry"?**
Inquiry submission is limited to authenticated users. Use the **Login** or **Create Account** link in the card on a listing page, or log in and reopen the company profile.

**Can I recover a deleted listing/project/company?**
No — deletions are permanent. Take a database backup before maintenance (see the Deployment Guide).

**Where can I read the privacy notice, and is consent required?**
The Privacy Notice is always available at `/privacy` and is linked from every page footer and from the registration form. Registration requires ticking the consent checkbox; the time of consent is stored with your account. For data correction/deletion requests, contact the platform administrator.

**I can't see the notification bell or unread badge.**
The bell only appears when you are signed in. If you have no unread notifications the badge is hidden, and the bell menu shows *"No unread notifications."* Open **View all notifications** to review older items. You can only open or mark your own notifications as read.

**Are emails sent when an inquiry is submitted or replied to?**
No. External email/SMS delivery is outside the project scope. Instead, the platform sends **in-app notifications** (top-bar bell and `/notifications`) to the company when an inquiry arrives, to the customer when a company replies or changes/closes an inquiry, and to companies when an administrator verifies them or approves a listing. All communication is recorded and viewed inside the platform dashboards.

**Is a welcome email sent when I register as a Company?**
Yes. When you register with the **Company** account type, a welcome email is sent to your email address. In development, emails are written to the log file (`storage/logs/laravel.log`); configure SMTP in `.env` for production. Customer registrations do not receive a welcome email.

**How do I reset the demo data?**
Run `php artisan migrate:fresh --seed`. **Warning: this erases all existing data** and is intended for development/demonstration only.
