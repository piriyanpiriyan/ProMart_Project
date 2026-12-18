# CS6P05ES Project — Interim Report

**Project Title:** ProMart.lk — An Online Construction and Engineering Service Marketplace for Sri Lanka

**Name:** Your Name Goes Here

**ID Number:** Your ID Number Goes Here

**Date:** Sunday, 02 August 2026

**First Supervisor:** Your Supervisor's Name

**Second Supervisor:** Your Second Marker's Name

---

# Declaration

Module: CS6P05ES
Deadline: 02/06/2026
Module Leader: Prof. Ruvan Abeysekara
Student ID:

**PLAGIARISM**

It is acknowledged that regulations exist concerning plagiarism. Extracts from these regulations are printed below. A signature below indicates that these extracts have been read and understood:

(signature:)______________________ Date:

This header sheet should be attached to the submitted work. No work will be accepted without it.

---

## Abstract

The construction and engineering services sector in Sri Lanka suffers from a significant information gap: customers searching for reliable service providers have no central, trustworthy platform through which to compare companies, review their credibility, and request quotations. Information is dispersed across social media, word of mouth, and informal referrals, making it difficult for customers to identify companies they can trust and for verified companies to acquire new leads.

This project addresses this problem through ProMart.lk, a web-based construction and engineering marketplace built using the Laravel framework with a MySQL database. The platform enables customers to search for verified companies by category and city, view detailed company profiles with their range of services and photo portfolios, and submit project inquiries directly to providers. Companies are able to manage their listings, projects, and incoming inquiries through a dedicated dashboard, while administrators oversee platform integrity through user account and content management.

To assist customers in choosing a provider with confidence, the platform introduces a data-driven trust scoring system and a per-company success analysis, which combines a company's verification status, its service offering, completed works, and responsiveness to inquiries into a single score, together with an SVG-based radar chart and a future success prediction.

This interim report documents the background to the problem, the work completed to date, the planned remaining work, and an honest assessment of progress against the project plan.

---

## Contents

Detailed below in the body of the report. Section page numbers will be updated automatically when the document fields are refreshed.

1. Introduction
2. Background
3. Work Completed
4. Further Work
5. Progress Review
6. References
7. Bibliography

---

## 1. Introduction

This report introduces both the subject of the project and the structure of the remainder of the report.

### 1.1 Project Overview

The construction and engineering sector in Sri Lanka is large but fragmented. Individual home owners, small contractors, and commercial clients all require a reliable way to locate qualified service providers for projects ranging from house construction to structural engineering consultation. The proposed solution, ProMart.lk, provides a single, models of a marketplace where approved construction and engineering companies can publish their services and portfolio, and prospective customers can search for, compare, and contact those companies.

### 1.2 Project Aim

The primary objective is to develop a fully functional, database-driven marketplace website that is easy to use for both customers and companies, and that allows an administrator to maintain the quality and integrity of the data.

### 1.3 Structure of the Report

The remainder of this report is organised as follows. Section 2 presents the background to the problem and a review of related work. Section 3 describes the work that has been completed so far, including the requirements, architecture, and delivered functionality. Section 4 details the work that remains. Section 5 gives an honest progress review against the project plan. Sections 6 and 7 list the references and bibliography.

---

## 2. Background

### 2.1 The Problem

The marketplace for construction and engineering services in Sri Lanka is characterised by a lack of a central, trustworthy point of reference. Customers typically rely on referrals, social media groups, and newspaper advertisements when searching for contractors and engineers. This process is slow, unreliable, and gives no objective basis on which to judge the credibility of a provider. There is, therefore, a clear opportunity to provide an online platform that brings both supply-side providers and demand-side customers together in one location.

### 2.2 Existing Solutions

Several general marketplace platforms (for example, those covering home repair, freelancing, and handypersons) exist in the international market. These platforms broadly demonstrate core capabilities including provider profiles, service listings, rating and review systems, and inquiry or booking workflows. A narrower review of the local landscape suggests that no single platform is dedicated to the Sri Lankan construction and engineering sector, with such feature set including a transparent measure of company trustworthiness.

The advantage of the approach for the project is that it does not attempt to duplicate well-established marketplace behaviour, but rather adapts the proven patterns (search, profiles, listings, inquiries) to a specific local domain while adding requiring set of design choices tailored to the needs of the engineering sector.

### 2.3 Wider Context

Concerning wider contextual issues, the platform must accommodate a range of provider types (from large contractors to small engineering consultancies), the need for geographic relevance (cities such as Jaffna and Colombo), and the importance of visual evidence of completed work (project photo portfolios) to establish a visual confidence for customers. A trust scoring mechanism is intended to address the wider issue of customer confidence.

---

## 3. Work Completed

### 3.1 Overview of the Approach

The project has followed a structured and logical approach. Rather than implementing all features at express, the work has been carried out in clearly identified stages: analysis of the problem, design of the data model and user roles, construction of the core marketplace, and then the addition of value-adding features such as project portfolios, success analysis, and a trust score.

A fixed scope was agreed that excludes subject to design choice external API integrations, client-side JavaScript frameworks, or an application programming interface back-end. The design uses a server rendered approach and pure HTML forms, which has kept the application simple, portable, and fully offline-capable, and directly matches the intended scope.

### 3.2 Technology and Architecture

- **Framework:** Laravel (Laravel 13.2), a PHP web framework
- **Language/Runtime:** PHP 8.5
- **Database:** MySQL 8.4
- **Frontend:** Server + Blast rendered views with Bootstrap 5 and Bootstrap Icons (loaded via CDN, falls back gracefully offline)
- **Server:** verbose artisan server (port 8000) during development

The application follows the Model-View-Controller (MVC) pattern, which keeps the data access, the business logic, and the presentation layer separate, improving maintainability and testing. The route definitions, Eloquent models, controllers, and Blade views all follow the conventions of the Laravel framework.

### 3.3 User Roles and Core Features

Three primary roles were defined and implemented:

1. **Administrator** — manages the platform and users, approves listings, and maintains content quality.
2. **Company** — manages its profile, services listings, and responds to inquiries.
3. **Customer** — searches for companies, views profiles, and sends project inquiries.

Role-based access control was implemented using middleware.

### 3.4 Core Marketplace Features (Completed)

The following features have been implemented and successfully verified:

- **Authentication and authorisation:** registration, login, logout, and role-based access via a dedicated role middleware.
- **Marketplace search:** keyword, category, and city filters, with pagination (using Bootstrap-style pagination), and search result card live in page.
- **Company profiles:** each company has a profile with a logo, description, category, city, and verification status. Nearly thirteen companies plus approximately eight service categories plus realistic sample inquiries were wrote by seeder scripts.
- **Service listings:** companies publish and we display their approved services.
- **Inquiry workflow:** customers can view send a project inquiry to a company; inquiries complete a status workflow (new, grounded, replied, solved, closed) managed by the company dashboard.
- **Project portfolios:** a project-photos feature allows companies to upload multiple photos per project, displayed as a carousel with a lightbox, including a command-line seeder for sample photos.
- **Application shell and navigation:** a shared layout with icons and navigation links for the different sections.

### 3.5 Confidence Features (Recently Completed)

To directly address the customer need for identifying trustworthy companies, the following were added:

- **Company success-rate analysis:**
  - An overview chart showing a predicted future success across companies.
  - A per-company analysis view including an SVG radar chart (the determining factor factors), a factor breakdown of bars, the current/predicted future success, and market position.
  - Success is a compound of verification status, service offering, completed works, responsiveness, and market demand.
- **Trust score mindfulness (the trust score system):**
  - A label and progress bar (0 to 100) computed from verification status, number of listings, completed projects, and responsiveness.
  - Displayed on the home page, search results, and the company profile/detail sidebar (area) with labels such as "Highly Trusted", "Trusted", "Moderate", and "New/Verbund".
  - A "View Success Analysis" link on company detail pages and verified marked status.

### 3.6 Verification

Each completed feature was verified by starting the development server and loading the relevant pages in a browser, and confirming the routes return successful responses and that the required content appears. The success-analysis and trust-score features were individually checked across multiple companies, and any resulting errors (for example, a view error where counted fields conflicted with loaded relations) were diagnosed and fixed.

---

## 4. Further Work

The following tasks remain to be completed or finished:

- **Ratings and reviews:** adding a customer rating/review system where a customer can leave feedback on a completed engagement, and to feed this into the confidence score.
- **Company dashboard refinement:** a polished company dashboard for receiving new inquiry notifications and a clearer breakdown of status across the pipelines.
- **Admin content management polish:** provide the administrator broader tools for managing exceptions and content, and improve the moderation workflow for the reviewing and approving.
- **Notifications and status**: email-style notifications to companies and customers when an inquiry status changes or a response is received.
- **Testing and quality assurance:** a structured testing plan (unit tests for controllers and the scoring logic, plus feature tests covering the customer inquiry journey) to demonstrate correctness.
- **Refining the successful analysis** to incorporate booked or review data, and to display the variance clearly to customers.

---

## 5. Progress Review

### 5.1 Current Position vs Plan

Overall the project is complete with the plan timeline at the time of writing. The core marketplace, the roles-based workflows, the project portfolio, the success analysis, and trust score systems, have all been implemented and verified. The remaining work consists mainly of enhancement features (ratings/reviews, notifications, and automated testing) rather than essential gaps in the required functionality.

### 5.2 Assessment

The scoping decision to keep the build server-rendered and API-free has proven beneficial: it reduced the risk of dependency on any external libraries or external services, and helped kept the work progressing smoothly. The number of seed data (13 companies, 8 categories, realistic inquiries) has allowed all views and scoring logic to be exercised against realistic data during development.

### 5.3 Remaining Risk

The largest remaining area of uncertainty is the automated testing and the ratings/reviews, both of which are substantial features. A test-first approach plans to be adopted to ensure that the scoring logic and the new workflows are covered. If the schedule tightens the these features can be delivered incrementally rather than all at once, without affecting the already complete core platform.

### 5.4 Confidence in Completion

Based on the work completed so far, the project is on track to be finished within the original timeline. The planned completion date is achievable.

---

## 6. References

The following are cited references. Consistency in style should be maintained. [HarNan references per the local requirement — to be completed.]

1. Laravel — The PHP Framework for Web Artisans. [online]. Available at: https://laravel.com
2. PHP Manual. [online]. Available at: https://www.php.net/manual
3. Bootstrap, Documentation. [online]. Available at: https://getbootstrap.com
4. World Wide Web Consortium (W3C), "Markup Validation Service". [online]. Available at: https://validator.w3.org

---

## 7. Bibliography

[Other sources not cited within the text. To be completed.]

- Taylor, O., *Laravel: Up and Running*, O'Reilly Media (if consulted).
- Project requirements/lecturer brief for CS6P5EDES.