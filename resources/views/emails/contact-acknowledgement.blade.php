<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>Enquiry Received — Nexteck</title></head>
<body style="margin:0;padding:24px;background:#F5F8FC;font-family:Arial,Helvetica,sans-serif;color:#14233B;">
<div style="max-width:620px;margin:0 auto;background:#FFFFFF;border:1px solid #E5EAF2;border-radius:12px;overflow:hidden;">
    <div style="background:#2563EB;color:#FFFFFF;padding:22px 24px;">
        <h2 style="margin:0;font-size:20px;">Thank you for contacting Nexteck</h2>
    </div>
    <div style="padding:24px;font-size:15px;line-height:1.6;">
        <p style="margin-top:0;">Dear {{ $contact->name }},</p>
        <p>Thank you for reaching out to Nexteck Consulting Ltd regarding <strong>{{ $contact->service }}</strong> for <strong>{{ $contact->company_name }}</strong>.</p>
        <p>Our team has received your message and will review your details carefully before responding within one business day.</p>
        <p>If you need to add any urgent details, simply reply to this email or contact us at <a href="mailto:{{ config('nexteck.contact_email') }}" style="color:#2563EB;">{{ config('nexteck.contact_email') }}</a> or {{ config('nexteck.phone_display') }}.</p>
        <p style="margin-bottom:0;">Kind regards,<br><strong>Nexteck Consulting Ltd</strong><br><span style="color:#66758A;font-size:13px;">{{ config('nexteck.headquarters') }}</span></p>
    </div>
</div>
</body>
</html>
