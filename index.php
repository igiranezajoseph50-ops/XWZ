<?php
$pageTitle = 'Home';
$layout = 'landing';
require_once __DIR__ . '/templates/header.php';

if (isLoggedIn()) {
    $role = $_SESSION['user_role'] ?? 'student';
    header("Location: /{$role}/dashboard.php");
    exit;
}
?>

<!-- ═══════════════════════════════════════════════════
     HERO — Split Layout with Real Imagery
     ═══════════════════════════════════════════════════ -->
<section class="landing-hero">
    <div class="hero-bg"></div>

    <!-- Floating decorative shapes -->
    <div class="hero-shape hero-shape-1"></div>
    <div class="hero-shape hero-shape-2"></div>
    <div class="hero-shape hero-shape-3"></div>

    <div class="hero-inner">
        <!-- Left: Content -->
        <div class="hero-text">
            <div class="hero-badge">Student Registration System</div>

            <h1 class="hero-heading">
                <span class="hero-pre">XWZ</span>
                <span class="hero-main">School</span>
            </h1>

            <p class="hero-desc">
                A modern, secure, and streamlined platform for managing student
                registrations, academic records, and institutional data across
                educational institutions in Zimbabwe and beyond.
            </p>

            <div class="hero-actions">
                <a href="/login.php" class="btn-hero btn-hero-primary">
                    Sign In
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
                <a href="/register.php" class="btn-hero btn-hero-outline">
                    Create Account
                </a>
            </div>

            <div class="hero-stats">
                <div class="hero-stat">
                    <span class="hero-stat-num" data-count="3000">0</span>
                    <span class="hero-stat-label">Students Registered</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-num">99.9%</span>
                    <span class="hero-stat-label">System Uptime</span>
                </div>
                <div class="hero-stat-divider"></div>
                <div class="hero-stat">
                    <span class="hero-stat-num">24/7</span>
                    <span class="hero-stat-label">Access Available</span>
                </div>
            </div>
        </div>

        <!-- Right: Image collage -->
        <div class="hero-visual">
            <div class="hero-image-frame">
                <div class="hero-image-main"
                     role="img"
                     aria-label="Modern university campus with students"
                     style="background-image: url('https://images.unsplash.com/photo-1562774053-701939374585?w=900&q=80');">
                </div>
                <div class="hero-image-accent"
                     role="img"
                     aria-label="Students studying on campus lawn"
                     style="background-image: url('https://images.unsplash.com/photo-1523050854058-8df90110c7f1?w=400&q=80');">
                </div>
            </div>
            <div class="hero-visual-dot hero-visual-dot-1"></div>
            <div class="hero-visual-dot hero-visual-dot-2"></div>
        </div>
    </div>

    <div class="hero-scroll-indicator">
        <span>Scroll</span>
        <svg width="16" height="24" viewBox="0 0 16 24" fill="none">
            <rect x="1" y="1" width="14" height="22" rx="7" stroke="rgba(255,255,255,0.25)" stroke-width="2"/>
            <circle cx="8" cy="8" r="2" fill="rgba(255,255,255,0.5)">
                <animate attributeName="cy" values="8;14;8" dur="2s" repeatCount="indefinite"/>
                <animate attributeName="opacity" values="1;0.3;1" dur="2s" repeatCount="indefinite"/>
            </circle>
        </svg>
    </div>
</section>

<!-- ═══════════════════ OVERVIEW ═══════════════════ -->
<section class="section section-white">
    <div class="section-container">
        <div class="section-label">Overview</div>
        <h2 class="section-title">A Complete Student Registration Ecosystem</h2>
        <p class="section-desc">
            XWZ School SRS is a comprehensive platform that digitizes and automates the entire student
            registration lifecycle — from application and enrollment to record management and reporting.
            Built with modern security standards and an intuitive interface for all stakeholders.
        </p>

        <div class="stats-row">
            <div class="stat-item">
                <span class="stat-num">100%</span>
                <span class="stat-label">Paperless</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">3</span>
                <span class="stat-label">User Roles</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">24/7</span>
                <span class="stat-label">Availability</span>
            </div>
            <div class="stat-item">
                <span class="stat-num">SSL</span>
                <span class="stat-label">Encrypted</span>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ FEATURES ═══════════════════ -->
<section class="section section-gradient">
    <div class="section-container">
        <div class="section-label text-center">Features</div>
        <h2 class="section-title text-center">Everything You Need to Manage Students</h2>
        <p class="section-desc text-center">
            Purpose-built tools for administrators, registrars, and students working together seamlessly.
        </p>

        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/><polyline points="10 9 9 9 8 9"/></svg>
                </div>
                <h3>Student Record Management</h3>
                <p>Register, search, edit, and delete student records with a powerful filtering and pagination system. Track every change with an audit log.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                </div>
                <h3>Multi-Role Access Control</h3>
                <p>Granular role-based permissions for Administrators, Registrars, and Students. Each role sees only what they need.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"/><line x1="12" y1="20" x2="12" y2="4"/><line x1="6" y1="20" x2="6" y2="14"/></svg>
                </div>
                <h3>Real-Time Analytics & Reports</h3>
                <p>Visual dashboards with registration trends, course distribution charts, year-by-year breakdowns, and exportable reports.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Enterprise-Grade Security</h3>
                <p>CSRF protection, bcrypt password hashing, session management, input validation, and SQL injection prevention out of the box.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <h3>Advanced Search & Filters</h3>
                <p>Find any student instantly with search by ID, name, or contact. Filter by course, year level, and registration date.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon-wrap">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <h3>Fully Responsive Design</h3>
                <p>Access the system from any device — desktop, tablet, or mobile. The interface adapts seamlessly to any screen size.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ HOW IT WORKS ═══════════════════ -->
<section class="section section-white">
    <div class="section-container">
        <div class="section-label text-center">How It Works</div>
        <h2 class="section-title text-center">Three Simple Steps to Get Started</h2>
        <p class="section-desc text-center">
            From account creation to full system utilization — it only takes minutes.
        </p>

        <div class="steps-row">
            <div class="step-card">
                <div class="step-number">01</div>
                <div class="step-icon-wrap">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><polyline points="17 11 19 13 23 9"/></svg>
                </div>
                <h3>Create Your Account</h3>
                <p>Register as a Student or Registrar. Your credentials are securely hashed and stored.</p>
            </div>
            <div class="step-connector">
                <div class="connector-line"></div>
                <div class="connector-arrow">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </div>
            </div>
            <div class="step-card">
                <div class="step-number">02</div>
                <div class="step-icon-wrap">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h3>Sign In to Your Dashboard</h3>
                <p>Log in securely and land on your personalized dashboard tailored to your role.</p>
            </div>
            <div class="step-connector">
                <div class="connector-line"></div>
                <div class="connector-arrow">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </div>
            </div>
            <div class="step-card">
                <div class="step-number">03</div>
                <div class="step-icon-wrap">
                    <svg width="28" height="28" viewBox="0 0 24 24" fill="none" stroke="#6366f1" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="13 2 3 14 12 14 11 22 21 10 12 10 13 2"/></svg>
                </div>
                <h3>Manage and Explore</h3>
                <p>Register students, generate reports, view analytics, or browse the student directory.</p>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ ROLES ═══════════════════ -->
<section class="section section-gradient">
    <div class="section-container">
        <div class="section-label text-center">User Roles</div>
        <h2 class="section-title text-center">Designed for Every Stakeholder</h2>
        <p class="section-desc text-center">
            Each role has a tailored experience with the exact tools and data they need.
        </p>

        <div class="roles-grid">
            <div class="role-card">
                <div class="role-icon" style="background:linear-gradient(135deg,#6366f1,#4338ca);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                </div>
                <h3>Administrator</h3>
                <p>Full system control. Manage users, assign roles, view all students, access analytics and reports, and oversee the entire registration workflow.</p>
                <ul class="role-features">
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        User management and role assignment
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Full student CRUD access
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Analytics dashboard and reports
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        System-wide oversight
                    </li>
                </ul>
            </div>
            <div class="role-card role-card-featured">
                <div class="role-featured-badge">Most Used</div>
                <div class="role-icon" style="background:linear-gradient(135deg,#14b8a6,#0f766e);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
                </div>
                <h3>Registrar</h3>
                <p>Front-line student registration. Add new students, update records, and view registration statistics — the daily workhorse of the system.</p>
                <ul class="role-features">
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Register new students
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Edit existing records
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        View registration stats
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Search student directory
                    </li>
                </ul>
            </div>
            <div class="role-card">
                <div class="role-icon" style="background:linear-gradient(135deg,#f59e0b,#d97706);">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>
                </div>
                <h3>Student</h3>
                <p>Browse the student directory, search for peers by ID or course, and view basic registration information in a read-only portal.</p>
                <ul class="role-features">
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Browse student directory
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Search by name, ID, or course
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        View course and year info
                    </li>
                    <li>
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="#22c55e" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        Read-only access
                    </li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ TECH STACK ═══════════════════ -->
<section class="section section-white">
    <div class="section-container">
        <div class="section-label text-center">Technology</div>
        <h2 class="section-title text-center">Built With Modern Web Technologies</h2>
        <p class="section-desc text-center">
            A robust LAMP-stack foundation with contemporary front-end craftsmanship.
        </p>

        <div class="tech-grid">
            <div class="tech-item">
                <div class="tech-logo" style="background:#e2e8f0;color:#2563eb;font-weight:800;">PHP</div>
                <span>PHP 8+</span>
            </div>
            <div class="tech-item">
                <div class="tech-logo" style="background:#e0f2fe;color:#0284c7;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15l-5-5 1.41-1.41L11 14.17l7.59-7.59L20 8l-9 9z"/></svg>
                </div>
                <span>MySQL</span>
            </div>
            <div class="tech-item">
                <div class="tech-logo" style="background:#fef3c7;color:#d97706;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                </div>
                <span>CSS3</span>
            </div>
            <div class="tech-item">
                <div class="tech-logo" style="background:#e0e7ff;color:#4338ca;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-1 15l-5-5 1.41-1.41L11 14.17l7.59-7.59L20 8l-9 9z"/></svg>
                </div>
                <span>JavaScript</span>
            </div>
            <div class="tech-item">
                <div class="tech-logo" style="background:#dcfce7;color:#16a34a;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="11" width="18" height="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <span>bcrypt</span>
            </div>
            <div class="tech-item">
                <div class="tech-logo" style="background:#f3e8ff;color:#9333ea;">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"/><line x1="8" y1="21" x2="16" y2="21"/><line x1="12" y1="17" x2="12" y2="21"/></svg>
                </div>
                <span>Responsive</span>
            </div>
        </div>
    </div>
</section>

<!-- ═══════════════════ FOOTER ═══════════════════ -->
<section class="landing-footer">
    <div class="footer-container">
        <div class="footer-grid">
            <div class="footer-col">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
                    </div>
                    <span>XWZ School</span>
                </div>
                <p class="footer-about">
                    The Student Registration System (SRS) is a national-grade platform for managing
                    student data, registrations, and academic records in Zimbabwean educational institutions.
                </p>
            </div>
            <div class="footer-col">
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="/login.php">Sign In</a></li>
                    <li><a href="/register.php">Create Account</a></li>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4>Contact</h4>
                <ul>
                    <li>XWZ School, Harare</li>
                    <li>admin@xwzschool.edu</li>
                    <li>+263 77 000 0000</li>
                    <li>Mon-Fri 8:00 - 16:30</li>
                </ul>
            </div>
        </div>
        <div class="footer-bottom">
            &copy; <?= date('Y') ?> XWZ School — Student Registration System. All rights reserved.
        </div>
    </div>
</section>

<style>
/* ═══════════════════════════════════════════════════
   LANDING PAGE STYLES (self-contained)
   ═══════════════════════════════════════════════════ */

/* ── Hero ── */
.landing-hero {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    position: relative;
    overflow: hidden;
    padding: 6rem 2rem 4rem;
}
.hero-bg {
    position: absolute;
    inset: 0;
    background: linear-gradient(135deg, #0a0f1e 0%, #162044 40%, #1e1b4b 70%, #0f172a 100%);
    z-index: 0;
}
.hero-bg::before {
    content:'';
    position:absolute;
    inset:0;
    background:
        radial-gradient(ellipse at 15% 60%, rgba(99,102,241,0.18) 0%, transparent 50%),
        radial-gradient(ellipse at 85% 30%, rgba(20,184,166,0.12) 0%, transparent 50%),
        radial-gradient(ellipse at 50% 85%, rgba(99,102,241,0.08) 0%, transparent 50%);
}

/* Decorative shapes */
.hero-shape {
    position: absolute;
    border-radius: 50%;
    z-index: 0;
    pointer-events: none;
}
.hero-shape-1 {
    width: 600px; height: 600px;
    background: radial-gradient(circle, rgba(99,102,241,0.08) 0%, transparent 70%);
    top: -200px; right: -150px;
    animation: heroPulse 8s ease-in-out infinite;
}
.hero-shape-2 {
    width: 300px; height: 300px;
    border: 1px solid rgba(99,102,241,0.1);
    bottom: 10%; left: 5%;
    animation: heroFloat 12s ease-in-out infinite;
}
.hero-shape-3 {
    width: 150px; height: 150px;
    background: radial-gradient(circle, rgba(20,184,166,0.06) 0%, transparent 70%);
    top: 25%; left: 40%;
    animation: heroPulse 10s ease-in-out infinite 2s;
}
@keyframes heroPulse {
    0%,100% { transform: scale(1); opacity: 1; }
    50% { transform: scale(1.1); opacity: 0.7; }
}
@keyframes heroFloat {
    0%,100% { transform: translateY(0) rotate(0deg); }
    33% { transform: translateY(-20px) rotate(2deg); }
    66% { transform: translateY(10px) rotate(-1deg); }
}

.hero-inner {
    position: relative;
    z-index: 1;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 4rem;
    max-width: 1200px;
    width: 100%;
    align-items: center;
}

/* ── Hero Text Side ── */
.hero-text {
    animation: heroSlideIn 0.8s ease-out;
}
@keyframes heroSlideIn {
    from { opacity: 0; transform: translateX(-30px); }
    to { opacity: 1; transform: translateX(0); }
}
.hero-badge {
    display: inline-flex;
    padding: 0.35rem 1rem;
    border-radius: 100px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.1);
    color: rgba(255,255,255,0.5);
    font-size: 0.75rem;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    margin-bottom: 1.5rem;
}
.hero-heading {
    display: flex;
    flex-direction: column;
    margin-bottom: 1.5rem;
}
.hero-pre {
    font-size: 1.5rem;
    font-weight: 300;
    color: rgba(255,255,255,0.3);
    letter-spacing: 0.5em;
    text-transform: uppercase;
    line-height: 1;
}
.hero-main {
    font-size: clamp(3rem, 6vw, 5.5rem);
    font-weight: 800;
    line-height: 1.05;
    letter-spacing: -0.04em;
    background: linear-gradient(135deg, #ffffff 0%, #c7d2fe 50%, #a5b4fc 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}
.hero-desc {
    font-size: 1rem;
    line-height: 1.7;
    color: rgba(255,255,255,0.5);
    max-width: 520px;
    margin-bottom: 2rem;
}

/* ── Hero Actions ── */
.hero-actions {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
    margin-bottom: 3rem;
}
.btn-hero {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.8rem 1.75rem;
    border-radius: 12px;
    font-family: 'Inter',sans-serif;
    font-size: 0.95rem;
    font-weight: 600;
    text-decoration: none;
    transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
    cursor: pointer;
}
.btn-hero-primary {
    background: white;
    color: #1e1b4b;
    box-shadow: 0 4px 20px rgba(255,255,255,0.12);
}
.btn-hero-primary:hover {
    transform: translateY(-2px);
    box-shadow: 0 8px 30px rgba(255,255,255,0.2);
}
.btn-hero-outline {
    background: transparent;
    border: 1.5px solid rgba(255,255,255,0.15);
    color: rgba(255,255,255,0.8);
}
.btn-hero-outline:hover {
    border-color: rgba(255,255,255,0.35);
    background: rgba(255,255,255,0.04);
    transform: translateY(-2px);
}

/* ── Hero Stats ── */
.hero-stats {
    display: flex;
    align-items: center;
    gap: 2rem;
}
.hero-stat {
    display: flex;
    flex-direction: column;
}
.hero-stat-num {
    font-size: 1.5rem;
    font-weight: 800;
    color: white;
    letter-spacing: -0.02em;
    line-height: 1.2;
}
.hero-stat-label {
    font-size: 0.75rem;
    color: rgba(255,255,255,0.35);
    font-weight: 500;
    letter-spacing: 0.01em;
}
.hero-stat-divider {
    width: 1px;
    height: 36px;
    background: rgba(255,255,255,0.1);
}

/* ── Hero Visual Side ── */
.hero-visual {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: center;
    animation: heroSlideInRight 0.8s ease-out 0.2s both;
}
@keyframes heroSlideInRight {
    from { opacity: 0; transform: translateX(30px); }
    to { opacity: 1; transform: translateX(0); }
}
.hero-image-frame {
    position: relative;
    width: 100%;
    max-width: 480px;
}
.hero-image-main {
    width: 100%;
    aspect-ratio: 4/3;
    border-radius: 20px;
    background-size: cover;
    background-position: center;
    position: relative;
    z-index: 2;
    box-shadow: 0 20px 60px rgba(0,0,0,0.3), 0 0 0 1px rgba(255,255,255,0.06);
    transition: transform 0.4s ease;
}
.hero-image-main:hover {
    transform: scale(1.02);
}
.hero-image-main::after {
    content: '';
    position: absolute;
    inset: 0;
    border-radius: 20px;
    background: linear-gradient(to top, rgba(0,0,0,0.15) 0%, transparent 40%);
    pointer-events: none;
}
.hero-image-accent {
    position: absolute;
    bottom: -24px;
    right: -24px;
    width: 160px;
    height: 120px;
    border-radius: 14px;
    background-size: cover;
    background-position: center;
    z-index: 3;
    box-shadow: 0 12px 40px rgba(0,0,0,0.35), 0 0 0 1px rgba(255,255,255,0.06);
    border: 2px solid rgba(255,255,255,0.08);
    transition: transform 0.4s ease;
}
.hero-image-accent:hover {
    transform: scale(1.05) rotate(1deg);
}

/* Decorative dots */
.hero-visual-dot {
    position: absolute;
    border-radius: 50%;
    pointer-events: none;
}
.hero-visual-dot-1 {
    width: 20px; height: 20px;
    background: rgba(99,102,241,0.3);
    top: 15%; right: -10px;
    animation: heroPulse 4s ease-in-out infinite;
}
.hero-visual-dot-2 {
    width: 12px; height: 12px;
    background: rgba(20,184,166,0.3);
    bottom: 30%; left: -20px;
    animation: heroPulse 6s ease-in-out infinite 1s;
}

/* ── Hero Scroll Indicator ── */
.hero-scroll-indicator {
    position: absolute;
    bottom: 2rem;
    left: 50%;
    transform: translateX(-50%);
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.4rem;
    color: rgba(255,255,255,0.2);
    font-size: 0.7rem;
    font-weight: 500;
    letter-spacing: 0.08em;
    text-transform: uppercase;
    z-index: 1;
    animation: heroBounce 2.5s ease-in-out infinite;
}
@keyframes heroBounce {
    0%,100% { transform: translateX(-50%) translateY(0); }
    50% { transform: translateX(-50%) translateY(6px); }
}

/* ── Sections ── */
.section {
    padding: 5rem 0;
}
.section-white {
    background: #ffffff;
}
.section-gradient {
    background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
    border-top: 1px solid #e2e8f0;
    border-bottom: 1px solid #e2e8f0;
}
.section-container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 2rem;
}
.section-label {
    font-size: 0.8rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.1em;
    color: #6366f1;
    margin-bottom: 0.75rem;
}
.text-center { text-align: center; }
.section-title {
    font-size: 2rem;
    font-weight: 800;
    color: #0f172a;
    letter-spacing: -0.03em;
    margin-bottom: 1rem;
    line-height: 1.2;
}
.section-desc {
    font-size: 1rem;
    color: #64748b;
    line-height: 1.7;
    max-width: 650px;
    margin: 0 auto 3rem;
}

/* ── Stats Row ── */
.stats-row {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 1.5rem;
    margin-top: 3rem;
}
.stat-item {
    text-align: center;
    padding: 2rem 1rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    transition: all 0.3s;
}
.stat-item:hover {
    border-color: #a5b4fc;
    box-shadow: 0 4px 20px rgba(99,102,241,0.08);
    transform: translateY(-3px);
}
.stat-num {
    display: block;
    font-size: 2rem;
    font-weight: 800;
    color: #6366f1;
    margin-bottom: 0.3rem;
}
.stat-label {
    font-size: 0.85rem;
    color: #64748b;
    font-weight: 500;
}

/* ── Features Grid ── */
.features-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}
.feature-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 2rem;
    transition: all 0.3s cubic-bezier(0.4,0,0.2,1);
}
.feature-card:hover {
    border-color: #a5b4fc;
    box-shadow: 0 8px 30px rgba(99,102,241,0.1);
    transform: translateY(-4px);
}
.feature-icon-wrap {
    display: inline-flex;
    width: 48px;
    height: 48px;
    background: #eef2ff;
    border-radius: 12px;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
}
.feature-card h3 {
    font-size: 1.05rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.6rem;
}
.feature-card p {
    font-size: 0.88rem;
    color: #64748b;
    line-height: 1.65;
}

/* ── Steps ── */
.steps-row {
    display: flex;
    align-items: flex-start;
    gap: 0;
    margin-top: 1rem;
}
.step-card {
    flex: 1;
    text-align: center;
    padding: 2rem 1.5rem;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    position: relative;
    transition: all 0.3s;
}
.step-card:hover {
    border-color: #a5b4fc;
    box-shadow: 0 4px 20px rgba(99,102,241,0.08);
}
.step-number {
    font-size: 0.75rem;
    font-weight: 700;
    color: #6366f1;
    letter-spacing: 0.05em;
    margin-bottom: 0.75rem;
}
.step-icon-wrap {
    margin-bottom: 0.75rem;
    display: flex;
    align-items: center;
    justify-content: center;
}
.step-card h3 {
    font-size: 1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.5rem;
}
.step-card p {
    font-size: 0.85rem;
    color: #64748b;
    line-height: 1.6;
}
.step-connector {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 2rem 0.75rem;
    flex-shrink: 0;
}
.connector-line {
    width: 2px;
    flex: 1;
    background: linear-gradient(to bottom, #c7d2fe, #818cf8);
    min-height: 40px;
}
.connector-arrow {
    margin-top: 0.25rem;
    display: flex;
    align-items: center;
}

/* ── Roles ── */
.roles-grid {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 1.5rem;
}
.role-card {
    background: white;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 2rem;
    position: relative;
    transition: all 0.3s;
}
.role-card:hover {
    border-color: #a5b4fc;
    box-shadow: 0 8px 30px rgba(99,102,241,0.08);
    transform: translateY(-3px);
}
.role-card-featured {
    border-color: #a5b4fc;
    box-shadow: 0 4px 20px rgba(99,102,241,0.1);
    transform: scale(1.03);
}
.role-card-featured:hover {
    transform: scale(1.03) translateY(-3px);
}
.role-featured-badge {
    position: absolute;
    top: -0.6rem;
    left: 50%;
    transform: translateX(-50%);
    background: linear-gradient(135deg, #6366f1, #4338ca);
    color: white;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.25rem 1rem;
    border-radius: 100px;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.role-icon {
    display: inline-flex;
    width: 52px;
    height: 52px;
    border-radius: 14px;
    align-items: center;
    justify-content: center;
    margin-bottom: 1rem;
    color: white;
}
.role-card h3 {
    font-size: 1.1rem;
    font-weight: 700;
    color: #0f172a;
    margin-bottom: 0.6rem;
}
.role-card > p {
    font-size: 0.85rem;
    color: #64748b;
    line-height: 1.65;
    margin-bottom: 1rem;
}
.role-features {
    list-style: none;
    padding: 0;
    margin: 0;
}
.role-features li {
    font-size: 0.82rem;
    color: #475569;
    padding: 0.35rem 0;
    border-bottom: 1px solid #f1f5f9;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}
.role-features li:last-child { border-bottom: none; }

/* ── Tech Grid ── */
.tech-grid {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1.5rem;
    margin-top: 1rem;
}
.tech-item {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 0.6rem;
}
.tech-item span {
    font-size: 0.82rem;
    font-weight: 600;
    color: #475569;
}
.tech-logo {
    width: 64px;
    height: 64px;
    border-radius: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
    border: 1px solid #e2e8f0;
    transition: all 0.3s;
}
.tech-item:hover .tech-logo {
    transform: translateY(-4px) scale(1.05);
    box-shadow: 0 8px 24px rgba(0,0,0,0.08);
}

/* ── Landing Footer ── */
.landing-footer {
    background: #0f172a;
    color: rgba(255,255,255,0.7);
    padding: 4rem 2rem 2rem;
}
.footer-container {
    max-width: 1200px;
    margin: 0 auto;
}
.footer-grid {
    display: grid;
    grid-template-columns: 2fr 1fr 1fr;
    gap: 3rem;
    margin-bottom: 3rem;
}
.footer-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 1rem;
}
.footer-logo {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #6366f1, #4338ca);
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.2rem;
}
.footer-brand span {
    font-size: 1.1rem;
    font-weight: 700;
    color: white;
}
.footer-about {
    font-size: 0.85rem;
    line-height: 1.7;
    color: rgba(255,255,255,0.5);
}
.footer-col h4 {
    font-size: 0.85rem;
    font-weight: 600;
    color: white;
    margin-bottom: 1rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}
.footer-col ul {
    list-style: none;
    padding: 0;
}
.footer-col ul li {
    font-size: 0.85rem;
    margin-bottom: 0.6rem;
    color: rgba(255,255,255,0.5);
}
.footer-col ul li a {
    color: rgba(255,255,255,0.5);
    transition: color 0.2s;
}
.footer-col ul li a:hover {
    color: white;
}
.footer-bottom {
    text-align: center;
    padding-top: 2rem;
    border-top: 1px solid rgba(255,255,255,0.08);
    font-size: 0.8rem;
    color: rgba(255,255,255,0.35);
}

/* ── Responsive ── */
@media (max-width: 968px) {
    .hero-inner {
        grid-template-columns: 1fr;
        gap: 3rem;
        text-align: center;
    }
    .hero-desc {
        margin-left: auto;
        margin-right: auto;
    }
    .hero-actions {
        justify-content: center;
    }
    .hero-stats {
        justify-content: center;
    }
    .hero-visual {
        max-width: 400px;
        margin: 0 auto;
    }
    .hero-image-accent {
        width: 120px;
        height: 90px;
        bottom: -18px;
        right: -18px;
    }
    .features-grid,
    .roles-grid {
        grid-template-columns: 1fr 1fr;
    }
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
    .footer-grid {
        grid-template-columns: 1fr 1fr;
    }
    .steps-row {
        flex-direction: column;
        gap: 0;
    }
    .step-connector {
        flex-direction: row;
        padding: 0.5rem 2rem;
    }
    .connector-line {
        width: auto;
        height: 2px;
        flex: 1;
        min-height: auto;
        min-width: 40px;
        background: linear-gradient(to right, #c7d2fe, #818cf8);
    }
    .connector-arrow {
        margin: 0 0.25rem;
    }
}
@media (max-width: 640px) {
    .hero-main {
        font-size: 2.8rem;
    }
    .hero-pre {
        font-size: 1.1rem;
    }
    .hero-desc {
        font-size: 0.9rem;
    }
    .hero-stats {
        flex-direction: column;
        gap: 1rem;
    }
    .hero-stat-divider {
        width: 40px;
        height: 1px;
    }
    .hero-image-accent {
        display: none;
    }
    .features-grid,
    .roles-grid {
        grid-template-columns: 1fr;
    }
    .stats-row {
        grid-template-columns: repeat(2, 1fr);
    }
    .section-title { font-size: 1.5rem; }
    .section { padding: 3rem 0; }
    .footer-grid {
        grid-template-columns: 1fr;
        gap: 2rem;
    }
    .role-card-featured {
        transform: none;
    }
    .role-card-featured:hover {
        transform: translateY(-3px);
    }
    .hero-scroll-indicator {
        display: none;
    }
}
</style>

<?php require_once __DIR__ . '/templates/footer.php'; ?>
