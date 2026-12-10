@extends('layouts.app')

@section('title', 'Contact Nexteck | Discuss Your Business Growth & Lead Strategy')
@section('meta_description', 'Get in touch with Nexteck Consulting Ltd in London. Enquire about outbound lead generation, inbound marketing, SEO & AI visibility, or a free technology audit.')
@section('canonical', route('contact'))

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [['label' => 'Contact', 'url' => route('contact')]],
    'eyebrow' => 'CONTACT NEXTECK · LONDON UK',
    'title' => "Let's Discuss How to Grow Your Business Leads.",
    'description' => 'Have a question about our lead-generation system, website optimisation, or technology consulting? Send us a message and our team will reply within one business day.',
    'primaryText' => 'Send an Enquiry',
    'primaryUrl' => '#contact-form-section',
    'secondaryText' => 'Book Free Technology Audit',
    'secondaryUrl' => route('technology-audit'),
    'image' => 'assets/images/banners/contact-office.webp',
    'imageAlt' => 'Bright modern Nexteck London meeting room ready for a client consultation',
    'badgeTitle' => 'Direct Advisory Response',
    'badgeSubtitle' => config('nexteck.contact_email'),
])

<section id="contact-form-section" class="bg-light-surface">
    <div class="max-w-7xl mx-auto px-gutter-md lg:px-gutter-lg py-gutter-xl lg:py-section">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-gutter-xl items-start">

            {{-- Left Contact Details (5 cols) --}}
            <div class="lg:col-span-5 flex flex-col gap-gutter-md">
                <span class="font-label text-label-md text-light-primary">DIRECT CONTACT DETAILS</span>
                <h2 class="font-headline text-headline-lg text-light-on-surface">Speak Directly With Our Consulting Team</h2>
                <p class="font-body text-body-md text-light-on-surface-variant">
                    Whether you are exploring one channel or want a complete review of your current setup, we are happy to talk through practical options in plain English.
                </p>

                <div class="flex flex-col gap-gutter-sm">
                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-center gap-gutter-md">
                        <span class="w-10 h-10 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">mail</span>
                        </span>
                        <div class="min-w-0">
                            <div class="font-label text-label-sm text-light-on-surface-variant">EMAIL ADDRESS</div>
                            <a href="mailto:{{ config('nexteck.contact_email') }}" class="font-body text-label-lg text-light-on-surface hover:text-light-primary break-all">{{ config('nexteck.contact_email') }}</a>
                        </div>
                    </div>

                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-center gap-gutter-md">
                        <span class="w-10 h-10 rounded bg-light-surface-container-low text-light-primary border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">call</span>
                        </span>
                        <div>
                            <div class="font-label text-label-sm text-light-on-surface-variant">DIRECT ADVISORY LINE</div>
                            <a href="tel:{{ config('nexteck.phone_href') }}" class="font-label text-label-md text-light-on-surface hover:text-light-primary tabular-nums">{{ config('nexteck.phone_display') }}</a>
                        </div>
                    </div>

                    <div class="p-gutter-md rounded bg-light-surface-container-lowest border border-light-outline-variant flex items-center gap-gutter-md">
                        <span class="w-10 h-10 rounded bg-light-secondary-container text-light-on-secondary-container border border-light-outline-variant flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-title-md" aria-hidden="true">location_on</span>
                        </span>
                        <div>
                            <div class="font-label text-label-sm text-light-on-surface-variant">HEADQUARTERS</div>
                            <div class="font-body text-label-lg text-light-on-surface">{{ config('nexteck.headquarters') }}</div>
                        </div>
                    </div>
                </div>

                <div class="p-gutter-lg rounded bg-light-surface-container-lowest border border-light-outline-variant flex flex-col gap-gutter-sm">
                    <span class="font-label text-label-sm text-light-secondary">FULL WEBSITE &amp; LEAD AUDIT</span>
                    <h3 class="font-headline text-headline-sm text-light-on-surface">Looking for a full website &amp; lead audit?</h3>
                    <p class="font-body text-body-sm text-light-on-surface-variant">
                        If you would like us to review your current website and lead pipeline before we speak, submit our dedicated Free Technology Audit form.
                    </p>
                    <a href="{{ route('technology-audit') }}" class="inline-flex items-center justify-center gap-gutter-xs px-gutter-md py-2.5 rounded border border-light-outline text-light-on-surface font-body text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
                        <span>Go to Free Technology Audit</span>
                        <span class="material-symbols-outlined text-body-lg" aria-hidden="true">arrow_forward</span>
                    </a>
                </div>
            </div>

            {{-- Right Enquiry Form (7 cols) --}}
            <div class="lg:col-span-7">
                <div class="rounded bg-light-surface-container-lowest border border-light-outline-variant p-gutter-lg lg:p-gutter-xl flex flex-col gap-gutter-md">
                    <div class="flex flex-wrap items-center justify-between gap-gutter-sm border-b border-light-outline-variant pb-gutter-md">
                        <div>
                            <h3 class="font-headline text-headline-md text-light-on-surface">Send a Business Enquiry</h3>
                            <p class="font-body text-body-sm text-light-on-surface-variant">Tell us a little about your business and what you would like to achieve.</p>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container font-label text-label-sm">1 BUSINESS DAY</span>
                    </div>

                    @if (session('enquiry_success'))
                        <div class="p-gutter-md rounded bg-light-secondary-container text-light-on-secondary-container border border-light-secondary flex items-start gap-gutter-sm" role="alert">
                            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">check_circle</span>
                            <span class="font-body text-body-sm">{{ session('enquiry_success') }}</span>
                        </div>
                    @endif
                    @if (session('enquiry_warning'))
                        <div class="p-gutter-md rounded bg-light-surface-container-low text-light-on-surface border border-light-outline flex items-start gap-gutter-sm" role="alert">
                            <span class="material-symbols-outlined text-title-md text-light-primary shrink-0" aria-hidden="true">warning</span>
                            <span class="font-body text-body-sm">{{ session('enquiry_warning') }}</span>
                        </div>
                    @endif
                    @if (session('enquiry_error'))
                        <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error flex items-start gap-gutter-sm" role="alert">
                            <span class="material-symbols-outlined text-title-md shrink-0" aria-hidden="true">error</span>
                            <span class="font-body text-body-sm">{{ session('enquiry_error') }}</span>
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="p-gutter-md rounded bg-light-error-container text-light-on-error-container border border-light-error" role="alert">
                            <strong class="font-body text-label-lg block mb-1">Please review the following details:</strong>
                            <ul class="list-disc pl-5 font-body text-body-sm">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="nx-validated-form flex flex-col gap-gutter-md" novalidate>
                        @csrf
                        <div class="nx-hp-field" aria-hidden="true">
                            <label for="website_hp">Leave blank</label>
                            <input type="text" id="website_hp" name="website_hp" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="contact_name" class="font-body text-label-lg text-light-on-surface">Full name <span class="text-light-primary">*</span></label>
                                <input type="text" id="contact_name" name="name" value="{{ old('name') }}" placeholder="e.g. James Bennett" required
                                       class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('name') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your full name.</span>
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="contact_email" class="font-body text-label-lg text-light-on-surface">Work email <span class="text-light-primary">*</span></label>
                                <input type="email" id="contact_email" name="email" value="{{ old('email') }}" placeholder="name@company.co.uk" required
                                       class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('email') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter a valid work email address.</span>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="contact_company" class="font-body text-label-lg text-light-on-surface">Company name <span class="text-light-primary">*</span></label>
                                <input type="text" id="contact_company" name="company_name" value="{{ old('company_name') }}" placeholder="Your company name" required
                                       class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('company_name') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please enter your company name.</span>
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="contact_phone" class="font-body text-label-lg text-light-on-surface">Phone number <span class="text-light-on-surface-variant font-normal">(Optional)</span></label>
                                <input type="tel" id="contact_phone" name="phone" value="{{ old('phone') }}" placeholder="+44 ..."
                                       class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-gutter-md">
                            <div class="flex flex-col gap-gutter-xs">
                                <label for="contact_website" class="font-body text-label-lg text-light-on-surface">Website <span class="text-light-on-surface-variant font-normal">(Optional)</span></label>
                                <input type="text" id="contact_website" name="website" value="{{ old('website') }}" placeholder="https://yourcompany.co.uk"
                                       class="rounded border-light-outline-variant bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary">
                            </div>

                            <div class="flex flex-col gap-gutter-xs">
                                <label for="contact_service" class="font-body text-label-lg text-light-on-surface">Service interested in <span class="text-light-primary">*</span></label>
                                <select id="contact_service" name="service" required
                                        class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('service') ? 'border-light-error' : 'border-light-outline-variant' }}">
                                    <option value="">Choose a service...</option>
                                    @foreach (config('nexteck.services') as $service)
                                        <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                                    @endforeach
                                </select>
                                <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please select the service you are interested in.</span>
                            </div>
                        </div>

                        <div class="flex flex-col gap-gutter-xs">
                            <label for="contact_message" class="font-body text-label-lg text-light-on-surface">Message <span class="text-light-primary">*</span></label>
                            <textarea id="contact_message" name="message" rows="4" required minlength="10"
                                      placeholder="How can we help your business?"
                                      class="rounded bg-light-surface-container-lowest text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-light-primary {{ $errors->has('message') ? 'border-light-error' : 'border-light-outline-variant' }}">{{ old('message') }}</textarea>
                            <span class="nx-invalid-msg font-body text-body-sm text-light-error">Please write a short message (at least 10 characters).</span>
                        </div>

                        <div class="pt-gutter-xs flex flex-col gap-gutter-sm">
                            <button type="submit" data-loading-text="Sending Enquiry..."
                                    class="w-full inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded bg-light-primary text-light-on-primary border border-light-primary hover:bg-light-primary-container focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-light-primary transition-colors duration-state-change ease-state-change">
                                <span class="font-body text-label-lg">Send Business Enquiry</span>
                                <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
                            </button>
                            <p class="font-body text-body-sm text-light-on-surface-variant text-center">
                                Protected under our <a href="{{ route('privacy-policy') }}" class="text-light-primary underline">Privacy Policy</a>. All client conversations can be covered by a mutual NDA.
                            </p>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
@endsection
