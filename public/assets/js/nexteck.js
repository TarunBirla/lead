(function () {
    'use strict';

    function trackEvent(eventName, params) {
        window.dataLayer = window.dataLayer || [];
        var payload = Object.assign({ event: eventName, page_path: window.location.pathname }, params || {});
        window.dataLayer.push(payload);

        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, params || {});
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        // Mobile navigation toggle (public + admin)
        function bindMenuToggle(btnId, navId) {
            var btn = document.getElementById(btnId);
            var nav = document.getElementById(navId);
            if (!btn || !nav) return;

            btn.addEventListener('click', function () {
                var isOpen = !nav.classList.contains('hidden');
                if (isOpen) {
                    nav.classList.add('hidden');
                    nav.classList.remove('flex');
                    btn.setAttribute('aria-expanded', 'false');
                } else {
                    nav.classList.remove('hidden');
                    nav.classList.add('flex');
                    btn.setAttribute('aria-expanded', 'true');
                }
            });

            // Close mobile nav when clicking an anchor link
            nav.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    nav.classList.add('hidden');
                    nav.classList.remove('flex');
                    btn.setAttribute('aria-expanded', 'false');
                });
            });
        }

        bindMenuToggle('nx-menu-toggle', 'nx-mobile-nav');
        bindMenuToggle('admin-menu-toggle', 'admin-mobile-nav');

        // Desktop Services Dropdown
        var ddWrapper = document.getElementById('nx-services-dropdown');
        var ddToggle = document.getElementById('nx-services-toggle');
        var ddMenu = document.getElementById('nx-services-menu');
        var ddCloseTimer = null;

        if (ddWrapper && ddToggle && ddMenu) {
            function openDropdown() {
                clearTimeout(ddCloseTimer);
                ddMenu.classList.remove('hidden');
                ddToggle.setAttribute('aria-expanded', 'true');
            }
            function closeDropdown() {
                ddMenu.classList.add('hidden');
                ddToggle.setAttribute('aria-expanded', 'false');
            }

            ddToggle.addEventListener('click', function (e) {
                e.preventDefault();
                if (ddMenu.classList.contains('hidden')) {
                    openDropdown();
                } else {
                    closeDropdown();
                }
            });

            ddWrapper.addEventListener('mouseenter', function () {
                if (window.innerWidth >= 768) openDropdown();
            });
            ddWrapper.addEventListener('mouseleave', function () {
                if (window.innerWidth >= 768) {
                    ddCloseTimer = setTimeout(closeDropdown, 120);
                }
            });

            document.addEventListener('click', function (e) {
                if (!ddWrapper.contains(e.target)) {
                    closeDropdown();
                }
            });
            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') closeDropdown();
            });
        }

        // FAQ Accordions
        document.querySelectorAll('.nx-faq-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                var targetId = btn.getAttribute('data-faq-target');
                var panel = targetId ? document.getElementById(targetId) : null;
                if (!panel) return;

                var group = btn.closest('.nx-faq-group');
                var isExpanded = btn.getAttribute('aria-expanded') === 'true';

                if (group) {
                    group.querySelectorAll('.nx-faq-btn').forEach(function (otherBtn) {
                        var otherId = otherBtn.getAttribute('data-faq-target');
                        var otherPanel = otherId ? document.getElementById(otherId) : null;
                        otherBtn.setAttribute('aria-expanded', 'false');
                        if (otherPanel) otherPanel.classList.add('hidden');
                    });
                }

                if (!isExpanded) {
                    btn.setAttribute('aria-expanded', 'true');
                    panel.classList.remove('hidden');
                }
            });
        });

        // GA4 / GTM CTA & channel tracking
        document.addEventListener('click', function (e) {
            var cta = e.target.closest('[data-nx-cta]');
            if (cta) {
                trackEvent('cta_click', {
                    cta_text: (cta.textContent || '').trim(),
                    cta_destination: cta.getAttribute('href') || ''
                });
            }
            var channelLink = e.target.closest('a[href^="mailto:"], a[href^="tel:"]');
            if (channelLink) {
                var href = channelLink.getAttribute('href') || '';
                trackEvent('contact_channel_click', {
                    channel: href.indexOf('mailto:') === 0 ? 'email' : 'phone',
                    target: href
                });
            }
        });

        // Client-side validation + double-submit guard + form event tracking
        document.querySelectorAll('.nx-validated-form').forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    form.classList.add('was-validated');
                    var firstInvalid = form.querySelector(':invalid');
                    if (firstInvalid) firstInvalid.focus();
                    return;
                }

                if (form.getAttribute('data-submitted') === 'true') {
                    event.preventDefault();
                    return;
                }

                var action = form.getAttribute('action') || '';
                var formType = action.indexOf('technology-audit') !== -1 ? 'technology_audit_form' : 'contact_enquiry_form';
                trackEvent('enquiry_form_submit', { form_type: formType });

                form.setAttribute('data-submitted', 'true');
                var btn = form.querySelector('button[type="submit"]');
                if (btn) {
                    var loadingText = btn.getAttribute('data-loading-text') || 'Submitting...';
                    btn.disabled = true;
                    btn.classList.add('opacity-75', 'cursor-not-allowed');
                    btn.textContent = loadingText;
                }
            });
        });
    });
})();
