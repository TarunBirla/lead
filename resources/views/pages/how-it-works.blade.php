@extends('layouts.app')

@section('title', 'How It Works | Nexteck 9-Step B2B Lead Generation & Growth Strategy')
@section('meta_description', 'See how Nexteck builds a predictable B2B lead generation system in 9 clear steps — from defining your ideal audience to converting visitors into booked calls.')
@section('canonical', route('how-it-works'))

@push('schema')
<script type="application/ld+json">
{
    "@context": "https://schema.org",
    "@type": "HowTo",
    "name": "How the Nexteck B2B Lead Generation System Works",
    "description": "Nine practical steps connecting ideal customer profiling, outbound outreach, inbound content, search visibility, and website conversion.",
    "step": [
        {"@type": "HowToStep", "position": 1, "name": "Understanding the Business", "text": "Review your services, margins, sales cycle, and current bottlenecks."},
        {"@type": "HowToStep", "position": 2, "name": "Defining the Target Audience", "text": "Pinpoint ideal industries, company sizes, and corporate decision-makers."},
        {"@type": "HowToStep", "position": 3, "name": "Building the Growth Strategy", "text": "Align outbound outreach, inbound content, search pages, and the free technology audit offer."},
        {"@type": "HowToStep", "position": 4, "name": "Generating Potential Leads", "text": "Build verified corporate lists and run polite personalised outreach sequences."},
        {"@type": "HowToStep", "position": 5, "name": "Publishing Helpful Content", "text": "Share practical LinkedIn and Instagram posts answering real buyer questions."},
        {"@type": "HowToStep", "position": 6, "name": "Improving Search & AI Visibility", "text": "Apply SEO, GEO, AEO, AIO and SXO foundations across website pages."},
        {"@type": "HowToStep", "position": 7, "name": "Converting Visitors Into Enquiries", "text": "Guide prospects to a focused audit or contact form with prompt confirmation."},
        {"@type": "HowToStep", "position": 8, "name": "Measuring Performance", "text": "Track replies, engagement, search clicks, form submissions, and discovery calls."},
        {"@type": "HowToStep", "position": 9, "name": "Improving the Strategy Weekly", "text": "Refine messaging and focus resources on proven channels every week."}
    ]
}
</script>
@endpush

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [['label' => 'How It Works', 'url' => route('how-it-works')]],
    'eyebrow' => 'END-TO-END PROCESS',
    'title' => 'How the Nexteck Growth System Works From Start to Finish',
    'description' => 'No black-box retainers or confusing jargon. Every stage has a clear purpose, simple inputs from your team, and a visible next step.',
    'primaryText' => 'Book Your Free Technology Audit',
    'primaryUrl' => route('technology-audit'),
    'secondaryText' => 'Speak With Us',
    'secondaryUrl' => route('contact'),
    'image' => 'assets/images/banners/how-it-works.webp',
    'imageAlt' => 'Nexteck advisor and business owner mapping out a growth journey on a glass whiteboard',
    'badgeTitle' => '9 Clear Stages',
    'badgeSubtitle' => 'Built for non-technical founders & directors',
    'badgeIcon' => 'bi-signpost-split',
])

<section class="section-pad">
    <div class="container">
        <div class="row justify-content-center text-center mb-5" data-aos="fade-up">
            <div class="col-lg-8">
                <span class="nx-eyebrow mb-3">THE BIG PICTURE</span>
                <h2 class="nx-section-title mb-3">Your Complete 9-Step Lead Generation Blueprint</h2>
                <p class="nx-lead mb-0">
                    Each step connects into the next so your outreach, social media, website, and sales conversations pull in the same direction.
                </p>
            </div>
        </div>

        <div class="nx-diagram-frame mb-5" data-aos="fade-up" data-aos-delay="80">
            <img src="{{ asset('assets/images/illustrations/how-it-works-system.svg') }}" alt="Full 9-step Nexteck workflow diagram">
        </div>

        @php
            $steps = [
                [
                    'num' => '01',
                    'title' => 'Understanding the Business',
                    'what' => 'We learn what you sell, which services are most profitable, how your sales process currently works, and where bottlenecks slow you down.',
                    'why' => 'Marketing only works when it brings the right type of enquiry — not just any click or conversation.',
                    'provide' => 'A 30-minute conversation plus an overview of your best services and current website.',
                    'next' => 'We summarise your positioning and move to defining your ideal buyer profile.',
                ],
                [
                    'num' => '02',
                    'title' => 'Defining the Target Audience',
                    'what' => 'We pinpoint the industries, company sizes, locations, and decision-maker job titles most likely to need your help.',
                    'why' => 'Focused outreach and messaging get far more replies than speaking vaguely to everyone.',
                    'provide' => 'Examples of your favourite existing clients and the problems you solved for them.',
                    'next' => 'We document your Ideal Customer Profile and pain points to guide all messaging.',
                ],
                [
                    'num' => '03',
                    'title' => 'Building the Growth Strategy',
                    'what' => 'We align your outbound outreach, social media topics, search pages, and Free Technology Audit offer into one coordinated plan.',
                    'why' => 'When every channel promotes one clear, helpful first step, prospects convert much more easily.',
                    'provide' => 'Approval of the target offer, tone of voice, and priority channels.',
                    'next' => 'We begin preparing verified prospect lists, content drafts, and landing pages.',
                ],
                [
                    'num' => '04',
                    'title' => 'Generating Potential Leads (Outbound)',
                    'what' => 'We build and verify a clean list of relevant corporate decision-makers and send polite, tailored emails offering real value.',
                    'why' => 'Outbound creates direct conversations with ideal buyers without waiting months for organic traffic.',
                    'provide' => 'Quick sign-off on email copy and target company lists before sending.',
                    'next' => 'Interested recipients click through to your audit page or reply directly for a chat.',
                ],
                [
                    'num' => '05',
                    'title' => 'Publishing Helpful Content (Inbound)',
                    'what' => 'We draft practical LinkedIn and Instagram posts based on real audit findings, customer questions, and common business mistakes.',
                    'why' => 'Decision-makers often research quietly before enquiring; helpful posts build credibility and familiarity.',
                    'provide' => 'Approval of weekly drafts and occasional 5-minute insights from your real projects.',
                    'next' => 'Top-performing posts drive profile visits and clicks to your Technology Audit page.',
                ],
                [
                    'num' => '06',
                    'title' => 'Improving Search & AI Visibility',
                    'what' => 'We structure your website pages, headings, FAQs, and schema data so Google and AI assistants clearly understand what you do.',
                    'why' => 'Buyers increasingly search both Google and AI tools when shortlisting B2B partners.',
                    'provide' => 'Review of service descriptions and verification of factual business details.',
                    'next' => 'Your pages become easier to crawl, index, and understand across search and AI tools.',
                ],
                [
                    'num' => '07',
                    'title' => 'Converting Visitors Into Enquiries',
                    'what' => 'Every email, social post, and search page points to a clear, distraction-free enquiry or audit form with fast confirmation.',
                    'why' => 'Even strong traffic is wasted if visitors are unsure what to do next or face long, confusing forms.',
                    'provide' => 'Prompt availability for discovery calls when qualified leads submit a request.',
                    'next' => 'Enquiries are logged, acknowledged immediately, and prepared for a discovery call.',
                ],
                [
                    'num' => '08',
                    'title' => 'Measuring Performance',
                    'what' => 'We track delivered emails, reply rates, post engagement, search clicks, form completions, and booked discovery calls.',
                    'why' => 'Clear numbers remove guesswork and show exactly which channel produces real business conversations.',
                    'provide' => 'Simple feedback on which enquiries turned into good sales conversations.',
                    'next' => 'We bring all metrics into a clear weekly review.',
                ],
                [
                    'num' => '09',
                    'title' => 'Improving the Strategy Every Week',
                    'what' => 'We keep what works, rewrite weaker emails or pages, and focus budget and effort on proven winners.',
                    'why' => 'Consistent small improvements compound into steady, dependable lead generation over time.',
                    'provide' => 'A short weekly check-in to approve refinements and next-week priorities.',
                    'next' => 'The cycle continues — smarter, clearer, and more effective each month.',
                ],
            ];
        @endphp

        <div class="row g-4">
            @foreach ($steps as $step)
                <div class="col-12" data-aos="fade-up">
                    <div class="nx-card">
                        <div class="d-flex flex-wrap align-items-center gap-3 mb-4 pb-3 border-bottom">
                            <span class="nx-step-badge">{{ $step['num'] }}</span>
                            <h3 class="nx-card-title mb-0">{{ $step['title'] }}</h3>
                        </div>
                        <div class="row g-4">
                            <div class="col-md-6 col-lg-3">
                                <div class="small fw-bold text-primary text-uppercase mb-1">What happens?</div>
                                <p class="small text-secondary mb-0">{{ $step['what'] }}</p>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="small fw-bold text-primary text-uppercase mb-1">Why does it matter?</div>
                                <p class="small text-secondary mb-0">{{ $step['why'] }}</p>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="small fw-bold text-primary text-uppercase mb-1">What do you provide?</div>
                                <p class="small text-secondary mb-0">{{ $step['provide'] }}</p>
                            </div>
                            <div class="col-md-6 col-lg-3">
                                <div class="small fw-bold text-primary text-uppercase mb-1">What happens next?</div>
                                <p class="small text-secondary mb-0">{{ $step['next'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

@include('partials.cta', [
    'heading' => 'Want to See Where Your Own Funnel Has Gaps Today?',
    'text' => 'Request a Free Technology Audit and we will walk through your website, visibility, and lead capture step by step.',
])
@endsection
