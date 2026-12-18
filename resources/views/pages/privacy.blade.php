@extends('layouts.app')

@section('title', 'Privacy Notice')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            <div class="card p-4 p-md-5">
                <h2 class="fw-bold mb-1">Privacy Notice</h2>
                <p class="text-muted small mb-4">How ProMart.lk collects, uses and protects the information you provide.</p>

                <h5 class="fw-bold mt-4">1. Information we collect</h5>
                <ul class="text-muted">
                    <li><strong>Account details</strong> — your name, email address, password (stored only as a one-way hash) and optional phone number.</li>
                    <li><strong>Company profile details</strong> (company accounts) — company name, category, description, registration number, phone, website, address, city and logo.</li>
                    <li><strong>Marketplace content</strong> — service listings, project descriptions and uploaded project photos.</li>
                    <li><strong>Inquiries</strong> — the contact details, subject and message you submit, together with any reply and status history.</li>
                </ul>

                <h5 class="fw-bold mt-4">2. How we use it</h5>
                <ul class="text-muted">
                    <li>To create and secure your account and sign you in.</li>
                    <li>To operate the marketplace: publish company profiles and approved listings, deliver inquiries to the relevant company, allow companies to reply and track inquiry status.</li>
                    <li>To calculate the platform's confidence measures (Trust Score and Success Analysis) from stored platform records only.</li>
                    <li>To send you in-app notifications about inquiries, replies, status updates, verification and listing approvals.</li>
                </ul>

                <h5 class="fw-bold mt-4">3. What is visible publicly</h5>
                <p class="text-muted">Once a company is verified and active, its profile — company name, category, description, phone number, website, address, city, logo, approved service listings and project portfolio — is visible to all visitors. Customer accounts and inquiry messages are <strong>not</strong> public. An inquiry is visible only to the company it was sent to (and platform administrators), and its content is used to let the company respond to you.</p>

                <h5 class="fw-bold mt-4">4. Storage and security</h5>
                <p class="text-muted">Data is stored in the platform database and uploaded media is stored on the server's application storage. Passwords are hashed with bcrypt and never stored or displayed in plain text. Access to customer, company and administrative areas is enforced by role-based access control, and state-changing requests are protected against cross-site request forgery.</p>

                <h5 class="fw-bold mt-4">5. Cookies and sessions</h5>
                <p class="text-muted">ProMart.lk uses a session cookie that is strictly necessary to keep you signed in and to protect forms against CSRF attacks. No advertising or third-party analytics cookies are set by the application.</p>

                <h5 class="fw-bold mt-4">6. Retention, your choices and contact</h5>
                <p class="text-muted">Your information is kept for as long as your account exists. Administrators can remove companies, listings, projects and user accounts on request; deleting a company account also removes its listings, projects, photos and received inquiries. You may ask the platform administrator to correct or delete your account data, or to stop receiving in-app notifications. If you take part in optional usability testing, participation is voluntary, you may withdraw at any time, and results are reported only under pseudonymous participant IDs.</p>

                <h5 class="fw-bold mt-4">7. Changes to this notice</h5>
                <p class="text-muted mb-0">This notice applies to the ProMart.lk academic project platform. Any material change to how information is handled will be reflected on this page.</p>

                <hr class="my-4">
                <div class="d-flex flex-wrap gap-2">
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-primary">Create an Account</a>
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">Login</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
