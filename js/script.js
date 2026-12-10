/**
 * js/script.js — QuickPOS Landing Page JavaScript
 * University Semester Project — SPM
 *
 * Features:
 *  1. Sticky navbar with scroll-based styling
 *  2. Mobile hamburger menu toggle
 *  3. Close mobile menu on nav-link click
 *  4. Smooth scroll polyfill (native CSS fallback already set)
 *  5. Scroll-reveal animations for sections
 *  6. Active nav-link highlight on scroll (IntersectionObserver)
 *  7. Contact form client-side validation
 *  8. Submit button loading state
 */

(function () {
    'use strict';

    /* ============================================================
       1. DOM REFERENCES
    ============================================================ */
    const navbar     = document.getElementById('navbar');
    const hamburger  = document.getElementById('hamburger');
    const navLinks   = document.getElementById('navLinks');
    const navLinkItems = navLinks ? navLinks.querySelectorAll('.nav-link') : [];
    const contactForm = document.getElementById('contactForm');
    const submitBtn  = document.getElementById('submitBtn');

    /* ============================================================
       2. STICKY NAVBAR — add class when page is scrolled
    ============================================================ */
    function handleNavbarScroll() {
        if (window.scrollY > 60) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    }

    if (navbar) {
        window.addEventListener('scroll', handleNavbarScroll, { passive: true });
        // Run once on page load in case user refreshes mid-page
        handleNavbarScroll();
    }

    /* ============================================================
       3. MOBILE HAMBURGER MENU
    ============================================================ */
    const MOBILE_BREAKPOINT = 767;

    function syncNavAccessibility() {
        if (!navLinks) return;
        const isMobile = window.innerWidth <= MOBILE_BREAKPOINT;
        const isOpen = navLinks.classList.contains('open');
        if (isMobile && !isOpen) {
            navLinks.setAttribute('aria-hidden', 'true');
        } else {
            navLinks.removeAttribute('aria-hidden');
        }
    }

    function openMenu() {
        hamburger.classList.add('open');
        hamburger.setAttribute('aria-expanded', 'true');
        navLinks.classList.add('open');
        document.body.style.overflow = 'hidden'; // prevent background scroll
        syncNavAccessibility();
    }

    function closeMenu() {
        hamburger.classList.remove('open');
        hamburger.setAttribute('aria-expanded', 'false');
        navLinks.classList.remove('open');
        document.body.style.overflow = '';
        syncNavAccessibility();
    }

    if (hamburger && navLinks) {
        syncNavAccessibility();

        hamburger.addEventListener('click', function () {
            const isOpen = hamburger.classList.contains('open');
            if (isOpen) {
                closeMenu();
            } else {
                openMenu();
            }
        });

        // Close menu when a nav link is clicked
        navLinkItems.forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        // Close menu on Escape key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && hamburger.classList.contains('open')) {
                closeMenu();
                hamburger.focus();
            }
        });

        // Close menu when clicking outside nav (on the overlay)
        navLinks.addEventListener('click', function (e) {
            if (e.target === navLinks) {
                closeMenu();
            }
        });

        // Auto-close mobile drawer when resizing up to tablet/desktop
        window.addEventListener('resize', function () {
            if (window.innerWidth > MOBILE_BREAKPOINT && hamburger.classList.contains('open')) {
                closeMenu();
            } else {
                syncNavAccessibility();
            }
        });
    }

    /* ============================================================
       4. SCROLL-REVEAL ANIMATIONS
       Adds "reveal" class to elements; CSS transitions handle
       the actual animation so it respects prefers-reduced-motion.
    ============================================================ */
    function initScrollReveal() {
        // Elements to animate on scroll
        const revealTargets = [
            '.feature-card',
            '.pricing-card',
            '.contact-info',
            '.contact-form-wrap',
            '.section-header',
            '.footer-brand',
            '.footer-nav',
        ];

        const elementsToReveal = [];

        revealTargets.forEach(function (selector) {
            document.querySelectorAll(selector).forEach(function (el, index) {
                el.classList.add('reveal');

                // Stagger siblings within feature / pricing grids
                if (el.classList.contains('feature-card') ||
                    el.classList.contains('pricing-card')) {
                    if (index % 4 === 1) el.classList.add('reveal-delay-1');
                    if (index % 4 === 2) el.classList.add('reveal-delay-2');
                    if (index % 4 === 3) el.classList.add('reveal-delay-3');
                }

                elementsToReveal.push(el);
            });
        });

        if (!elementsToReveal.length) return;

        const observer = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    // Unobserve after first reveal for performance
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '0px 0px -40px 0px',
        });

        elementsToReveal.forEach(function (el) {
            observer.observe(el);
        });
    }

    /* ============================================================
       5. ACTIVE NAV HIGHLIGHT ON SCROLL
       Highlights the matching nav link when its section is visible.
    ============================================================ */
    function initActiveNav() {
        const sections = document.querySelectorAll('section[id]');
        if (!sections.length || !navLinkItems.length) return;

        const sectionObserver = new IntersectionObserver(function (entries) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    const id = entry.target.getAttribute('id');
                    navLinkItems.forEach(function (link) {
                        link.classList.remove('active');
                        if (link.getAttribute('href') === '#' + id) {
                            link.classList.add('active');
                        }
                    });
                }
            });
        }, {
            rootMargin: '-30% 0px -60% 0px',
        });

        sections.forEach(function (section) {
            sectionObserver.observe(section);
        });
    }

    // Add active nav style in CSS dynamically
    (function injectActiveNavStyle() {
        const style = document.createElement('style');
        style.textContent = `
            .nav-link.active {
                color: var(--text-primary) !important;
            }
            .nav-link.active::after {
                width: 100% !important;
            }
        `;
        document.head.appendChild(style);
    }());

    /* ============================================================
       6. CONTACT FORM CLIENT-SIDE VALIDATION
       Validates inputs before allowing POST to contact.php.
       Server-side validation lives in contact.php.
    ============================================================ */
    function getInputElement(id) {
        return document.getElementById(id);
    }

    function getErrorElement(id) {
        return document.getElementById(id + 'Error');
    }

    function showError(fieldId, message) {
        const input = getInputElement(fieldId);
        const error = getErrorElement(fieldId);
        if (input)  input.classList.add('error');
        if (error)  error.textContent = message;
    }

    function clearError(fieldId) {
        const input = getInputElement(fieldId);
        const error = getErrorElement(fieldId);
        if (input)  input.classList.remove('error');
        if (error)  error.textContent = '';
    }

    function validateEmail(email) {
        // RFC-compatible simple email regex
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function validateForm() {
        let isValid = true;

        // Name
        const nameEl = getInputElement('name');
        if (nameEl) {
            const name = nameEl.value.trim();
            if (!name) {
                showError('name', 'Full name is required.');
                isValid = false;
            } else if (name.length < 2) {
                showError('name', 'Name must be at least 2 characters.');
                isValid = false;
            } else {
                clearError('name');
            }
        }

        // Email
        const emailEl = getInputElement('email');
        if (emailEl) {
            const email = emailEl.value.trim();
            if (!email) {
                showError('email', 'Email address is required.');
                isValid = false;
            } else if (!validateEmail(email)) {
                showError('email', 'Please enter a valid email address.');
                isValid = false;
            } else {
                clearError('email');
            }
        }

        // Message
        const messageEl = getInputElement('message');
        if (messageEl) {
            const message = messageEl.value.trim();
            if (!message) {
                showError('message', 'Message cannot be empty.');
                isValid = false;
            } else if (message.length < 10) {
                showError('message', 'Message must be at least 10 characters.');
                isValid = false;
            } else {
                clearError('message');
            }
        }

        return isValid;
    }

    function setButtonLoading(isLoading) {
        if (!submitBtn) return;
        if (isLoading) {
            submitBtn.disabled = true;
            submitBtn.dataset.originalText = submitBtn.textContent;
            submitBtn.textContent = 'Sending…';
            submitBtn.style.opacity = '0.75';
        } else {
            submitBtn.disabled = false;
            submitBtn.textContent = submitBtn.dataset.originalText || 'Send Message';
            submitBtn.style.opacity = '';
        }
    }

    if (contactForm) {
        // Live validation on blur
        ['name', 'email', 'message'].forEach(function (fieldId) {
            const el = getInputElement(fieldId);
            if (!el) return;

            el.addEventListener('blur', function () {
                validateForm();
            });

            el.addEventListener('input', function () {
                // Clear error as user types after first validation
                if (el.classList.contains('error')) {
                    validateForm();
                }
            });
        });

        // Submit
        contactForm.addEventListener('submit', function (e) {
            const isValid = validateForm();

            if (!isValid) {
                e.preventDefault();
                // Scroll to first error field
                const firstError = contactForm.querySelector('.form-input.error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    firstError.focus();
                }
                return;
            }

            // Form is valid — show loading state while PHP processes
            setButtonLoading(true);
            // Allow form submission to proceed naturally to contact.php
        });
    }

    /* ============================================================
       7. SMOOTH SCROLL FOR BROWSERS THAT DON'T SUPPORT CSS
       scroll-behavior: smooth (edge cases / older browsers)
    ============================================================ */
    document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if (targetId === '#') return;

            const targetEl = document.querySelector(targetId);
            if (!targetEl) return;

            // Let CSS handle it; this is a polyfill for older browsers only
            if (!('scrollBehavior' in document.documentElement.style)) {
                e.preventDefault();
                targetEl.scrollIntoView({ behavior: 'smooth' });
            }
        });
    });

    /* ============================================================
       8. AUTO-DISMISS FLASH ALERT (success / error from PHP)
    ============================================================ */
    const flashAlert = document.querySelector('.form-alert');
    if (flashAlert) {
        setTimeout(function () {
            flashAlert.style.transition = 'opacity 0.5s ease';
            flashAlert.style.opacity = '0';
            setTimeout(function () {
                flashAlert.remove();
            }, 500);
        }, 6000);
    }

    /* ============================================================
       9. BACK TO TOP BUTTON
    ============================================================ */
    const backToTopBtn = document.getElementById('backToTop');

    function handleBackToTopVisibility() {
        if (!backToTopBtn) return;
        if (window.scrollY > 400) {
            backToTopBtn.classList.add('visible');
        } else {
            backToTopBtn.classList.remove('visible');
        }
    }

    if (backToTopBtn) {
        window.addEventListener('scroll', handleBackToTopVisibility, { passive: true });
        handleBackToTopVisibility();

        backToTopBtn.addEventListener('click', function () {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });
    }

    /* ============================================================
       10. PRICING PLAN PRE-FILL FOR CONTACT FORM
    ============================================================ */
    const planButtons = document.querySelectorAll('[data-plan]');
    const messageField = getInputElement('message');

    if (planButtons.length && messageField) {
        planButtons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const planName = this.getAttribute('data-plan');
                const currentVal = messageField.value.trim();
                const isAutoFilled = messageField.dataset.autofilled === 'true';

                if (!currentVal || isAutoFilled) {
                    messageField.value = "Hi QuickPOS team, I'm interested in the " + planName + ' plan and would like to get started.';
                    messageField.dataset.autofilled = 'true';
                    clearError('message');
                }
            });
        });

        messageField.addEventListener('input', function () {
            messageField.dataset.autofilled = 'false';
        });
    }

    /* ============================================================
       11. INITIALISE
    ============================================================ */
    function init() {
        initScrollReveal();
        initActiveNav();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }

}());
