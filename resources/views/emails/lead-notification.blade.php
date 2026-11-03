<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>{{ $audience === 'internal' ? 'New lead' : 'Request received' }} — Xpert Logistics</title>
</head>
<body style="margin:0; padding:0; background:#f4f5f7; font-family: Arial, Helvetica, sans-serif;">
@php
    $isInternal = $audience === 'internal';
    $isCareer = ($payload['channel'] ?? '') === 'career';
    $isFranchise = ($payload['channel'] ?? '') === 'franchise';
    $isFleet = ($payload['channel'] ?? '') === 'fleet';
    $isApplication = $isCareer || $isFranchise || $isFleet;
    $label = $payload['channel_label'] ?? 'Request';
    $name = $payload['contact_name'] ?? 'there';
    $ref = $payload['reference'] ?? '';
    $submitted = $payload['submitted_at'] ?? '';
    $rows = $payload['rows'] ?? [];
    $adminUrl = $payload['admin_url'] ?? null;
    $siteUrl = rtrim(config('app.url'), '/');
@endphp
    <div style="display:none; max-height:0; overflow:hidden; opacity:0;">
        @if ($isInternal)
            New {{ $label }} {{ $ref }}
        @elseif ($isCareer)
            We’ve received your job application {{ $ref }}
        @elseif ($isFranchise)
            We’ve received your franchise application {{ $ref }}
        @elseif ($isFleet)
            We’ve received your fleet join request {{ $ref }}
        @else
            We’ve received your {{ $label }} request {{ $ref }}
        @endif
    </div>

    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f4f5f7;">
        <tr>
            <td align="center" style="padding:28px 12px;">
                <table role="presentation" width="600" cellspacing="0" cellpadding="0" border="0" style="width:600px; max-width:600px; background:#ffffff; border-radius:16px; overflow:hidden;">
                    <tr>
                        <td style="background:#e52e3d; height:6px; font-size:0; line-height:0;">&nbsp;</td>
                    </tr>
                    <tr>
                        <td style="padding:28px 36px 12px 36px; background:#2b1638;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0">
                                <tr>
                                    <td align="left" style="vertical-align:middle;">
                                        <p style="margin:0; font-size:11px; letter-spacing:0.18em; text-transform:uppercase; color:rgba(255,255,255,0.55); font-weight:700;">
                                            {{ $isInternal ? 'Internal notification' : 'Xpert Logistics' }}
                                        </p>
                                        <p style="margin:6px 0 0 0; font-size:22px; line-height:1.25; color:#ffffff; font-weight:800;">
                                            @if ($isInternal)
                                                @if ($isCareer)
                                                    New job application
                                                @elseif ($isFranchise)
                                                    New franchise application
                                                @else
                                                    New {{ $label }} lead
                                                @endif
                                            @else
                                                {{ $isApplication ? 'Application received' : 'Request received' }}
                                            @endif
                                        </p>
                                    </td>
                                    <td align="right" style="vertical-align:middle;">
                                        <span style="display:inline-block; background:#e52e3d; color:#ffffff; font-size:11px; font-weight:700; letter-spacing:0.06em; text-transform:uppercase; padding:8px 12px; border-radius:999px;">
                                            {{ $label }}
                                        </span>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin:14px 0 0 0; font-size:13px; color:rgba(255,255,255,0.72);">
                                {{ \App\Support\Company::TAGLINE }} · {{ \App\Support\Company::HQ_CITY }}
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:28px 36px 8px 36px;">
                            @if ($isInternal)
                                <p style="margin:0; font-size:14px; line-height:1.65; color:#5b6472;">
                                    A new <strong style="color:#1f1630;">{{ $label }}</strong> was submitted on the website.
                                    The {{ $isApplication ? 'applicant' : 'customer' }} also received a thank-you confirmation.
                                    @if ($isCareer)
                                        The resume is attached to this email when available.
                                    @endif
                                </p>
                            @elseif ($isCareer)
                                <p style="margin:0 0 10px 0; font-size:16px; color:#1f1630; font-weight:700;">Hi {{ $name }},</p>
                                <p style="margin:0; font-size:14px; line-height:1.65; color:#5b6472;">
                                    Thank you for applying to <strong style="color:#1f1630;">{{ \App\Support\Company::NAME }}</strong>.
                                    We’ve received your application and our people desk will review it shortly.
                                </p>
                            @elseif ($isFranchise)
                                <p style="margin:0 0 10px 0; font-size:16px; color:#1f1630; font-weight:700;">Hi {{ $name }},</p>
                                <p style="margin:0; font-size:14px; line-height:1.65; color:#5b6472;">
                                    Thank you for your interest in partnering with <strong style="color:#1f1630;">{{ \App\Support\Company::NAME }}</strong>.
                                    We’ve received your franchise application and our partnership desk will review it shortly.
                                </p>
                            @elseif ($isFleet)
                                <p style="margin:0 0 10px 0; font-size:16px; color:#1f1630; font-weight:700;">Hi {{ $name }},</p>
                                <p style="margin:0; font-size:14px; line-height:1.65; color:#5b6472;">
                                    Thank you for wanting to join the <strong style="color:#1f1630;">{{ \App\Support\Company::NAME }}</strong> network.
                                    We’ve received your fleet / vendor request and our fleet desk will review it shortly.
                                </p>
                            @else
                                <p style="margin:0 0 10px 0; font-size:16px; color:#1f1630; font-weight:700;">Hi {{ $name }},</p>
                                <p style="margin:0; font-size:14px; line-height:1.65; color:#5b6472;">
                                    Thank you for contacting <strong style="color:#1f1630;">{{ \App\Support\Company::NAME }}</strong>.
                                    We’ve received your <strong style="color:#1f1630;">{{ $label }}</strong> request and our desk will review it shortly.
                                </p>
                            @endif
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:18px 36px 8px 36px;">
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background:#f8f4f6; border:1px solid #efdfe4; border-radius:12px;">
                                <tr>
                                    <td style="padding:14px 18px;">
                                        <p style="margin:0; font-size:11px; letter-spacing:0.14em; text-transform:uppercase; color:#9b1b2e; font-weight:700;">Reference</p>
                                        <p style="margin:6px 0 0 0; font-size:18px; color:#1f1630; font-weight:800; letter-spacing:0.04em;">{{ $ref }}</p>
                                    </td>
                                    <td align="right" style="padding:14px 18px;">
                                        <p style="margin:0; font-size:11px; color:#8a93a3;">{{ $isInternal ? 'Status' : 'Submitted' }}</p>
                                        <p style="margin:4px 0 0 0; font-size:13px; color:#1f1630; font-weight:700;">{{ $isInternal ? 'NEW' : $submitted }}</p>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td style="padding:22px 36px 8px 36px;">
                            <p style="margin:0 0 12px 0; font-size:12px; letter-spacing:0.16em; text-transform:uppercase; color:#9b1b2e; font-weight:800;">
                                {{ $isInternal ? ($isApplication ? 'Application details' : 'Lead details') : ($isApplication ? 'Your application' : 'Your submission') }}
                            </p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="border:1px solid #e8ebf0; border-radius:12px; overflow:hidden;">
                                @foreach ($rows as $i => $row)
                                    <tr>
                                        <td width="38%" style="padding:12px 16px; background:#fafbfc; font-size:12px; color:#7a8494; font-weight:700; {{ $i < count($rows) - 1 ? 'border-bottom:1px solid #eef1f5;' : '' }} vertical-align:top;">
                                            {{ $row['label'] }}
                                        </td>
                                        <td style="padding:12px 16px; font-size:13px; color:#1f1630; font-weight:600; line-height:1.55; white-space:pre-line; {{ $i < count($rows) - 1 ? 'border-bottom:1px solid #eef1f5;' : '' }}">
                                            {{ $row['value'] }}
                                        </td>
                                    </tr>
                                @endforeach
                            </table>
                        </td>
                    </tr>

                    <tr>
                        <td align="center" style="padding:26px 36px 10px 36px;">
                            @if ($isInternal && $adminUrl)
                                <a href="{{ $adminUrl }}" style="display:inline-block; background:#e52e3d; color:#ffffff; text-decoration:none; font-size:13px; font-weight:800; padding:14px 22px; border-radius:10px;">
                                    Open in Admin →
                                    @if ($isCareer)
                                        Job requests
                                    @elseif ($isFranchise)
                                        Franchise requests
                                    @elseif ($isFleet)
                                        Fleet join requests
                                    @else
                                        Leads
                                    @endif
                                </a>
                            @elseif ($isCareer)
                                <a href="{{ $siteUrl }}/career" style="display:inline-block; background:#e52e3d; color:#ffffff; text-decoration:none; font-size:13px; font-weight:800; padding:14px 22px; border-radius:10px;">
                                    View careers
                                </a>
                                &nbsp;&nbsp;
                                <a href="{{ $siteUrl }}/contact" style="display:inline-block; background:#ffffff; color:#2b1638; text-decoration:none; font-size:13px; font-weight:800; padding:13px 20px; border-radius:10px; border:1px solid #dde2ea;">
                                    Contact desk
                                </a>
                            @elseif ($isFranchise)
                                <a href="{{ $siteUrl }}/franchise" style="display:inline-block; background:#e52e3d; color:#ffffff; text-decoration:none; font-size:13px; font-weight:800; padding:14px 22px; border-radius:10px;">
                                    View franchise
                                </a>
                                &nbsp;&nbsp;
                                <a href="{{ $siteUrl }}/contact" style="display:inline-block; background:#ffffff; color:#2b1638; text-decoration:none; font-size:13px; font-weight:800; padding:13px 20px; border-radius:10px; border:1px solid #dde2ea;">
                                    Contact desk
                                </a>
                            @elseif ($isFleet)
                                <a href="{{ $siteUrl }}/join-fleet" style="display:inline-block; background:#e52e3d; color:#ffffff; text-decoration:none; font-size:13px; font-weight:800; padding:14px 22px; border-radius:10px;">
                                    Join our fleet
                                </a>
                                &nbsp;&nbsp;
                                <a href="{{ $siteUrl }}/contact" style="display:inline-block; background:#ffffff; color:#2b1638; text-decoration:none; font-size:13px; font-weight:800; padding:13px 20px; border-radius:10px; border:1px solid #dde2ea;">
                                    Contact desk
                                </a>
                            @else
                                <a href="{{ $siteUrl }}/tracking" style="display:inline-block; background:#e52e3d; color:#ffffff; text-decoration:none; font-size:13px; font-weight:800; padding:14px 22px; border-radius:10px;">
                                    Track a shipment
                                </a>
                                &nbsp;&nbsp;
                                <a href="{{ $siteUrl }}/contact" style="display:inline-block; background:#ffffff; color:#2b1638; text-decoration:none; font-size:13px; font-weight:800; padding:13px 20px; border-radius:10px; border:1px solid #dde2ea;">
                                    Contact desk
                                </a>
                            @endif
                        </td>
                    </tr>

                    @unless ($isInternal)
                        <tr>
                            <td style="padding:18px 36px 28px 36px;">
                                <p style="margin:0; font-size:13px; line-height:1.65; color:#5b6472;">
                                    For urgent plant windows, call
                                    <a href="{{ \App\Support\Company::phoneHref() }}" style="color:#e52e3d; font-weight:700; text-decoration:none;">{{ \App\Support\Company::PHONE }}</a>
                                    or write to
                                    <a href="{{ \App\Support\Company::infoMailHref() }}" style="color:#e52e3d; font-weight:700; text-decoration:none;">{{ \App\Support\Company::EMAIL_INFO }}</a>.
                                </p>
                            </td>
                        </tr>
                    @endunless

                    <tr>
                        <td style="background:#2b1638; padding:22px 36px;">
                            <p style="margin:0; font-size:13px; color:#ffffff; font-weight:800;">{{ \App\Support\Company::NAME }}</p>
                            <p style="margin:6px 0 0 0; font-size:12px; color:rgba(255,255,255,0.65); line-height:1.55;">
                                {{ \App\Support\Company::HQ_ADDRESS }}<br>
                                {{ \App\Support\Company::EMAIL_INFO }}
                            </p>
                            <p style="margin:14px 0 0 0; font-size:11px; color:rgba(255,255,255,0.45);">
                                {{ $isInternal ? 'Automated lead alert from the website forms.' : 'This is an automated confirmation. Please do not reply with confidential documents on unsecured channels.' }}
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
