<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home');
    }

    public function howItWorks(): View
    {
        return view('pages.how-it-works');
    }

    public function capabilities(): View
    {
        return view('pages.capabilities');
    }

    public function outbound(): View
    {
        return view('pages.outbound');
    }

    public function inbound(): View
    {
        return view('pages.inbound');
    }

    public function seoAiVisibility(): View
    {
        return view('pages.seo-ai-visibility');
    }

    public function seoGeoAeoAioSxo(): View
    {
        return view('pages.seo-geo-aeo-aio-sxo');
    }

    public function leadConversion(): View
    {
        return view('pages.lead-conversion');
    }

    public function technologyAudit(): View
    {
        return view('pages.technology-audit');
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function privacyPolicy(): View
    {
        return view('pages.privacy-policy');
    }

    public function termsAndConditions(): View
    {
        return view('pages.terms-and-conditions');
    }
}
