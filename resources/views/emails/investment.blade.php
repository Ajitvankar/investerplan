<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Investment Approved - {{ config('app.name') }}</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f4f4f7;">

  <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="background:#f4f4f7; padding:30px 0;">
    <tr>
      <td align="center">
        <table width="600" cellpadding="0" cellspacing="0" role="presentation" style="background:#ffffff; border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.08);">
          <!-- Header -->
          <tr>
            <td align="center" style="background:#2563eb; padding:20px;">
              <h1 style="margin:0; font-size:22px; color:#ffffff; font-weight:bold;">
                Investment Approved
              </h1>
            </td>
          </tr>

          <!-- Body -->
          <tr>
            <td style="padding:30px; color:#333333; line-height:1.6;">
              <p style="font-size:16px; margin:0 0 15px;">Hello {{ $user->name }},</p>
              
              <p style="font-size:15px; margin:0 0 15px;">
                Great news! Your recent investment has been <strong style="color:#2563eb;">approved</strong>.
              </p>

              <table width="100%" cellpadding="0" cellspacing="0" role="presentation" style="margin:20px 0; border-collapse:collapse;">
                <tr>
                  <td style="padding:10px; border:1px solid #ddd; font-size:14px; font-weight:bold; background:#f9fafb;">Investment Amount</td>
                  <td style="padding:10px; border:1px solid #ddd; font-size:14px;">${{ number_format($investment->amount, 2) }}</td>
                </tr>
                <tr>
                  <td style="padding:10px; border:1px solid #ddd; font-size:14px; font-weight:bold; background:#f9fafb;">TXN Id</td>
                  <td style="padding:10px; border:1px solid #ddd; font-size:14px;">{{ $investment->transaction_id }}</td>
                </tr>
                <tr>
                  <td style="padding:10px; border:1px solid #ddd; font-size:14px; font-weight:bold; background:#f9fafb;">Date</td>
                  <td style="padding:10px; border:1px solid #ddd; font-size:14px;">{{ $investment->created_at->format('d M Y, h:i A') }}</td>
                </tr>
              </table>

              <p style="font-size:15px; margin:20px 0 25px;">
                You can now track your investment performance and monitor your ROI directly from your dashboard.
              </p>

              <p align="center">
                <a href="{{ url('/dashboard') }}" 
                   style="background:#2563eb; color:#ffffff; text-decoration:none; 
                          padding:12px 24px; border-radius:6px; font-weight:bold; font-size:16px;">
                  View My Investment
                </a>
              </p>

              <p style="font-size:14px; margin:30px 0 0; color:#555;">
                If you have any questions, feel free to contact us at  
                <a href="mailto:info@globaltradeu.com" style="color:#2563eb;">
                  info@globaltradeu.com>
                </a>
              </p>
            </td>
          </tr>

          <!-- Footer -->
          <tr>
            <td align="center" style="background:#f4f4f7; padding:15px; font-size:12px; color:#888;">
              © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>

</body>
</html>
