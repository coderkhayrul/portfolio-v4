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
                    <span style="color:#ffffff;font-size:18px;font-weight:700;vertical-align:middle;">khayrul.dev</span>
                  </td>
                  <td align="right" style="color:#8b9ab4;font-size:12px;font-family:monospace;">Web Engineer &amp; Laravel Team Lead</td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Content -->
          <tr>
            <td style="padding:32px;font-size:15px;line-height:1.7;color:#1e293b;">
              @if (!empty($recipientName))
                <p style="margin:0 0 16px;font-weight:600;color:#0f172a;">Hi {{ $recipientName }},</p>
              @endif

              <div style="white-space:pre-line;margin:0 0 24px;">{{ $bodyText }}</div>

              @if (!empty($quotedOriginal))
                <div style="margin:24px 0;padding:16px 20px;background:#f8fafc;border-left:3px solid #c6f432;border-radius:6px;font-size:13px;color:#475569;">
                  <div style="font-weight:700;font-size:11px;text-transform:uppercase;letter-spacing:.06em;color:#64748b;margin-bottom:6px;">Original Inquiry</div>
                  <div style="white-space:pre-line;">{{ $quotedOriginal }}</div>
                </div>
              @endif

              <!-- Signature -->
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="margin-top:28px;padding-top:20px;border-top:1px solid #e2e8f0;">
                <tr>
                  <td>
                    <div style="font-weight:700;font-size:15px;color:#0f172a;">Khayrul Islam Shanto</div>
                    <div style="font-size:13px;color:#475569;margin-bottom:8px;">Web Engineer &amp; Laravel Team Lead &middot; Dhaka, Bangladesh</div>
                    <div style="font-size:12px;color:#64748b;">
                      WhatsApp: <a href="https://wa.me/8801835061968" style="color:#0f172a;text-decoration:none;font-weight:600;">01835-061968</a> &middot;
                      <a href="https://khayrul.dev" style="color:#4d7c0f;text-decoration:none;font-weight:600;">khayrul.dev</a> &middot;
                      <a href="https://www.linkedin.com/in/coderkhayrul/" style="color:#4d7c0f;text-decoration:none;">LinkedIn</a> &middot;
                      <a href="https://github.com/coderkhayrul" style="color:#4d7c0f;text-decoration:none;">GitHub</a>
                    </div>
                  </td>
                </tr>
              </table>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td style="background:#f8fafc;padding:16px 32px;text-align:center;font-size:12px;color:#64748b;border-top:1px solid #e2e8f0;">
              &copy; {{ date('Y') }} Khayrul Islam Shanto &middot; <a href="https://khayrul.dev" style="color:#475569;">https://khayrul.dev</a>
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
