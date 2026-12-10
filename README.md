# QuickPOS – Point of Sale System

A modern, responsive SaaS-style marketing landing page for **QuickPOS**, built as a university semester project for **Fundamentals of Software Project Management (SPM)**.

## Features
- **Sticky Navigation & Mobile Drawer:** Smooth scrolling to sections (`Features`, `Pricing`, `Contact`) with a responsive hamburger menu.
- **Hero & POS Dashboard Mockup:** Visual preview showing revenue, orders, customers, stock count, weekly sales chart, and recent orders.
- **Features Showcase:** Inventory Management, Sales Analytics, Customer Management, and Easy Integration cards with hover animations.
- **Pricing Tiers:** Basic (\$9/month), Pro (\$19/month, highlighted), and Enterprise (\$49/month).
- **Contact Form:** Client-side JavaScript validation paired with reusable server-side PHP validation (`includes/contact_validation.php` & `contact.php`) using the Post-Redirect-Get pattern.
- **Accessibility & UX:** Semantic HTML, ARIA attributes, back-to-top button, scroll-reveal animations, and reduced-motion support.

## Project Structure
```text
QuickPOS/
├── .github/
│   └── workflows/
│       └── php-ci.yml
├── css/
│   └── style.css
├── images/
├── includes/
│   └── contact_validation.php
├── js/
│   └── script.js
├── tests/
│   └── ContactFormTest.php
├── contact.php
├── index.php
└── README.md
```

## Run Locally
Start PHP's built-in development server from the project folder:
```powershell
php -S localhost:8080
```
*(If using XAMPP on Windows with restricted extensions, run `C:\xampp\php\php.exe -n -S localhost:8080`.)*

Then open **http://localhost:8080** in your browser.

## Run Automated Tests Locally
Run PHP syntax checks across all PHP files and execute the plain PHP contact-form validation test suite:
```powershell
php -l index.php
php -l contact.php
php -l includes/contact_validation.php
php -l tests/ContactFormTest.php
php tests/ContactFormTest.php
```
*(Or with XAMPP PHP on Windows: replace `php` with `C:\xampp\php\php.exe -n`.)*

The test suite verifies:
1. Empty name rejection
2. Invalid email rejection
3. Empty message rejection
4. Valid form input acceptance
5. HTML/whitespace sanitization
