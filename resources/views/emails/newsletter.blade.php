<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>{{ $emailSubject }}</title>
</head>
<body style="margin:0;padding:0;background:#f1f5f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,Helvetica,Arial,sans-serif;color:#0f172a;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background:#f1f5f9;padding:32px 16px;">
    <tr>
      <td align="center">
        <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="max-width:620px;background:#ffffff;border-radius:14px;overflow:hidden;border:1px solid #e2e8f0;">
          <!-- Header -->
          <tr>
            <td style="background:#060b16;padding:24px 32px;border-bottom:3px solid #c6f432;">
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                <tr>
                  <td>
                    <span style="display:inline-block;background:#c6f432;color:#0a1208;font-weight:800;font-size:13px;padding:5px 9px;border-radius:6px;margin-right:10px;letter-spacing:.04em;">KS</span>
                    <span style="color:#ffffff;font-size:18px;font-weight:700;vertical-align:middle;">khayrul.dev Newsletter</span>
                  </td>
                  <td align="right" style="color:#8b9ab4;font-size:12px;font-family:monospace;">Notes &amp; Updates</td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Content -->
          <tr>
            <td style="padding:32px;font-size:15px;line-height:1.7;color:#1e293b;">
              <h1 style="margin:0 0 18px;font-size:22px;line-height:1.35;color:#0f172a;">{{ $emailSubject }}</h1>

              @if (!empty($subscriberName))
                <p style="margin:0 0 16px;font-weight:600;color:#0f172a;">Hi {{ $subscriberName }},</p>
              @endif

              <div style="white-space:pre-line;margin:0 0 24px;">{{ $bodyText }}</div>

              @if (!empty($ctaText) && !empty($ctaUrl))
                <table role="presentation" cellspacing="0" cellpadding="0" style="margin:24px 0;">
                  <tr>
                    <td style="border-radius:8px;background:#c6f432;">
                      <a href="{{ $ctaUrl }}" target="_blank" rel="noopener" style="display:inline-block;padding:12px 24px;font-size:14px;font-weight:700;color:#0a1208;text-decoration:none;">
                        {{ $ctaText }} &rarr;
                      </a>
                    </td>
                  </tr>
                </table>
              @endif

              <p style="margin:24px 0 0;font-size:13px;color:#475569;">
                Best regards,<br>
                <strong>Khayrul Islam Shanto</strong><br>
                Web Engineer &amp; Laravel Team Lead &middot; <a href="https://khayrul.dev" style="color:#4d7c0f;text-decoration:none;">khayrul.dev</a>
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc;padding:16px 32px;text-align:center;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;">
              You are receiving this email because you subscribed to updates at <a href="https://khayrul.dev" style="color:#475569;">khayrul.dev</a>.
              @if (!empty($unsubscribeUrl))
                <br><a href="{{ $unsubscribeUrl }}" style="color:#64748b;text-decoration:underline;display:inline-block;margin-top:6px;">Unsubscribe with one click</a>
              @endif
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
