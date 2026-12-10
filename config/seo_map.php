<?php

/**
 * Keyword-to-Page Mapping & Search Visibility Strategy for Nexteck.
 * Keeps primary intent, secondary keywords, and entity context aligned across the site.
 */
return [
    'home' => [
        'primary_keyword' => 'B2B Lead Generation Services',
        'secondary_keywords' => ['Digital Growth Strategy', 'Business Growth System', 'Technology Audit Services'],
        'intent' => 'Commercial / Overview',
        'schema' => ['Organization', 'WebSite', 'FAQPage'],
    ],
    'how-it-works' => [
        'primary_keyword' => 'Digital Growth Strategy',
        'secondary_keywords' => ['B2B Lead Generation Process', 'Lead Generation System'],
        'intent' => 'Informational / Process',
        'schema' => ['HowTo', 'BreadcrumbList'],
    ],
    'outbound' => [
        'primary_keyword' => 'Outbound Lead Generation',
        'secondary_keywords' => ['B2B Lead Generation Services', 'B2B Outreach Strategy'],
        'intent' => 'Commercial / Service',
        'schema' => ['Service', 'FAQPage', 'BreadcrumbList'],
    ],
    'inbound' => [
        'primary_keyword' => 'Inbound Marketing Services',
        'secondary_keywords' => ['B2B LinkedIn Marketing', 'Instagram Business Content'],
        'intent' => 'Commercial / Service',
        'schema' => ['Service', 'FAQPage', 'BreadcrumbList'],
    ],
    'seo-ai' => [
        'primary_keyword' => 'AI Search Optimization',
        'secondary_keywords' => ['SEO Services for Businesses', 'Generative Engine Optimization', 'Answer Engine Optimization'],
        'intent' => 'Informational / Service Overview',
        'schema' => ['Service', 'BreadcrumbList'],
    ],
    'seo-geo-aeo-aio-sxo' => [
        'primary_keyword' => 'SEO, GEO, AEO, AIO & SXO Services',
        'secondary_keywords' => [
            'SEO Services for Businesses',
            'Generative Engine Optimization',
            'GEO Services',
            'Answer Engine Optimization',
            'AEO Services',
            'AI Search Optimization',
            'AI Optimization Services',
            'Search Experience Optimization',
        ],
        'intent' => 'Commercial / Pillar Service',
        'schema' => ['Service', 'HowTo', 'FAQPage', 'BreadcrumbList'],
    ],
    'lead-conversion' => [
        'primary_keyword' => 'Website Conversion Optimization',
        'secondary_keywords' => ['B2B Lead Conversion', 'Discovery Call Funnel'],
        'intent' => 'Commercial / Service',
        'schema' => ['Service', 'FAQPage', 'BreadcrumbList'],
    ],
    'technology-audit' => [
        'primary_keyword' => 'Technology Audit Services',
        'secondary_keywords' => ['Free Business Technology Audit', 'Website Performance Review'],
        'intent' => 'High-Intent Conversion',
        'schema' => ['Service', 'FAQPage', 'BreadcrumbList'],
    ],
    'about' => [
        'primary_keyword' => 'Nexteck Consulting Ltd',
        'secondary_keywords' => ['UK Business Growth Consultancy', 'B2B Technology Advisory'],
        'intent' => 'Brand / Entity Trust',
        'schema' => ['Organization', 'BreadcrumbList'],
    ],
    'contact' => [
        'primary_keyword' => 'Contact Nexteck Consulting',
        'secondary_keywords' => ['B2B Lead Generation Consultation'],
        'intent' => 'Transactional / Contact',
        'schema' => ['ContactPage', 'BreadcrumbList'],
    ],
];
