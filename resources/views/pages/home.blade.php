@extends('layouts.app')

@section('title', 'Nexteck Business Growth System | Consistent B2B Lead Generation')
@section('meta_description', 'Turn your business into a consistent lead generation machine. Nexteck combines outbound outreach, inbound marketing, SEO & AI visibility, and free technology audits.')
@section('canonical', route('home'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "FAQPage",
    "mainEntity": [
        {
            "@type": "Question",
            "name": "Do I need technical or marketing knowledge to work with Nexteck?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. We explain every step in plain English, agree on clear targets with you before anything goes live, and handle the technical setup across outreach, content, website pages, and tracking."
            }
        },
        {
            "@type": "Question",
            "name": "How is Nexteck different from a traditional marketing agency?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "Instead of running disconnected social posts or isolated email blasts, Nexteck connects outbound outreach, helpful inbound content, search and AI visibility, and website conversion into one measurable system."
            }
        },
        {
            "@type": "Question",
            "name": "What happens during the Free Technology Audit?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "We review your website performance, digital presence, lead capture journey, marketing opportunities, and workflow bottlenecks, then walk you through practical improvements on a clear 30-minute call."
            }
        },
        {
            "@type": "Question",
            "name": "Does Nexteck guarantee top Google rankings or AI search mentions?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "No. Nobody can honestly guarantee search rankings or AI citations. What we do is put strong technical foundations, helpful buyer-focused answers, and structured data in place so search engines and AI assistants can understand your business clearly."
            }
        },
        {
            "@type": "Question",
            "name": "Who approves the emails and social media posts before they are sent?",
            "acceptedAnswer": {
                "@type": "Answer",
                "text": "You do. Every outreach message, social post, and budget decision goes through your approval before publication or sending."
            }
        }
    ]
}
</script>
@endpush

@section('content')
{{-- 2. HERO BANNER --}}
<section class="nx-hero">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-up">
                <span class="nx-eyebrow mb-3">NEXTECK BUSINESS GROWTH SYSTEM</span>
                <h1 class="nx-hero-title mb-3">
                    Turn Your Business Into a <span style="color:var(--nx-blue-primary);">Consistent Lead Generation</span> Machine.
                </h1>
                <p class="nx-lead mb-4">
                    Discover a smarter way to attract potential customers, improve your online visibility and turn business opportunities into meaningful conversations.
                </p>

                <div class="d-flex flex-wrap gap-3 mb-4">
                    <a href="{{ route('technology-audit') }}" class="btn-nx-primary">
                        Get Your Free Technology Audit <i class="bi bi-arrow-right"></i>
                    </a>
                    <a href="{{ route('how-it-works') }}" class="btn-nx-secondary">
                        Explore Our Strategy
                    </a>
                </div>

                <div class="d-flex flex-wrap gap-4 pt-2 small text-secondary fw-medium">
                    <span><i class="bi bi-check-circle-fill text-primary me-1"></i> Plain-English Guidance</span>
                    <span><i class="bi bi-check-circle-fill text-primary me-1"></i> Full Approval Control</span>
                    <span><i class="bi bi-check-circle-fill text-primary me-1"></i> Connected Growth Channels</span>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="120">
                <div class="nx-banner-media mb-4">
                    <img src="{{ asset('assets/images/banners/hero-growth.webp') }}" alt="Business owners and Nexteck consultant reviewing lead generation performance on a laptop in a bright office" width="760" height="440">
                    <div class="nx-floating-badge nx-float-anim">
                        <span class="nx-dropdown-icon"><i class="bi bi-diagram-3-fill"></i></span>
                        <div>
                            <div class="fw-bold small text-dark">3 Connected Channels</div>
                            <div class="text-secondary" style="font-size:0.78rem;">All pointing to one clear enquiry path</div>
                        </div>
                    </div>
                </div>
                <div class="nx-diagram-frame">
                    <img src="{{ asset('assets/images/illustrations/hero-growth-ecosystem.svg') }}" alt="Nexteck connected lead generation diagram showing Outbound, Inbound and SEO/AEO/GEO flowing into the Technology Audit conversion hub">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 3. BUSINESS GROWTH INTRODUCTION --}}
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-9">
                <span class="nx-eyebrow mb-3">CLARITY BEFORE COMPLEXITY</span>
                <h2 class="nx-section-title mb-3">A Practical System Built for Business Owners — Not Jargon</h2>
                <p class="nx-lead mb-0">
                    Most growing businesses rely on referrals alone or try isolated marketing activities that never connect together. Nexteck builds one clear journey where every activity supports the next — from first impression to booked sales conversation.
                </p>
            </div>
        </div>

        <div class="nx-diagram-frame mb-5" data-aos="fade-up" data-aos-delay="80">
            <img src="{{ asset('assets/images/illustrations/business-to-growth-flow.svg') }}" alt="Step-by-step flow from Business to Strategy, Marketing, Leads, Conversations, and Growth" loading="lazy">
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-compass"></i></div>
                    <h3 class="nx-card-title mb-2">Built Around Real Buyers</h3>
                    <p class="text-secondary mb-0">We start by defining exactly who your best customers are, what problems keep them awake, and why they choose to speak with you.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card">
                    <div class="nx-icon-box accent"><i class="bi bi-layers"></i></div>
                    <h3 class="nx-card-title mb-2">Every Channel Connected</h3>
                    <p class="text-secondary mb-0">Direct emails, LinkedIn and Instagram posts, and search articles all guide interested decision-makers to one high-clarity audit page.</p>
                </div>
            </div>
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="180">
                <div class="nx-card">
                    <div class="nx-icon-box"><i class="bi bi-shield-check"></i></div>
                    <h3 class="nx-card-title mb-2">You Stay in Control</h3>
                    <p class="text-secondary mb-0">Nothing is sent or published without your review. Every step is measured weekly so you see what brings real enquiries — not vanity numbers.</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 4. THREE LEAD-GENERATION CHANNELS --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row align-items-end mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">THREE WAYS CUSTOMERS FIND YOU</span>
                <h2 class="nx-section-title mb-2">Three Lead-Generation Channels Working Together</h2>
                <p class="nx-lead mb-0">Each channel plays a different role: fast direct outreach, trust-building social content, and long-term search visibility.</p>
            </div>
            <div class="col-lg-4 text-lg-end mt-3 mt-lg-0">
                <a href="{{ route('how-it-works') }}" class="btn-nx-secondary">See Full System Flow <i class="bi bi-arrow-right"></i></a>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="nx-icon-box mb-0"><i class="bi bi-send-check"></i></div>
                            <span class="badge rounded-pill text-bg-primary bg-opacity-10 text-primary px-3 py-2">Fastest Start</span>
                        </div>
                        <h3 class="nx-card-title mb-2">1. Outbound Lead Generation</h3>
                        <p class="text-secondary">We identify and verify business decision-makers who match your ideal customer profile, then send polite, personalised emails introducing a helpful free audit.</p>
                        <ul class="nx-check-list small mb-4">
                            <li><i class="bi bi-check2"></i> Corporate decision-maker contacts only</li>
                            <li><i class="bi bi-check2"></i> Careful quality &amp; bounce checks</li>
                            <li><i class="bi bi-check2"></i> Thoughtful 4-step follow-up sequence</li>
                        </ul>
                    </div>
                    <a href="{{ route('outbound') }}" class="fw-semibold text-decoration-none text-primary">
                        Explore Outbound Lead Generation <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="nx-icon-box accent mb-0"><i class="bi bi-megaphone"></i></div>
                            <span class="badge rounded-pill bg-indigo-subtle text-primary px-3 py-2" style="background:#EEF2FF;color:#5B5CEB;">Builds Trust</span>
                        </div>
                        <h3 class="nx-card-title mb-2">2. Inbound Marketing</h3>
                        <p class="text-secondary">We turn your real-world expertise into clear LinkedIn posts, Instagram reels, and practical guides that attract business owners actively looking for answers.</p>
                        <ul class="nx-check-list small mb-4">
                            <li><i class="bi bi-check2"></i> Content based on genuine customer questions</li>
                            <li><i class="bi bi-check2"></i> LinkedIn &amp; Instagram publishing plan</li>
                            <li><i class="bi bi-check2"></i> Only boost posts that already perform well</li>
                        </ul>
                    </div>
                    <a href="{{ route('inbound') }}" class="fw-semibold text-decoration-none text-primary">
                        Explore Inbound Marketing <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="180">
                <div class="nx-card d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <div class="nx-icon-box mb-0"><i class="bi bi-search"></i></div>
                            <span class="badge rounded-pill text-bg-light border text-dark px-3 py-2">Compounds Over Time</span>
                        </div>
                        <h3 class="nx-card-title mb-2">3. SEO, AEO &amp; GEO Visibility</h3>
                        <p class="text-secondary">We structure your website and articles so Google search, direct answer boxes, and modern AI assistants can easily read and understand what your company offers.</p>
                        <ul class="nx-check-list small mb-4">
                            <li><i class="bi bi-check2"></i> Clean, fast, search-friendly pages</li>
                            <li><i class="bi bi-check2"></i> Direct answers for featured snippets (AEO)</li>
                            <li><i class="bi bi-check2"></i> Structured data for AI visibility (GEO)</li>
                        </ul>
                    </div>
                    <a href="{{ route('seo-ai') }}" class="fw-semibold text-decoration-none text-primary">
                        Explore SEO &amp; AI Visibility <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 5. HOW THE COMPLETE SYSTEM WORKS --}}
<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">END-TO-END PROCESS</span>
                <h2 class="nx-section-title mb-3">How the Complete System Works</h2>
                <p class="nx-lead mb-0">From understanding your business to booking qualified discovery calls, every stage follows a clear, repeatable rhythm.</p>
            </div>
        </div>

        <div class="nx-diagram-frame mb-4" data-aos="fade-up" data-aos-delay="80">
            <img src="{{ asset('assets/images/illustrations/how-it-works-system.svg') }}" alt="Nine-step Nexteck system from understanding the business to improving strategy weekly" loading="lazy">
        </div>

        <div class="text-center" data-aos="fade-up">
            <a href="{{ route('how-it-works') }}" class="btn-nx-primary">
                Walk Through All 9 Steps <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>
</section>

{{-- 6. OUTBOUND MARKETING OVERVIEW --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="nx-photo-card">
                    <img src="{{ asset('assets/images/services/outbound-outreach.webp') }}" alt="Growth strategist and business director reviewing verified outbound contact lists on a laptop" loading="lazy" width="720" height="440">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="nx-eyebrow mb-3">CHANNEL 1 — OUTBOUND</span>
                <h2 class="nx-section-title mb-3">Reach the Right Decision-Makers Without Spam</h2>
                <p class="nx-lead mb-3">
                    Instead of waiting passively for referrals, outbound outreach puts your business directly in front of directors and founders who fit your ideal customer profile.
                </p>
                <p class="text-secondary mb-4">
                    We research relevant companies, verify corporate email addresses carefully so messages actually arrive, and send concise, respectful emails that offer real value — such as a Free Technology Audit — rather than pushy sales pitches.
                </p>
                <a href="{{ route('outbound') }}" class="btn-nx-secondary">
                    See How Outbound Works <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 7. INBOUND MARKETING OVERVIEW --}}
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5 flex-lg-row-reverse">
            <div class="col-lg-6" data-aos="fade-left">
                <div class="nx-photo-card">
                    <img src="{{ asset('assets/images/services/inbound-marketing.webp') }}" alt="Marketing professionals planning LinkedIn and Instagram business growth content" loading="lazy" width="720" height="440">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-right">
                <span class="nx-eyebrow mb-3">CHANNEL 2 — INBOUND</span>
                <h2 class="nx-section-title mb-3">Attract Buyers Who Are Already Looking for Answers</h2>
                <p class="nx-lead mb-3">
                    When business owners see practical, honest advice on LinkedIn or Instagram, they trust your expertise before you ever speak on a call.
                </p>
                <p class="text-secondary mb-4">
                    We help you turn everyday customer questions, common technology bottlenecks, and audit lessons into clear posts, short videos, and educational guides that bring interested visitors straight to your website.
                </p>
                <a href="{{ route('inbound') }}" class="btn-nx-secondary">
                    See How Inbound Works <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 8. SEO, AEO AND GEO OVERVIEW --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="nx-photo-card">
                    <img src="{{ asset('assets/images/services/seo-ai-visibility.webp') }}" alt="Consultant and business leader reviewing Google search and AI visibility performance" loading="lazy" width="720" height="440">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="nx-eyebrow mb-3">CHANNEL 3 — SEARCH &amp; AI VISIBILITY</span>
                <h2 class="nx-section-title mb-3">Be Easy to Find on Google and in AI Assistants</h2>
                <p class="nx-lead mb-3">
                    Today's buyers do not just scroll through ten blue links — they read instant answers and ask tools like ChatGPT, Gemini, and Perplexity who can help them.
                </p>
                <p class="text-secondary mb-4">
                    We organise your website with clean structure, plain-English buyer answers, and technical schema so both search engines and AI systems understand your services accurately. While no honest company can guarantee rankings or AI citations, strong foundations compound month after month.
                </p>
                <a href="{{ route('seo-geo-aeo-aio-sxo') }}" class="btn-nx-secondary">
                    Explore SEO, GEO, AEO, AIO &amp; SXO <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 9. LEAD CONVERSION PROCESS --}}
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="nx-eyebrow mb-3">TURNING VISITS INTO CONVERSATIONS</span>
                <h2 class="nx-section-title mb-3">Traffic Means Very Little If Visitors Leave Without Enquiring</h2>
                <p class="nx-lead mb-3">
                    Many websites lose potential customers simply because the message is unclear, the page is slow, or the contact form feels overwhelming.
                </p>
                <p class="text-secondary mb-4">
                    We design a calm, trustworthy conversion journey: clear landing pages, a short audit form, fast follow-up, structured qualification, and focused discovery calls that lead naturally to clear proposals.
                </p>
                <a href="{{ route('lead-conversion') }}" class="btn-nx-primary">
                    See the Conversion Journey <i class="bi bi-arrow-right"></i>
                </a>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="nx-photo-card mb-3">
                    <img src="{{ asset('assets/images/services/lead-conversion.webp') }}" alt="Business founder on a friendly discovery consultation call" loading="lazy" width="720" height="440">
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 10. WHY BUSINESSES NEED A STRUCTURED STRATEGY --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">WHY STRUCTURE WINS</span>
                <h2 class="nx-section-title mb-3">Why Random Marketing Fails — and a Structured System Succeeds</h2>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="60">
                <div class="nx-card border-danger-subtle">
                    <span class="badge rounded-pill text-bg-light border text-secondary mb-3 px-3 py-2">Without a System</span>
                    <h3 class="nx-card-title mb-3">Disconnected Effort &amp; Unpredictable Months</h3>
                    <ul class="list-unstyled text-secondary mb-0 d-grid gap-2">
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Occasional social posts with no clear next step for readers</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Generic cold emails sent without checking if contacts fit</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>A website that explains features instead of customer outcomes</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>Slow responses that let warm enquiries go cold</li>
                        <li><i class="bi bi-x-circle text-danger me-2"></i>No simple scorecard showing which channel actually works</li>
                    </ul>
                </div>
            </div>

            <div class="col-lg-6" data-aos="fade-up" data-aos-delay="120">
                <div class="nx-card" style="border-color:#BFDBFE;background:linear-gradient(180deg,#FFFFFF 0%,#F7FAFF 100%);">
                    <span class="badge rounded-pill text-bg-primary mb-3 px-3 py-2">With the Nexteck System</span>
                    <h3 class="nx-card-title mb-3">One Connected Lead-Generation Engine</h3>
                    <ul class="nx-check-list mb-0">
                        <li><i class="bi bi-check-circle-fill"></i>Clear target customer profile shared across every channel</li>
                        <li><i class="bi bi-check-circle-fill"></i>Verified outreach paired with helpful LinkedIn &amp; search content</li>
                        <li><i class="bi bi-check-circle-fill"></i>Every link directs prospects to a high-value Free Technology Audit</li>
                        <li><i class="bi bi-check-circle-fill"></i>Prompt, structured follow-up turning enquiries into booked calls</li>
                        <li><i class="bi bi-check-circle-fill"></i>Weekly performance review so weak messages are refined quickly</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 11. TECHNOLOGY AUDIT PROMOTION --}}
<section class="section-pad">
    <div class="container">
        <div class="row align-items-center g-4 g-lg-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="nx-photo-card">
                    <img src="{{ asset('assets/images/banners/technology-audit.webp') }}" alt="Nexteck advisor presenting a technology and lead generation audit to a business owner" loading="lazy" width="720" height="440">
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="nx-eyebrow mb-3">START WITH CLARITY</span>
                <h2 class="nx-section-title mb-3">Discover What's Holding Your Business Back</h2>
                <p class="nx-lead mb-4">
                    Before investing in ads or complex software, get an honest, practical review of your website, digital presence, lead flow, and automation opportunities — completely free.
                </p>

                <div class="row g-3 mb-4">
                    <div class="col-sm-6"><div class="p-3 rounded-3 bg-soft border small fw-semibold"><i class="bi bi-speedometer2 text-primary me-2"></i>Website Performance</div></div>
                    <div class="col-sm-6"><div class="p-3 rounded-3 bg-soft border small fw-semibold"><i class="bi bi-globe text-primary me-2"></i>Digital &amp; Search Presence</div></div>
                    <div class="col-sm-6"><div class="p-3 rounded-3 bg-soft border small fw-semibold"><i class="bi bi-funnel text-primary me-2"></i>Lead Generation Gaps</div></div>
                    <div class="col-sm-6"><div class="p-3 rounded-3 bg-soft border small fw-semibold"><i class="bi bi-cpu text-primary me-2"></i>Automation Opportunities</div></div>
                </div>

                <a href="{{ route('technology-audit') }}" class="btn-nx-primary">
                    Request My Free Technology Audit <i class="bi bi-arrow-right"></i>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 12. FREQUENTLY ASKED QUESTIONS --}}
<section class="section-pad bg-soft">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">COMMON QUESTIONS</span>
                <h2 class="nx-section-title mb-2">Frequently Asked Questions</h2>
                <p class="nx-lead mb-0">Straightforward answers for business owners and decision-makers.</p>
            </div>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-9" data-aos="fade-up">
                <div class="accordion nx-accordion" id="homeFaqAccordion">
                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" aria-expanded="true" aria-controls="faq1">
                                Do I need technical or marketing knowledge to work with Nexteck?
                            </button>
                        </h3>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body">
                                No. We explain every recommendation in plain English, agree on priorities with you upfront, and handle the technical setup across outreach, website structure, forms, and performance tracking.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" aria-expanded="false" aria-controls="faq2">
                                How is Nexteck different from a traditional marketing agency?
                            </button>
                        </h3>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body">
                                Instead of running disconnected social posts or isolated email blasts, Nexteck connects outbound outreach, helpful inbound content, search and AI visibility, and website conversion into one measurable business growth system.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" aria-expanded="false" aria-controls="faq3">
                                What happens during the Free Technology Audit?
                            </button>
                        </h3>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body">
                                We review your website speed, search and AI readability, lead capture forms, marketing opportunities, and manual workflow bottlenecks. You receive clear, practical takeaways on a 30-minute walkthrough call — with zero obligation.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" aria-expanded="false" aria-controls="faq4">
                                Does Nexteck guarantee top Google rankings or AI search mentions?
                            </button>
                        </h3>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body">
                                No. Nobody can honestly guarantee search rankings or AI citations. What we do is put strong technical foundations, clear buyer-focused answers, and structured data in place so search engines and AI assistants can understand your business accurately.
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h3 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5" aria-expanded="false" aria-controls="faq5">
                                Who approves emails and social media posts before they go live?
                            </button>
                        </h3>
                        <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#homeFaqAccordion">
                            <div class="accordion-body">
                                You do. Every outreach message, social post, article, and promotional budget goes through your review and approval before anything is sent or published.
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 13. FINAL CTA --}}
@include('partials.cta')
@endsection
