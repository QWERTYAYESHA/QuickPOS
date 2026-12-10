<?php
// index.php — QuickPOS Landing Page
// University Semester Project — Fundamentals of Software Project Management

// Display contact form success/error messages passed via GET redirect
$contact_message = '';
$contact_type    = '';
if (isset($_GET['status'])) {
    if ($_GET['status'] === 'success') {
        $contact_message = 'Thank you! Your message has been sent successfully.';
        $contact_type    = 'success';
    } elseif ($_GET['status'] === 'error') {
        $contact_message = 'Oops! Something went wrong. Please try again.';
        $contact_type    = 'error';
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="QuickPOS – Smart Point of Sale System. Manage sales, inventory, customers and analytics from one powerful dashboard." />
    <title>QuickPOS – Point of Sale System</title>

    <!-- Google Fonts: Inter & Poppins (free) -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@600;700;800&display=swap" rel="stylesheet" />

    <!-- Main Stylesheet -->
    <link rel="stylesheet" href="css/style.css" />
</head>
<body>

<!-- ===================================================
     NAVIGATION
=================================================== -->
<header class="navbar" id="navbar">
    <div class="container nav-inner">
        <!-- Logo -->
        <a href="#home" class="logo" aria-label="QuickPOS Home">
            <div class="logo-icon" aria-hidden="true">
                <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <rect width="36" height="36" rx="10" fill="url(#logoGrad)"/>
                    <path d="M10 11h16a1 1 0 011 1v8a1 1 0 01-1 1H10a1 1 0 01-1-1v-8a1 1 0 011-1z" fill="#fff" opacity=".9"/>
                    <rect x="13" y="23" width="10" height="2" rx="1" fill="#fff" opacity=".7"/>
                    <rect x="16" y="25" width="4" height="3" rx="1" fill="#fff" opacity=".7"/>
                    <circle cx="14" cy="15" r="1.5" fill="#6C63FF"/>
                    <circle cx="18" cy="15" r="1.5" fill="#6C63FF"/>
                    <circle cx="22" cy="15" r="1.5" fill="#6C63FF"/>
                    <defs>
                        <linearGradient id="logoGrad" x1="0" y1="0" x2="36" y2="36" gradientUnits="userSpaceOnUse">
                            <stop stop-color="#6C63FF"/>
                            <stop offset="1" stop-color="#3B82F6"/>
                        </linearGradient>
                    </defs>
                </svg>
            </div>
            <span class="logo-text">QuickPOS</span>
        </a>

        <!-- Desktop Navigation Links -->
        <nav class="nav-links" id="navLinks" aria-label="Main navigation">
            <a href="#features" class="nav-link">Features</a>
            <a href="#pricing"  class="nav-link">Pricing</a>
            <a href="#contact"  class="nav-link">Contact</a>
            <a href="#pricing"  class="btn btn-primary nav-link nav-mobile-cta">Sign Up Free</a>
        </nav>

        <!-- CTA + Hamburger -->
        <div class="nav-actions">
            <a href="#pricing" class="btn btn-primary btn-sm">Sign Up Free</a>
            <button class="hamburger" id="hamburger" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="navLinks">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</header>


<!-- ===================================================
     HERO SECTION
=================================================== -->
<section class="hero" id="home">
    <!-- Decorative background blobs -->
    <div class="hero-blob hero-blob-1" aria-hidden="true"></div>
    <div class="hero-blob hero-blob-2" aria-hidden="true"></div>

    <div class="container hero-inner">
        <!-- Hero Text -->
        <div class="hero-content">
            <div class="hero-badge">🚀 New — v2.0 is live</div>
            <h1 class="hero-headline">
                Manage Your Business<br />
                <span class="gradient-text">Smarter with QuickPOS</span>
            </h1>
            <p class="hero-sub">
                The all-in-one point-of-sale platform built for modern retailers and restaurants.
                Streamline sales, track inventory in real time, and delight your customers —
                all from a single, beautiful dashboard.
            </p>
            <div class="hero-cta-group">
                <a href="#pricing"  class="btn btn-primary">Get Started</a>
                <a href="#features" class="btn btn-outline">Explore Features</a>
            </div>
            <!-- Social proof -->
            <div class="hero-social-proof">
                <div class="avatar-stack" aria-hidden="true">
                    <div class="avatar" style="background:#f97316;">JD</div>
                    <div class="avatar" style="background:#22c55e;">AR</div>
                    <div class="avatar" style="background:#3b82f6;">SM</div>
                    <div class="avatar" style="background:#a855f7;">KL</div>
                </div>
                <span>Trusted by <strong>2,000+</strong> businesses worldwide</span>
            </div>
        </div>

        <!-- Dashboard Mockup -->
        <div class="hero-mockup" aria-label="QuickPOS dashboard preview">
            <!-- Browser chrome -->
            <div class="mockup-browser">
                <div class="browser-bar">
                    <span class="dot red"  aria-hidden="true"></span>
                    <span class="dot yellow" aria-hidden="true"></span>
                    <span class="dot green"  aria-hidden="true"></span>
                    <div class="browser-url" aria-hidden="true">app.quickpos.io/dashboard</div>
                </div>

                <!-- Dashboard Content -->
                <div class="dashboard">
                    <!-- Sidebar -->
                    <aside class="dash-sidebar" aria-hidden="true">
                        <div class="dash-logo">QP</div>
                        <div class="dash-menu">
                            <div class="dash-item active">
                                <span class="dash-icon">⊞</span>
                            </div>
                            <div class="dash-item">
                                <span class="dash-icon">📊</span>
                            </div>
                            <div class="dash-item">
                                <span class="dash-icon">📦</span>
                            </div>
                            <div class="dash-item">
                                <span class="dash-icon">👥</span>
                            </div>
                            <div class="dash-item">
                                <span class="dash-icon">⚙️</span>
                            </div>
                        </div>
                    </aside>

                    <!-- Main content -->
                    <main class="dash-main" aria-hidden="true">
                        <!-- Top bar -->
                        <div class="dash-topbar">
                            <div class="dash-title">Dashboard</div>
                            <div class="dash-topbar-actions">
                                <div class="dash-search"></div>
                                <div class="dash-avatar">AD</div>
                            </div>
                        </div>

                        <!-- KPI cards -->
                        <div class="kpi-row">
                            <div class="kpi-card kpi-blue">
                                <div class="kpi-label">Revenue</div>
                                <div class="kpi-value">$48,290</div>
                                <div class="kpi-change up">↑ 12.4%</div>
                            </div>
                            <div class="kpi-card kpi-purple">
                                <div class="kpi-label">Orders</div>
                                <div class="kpi-value">1,284</div>
                                <div class="kpi-change up">↑ 8.1%</div>
                            </div>
                            <div class="kpi-card kpi-green">
                                <div class="kpi-label">Customers</div>
                                <div class="kpi-value">3,572</div>
                                <div class="kpi-change up">↑ 5.6%</div>
                            </div>
                            <div class="kpi-card kpi-orange">
                                <div class="kpi-label">In Stock</div>
                                <div class="kpi-value">892</div>
                                <div class="kpi-change down">↓ 3.2%</div>
                            </div>
                        </div>

                        <!-- Chart + Recent orders -->
                        <div class="dash-lower">
                            <!-- Mini bar chart -->
                            <div class="mini-chart">
                                <div class="chart-title">Weekly Sales</div>
                                <div class="chart-bars">
                                    <div class="bar-wrap"><div class="bar" style="height:55%"></div><span>Mon</span></div>
                                    <div class="bar-wrap"><div class="bar" style="height:72%"></div><span>Tue</span></div>
                                    <div class="bar-wrap"><div class="bar" style="height:48%"></div><span>Wed</span></div>
                                    <div class="bar-wrap"><div class="bar active" style="height:91%"></div><span>Thu</span></div>
                                    <div class="bar-wrap"><div class="bar" style="height:64%"></div><span>Fri</span></div>
                                    <div class="bar-wrap"><div class="bar" style="height:38%"></div><span>Sat</span></div>
                                    <div class="bar-wrap"><div class="bar" style="height:80%"></div><span>Sun</span></div>
                                </div>
                            </div>

                            <!-- Recent orders list -->
                            <div class="recent-orders">
                                <div class="chart-title">Recent Orders</div>
                                <div class="order-row">
                                    <span class="order-id">#4821</span>
                                    <span class="order-name">James D.</span>
                                    <span class="order-status paid">Paid</span>
                                    <span class="order-amt">$124</span>
                                </div>
                                <div class="order-row">
                                    <span class="order-id">#4820</span>
                                    <span class="order-name">Sara M.</span>
                                    <span class="order-status pending">Pending</span>
                                    <span class="order-amt">$89</span>
                                </div>
                                <div class="order-row">
                                    <span class="order-id">#4819</span>
                                    <span class="order-name">Ali R.</span>
                                    <span class="order-status paid">Paid</span>
                                    <span class="order-amt">$212</span>
                                </div>
                                <div class="order-row">
                                    <span class="order-id">#4818</span>
                                    <span class="order-name">Kim L.</span>
                                    <span class="order-status paid">Paid</span>
                                    <span class="order-amt">$67</span>
                                </div>
                            </div>
                        </div>
                    </main>
                </div><!-- /.dashboard -->
            </div><!-- /.mockup-browser -->
        </div><!-- /.hero-mockup -->
    </div><!-- /.hero-inner -->
</section>


<!-- ===================================================
     FEATURES SECTION
=================================================== -->
<section class="features section" id="features">
    <!-- Decorative divider -->
    <div class="section-divider" aria-hidden="true"></div>

    <div class="container">
        <div class="section-header">
            <span class="section-label">Features</span>
            <h2 class="section-title">Everything You Need to Run Your Business</h2>
            <p class="section-sub">
                QuickPOS packs enterprise-grade tools into a simple, intuitive interface —
                so you can focus on serving customers, not wrestling with software.
            </p>
        </div>

        <div class="feature-grid">

            <!-- Feature 1: Inventory Management -->
            <article class="feature-card" tabindex="0">
                <div class="feature-icon-wrap icon-blue">
                    <svg class="feature-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <path d="M3 3h18v4H3zM3 9h18v12H3z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round"/>
                        <path d="M9 13h6M9 17h4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                    </svg>
                </div>
                <h3 class="feature-title">Inventory Management</h3>
                <p class="feature-desc">
                    Track stock levels in real time, set low-stock alerts, manage suppliers,
                    and prevent costly stockouts or overstock situations automatically.
                </p>
                <div class="feature-tag">Real-time tracking</div>
            </article>

            <!-- Feature 2: Sales Analytics -->
            <article class="feature-card" tabindex="0">
                <div class="feature-icon-wrap icon-purple">
                    <svg class="feature-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <polyline points="22 12 18 12 15 21 9 3 6 12 2 12" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="feature-title">Sales Analytics</h3>
                <p class="feature-desc">
                    Visualise daily, weekly and monthly revenue trends. Identify best-selling
                    products, peak hours and growth opportunities with interactive reports.
                </p>
                <div class="feature-tag">Interactive reports</div>
            </article>

            <!-- Feature 3: Customer Management -->
            <article class="feature-card" tabindex="0">
                <div class="feature-icon-wrap icon-green">
                    <svg class="feature-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <circle cx="9" cy="7" r="4" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M3 21v-2a4 4 0 014-4h4a4 4 0 014 4v2" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
                        <path d="M16 11l2 2 4-4" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="feature-title">Customer Management</h3>
                <p class="feature-desc">
                    Build detailed customer profiles, track purchase history, manage loyalty
                    rewards, and send targeted promotions to drive repeat business.
                </p>
                <div class="feature-tag">Loyalty rewards</div>
            </article>

            <!-- Feature 4: Easy Integration -->
            <article class="feature-card" tabindex="0">
                <div class="feature-icon-wrap icon-orange">
                    <svg class="feature-icon" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                        <rect x="2" y="3" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="16" y="3" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"/>
                        <rect x="9" y="15" width="6" height="6" rx="1" stroke="currentColor" stroke-width="1.8"/>
                        <path d="M5 9v3h14V9M12 12v3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </div>
                <h3 class="feature-title">Easy Integration</h3>
                <p class="feature-desc">
                    Connect QuickPOS to your favourite tools — accounting software, payment
                    gateways, e-commerce platforms and more — via our open REST API.
                </p>
                <div class="feature-tag">Open REST API</div>
            </article>

        </div><!-- /.feature-grid -->
    </div>
</section>


<!-- ===================================================
     PRICING SECTION
=================================================== -->
<section class="pricing section" id="pricing">
    <div class="container">
        <div class="section-header">
            <span class="section-label">Pricing</span>
            <h2 class="section-title">Simple, Transparent Pricing</h2>
            <p class="section-sub">
                No hidden fees. No surprises. Cancel anytime.
            </p>
        </div>

        <div class="pricing-grid">

            <!-- Basic Plan -->
            <div class="pricing-card">
                <div class="plan-header">
                    <div class="plan-icon" aria-hidden="true">⭐</div>
                    <h3 class="plan-name">Basic</h3>
                    <div class="plan-price">
                        <span class="currency">$</span>
                        <span class="amount">9</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="plan-tagline">Perfect for solo sellers and small kiosks.</p>
                </div>
                <ul class="plan-features" aria-label="Basic plan features">
                    <li class="plan-feature included">1 register / terminal</li>
                    <li class="plan-feature included">Up to 500 products</li>
                    <li class="plan-feature included">Basic sales reports</li>
                    <li class="plan-feature included">Email support</li>
                    <li class="plan-feature excluded">Customer loyalty module</li>
                    <li class="plan-feature excluded">Advanced analytics</li>
                    <li class="plan-feature excluded">API access</li>
                </ul>
                <a href="#contact" class="btn btn-outline btn-block" data-plan="Basic ($9/month)">Get Started</a>
            </div>

            <!-- Pro Plan (Recommended) -->
            <div class="pricing-card pricing-card-featured" aria-label="Recommended plan">
                <div class="badge-recommended">⚡ Most Popular</div>
                <div class="plan-header">
                    <div class="plan-icon" aria-hidden="true">💎</div>
                    <h3 class="plan-name">Pro</h3>
                    <div class="plan-price">
                        <span class="currency">$</span>
                        <span class="amount">19</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="plan-tagline">Ideal for growing retail stores and cafés.</p>
                </div>
                <ul class="plan-features" aria-label="Pro plan features">
                    <li class="plan-feature included">Up to 5 registers</li>
                    <li class="plan-feature included">Unlimited products</li>
                    <li class="plan-feature included">Advanced analytics</li>
                    <li class="plan-feature included">Customer loyalty module</li>
                    <li class="plan-feature included">Priority email support</li>
                    <li class="plan-feature included">Basic API access</li>
                    <li class="plan-feature excluded">Custom integrations</li>
                </ul>
                <a href="#contact" class="btn btn-primary btn-block" data-plan="Pro ($19/month)">Get Started</a>
            </div>

            <!-- Enterprise Plan -->
            <div class="pricing-card">
                <div class="plan-header">
                    <div class="plan-icon" aria-hidden="true">🏢</div>
                    <h3 class="plan-name">Enterprise</h3>
                    <div class="plan-price">
                        <span class="currency">$</span>
                        <span class="amount">49</span>
                        <span class="period">/month</span>
                    </div>
                    <p class="plan-tagline">Built for multi-location chains and franchises.</p>
                </div>
                <ul class="plan-features" aria-label="Enterprise plan features">
                    <li class="plan-feature included">Unlimited registers</li>
                    <li class="plan-feature included">Unlimited products</li>
                    <li class="plan-feature included">Full analytics suite</li>
                    <li class="plan-feature included">Advanced loyalty & CRM</li>
                    <li class="plan-feature included">24/7 phone support</li>
                    <li class="plan-feature included">Full API access</li>
                    <li class="plan-feature included">Custom integrations</li>
                </ul>
                <a href="#contact" class="btn btn-outline btn-block" data-plan="Enterprise ($49/month)">Get Started</a>
            </div>

        </div><!-- /.pricing-grid -->
    </div>
</section>


<!-- ===================================================
     CONTACT SECTION
=================================================== -->
<section class="contact-section section" id="contact">
    <div class="container">
        <div class="contact-inner">

            <!-- Left side info -->
            <div class="contact-info">
                <span class="section-label">Contact Us</span>
                <h2 class="section-title" style="text-align:left;">Let's Start a Conversation</h2>
                <p class="section-sub" style="text-align:left;">
                    Have a question, need a demo, or want a custom quote?
                    We'd love to hear from you. Our team typically replies within 24 hours.
                </p>

                <div class="contact-details">
                    <div class="contact-detail-item">
                        <div class="contact-detail-icon" aria-hidden="true">📧</div>
                        <div>
                            <div class="contact-detail-label">Email</div>
                            <div class="contact-detail-value">hello@quickpos.io</div>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <div class="contact-detail-icon" aria-hidden="true">📞</div>
                        <div>
                            <div class="contact-detail-label">Phone</div>
                            <div class="contact-detail-value">+1 (800) 123-4567</div>
                        </div>
                    </div>
                    <div class="contact-detail-item">
                        <div class="contact-detail-icon" aria-hidden="true">🌐</div>
                        <div>
                            <div class="contact-detail-label">Office</div>
                            <div class="contact-detail-value">San Francisco, CA</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right side form -->
            <div class="contact-form-wrap">

                <?php if (!empty($contact_message)): ?>
                <div class="form-alert form-alert-<?php echo htmlspecialchars($contact_type); ?>" role="alert">
                    <?php echo htmlspecialchars($contact_message); ?>
                </div>
                <?php endif; ?>

                <form class="contact-form"
                      action="contact.php"
                      method="POST"
                      id="contactForm"
                      novalidate>

                    <div class="form-group">
                        <label for="name" class="form-label">Full Name <span class="required" aria-hidden="true">*</span></label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            class="form-input"
                            placeholder="e.g. John Doe"
                            required
                            aria-required="true"
                            autocomplete="name"
                        />
                        <span class="form-error" id="nameError" aria-live="polite"></span>
                    </div>

                    <div class="form-group">
                        <label for="email" class="form-label">Email Address <span class="required" aria-hidden="true">*</span></label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            class="form-input"
                            placeholder="e.g. john@example.com"
                            required
                            aria-required="true"
                            autocomplete="email"
                        />
                        <span class="form-error" id="emailError" aria-live="polite"></span>
                    </div>

                    <div class="form-group">
                        <label for="message" class="form-label">Message <span class="required" aria-hidden="true">*</span></label>
                        <textarea
                            id="message"
                            name="message"
                            class="form-input form-textarea"
                            placeholder="Tell us about your business or ask a question…"
                            rows="5"
                            required
                            aria-required="true"
                        ></textarea>
                        <span class="form-error" id="messageError" aria-live="polite"></span>
                    </div>

                    <button type="submit" class="btn btn-primary btn-block" id="submitBtn">
                        Send Message
                    </button>

                </form>
            </div>

        </div>
    </div>
</section>


<!-- ===================================================
     FOOTER
=================================================== -->
<footer class="footer">
    <div class="container footer-inner">

        <!-- Brand -->
        <div class="footer-brand">
            <a href="#home" class="logo" aria-label="QuickPOS Home">
                <div class="logo-icon" aria-hidden="true">
                    <svg viewBox="0 0 36 36" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <rect width="36" height="36" rx="10" fill="url(#logoGradFooter)"/>
                        <path d="M10 11h16a1 1 0 011 1v8a1 1 0 01-1 1H10a1 1 0 01-1-1v-8a1 1 0 011-1z" fill="#fff" opacity=".9"/>
                        <rect x="13" y="23" width="10" height="2" rx="1" fill="#fff" opacity=".7"/>
                        <rect x="16" y="25" width="4" height="3" rx="1" fill="#fff" opacity=".7"/>
                        <circle cx="14" cy="15" r="1.5" fill="#6C63FF"/>
                        <circle cx="18" cy="15" r="1.5" fill="#6C63FF"/>
                        <circle cx="22" cy="15" r="1.5" fill="#6C63FF"/>
                        <defs>
                            <linearGradient id="logoGradFooter" x1="0" y1="0" x2="36" y2="36" gradientUnits="userSpaceOnUse">
                                <stop stop-color="#6C63FF"/>
                                <stop offset="1" stop-color="#3B82F6"/>
                            </linearGradient>
                        </defs>
                    </svg>
                </div>
                <span class="logo-text">QuickPOS</span>
            </a>
            <p class="footer-desc">
                The modern point-of-sale platform that grows with your business.
                Fast, reliable, and beautifully simple.
            </p>
            <!-- Social Media Placeholders -->
            <div class="social-links" aria-label="Social media links">
                <a href="#" class="social-btn" aria-label="QuickPOS on Twitter">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.74l7.73-8.835L1.254 2.25H8.08l4.253 5.622L18.244 2.25zM17.08 19.77h1.833L7.084 4.126H5.117L17.08 19.77z"/></svg>
                </a>
                <a href="#" class="social-btn" aria-label="QuickPOS on LinkedIn">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
                <a href="#" class="social-btn" aria-label="QuickPOS on Facebook">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M24 12.073c0-6.627-5.373-12-12-12s-12 5.373-12 12c0 5.99 4.388 10.954 10.125 11.854v-8.385H7.078v-3.47h3.047V9.43c0-3.007 1.792-4.669 4.533-4.669 1.312 0 2.686.235 2.686.235v2.953H15.83c-1.491 0-1.956.925-1.956 1.874v2.25h3.328l-.532 3.47h-2.796v8.385C19.612 23.027 24 18.062 24 12.073z"/></svg>
                </a>
                <a href="#" class="social-btn" aria-label="QuickPOS on Instagram">
                    <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                </a>
            </div>
        </div>

        <!-- Footer Nav Links -->
        <nav class="footer-nav" aria-label="Footer navigation">
            <div class="footer-col">
                <h4 class="footer-col-title">Product</h4>
                <ul>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#pricing">Pricing</a></li>
                    <li><a href="#">Changelog</a></li>
                    <li><a href="#">Roadmap</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4 class="footer-col-title">Company</h4>
                <ul>
                    <li><a href="#">About Us</a></li>
                    <li><a href="#">Blog</a></li>
                    <li><a href="#">Careers</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </div>
            <div class="footer-col">
                <h4 class="footer-col-title">Legal</h4>
                <ul>
                    <li><a href="#">Privacy Policy</a></li>
                    <li><a href="#">Terms of Service</a></li>
                    <li><a href="#">Cookie Policy</a></li>
                </ul>
            </div>
        </nav>

    </div>

    <!-- Bottom bar -->
    <div class="footer-bottom">
        <div class="container">
            <p>© <?php echo date('Y'); ?> QuickPOS. All rights reserved. — University SPM Semester Project.</p>
        </div>
    </div>
</footer>

<!-- Back to Top Button -->
<button type="button" class="back-to-top" id="backToTop" aria-label="Back to top" title="Back to top">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
        <polyline points="18 15 12 9 6 15"></polyline>
    </svg>
</button>


<!-- Main JavaScript -->
<script src="js/script.js"></script>

</body>
</html>
