{{-- Shared branded layout for Metrik POS account-security emails. --}}
<x-mail::layout>
<x-slot:header>
<x-mail::header :url="config('app.url')">
    <span style="display:inline-block;background:#2563eb;color:#ffffff;font-family:Arial,'Segoe UI',sans-serif;font-size:20px;font-weight:900;padding:9px 14px;border-radius:13px;vertical-align:middle;">M</span>
    <span style="color:#0f172a;font-family:Arial,'Segoe UI',sans-serif;font-size:18px;font-weight:900;letter-spacing:.4px;margin-left:8px;vertical-align:middle;">METRIK <span style="color:#2563eb;">POS</span></span>
</x-mail::header>
</x-slot:header>

<div dir="rtl" style="direction:rtl;text-align:right;font-family:Arial,'Segoe UI',Tahoma,sans-serif;color:#0f172a;">
    <div style="font-size:11px;font-weight:800;letter-spacing:1.4px;color:#2563eb;margin:6px 0 10px;">METRIK POS · أمان حسابك</div>
    <h1 style="font-size:27px;line-height:1.45;font-weight:800;color:#0f172a;margin:0 0 18px;">{{ $heading }}</h1>
    <p style="font-size:15px;line-height:1.9;color:#334155;margin:0 0 14px;">مرحبًا {{ $userName }}،</p>
    <p style="font-size:15px;line-height:1.95;color:#475569;margin:0 0 22px;">{{ $intro }}</p>

    <table role="presentation" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;">
        <tr>
            <td align="center" bgcolor="#2563eb" style="background:#2563eb;border-radius:12px;box-shadow:0 6px 14px rgba(37,99,235,.18);">
                <a href="{{ $actionUrl }}" target="_blank" style="display:inline-block;padding:14px 24px;border-radius:12px;color:#ffffff;text-decoration:none;font-family:Arial,'Segoe UI',Tahoma,sans-serif;font-size:15px;line-height:1.35;font-weight:800;">{{ $actionText }}</a>
            </td>
        </tr>
    </table>

    @if (!empty($detail))
        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" border="0" style="margin:0 0 22px;border-collapse:separate;">
            <tr>
                <td style="padding:14px 16px;background:#eff6ff;border:1px solid #dbeafe;border-radius:13px;color:#1e40af;font-family:Arial,'Segoe UI',Tahoma,sans-serif;font-size:13px;line-height:1.9;">
                    {{ $detail }}
                </td>
            </tr>
        </table>
    @endif

    <p style="font-size:13px;line-height:1.9;color:#64748b;margin:0 0 8px;">{{ $fallbackText }}</p>
    <p dir="ltr" style="direction:ltr;text-align:left;font-size:12px;line-height:1.8;word-break:break-all;margin:0 0 10px;">
        <a href="{{ $actionUrl }}" target="_blank" style="color:#2563eb;text-decoration:underline;">{{ $actionUrl }}</a>
    </p>
</div>

<x-slot:footer>
    <div dir="rtl" style="direction:rtl;text-align:right;border-top:1px solid #e2e8f0;padding-top:16px;font-family:Arial,'Segoe UI',Tahoma,sans-serif;font-size:12px;line-height:1.9;color:#64748b;">
        هذه رسالة آلية من Metrik POS. إذا لم تطلب هذا الإجراء، يمكنك تجاهل الرسالة بأمان.
        <div style="margin-top:7px;color:#94a3b8;">© {{ date('Y') }} Metrik POS · إدارة متجرك بوضوح</div>
    </div>
</x-slot:footer>
</x-mail::layout>
