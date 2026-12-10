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
        {
            "@type": "HowToStep",
            "position": 1,
            "name": "Keyword & Question Mapping",
            "text": "Map commercial service terms and real buyer questions to dedicated pages so every page has one clear search intent."
        },
        {
            "@type": "HowToStep",
            "position": 2,
            "name": "Technical SEO & Crawlable Architecture",
            "text": "Ensure server-rendered HTML, clean canonical URLs, WebP images, fast loading, XML sitemap, and intentional crawler access."
        },
        {
            "@type": "HowToStep",
            "position": 3,
            "name": "Answer-First & Context-Rich Content",
            "text": "Structure each section with direct 40-60 word answers, plain-English examples, comparisons, and consistent brand context."
        },
        {
            "@type": "HowToStep",
            "position": 4,
            "name": "Structured Data & Entity Alignment",
            "text": "Implement Organization, Service, BreadcrumbList, FAQPage, and HowTo JSON-LD schema aligned with visible page facts."
        },
        {
            "@type": "HowToStep",
            "position": 5,
            "name": "Search Experience & Measurement Setup",
            "text": "Refine page layout, CTAs, and enquiry forms while tracking organic performance via Search Console, Bing Webmaster Tools, and GA4."
        }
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
    'badgeIcon' => 'bi-stars',
])

{{-- Framework Overview --}}
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <span class="nx-eyebrow mb-3">HOW THE 5 PILLARS WORK TOGETHER</span>
                <h2 class="nx-section-title mb-3">What Do SEO, GEO, AEO, AIO, and SXO Mean for a Business Owner?</h2>
                <p class="nx-lead mb-0">
                    Search has changed. Buyers still use Google and Bing, but they also read instant answer boxes and ask AI assistants for shortlists. When a visitor clicks through, your website experience determines whether they enquire or leave. These five disciplines work as one connected system.
                </p>
            </div>
        </div>

        <div class="nx-diagram-frame mb-5" data-aos="fade-up">
            <img src="{{ asset('assets/images/illustrations/seo-geo-aeo-aio-sxo-framework.svg') }}" alt="Diagram connecting SEO, GEO, AEO, AIO and SXO into discoverable, high-converting business pages" loading="lazy">
        </div>

        <div class="nx-diagram-frame mb-4" data-aos="fade-up" data-aos-delay="60">
            <img src="{{ asset('assets/images/illustrations/seo-aeo-geo-comparison.svg') }}" alt="Comparison of traditional search results, featured answer boxes, and AI assistant summaries" loading="lazy">
        </div>
    </div>
</section>

{{-- 5 Individual Pillar Sections --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">FIVE SPECIALISED DISCIPLINES</span>
                <h2 class="nx-section-title mb-2">Each Pillar Explained in Plain English</h2>
                <p class="nx-lead mb-0">Clear definitions, practical actions, and real business benefits.</p>
            </div>
        </div>

        <div class="d-grid gap-4">
            {{-- 1. SEO --}}
            <article class="nx-card p-4 p-lg-5" data-aos="fade-up" id="pillar-seo">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">PILLAR 01 &bull; SEO</span>
                        <h3 class="h3 fw-bold mb-3">Traditional Google Search Visibility (SEO)</h3>
                        <p class="text-secondary">
                            <strong>What it is:</strong> Search Engine Optimization ensures your website can be crawled, indexed, and understood easily by Google and Bing when potential clients search for services you provide.
                        </p>
                        <p class="text-secondary mb-0">
                            <strong>Business benefit:</strong> Builds steady, compounding organic visibility for high-intent commercial searches without paying per click for every visit.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 bg-soft border">
                            <div class="small fw-bold text-primary text-uppercase mb-2">What Nexteck Implements</div>
                            <ul class="nx-check-list small mb-0">
                                <li><i class="bi bi-check2"></i>Keyword-to-page mapping matched to buyer intent</li>
                                <li><i class="bi bi-check2"></i>Unique SEO titles, meta descriptions &amp; H1–H3 structure</li>
                                <li><i class="bi bi-check2"></i>Clean canonical URLs, WebP images &amp; lazy loading</li>
                                <li><i class="bi bi-check2"></i>XML sitemap, robots.txt &amp; internal linking</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </article>

            {{-- 2. GEO --}}
            <article class="nx-card p-4 p-lg-5" data-aos="fade-up" id="pillar-geo">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:#EEF2FF;color:#5B5CEB;">PILLAR 02 &bull; GEO</span>
                        <h3 class="h3 fw-bold mb-3">Generative Engine Visibility (GEO)</h3>
                        <p class="text-secondary">
                            <strong>What it is:</strong> Generative Engine Optimization structures your website with authoritative, factual, context-rich explanations and topic clusters so AI-powered search tools can interpret your expertise accurately.
                        </p>
                        <p class="text-secondary mb-0">
                            <strong>Business benefit:</strong> Reduces ambiguity about who your company serves, where you operate, and how your services compare — supporting accurate brand representation in generative summaries.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 bg-soft border">
                            <div class="small fw-bold text-primary text-uppercase mb-2">What Nexteck Implements</div>
                            <ul class="nx-check-list small mb-0">
                                <li><i class="bi bi-check2"></i>Clear definitions, comparisons &amp; honest explanations</li>
                                <li><i class="bi bi-check2"></i>Consistent company profile &amp; service context across pages</li>
                                <li><i class="bi bi-check2"></i>Topic clusters linking related growth services</li>
                                <li><i class="bi bi-check2"></i>Optional <code>llms.txt</code> discovery index (no false guarantees)</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </article>

            {{-- 3. AEO --}}
            <article class="nx-card p-4 p-lg-5" data-aos="fade-up" id="pillar-aeo">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary px-3 py-2 mb-3">PILLAR 03 &bull; AEO</span>
                        <h3 class="h3 fw-bold mb-3">Answer Engine Optimization (AEO)</h3>
                        <p class="text-secondary">
                            <strong>What it is:</strong> Answer Engine Optimization formats pages around the exact spoken and typed questions buyers ask — providing concise 40–60 word answers up front, followed by practical detail.
                        </p>
                        <p class="text-secondary mb-0">
                            <strong>Business benefit:</strong> Makes your website suitable for featured answer boxes, "People Also Ask" results, and voice-search queries from busy decision-makers.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 bg-soft border">
                            <div class="small fw-bold text-primary text-uppercase mb-2">What Nexteck Implements</div>
                            <ul class="nx-check-list small mb-0">
                                <li><i class="bi bi-check2"></i>Question-based headings &amp; concise answer-first summaries</li>
                                <li><i class="bi bi-check2"></i>What-Is, How-To, Why-Choose &amp; comparison blocks</li>
                                <li><i class="bi bi-check2"></i>Compliant <code>FAQPage</code> schema on genuine FAQ sections</li>
                                <li><i class="bi bi-check2"></i><code>HowTo</code> schema for real step-by-step workflows</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </article>

            {{-- 4. AIO --}}
            <article class="nx-card p-4 p-lg-5" data-aos="fade-up" id="pillar-aio">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <span class="badge rounded-pill px-3 py-2 mb-3" style="background:#EEF2FF;color:#5B5CEB;">PILLAR 04 &bull; AIO</span>
                        <h3 class="h3 fw-bold mb-3">AI Search &amp; Content Optimization (AIO)</h3>
                        <p class="text-secondary">
                            <strong>What it is:</strong> AI Optimization builds a consistent, machine-readable knowledge base across your site — connecting your Organisation, Services, Location, and Breadcrumbs cleanly without fluff or fabricated claims.
                        </p>
                        <p class="text-secondary mb-0">
                            <strong>Business benefit:</strong> Ensures human-reviewed, factually accurate brand data is easy for both traditional crawlers and AI crawlers (where permitted) to verify consistently.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 bg-soft border">
                            <div class="small fw-bold text-primary text-uppercase mb-2">What Nexteck Implements</div>
                            <ul class="nx-check-list small mb-0">
                                <li><i class="bi bi-check2"></i>Unified <code>Organization</code>, <code>Service</code> &amp; <code>WebSite</code> entity graph</li>
                                <li><i class="bi bi-check2"></i>Consistent verified contact, location &amp; service facts</li>
                                <li><i class="bi bi-check2"></i>Intentional AI crawler rules in <code>robots.txt</code></li>
                                <li><i class="bi bi-check2"></i>Human-checked writing free of keyword stuffing</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </article>

            {{-- 5. SXO --}}
            <article class="nx-card p-4 p-lg-5" data-aos="fade-up" id="pillar-sxo">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7">
                        <span class="badge rounded-pill text-bg-dark px-3 py-2 mb-3">PILLAR 05 &bull; SXO</span>
                        <h3 class="h3 fw-bold mb-3">Search Experience &amp; Conversion Optimization (SXO)</h3>
                        <p class="text-secondary">
                            <strong>What it is:</strong> Search Experience Optimization combines search visibility with thoughtful UX and conversion design — making sure visitors who arrive from search actually understand your value and book a conversation.
                        </p>
                        <p class="text-secondary mb-0">
                            <strong>Business benefit:</strong> Turns search visits into qualified enquiries through fast pages, accessible typography, clear visual diagrams, and friction-free forms.
                        </p>
                    </div>
                    <div class="col-lg-5">
                        <div class="p-4 rounded-4 bg-soft border">
                            <div class="small fw-bold text-primary text-uppercase mb-2">What Nexteck Implements</div>
                            <ul class="nx-check-list small mb-0">
                                <li><i class="bi bi-check2"></i>Mobile-first responsive layouts &amp; accessible contrast</li>
                                <li><i class="bi bi-check2"></i>Strong hero headlines, visuals &amp; strategic CTAs</li>
                                <li><i class="bi bi-check2"></i>Simple Contact &amp; Free Technology Audit forms</li>
                                <li><i class="bi bi-check2"></i>GA4 &amp; GTM event tracking for CTAs &amp; form enquiries</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </article>
        </div>
    </div>
</section>

{{-- Comparison Table --}}
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">SIDE-BY-SIDE COMPARISON</span>
                <h2 class="nx-section-title mb-2">How Do SEO, GEO, AEO, AIO, and SXO Differ?</h2>
                <p class="nx-lead mb-0">Each focuses on a distinct layer of how modern B2B buyers discover and choose a partner.</p>
            </div>
        </div>

        <div class="nx-card p-0 overflow-hidden mb-5" data-aos="fade-up">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th class="py-3 ps-4">Discipline</th>
                        <th class="py-3">Primary Focus</th>
                        <th class="py-3">Key Deliverables</th>
                        <th class="py-3 pe-4">Main Business Outcome</th>
                    </tr>
                    </thead>
                    <tbody class="small">
                    <tr>
                        <td class="ps-4 fw-bold text-primary">SEO</td>
                        <td>Traditional search engines (Google, Bing)</td>
                        <td>Keyword mapping, technical HTML, sitemaps, internal links</td>
                        <td class="pe-4">Sustainable organic search visibility</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-bold" style="color:#5B5CEB;">GEO</td>
                        <td>Generative AI search &amp; summaries</td>
                        <td>Context-rich guides, comparisons, topic clusters, entity clarity</td>
                        <td class="pe-4">Accurate representation in AI-assisted discovery</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-bold text-primary">AEO</td>
                        <td>Direct answers, snippets &amp; voice queries</td>
                        <td>Question headings, 40–60 word answers, FAQPage &amp; HowTo schema</td>
                        <td class="pe-4">Faster clarity for buyers asking specific questions</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-bold" style="color:#5B5CEB;">AIO</td>
                        <td>Consistent machine-readable brand knowledge</td>
                        <td>JSON-LD entity graph, crawler rules, verified company facts</td>
                        <td class="pe-4">Reliable brand and service understanding across platforms</td>
                    </tr>
                    <tr>
                        <td class="ps-4 fw-bold text-dark">SXO</td>
                        <td>Visitor experience &amp; enquiry conversion</td>
                        <td>Fast mobile UX, visual workflows, strategic CTAs, event tracking</td>
                        <td class="pe-4">More search visitors converted into qualified leads</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Implementation Process & Measurement --}}
        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="nx-card">
                    <span class="nx-eyebrow mb-3">IMPLEMENTATION PROCESS</span>
                    <h3 class="nx-card-title mb-3">How We Deliver This Across Your Website</h3>
                    <ol class="ps-3 text-secondary small d-grid gap-2 mb-0">
                        <li><strong>Audit &amp; Keyword Mapping:</strong> Review current technical health and map buyer search terms to specific pages.</li>
                        <li><strong>Information Architecture:</strong> Align URLs, breadcrumbs, headings, and internal topic links.</li>
                        <li><strong>Plain-English Content &amp; Visuals:</strong> Write human-reviewed answers, comparisons, and custom diagrams.</li>
                        <li><strong>Schema &amp; Crawler Setup:</strong> Implement JSON-LD, XML sitemap, and intentional robots directives.</li>
                        <li><strong>Measurement &amp; Conversion Tuning:</strong> Connect Search Console, Bing Webmaster Tools, GA4/GTM, and enquiry tracking.</li>
                    </ol>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="80">
                <div class="nx-card">
                    <span class="nx-eyebrow mb-3">REPORTING &amp; HONEST STANDARDS</span>
                    <h3 class="nx-card-title mb-3">Measurement Readiness Without False Promises</h3>
                    <p class="small text-secondary mb-3">
                        We configure your site to work cleanly with <strong>Google Search Console</strong>, <strong>Bing Webmaster Tools</strong>, <strong>Google Analytics 4</strong>, and <strong>Google Tag Manager</strong> to monitor organic landing-page clicks, keyword impressions, and enquiry form conversions.
                    </p>
                    <div class="nx-example-box small mb-0">
                        <strong>Transparency Notice:</strong> Nexteck never guarantees specific Google search rankings or guaranteed citations inside ChatGPT, Gemini, Perplexity, or other AI platforms. We build clean technical foundations and genuine buyer clarity that compound responsibly over time.
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- FAQs --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <h2 class="nx-section-title text-center mb-4">Frequently Asked Questions</h2>
                <div class="accordion nx-accordion" id="seo5Faq">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#s5f1">
                                What is the difference between SEO, GEO, AEO, AIO and SXO?
                            </button>
                        </h3>
                        <div id="s5f1" class="accordion-collapse collapse show" data-bs-parent="#seo5Faq">
                            <div class="accordion-body">
                                SEO helps pages rank in traditional search engines like Google and Bing. AEO formats direct answers for featured snippets and voice queries. GEO and AIO structure factual context and schema so AI search tools understand your business accurately. SXO focuses on turning those search visitors into real enquiries.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s5f2">
                                Can you guarantee top Google positions or AI mentions in ChatGPT or Perplexity?
                            </button>
                        </h3>
                        <div id="s5f2" class="accordion-collapse collapse" data-bs-parent="#seo5Faq">
                            <div class="accordion-body">
                                No. Search engines and AI assistants are independent platforms whose algorithms change continuously. Any provider claiming guaranteed rankings or AI placements is making an unrealistic promise. Nexteck focuses on measurable technical quality, helpful buyer answers, and conversion tracking.
                            </div>
                        </div>
                    </div>
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#s5f3">
                                How do I find out what my current website is missing?
                            </button>
                        </h3>
                        <div id="s5f3" class="accordion-collapse collapse" data-bs-parent="#seo5Faq">
                            <div class="accordion-body">
                                Request our Free Technology Audit. We review your current website performance, search structure, schema readiness, and lead conversion flow and walk you through practical next steps in plain English.
                            </div>
                        </div>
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
