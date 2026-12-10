<?php

return [
    'brand_name' => 'Nexteck',
    'legal_name' => 'Nexteck Consulting Ltd',
    'registration_notice' => 'Registered in England & Wales.',
    'headquarters' => 'London, United Kingdom',
    'service_areas' => ['United Kingdom', 'United States', 'United Arab Emirates'],

    // Verified contact details from thenexteck.com
    'contact_email' => env('NEXTECK_CONTACT_EMAIL', 'info@nexteck.co.uk'),
    'notification_email' => env('NEXTECK_NOTIFICATION_EMAIL', 'info@nexteck.co.uk'),
    'phone_display' => '+44 (0)78 7917 5585',
    'phone_href' => '+447879175585',

    // Database auto-setup route configuration
    'db_setup_enabled' => filter_var(env('DB_SETUP_ENABLED', true), FILTER_VALIDATE_BOOLEAN),
    'db_setup_token' => env('DB_SETUP_TOKEN', 'nexteck-setup-2026'),

    // Default admin bootstrap credentials (override in .env before deploying live)
    'admin_name' => env('ADMIN_NAME', 'Nexteck Admin'),
    'admin_email' => env('ADMIN_EMAIL', 'admin@nexteck.co.uk'),
    'admin_password' => env('ADMIN_PASSWORD', 'NexteckAdmin@2026!'),

    // Enquiry statuses
    'statuses' => [
        'New',
        'Contacted',
        'In Progress',
        'Converted',
        'Closed',
    ],

    // Service options for contact form & filters
    'services' => [
        'Outbound Lead Generation',
        'Inbound Marketing',
        'SEO, AEO & GEO Visibility',
        'SEO, GEO, AEO, AIO & SXO Services',
        'Lead Conversion Optimisation',
        'Free Technology Audit',
        'Complete Business Growth System',
        'Custom Software & Automation',
    ],

    // Analytics, Tag Manager & Webmaster Verification (configured via .env)
    'analytics' => [
        'ga4_id' => env('GA4_MEASUREMENT_ID'),
        'gtm_id' => env('GTM_CONTAINER_ID'),
        'gsc_verification' => env('GSC_SITE_VERIFICATION'),
        'bing_verification' => env('BING_SITE_VERIFICATION'),
    ],

    // Industry options for technology audit form
    'industries' => [
        'Professional & Consulting Services',
        'Manufacturing & Engineering',
        'Logistics & Supply Chain',
        'Technology & SaaS',
        'Financial & Legal Services',
        'Healthcare & Life Sciences',
        'Construction & Property',
        'Retail & B2B Distribution',
        'Other',
    ],

    // Company size options
    'company_sizes' => [
        '1–10 employees',
        '11–25 employees',
        '26–50 employees',
        '51–100 employees',
        '101–250 employees',
        '250+ employees',
    ],
];
