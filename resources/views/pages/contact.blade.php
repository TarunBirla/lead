@extends('layouts.app')

@section('title', 'Contact Nexteck | Discuss Your Business Growth & Lead Strategy')
@section('meta_description', 'Get in touch with Nexteck Consulting Ltd in London. Enquire about outbound lead generation, inbound marketing, SEO & AI visibility, or a free technology audit.')
@section('canonical', route('contact'))

@section('content')
@include('partials.hero', [
    'breadcrumbs' => [['label' => 'Contact', 'url' => route('contact')]],
    'eyebrow' => 'CONTACT NEXTECK',
    'title' => "Let's Discuss How to Grow Your Business Leads",
    'description' => 'Have a question about our lead-generation system, website optimisation, or technology consulting? Send us a message and our team will reply within one business day.',
    'primaryText' => 'Send an Enquiry',
    'primaryUrl' => '#contact-form-section',
    'secondaryText' => 'Book Free Technology Audit',
    'secondaryUrl' => route('technology-audit'),
    'image' => 'assets/images/banners/contact-office.webp',
    'imageAlt' => 'Bright modern Nexteck London meeting room ready for a client consultation',
    'badgeTitle' => 'Direct Advisory Response',
    'badgeSubtitle' => config('nexteck.contact_email'),
    'badgeIcon' => 'bi-envelope-check',
])

<section id="contact-form-section" class="section-pad">
    <div class="container">
        <div class="row g-4 g-lg-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="nx-eyebrow mb-3">DIRECT CONTACT DETAILS</span>
                <h2 class="nx-section-title mb-3">Speak Directly With Our Consulting Team</h2>
                <p class="nx-lead mb-4">
                    Whether you are exploring one channel or want a complete review of your current setup, we are happy to talk through practical options in plain English.
                </p>

                <div class="d-grid gap-3 mb-4">
                    <div class="nx-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="nx-dropdown-icon"><i class="bi bi-envelope"></i></span>
                            <div>
                                <div class="small text-secondary">Email Address</div>
                                <a href="mailto:{{ config('nexteck.contact_email') }}" class="fw-bold text-decoration-none text-dark">{{ config('nexteck.contact_email') }}</a>
                            </div>
                        </div>
                    </div>

                    <div class="nx-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="nx-dropdown-icon"><i class="bi bi-telephone"></i></span>
                            <div>
                                <div class="small text-secondary">Direct Advisory Line</div>
                                <a href="tel:{{ config('nexteck.phone_href') }}" class="fw-bold text-decoration-none text-dark">{{ config('nexteck.phone_display') }}</a>
                            </div>
                        </div>
                    </div>

                    <div class="nx-card p-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="nx-dropdown-icon"><i class="bi bi-geo-alt"></i></span>
                            <div>
                                <div class="small text-secondary">Headquarters</div>
                                <div class="fw-bold text-dark">{{ config('nexteck.headquarters') }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="p-4 rounded-4 bg-soft border">
                    <h3 class="h6 fw-bold mb-2">Looking for a full website &amp; lead audit?</h3>
                    <p class="small text-secondary mb-3">If you would like us to review your current website and lead pipeline before we speak, submit our dedicated Free Technology Audit form.</p>
                    <a href="{{ route('technology-audit') }}" class="btn-nx-secondary btn-sm w-100">
                        Go to Free Technology Audit <i class="bi bi-arrow-right"></i>
                    </a>
                </div>
            </div>

            <div class="col-lg-7" data-aos="fade-left">
                <div class="nx-form-card">
                    <h3 class="h4 fw-bold mb-1">Send a Business Enquiry</h3>
                    <p class="small text-secondary mb-4">Tell us a little about your business and what you would like to achieve.</p>

                    @if (session('enquiry_success'))
                        <div class="alert alert-success border-0 rounded-3 p-3 mb-4" role="alert">
                            <i class="bi bi-check-circle-fill me-2"></i>{{ session('enquiry_success') }}
                        </div>
                    @endif
                    @if (session('enquiry_warning'))
                        <div class="alert alert-warning border-0 rounded-3 p-3 mb-4" role="alert">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('enquiry_warning') }}
                        </div>
                    @endif
                    @if (session('enquiry_error'))
                        <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" role="alert">
                            <i class="bi bi-x-circle-fill me-2"></i>{{ session('enquiry_error') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 p-3 mb-4" role="alert">
                            <strong>Please review the following details:</strong>
                            <ul class="mb-0 mt-1 small">
                                @foreach ($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="nx-validated-form needs-validation" novalidate>
                        @csrf
                        {{-- Honeypot field --}}
                        <div class="nx-hp-field" aria-hidden="true">
                            <label for="website_hp">Leave blank</label>
                            <input type="text" id="website_hp" name="website_hp" tabindex="-1" autocomplete="off">
                        </div>

                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="contact_name" class="form-label fw-semibold small">Full name <span class="text-danger">*</span></label>
                                <input type="text" id="contact_name" name="name" value="{{ old('name') }}" class="form-control nx-form-control @error('name') is-invalid @enderror" placeholder="e.g. James Bennett" required>
                                <div class="invalid-feedback">Please enter your full name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="contact_email" class="form-label fw-semibold small">Work email <span class="text-danger">*</span></label>
                                <input type="email" id="contact_email" name="email" value="{{ old('email') }}" class="form-control nx-form-control @error('email') is-invalid @enderror" placeholder="name@company.co.uk" required>
                                <div class="invalid-feedback">Please enter a valid work email address.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="contact_company" class="form-label fw-semibold small">Company name <span class="text-danger">*</span></label>
                                <input type="text" id="contact_company" name="company_name" value="{{ old('company_name') }}" class="form-control nx-form-control @error('company_name') is-invalid @enderror" placeholder="Your company name" required>
                                <div class="invalid-feedback">Please enter your company name.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="contact_phone" class="form-label fw-semibold small">Phone number <span class="text-secondary fw-normal">(Optional)</span></label>
                                <input type="tel" id="contact_phone" name="phone" value="{{ old('phone') }}" class="form-control nx-form-control @error('phone') is-invalid @enderror" placeholder="+44 ...">
                            </div>

                            <div class="col-md-6">
                                <label for="contact_website" class="form-label fw-semibold small">Website <span class="text-secondary fw-normal">(Optional)</span></label>
                                <input type="text" id="contact_website" name="website" value="{{ old('website') }}" class="form-control nx-form-control @error('website') is-invalid @enderror" placeholder="https://yourcompany.co.uk">
                                <div class="invalid-feedback">Please enter a valid URL.</div>
                            </div>

                            <div class="col-md-6">
                                <label for="contact_service" class="form-label fw-semibold small">Service interested in <span class="text-danger">*</span></label>
                                <select id="contact_service" name="service" class="form-select nx-form-select @error('service') is-invalid @enderror" required>
                                    <option value="">Choose a service...</option>
                                    @foreach (config('nexteck.services') as $service)
                                        <option value="{{ $service }}" @selected(old('service') === $service)>{{ $service }}</option>
                                    @endforeach
                                </select>
                                <div class="invalid-feedback">Please select the service you are interested in.</div>
                            </div>

                            <div class="col-12">
                                <label for="contact_message" class="form-label fw-semibold small">Message <span class="text-danger">*</span></label>
                                <textarea id="contact_message" name="message" rows="4" class="form-control nx-form-control @error('message') is-invalid @enderror" placeholder="How can we help your business?" required minlength="10">{{ old('message') }}</textarea>
                                <div class="invalid-feedback">Please write a short message (at least 10 characters).</div>
                            </div>

                            <div class="col-12 pt-2">
                                <button type="submit" class="btn-nx-primary w-100 py-3" data-loading-text="Sending Enquiry...">
                                    Send Business Enquiry <i class="bi bi-arrow-right"></i>
                                </button>
                                <p class="text-secondary text-center mt-2 mb-0" style="font-size:0.78rem;">
                                    Protected under our <a href="{{ route('privacy-policy') }}">Privacy Policy</a>. All client conversations can be covered by a mutual NDA.
                                </p>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
