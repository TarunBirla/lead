@extends('layouts.app')

@section('title', 'SEO, GEO, AEO, AIO & SXO Services | Search & AI Growth Strategy — Nexteck')
@section('meta_description', 'SEO, GEO, AEO, AIO & SXO Services by Nexteck: improve traditional search visibility, generative AI readiness, direct answer clarity, and visitor conversion.')
@section('canonical', route('seo-geo-aeo-aio-sxo'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "Service",
    "name": "SEO, GEO, AEO, AIO & SXO Services",
    "provider": { "@id": "{{ url('/') }}#organization" },
    "serviceType": [
        "Search Engine Optimization (SEO)",
        "Generative Engine Optimization (GEO)",
        "Answer Engine Optimization (AEO)",
        "AI Optimization (AIO)",
        "Search Experience Optimization (SXO)"
    ],
    "description": "Integrated search visibility and conversion optimisation covering technical SEO, generative engine readiness (GEO), answer engine structure (AEO), AI entity clarity (AIO), and search experience optimisation (SXO).",
    "areaServed": ["United Kingdom", "United States", "United Arab Emirates"]
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "HowTo",
    "name": "How Nexteck Implements SEO, GEO, AEO, AIO and SXO Together",
    "description": "A five-stage process to build search-friendly, AI-readable, high-converting business websites without guesswork.",
    "step": [
        {"@type": "HowToStep", "position": 1, "name": "Keyword & Question Mapping", "text": "Map commercial service terms and real buyer questions to dedicated pages so every page has one clear search intent."},
        {"@type": "HowToStep", "position": 2, "name": "Technical SEO & Crawlable Architecture", "text": "Ensure server-rendered HTML, clean canonical URLs, WebP images, fast loading, XML sitemap, and intentional crawler access."},
        {"@type": "HowToStep", "position": 3, "name": "Answer-First & Context-Rich Content", "text": "Structure each section with direct 40-60 word answers, plain-English examples, comparisons, and consistent brand context."},
        {"@type": "HowToStep", "position": 4, "name": "Structured Data & Entity Alignment", "text": "Implement Organization, Service, BreadcrumbList, FAQPage, and HowTo JSON-LD schema aligned with visible page facts."},
        {"@type": "HowToStep", "position": 5, "name": "Search Experience & Measurement Setup", "text": "Refine page layout, CTAs, and enquiry forms while tracking organic performance via Search Console, Bing Webmaster Tools, and GA4."}
    ]
}
</script>
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "What is the difference between SEO, GEO, AEO, AIO and SXO?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "SEO helps pages appear in traditional search results like Google and Bing. AEO structures clear answers for featured snippets and voice queries. GEO and AIO organise factual, context-rich content and schema so AI search tools can understand your business accurately. SXO turns those search visitors into genuine enquiries."
            }
        },
        {
            "@type": "Question",
            "name": "Can any agency guarantee rankings on Google or mentions in ChatGPT, Gemini, or Perplexity?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. Search engines and AI platforms use independent systems that nobody controls externally. Nexteck never guarantees rankings or AI citations; instead, we implement strong technical foundations, factual clarity, and measurable user-experience improvements."
            }
        },
        {
            "@type": "Question",
            "name": "Why should businesses combine SEO and SXO instead of focusing on traffic alone?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Traffic without conversion brings very little return. Combining SEO with Search Experience Optimization ensures visitors land on fast, clear pages with obvious next steps such as booking a Free Technology Audit or sending an enquiry."
            }
        },
        {
            "@type": "Question",
            "name": "What tools are used to measure search and AI visibility progress?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "We prepare websites for Google Search Console, Bing Webmaster Tools, Google Analytics 4, Google Tag Manager, and form/CTA conversion event tracking alongside periodic manual checks of how search and AI platforms describe your services."
            }
        }
    ]
}
</script>
@endpush

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [
        ['label' => 'Services', 'url' => route('how-it-works')],
        ['label' => 'SEO, GEO, AEO, AIO & SXO Services', 'url' => route('seo-geo-aeo-aio-sxo')],
    ],
    'eyebrow' => 'SEARCH VISIBILITY & AI GROWTH STRATEGY',
    'title' => 'SEO, GEO, AEO, AIO & SXO Services',
    'description' => 'One integrated strategy built to help search engines rank your pages clearly, AI platforms understand your business accurately, and real buyers convert into enquiries.',
    'primaryText' => 'Book Your Free Technology Audit',
    'primaryUrl' => route('technology-audit'),
    'secondaryText' => 'Speak With Nexteck',
    'secondaryUrl' => route('contact'),
    'image' => 'assets/images/services/seo-ai-visibility.webp',
    'imageAlt' => 'Nexteck strategist reviewing SEO, GEO, AEO, AIO and SXO visibility reports with a business owner',
    'badgeTitle' => '5 Pillars Connected',
    'badgeSubtitle' => 'Built for Google, AI Search & Real Buyers',
])

{{-- Framework Overview --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="max-w-3xl mb-gutter-lg">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">HOW THE 5 PILLARS WORK TOGETHER</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface mb-gutter-sm">What Do SEO, GEO, AEO, AIO, and SXO Mean for a Business Owner?</h2>
            <p class="font-body text-body-lg text-light-on-surface-variant">
                Buyers still use Google and Bing, but they also read instant answer boxes and ask AI assistants for shortlists. When a visitor clicks through, your website experience determines whether they enquire or leave. These five disciplines work as one connected system.
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
            <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <img src="{{ asset('assets/images/illustrations/seo-geo-aeo-aio-sxo-framework.svg') }}" alt="Diagram connecting SEO, GEO, AEO, AIO and SXO into discoverable, high-converting business pages" loading="lazy" class="w-full h-auto">
            </div>
            <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant">
                <img src="{{ asset('assets/images/illustrations/seo-aeo-geo-comparison.svg') }}" alt="Comparison of traditional search results, featured answer boxes, and AI assistant summaries" loading="lazy" class="w-full h-auto">
            </div>
        </div>
    </div>
</section>

{{-- 5 Individual Pillar Cards --}}
<section class="border-b border-light-outline-variant bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="mb-gutter-xl">
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">FIVE SPECIALISED DISCIPLINES</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">Each Pillar Explained in Plain English</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Clear definitions, practical actions, and real business benefits.</p>
        </div>

        @php
            $pillars = [
                [
                    'id' => 'pillar-seo',
                    'code' => 'PILLAR 01 · SEO',
                    'title' => 'Traditional Google Search Visibility (SEO)',
                    'what' => 'Search Engine Optimization ensures your website can be crawled, indexed, and understood easily by Google and Bing when potential clients search for services you provide.',
                    'benefit' => 'Builds steady, compounding organic visibility for high-intent commercial searches without paying per click for every visit.',
                    'items' => ['Keyword-to-page mapping matched to buyer intent', 'Unique SEO titles, meta descriptions & H1–H3 structure', 'Clean canonical URLs, WebP images & lazy loading', 'XML sitemap, robots.txt & internal linking'],
                ],
                [
                    'id' => 'pillar-geo',
                    'code' => 'PILLAR 02 · GEO',
                    'title' => 'Generative Engine Visibility (GEO)',
                    'what' => 'Generative Engine Optimization structures your website with authoritative, factual, context-rich explanations and topic clusters so AI-powered search tools can interpret your expertise accurately.',
                    'benefit' => 'Reduces ambiguity about who your company serves, where you operate, and how your services compare — supporting accurate brand representation.',
                    'items' => ['Clear definitions, comparisons & honest explanations', 'Consistent company profile & service context across pages', 'Topic clusters linking related growth services', 'Optional llms.txt discovery index (no false guarantees)'],
                ],
                [
                    'id' => 'pillar-aeo',
                    'code' => 'PILLAR 03 · AEO',
                    'title' => 'Answer Engine Optimization (AEO)',
                    'what' => 'Answer Engine Optimization formats pages around the exact spoken and typed questions buyers ask — providing concise 40–60 word answers up front, followed by practical detail.',
                    'benefit' => 'Makes your website suitable for featured answer boxes, "People Also Ask" results, and voice-search queries from busy decision-makers.',
                    'items' => ['Question-based headings & concise answer-first summaries', 'What-Is, How-To, Why-Choose & comparison blocks', 'Compliant FAQPage schema on genuine FAQ sections', 'HowTo schema for real step-by-step workflows'],
                ],
                [
                    'id' => 'pillar-aio',
                    'code' => 'PILLAR 04 · AIO',
                    'title' => 'AI Search & Content Optimization (AIO)',
                    'what' => 'AI Optimization builds a consistent, machine-readable knowledge base across your site — connecting your Organisation, Services, Location, and Breadcrumbs cleanly without fluff.',
                    'benefit' => 'Ensures human-reviewed, factually accurate brand data is easy for both traditional crawlers and AI crawlers to verify consistently.',
                    'items' => ['Unified Organization, Service & WebSite entity graph', 'Consistent verified contact, location & service facts', 'Intentional AI crawler rules in robots.txt', 'Human-checked writing free of keyword stuffing'],
                ],
                [
                    'id' => 'pillar-sxo',
                    'code' => 'PILLAR 05 · SXO',
                    'title' => 'Search Experience & Conversion Optimization (SXO)',
                    'what' => 'Search Experience Optimization combines search visibility with thoughtful UX and conversion design — making sure visitors who arrive from search actually understand your value and book a conversation.',
                    'benefit' => 'Turns search visits into qualified enquiries through fast pages, accessible typography, clear visual diagrams, and friction-free forms.',
                    'items' => ['Mobile-first responsive layouts & accessible contrast', 'Strong hero headlines, visuals & strategic CTAs', 'Simple Contact & Free Technology Audit forms', 'GA4 & GTM event tracking for CTAs & form enquiries'],
                ],
            ];
        @endphp

        <div class="flex flex-col gap-gutter-lg">
            @foreach ($pillars as $p)
                <article id="{{ $p['id'] }}" class="p-gutter-lg lg:p-gutter-xl rounded bg-light-surface border border-light-outline-variant">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-lg items-center">
                        <div class="lg:col-span-7 flex flex-col gap-gutter-sm">
                            <span class="self-start px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">{{ $p['code'] }}</span>
                            <h3 class="font-headline text-headline-md text-light-on-surface">{{ $p['title'] }}</h3>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                <strong class="text-light-on-surface">What it is:</strong> {{ $p['what'] }}
                            </p>
                            <p class="font-body text-body-md text-light-on-surface-variant">
                                <strong class="text-light-on-surface">Business benefit:</strong> {{ $p['benefit'] }}
                            </p>
                        </div>
                        <div class="lg:col-span-5">
                            <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-xs">
                                <span class="font-label text-label-sm text-light-primary mb-1">WHAT NEXTECK IMPLEMENTS</span>
                                @foreach ($p['items'] as $item)
                                    <div class="flex items-start gap-gutter-xs font-body text-body-sm text-light-on-surface">
                                        <span class="material-symbols-outlined text-light-secondary text-body-lg shrink-0" aria-hidden="true">check</span>
                                        <span>{{ $item }}</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Side-by-Side Comparison Table + Implementation --}}
<section class="border-b border-light-outline-variant bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section flex flex-col gap-gutter-xl">
        <div>
            <span class="font-label text-label-md text-light-primary block mb-gutter-xs">SIDE-BY-SIDE COMPARISON</span>
            <h2 class="font-headline text-headline-lg text-light-on-surface">How Do SEO, GEO, AEO, AIO, and SXO Differ?</h2>
            <p class="font-body text-body-md text-light-on-surface-variant mt-gutter-xs">Each focuses on a distinct layer of how modern B2B buyers discover and choose a partner.</p>
        </div>

        <div class="w-full overflow-x-auto rounded border border-light-outline-variant bg-light-surface-container-lowest">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-light-surface-container-low border-b border-light-outline-variant">
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">DISCIPLINE</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">PRIMARY FOCUS</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-on-surface-variant">KEY DELIVERABLES</th>
                        <th scope="col" class="px-gutter-md py-3 font-label text-label-md text-light-secondary">MAIN BUSINESS OUTCOME</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-light-outline-variant">
                    <tr>
                        <td class="px-gutter-md py-3.5 font-label text-label-md text-light-primary whitespace-nowrap">SEO</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Traditional search engines (Google, Bing)</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Keyword mapping, technical HTML, sitemaps, internal links</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Sustainable organic search visibility</td>
                    </tr>
                    <tr>
                        <td class="px-gutter-md py-3.5 font-label text-label-md text-light-secondary whitespace-nowrap">GEO</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Generative AI search &amp; summaries</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Context-rich guides, comparisons, topic clusters, entity clarity</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Accurate representation in AI-assisted discovery</td>
                    </tr>
                    <tr>
                        <td class="px-gutter-md py-3.5 font-label text-label-md text-light-primary whitespace-nowrap">AEO</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Direct answers, snippets &amp; voice queries</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Question headings, 40–60 word answers, FAQPage &amp; HowTo schema</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Faster clarity for buyers asking specific questions</td>
                    </tr>
                    <tr>
                        <td class="px-gutter-md py-3.5 font-label text-label-md text-light-secondary whitespace-nowrap">AIO</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Consistent machine-readable brand knowledge</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">JSON-LD entity graph, crawler rules, verified company facts</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Reliable brand and service understanding across platforms</td>
                    </tr>
                    <tr>
                        <td class="px-gutter-md py-3.5 font-label text-label-md text-light-on-surface whitespace-nowrap">SXO</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">Visitor experience &amp; enquiry conversion</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface-variant">Fast mobile UX, visual workflows, strategic CTAs, event tracking</td>
                        <td class="px-gutter-md py-3.5 font-body text-body-sm text-light-on-surface">More search visitors converted into qualified leads</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-gutter-lg">
            <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                <span class="font-label text-label-sm text-light-primary">IMPLEMENTATION PROCESS</span>
                <h3 class="font-headline text-headline-sm text-light-on-surface">How We Deliver This Across Your Website</h3>
                <ol class="list-decimal pl-5 flex flex-col gap-gutter-xs font-body text-body-sm text-light-on-surface-variant">
                    <li><strong class="text-light-on-surface">Audit &amp; Keyword Mapping:</strong> Review current technical health and map buyer search terms to specific pages.</li>
                    <li><strong class="text-light-on-surface">Information Architecture:</strong> Align URLs, breadcrumbs, headings, and internal topic links.</li>
                    <li><strong class="text-light-on-surface">Plain-English Content &amp; Visuals:</strong> Write human-reviewed answers, comparisons, and custom diagrams.</li>
                    <li><strong class="text-light-on-surface">Schema &amp; Crawler Setup:</strong> Implement JSON-LD, XML sitemap, and intentional robots directives.</li>
                    <li><strong class="text-light-on-surface">Measurement &amp; Conversion Tuning:</strong> Connect Search Console, Bing Webmaster Tools, GA4/GTM, and enquiry tracking.</li>
                </ol>
            </article>

            <article class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col justify-between gap-gutter-md">
                <div class="flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-secondary">REPORTING &amp; HONEST STANDARDS</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Measurement Readiness Without False Promises</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        We configure your site to work cleanly with <strong class="text-light-on-surface">Google Search Console</strong>, <strong class="text-light-on-surface">Bing Webmaster Tools</strong>, <strong class="text-light-on-surface">Google Analytics 4</strong>, and <strong class="text-light-on-surface">Google Tag Manager</strong> to monitor organic clicks, impressions, and enquiry conversions.
                    </p>
                </div>
                <div class="p-gutter-md rounded bg-light-surface border border-light-outline-variant border-l-4 border-l-light-secondary font-body text-body-sm text-light-on-surface">
                    <strong>Transparency Notice:</strong> Nexteck never guarantees specific Google search rankings or guaranteed citations inside ChatGPT, Gemini, Perplexity, or other AI platforms.
                </div>
            </article>
        </div>
    </div>
</section>

{{-- FAQs --}}
<section class="bg-light-surface-container-lowest">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl">
        <div class="max-w-3xl mx-auto">
            <h2 class="font-headline text-headline-lg text-light-on-surface mb-gutter-lg">Frequently Asked Questions</h2>
            <div class="nx-faq-group flex flex-col gap-gutter-sm">
                <div class="rounded border border-light-outline-variant bg-light-surface">
                    <h3>
                        <button type="button" class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left" aria-expanded="true" data-faq-target="s5-faq-1">
                            <span class="font-headline text-headline-sm text-light-on-surface">What is the difference between SEO, GEO, AEO, AIO and SXO?</span>
                            <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">expand_more</span>
                        </button>
                    </h3>
                    <div id="s5-faq-1" class="px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant bg-light-surface-container-lowest">
                        <p class="font-body text-body-md text-light-on-surface-variant">SEO helps pages rank in traditional search engines like Google and Bing. AEO formats direct answers for featured snippets and voice queries. GEO and AIO structure factual context and schema so AI search tools understand your business accurately. SXO focuses on turning those search visitors into real enquiries.</p>
                    </div>
                </div>
                <div class="rounded border border-light-outline-variant bg-light-surface">
                    <h3>
                        <button type="button" class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left" aria-expanded="false" data-faq-target="s5-faq-2">
                            <span class="font-headline text-headline-sm text-light-on-surface">Can you guarantee top Google positions or AI mentions in ChatGPT or Perplexity?</span>
                            <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">expand_more</span>
                        </button>
                    </h3>
                    <div id="s5-faq-2" class="hidden px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant bg-light-surface-container-lowest">
                        <p class="font-body text-body-md text-light-on-surface-variant">No. Search engines and AI assistants are independent platforms whose algorithms change continuously. Nexteck focuses on measurable technical quality, helpful buyer answers, and conversion tracking.</p>
                    </div>
                </div>
                <div class="rounded border border-light-outline-variant bg-light-surface">
                    <h3>
                        <button type="button" class="nx-faq-btn w-full px-gutter-md lg:px-gutter-lg py-gutter-md flex items-center justify-between gap-gutter-md text-left" aria-expanded="false" data-faq-target="s5-faq-3">
                            <span class="font-headline text-headline-sm text-light-on-surface">How do I find out what my current website is missing?</span>
                            <span class="nx-faq-icon material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">expand_more</span>
                        </button>
                    </h3>
                    <div id="s5-faq-3" class="hidden px-gutter-md lg:px-gutter-lg pb-gutter-md pt-gutter-xs border-t border-light-outline-variant bg-light-surface-container-lowest">
                        <p class="font-body text-body-md text-light-on-surface-variant">Request our Free Technology Audit. We review your current website performance, search structure, schema readiness, and lead conversion flow and walk you through practical next steps in plain English.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@include('partials.cta', [
    'heading' => 'Ready to Upgrade Your Search Visibility & Conversion Experience?',
    'text' => 'Start with a Free Technology Audit and get a clear, honest breakdown of your SEO, GEO, AEO, AIO, and SXO opportunities.',
])
@endsection
