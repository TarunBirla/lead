<section class="section-pad">
    <div class="container">
        <div class="nx-cta-band" data-aos="fade-up">
            <div class="row align-items-center g-4">
                <div class="col-lg-8">
                    <span class="badge rounded-pill bg-white bg-opacity-10 text-white px-3 py-2 mb-3 fw-semibold">
                        {{ $eyebrow ?? 'NEXT STEP FOR YOUR BUSINESS' }}
                    </span>
                    <h2 class="text-white nx-section-title mb-3">
                        {{ $heading ?? 'Ready to Build a More Predictable Way to Win Customers?' }}
                    </h2>
                    <p class="text-white text-opacity-75 mb-0" style="max-width:60ch;font-size:1.08rem;">
                        {{ $text ?? 'Start with a Free Technology Audit. We will review your website, online visibility, and lead journey in plain English — with practical steps you can act on straight away.' }}
                    </p>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="d-flex flex-column flex-sm-row flex-lg-column gap-3 justify-content-lg-end">
                        <a href="{{ $primaryUrl ?? route('technology-audit') }}" class="btn btn-light btn-lg fw-bold text-primary px-4 py-3 rounded-3 shadow-sm">
                            {{ $primaryText ?? 'Get Your Free Technology Audit' }} <i class="bi bi-arrow-right ms-1"></i>
                        </a>
                        <a href="{{ $secondaryUrl ?? route('contact') }}" class="btn btn-outline-light btn-lg fw-semibold px-4 py-3 rounded-3">
                            {{ $secondaryText ?? 'Speak With Nexteck' }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
