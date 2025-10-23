<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Welcome to GlobalTradeU</title>
</head>
<body style="margin:0; padding:0; font-family: Arial, sans-serif; background-color:#f4f4f4;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center" style="padding: 30px 15px;">
                <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff; border-radius:10px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1);">
                    
                    <!-- Header -->
                    <tr>
                        <td align="center" style="background:#16a34a; padding:20px;">
                            <h1 style="color:#ffffff; margin:0; font-size:24px;">Welcome to GlobalTradeU 🚀</h1>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding:30px; color:#333; font-size:16px; line-height:1.6;">
                            <p>Hi <strong>{{ $user->name }}</strong>,</p>

                            <p>We’re thrilled to have you on board! 🎉  
                            Your account has been created successfully.</p>

                            <p>Here’s what you can do next:</p>
                            <ul>
                                <li>👉 Explore investment opportunities</li>
                                <li>👉 Track your portfolio in real-time</li>
                                <li>👉 Grow your wealth with smart strategies</li>
                            </ul>

                            <p style="margin-top:20px;">Click the button below to get started:</p>

                            <p align="center">
                                <a href="{{ url('/') }}" 
                                   style="background:#16a34a; color:#fff; text-decoration:none; padding:12px 25px; border-radius:6px; display:inline-block; font-weight:bold;">
                                    Go to Dashboard
                                </a>
                            </p>

                            <p>If you have any questions, feel free to reply to this email.  
                            We’re here to help!</p>

                            <p style="margin-top:30px;">Cheers, <br> The <strong>GlobalTradeU</strong> Team</p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td align="center" style="background:#f9fafb; padding:20px; font-size:12px; color:#666;">
                            © {{ date('Y') }} GlobalTradeU. All rights reserved.  
                            <br>
                            <a href="{{ url('/') }}" style="color:#16a34a; text-decoration:none;">Visit our Website</a>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
