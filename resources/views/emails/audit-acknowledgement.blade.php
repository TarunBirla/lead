<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Your Free Technology Audit Request — Nexteck</title></head>
<body style="margin:0;padding:24px;background:#F5F8FC;font-family:Arial,Helvetica,sans-serif;color:#14233B;">
<div style="max-width:620px;margin:0 auto;background:#FFFFFF;border:1px solid #E5EAF2;border-radius:12px;overflow:hidden;">
    <div style="background:#2563EB;color:#FFFFFF;padding:22px 24px;">
        <h2 style="margin:0;font-size:20px;">Your Free Technology Audit Is Queued</h2>
    </div>
    <div style="padding:24px;font-size:15px;line-height:1.6;">
        <p style="margin-top:0;">Dear {{ $auditRequest->name }},</p>
        <p>Thank you for requesting a Free Technology Audit for <strong>{{ $auditRequest->company_name }}</strong> ({{ $auditRequest->website }}).</p>
        <p>Here is what happens next:</p>
        <ol style="padding-left:20px;">
            <li>Our team will review your website performance, online visibility, and lead capture setup.</li>
            <li>We will prepare clear, plain-English observations tailored to your {{ $auditRequest->industry }} business.</li>
            <li>We will reach out within one business day to schedule a 30-minute walkthrough at a time that suits you.</li>
        </ol>
        <p>If you have any immediate questions, please contact us at <a href="mailto:{{ config('nexteck.contact_email') }}" style="color:#2563EB;">{{ config('nexteck.contact_email') }}</a> or {{ config('nexteck.phone_display') }}.</p>
        <p style="margin-bottom:0;">Kind regards,<br><strong>Nexteck Consulting Ltd</strong><br><span style="color:#66758A;font-size:13px;">{{ config('nexteck.headquarters') }}</span></p>
    </div>
</div>
</body>
</html>
