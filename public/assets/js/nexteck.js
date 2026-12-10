(function ($) {
    'use strict';

    function trackEvent(eventName, params) {
        window.dataLayer = window.dataLayer || [];
        var payload = $.extend({ event: eventName, page_path: window.location.pathname }, params || {});
        window.dataLayer.push(payload);

        if (typeof window.gtag === 'function') {
            window.gtag('event', eventName, params || {});
        }
    }

    $(function () {
        // Initialize AOS respecting reduced motion
        if (typeof AOS !== 'undefined') {
            var prefersReduced = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
            AOS.init({
                duration: 650,
                easing: 'ease-out-cubic',
                once: true,
                offset: 60,
                disable: prefersReduced
            });
        }

        // Sticky Navbar Shadow on Scroll
        var $navbar = $('#nxMainNav');
        function updateNavbarScroll() {
            if ($(window).scrollTop() > 16) {
                $navbar.addClass('is-scrolled');
            } else {
                $navbar.removeClass('is-scrolled');
            }
        }
        updateNavbarScroll();
        $(window).on('scroll', updateNavbarScroll);

        // Desktop hover dropdown enhancement (keeps click/keyboard intact)
        $('.nx-nav-dropdown').on('mouseenter', function () {
            if (window.innerWidth >= 992) {
                var toggleEl = $(this).find('[data-bs-toggle="dropdown"]')[0];
                if (toggleEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Dropdown.getOrCreateInstance(toggleEl).show();
                }
            }
        }).on('mouseleave', function () {
            if (window.innerWidth >= 992) {
                var toggleEl = $(this).find('[data-bs-toggle="dropdown"]')[0];
                if (toggleEl && typeof bootstrap !== 'undefined') {
                    bootstrap.Dropdown.getOrCreateInstance(toggleEl).hide();
                }
            }
        });

        // Conversion & CTA Interaction Tracking (GA4 / GTM ready)
        $(document).on('click', '.btn-nx-primary, .btn-nx-secondary, .nx-cta-band a', function () {
            var label = $.trim($(this).text());
            var href = $(this).attr('href') || '';
            trackEvent('cta_click', {
                cta_text: label,
                cta_destination: href
            });
        });

        $(document).on('click', 'a[href^="mailto:"], a[href^="tel:"]', function () {
            var href = $(this).attr('href') || '';
            trackEvent('contact_channel_click', {
                channel: href.indexOf('mailto:') === 0 ? 'email' : 'phone',
                target: href
            });
        });

        // Client-side Bootstrap validation + double-submit guard + form event tracking
        $('.nx-validated-form').on('submit', function (event) {
            var form = this;
            var $form = $(form);

            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
                $form.addClass('was-validated');
                var $firstInvalid = $form.find(':invalid').first();
                if ($firstInvalid.length) {
                    $firstInvalid.focus();
                }
                return;
            }

            if ($form.data('submitted') === true) {
                event.preventDefault();
                return;
            }

            var action = $form.attr('action') || '';
            var formType = action.indexOf('technology-audit') !== -1 ? 'technology_audit_form' : 'contact_enquiry_form';
            trackEvent('enquiry_form_submit', { form_type: formType });

            $form.data('submitted', true);
            var $btn = $form.find('button[type="submit"]');
            var loadingText = $btn.data('loading-text') || 'Submitting...';
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span>' + loadingText);
        });
    });
})(jQuery);
