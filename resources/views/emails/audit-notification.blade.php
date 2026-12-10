<!DOCTYPE html>
<html lang="en">
<head><meta charset="utf-8"><title>New Technology Audit Request</title></head>
<body style="margin:0;padding:24px;background:#F5F8FC;font-family:Arial,Helvetica,sans-serif;color:#14233B;">
<div style="max-width:620px;margin:0 auto;background:#FFFFFF;border:1px solid #E5EAF2;border-radius:12px;overflow:hidden;">
    <div style="background:#102A56;color:#FFFFFF;padding:20px 24px;">
        <h2 style="margin:0;font-size:18px;">New Free Technology Audit Request</h2>
    </div>
    <div style="padding:24px;">
        <table style="width:100%;border-collapse:collapse;font-size:14px;">
            <tr><td style="padding:8px 0;color:#66758A;width:150px;">Name</td><td style="padding:8px 0;font-weight:bold;">{{ $auditRequest->name }}</td></tr>
            <tr><td style="padding:8px 0;color:#66758A;">Business Email</td><td style="padding:8px 0;">{{ $auditRequest->email }}</td></tr>
            <tr><td style="padding:8px 0;color:#66758A;">Company</td><td style="padding:8px 0;">{{ $auditRequest->company_name }}</td></tr>
            <tr><td style="padding:8px 0;color:#66758A;">Website</td><td style="padding:8px 0;">{{ $auditRequest->website }}</td></tr>
            <tr><td style="padding:8px 0;color:#66758A;">Industry</td><td style="padding:8px 0;">{{ $auditRequest->industry }}</td></tr>
            <tr><td style="padding:8px 0;color:#66758A;">Company Size</td><td style="padding:8px 0;">{{ $auditRequest->company_size }}</td></tr>
        </table>
        <div style="margin-top:16px;padding:14px;background:#F5F8FC;border-radius:8px;border:1px solid #E5EAF2;">
            <strong style="display:block;margin-bottom:6px;font-size:13px;color:#66758A;">Main Challenge:</strong>
            <div style="white-space:pre-line;font-size:14px;line-height:1.5;">{{ $auditRequest->main_challenge }}</div>
            @if ($auditRequest->additional_message)
                <strong style="display:block;margin-top:12px;margin-bottom:6px;font-size:13px;color:#66758A;">Additional Notes:</strong>
                <div style="white-space:pre-line;font-size:14px;line-height:1.5;">{{ $auditRequest->additional_message }}</div>
            @endif
        </div>
        <p style="margin-top:20px;margin-bottom:0;font-size:13px;color:#66758A;">
            Review this audit request in the <a href="{{ route('admin.audits.show', $auditRequest) }}" style="color:#2563EB;">Nexteck Admin Panel</a>.
        </p>
    </div>
</div>
</body>
</html>
