<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vendor Registration Approved</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f3f4f6; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;">
    <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f3f4f6; padding: 40px 0;">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 12px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1);">

                    <!-- Header -->
                    <tr>
                        <td style="background: linear-gradient(135deg, #10b981, #059669); padding: 30px 40px; text-align: center;">
                            <h1 style="color: #ffffff; margin: 0; font-size: 24px; font-weight: 700;">
                                🎉 Congratulations!
                            </h1>
                            <p style="color: #a7f3d0; margin: 8px 0 0; font-size: 14px;">Your Vendor Account Has Been Approved</p>
                        </td>
                    </tr>

                    <!-- Body -->
                    <tr>
                        <td style="padding: 35px 40px;">
                            <p style="color: #374151; font-size: 16px; margin: 0 0 20px;">
                                Hi <strong>{{ $dokan->name ?? 'Vendor' }}</strong>,
                            </p>
                            <p style="color: #374151; font-size: 16px; margin: 0 0 20px;">
                                Great news! Your vendor registration for <strong>{{ $dokan->dokan_name ?? 'Your Store' }}</strong> has been approved. You can now start selling on Sajilo Bazar!
                            </p>

                            <!-- Store Details -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #f0fdf4; border: 1px solid #bbf7d0; border-radius: 8px; overflow: hidden; margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h3 style="color: #166534; margin: 0 0 12px; font-size: 15px;">📋 Your Store Details</h3>
                                        <table width="100%" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td style="padding: 6px 0; color: #166534; font-size: 13px; width: 120px;">Store Name</td>
                                                <td style="padding: 6px 0; color: #14532d; font-size: 14px; font-weight: 600;">{{ $dokan->dokan_name ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; color: #166534; font-size: 13px;">Email</td>
                                                <td style="padding: 6px 0; color: #14532d; font-size: 14px; font-weight: 600;">{{ $dokan->email ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; color: #166534; font-size: 13px;">Contact</td>
                                                <td style="padding: 6px 0; color: #14532d; font-size: 14px; font-weight: 600;">{{ $dokan->contact ?? 'N/A' }}</td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 6px 0; color: #166534; font-size: 13px;">Status</td>
                                                <td style="padding: 6px 0;">
                                                    <span style="display: inline-block; background-color: #10b981; color: #ffffff; font-size: 11px; font-weight: 600; padding: 3px 10px; border-radius: 12px;">APPROVED</span>
                                                </td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                            </table>

                            <!-- Login Credentials -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #fef3c7; border: 1px solid #fcd34d; border-radius: 8px; overflow: hidden; margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h3 style="color: #92400e; margin: 0 0 12px; font-size: 15px;">🔑 Your Login Credentials</h3>
                                        <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border: 1px solid #fde68a; border-radius: 6px;">
                                            <tr>
                                                <td style="padding: 12px 15px; border-bottom: 1px solid #fde68a;">
                                                    <span style="color: #92400e; font-size: 13px;">Email</span><br>
                                                    <strong style="color: #111827; font-size: 14px;">{{ $dokan->email ?? 'N/A' }}</strong>
                                                </td>
                                            </tr>
                                            <tr>
                                                <td style="padding: 12px 15px;">
                                                    <span style="color: #92400e; font-size: 13px;">Password</span><br>
                                                    <strong style="color: #111827; font-size: 14px; font-family: monospace; letter-spacing: 1px;">{{ $password ?? 'N/A' }}</strong>
                                                </td>
                                            </tr>
                                        </table>
                                        <p style="color: #92400e; font-size: 12px; margin: 12px 0 0;">
                                            ⚠️ Please change your password after first login for security.
                                        </p>
                                    </td>
                                </tr>
                            </table>

                            <!-- What's Next -->
                            <table width="100%" cellpadding="0" cellspacing="0" style="background-color: #eff6ff; border: 1px solid #bfdbfe; border-radius: 8px; overflow: hidden; margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 20px;">
                                        <h3 style="color: #1e40af; margin: 0 0 12px; font-size: 15px;">🚀 What's Next?</h3>
                                        <ul style="color: #374151; font-size: 14px; margin: 0; padding-left: 20px; line-height: 1.8;">
                                            <li>Log in to your vendor dashboard</li>
                                            <li>Set up your store profile and logo</li>
                                            <li>Add your first products</li>
                                            <li>Configure payment and shipping settings</li>
                                        </ul>
                                    </td>
                                </tr>
                            </table>

                            <!-- Login Button -->
                            <table width="100%" cellpadding="0" cellspacing="0">
                                <tr>
                                    <td align="center" style="padding: 10px 0;">
                                        <a href="{{ url('/dokan/login') }}" style="display: inline-block; background-color: #6366f1; color: #ffffff; text-decoration: none; font-size: 14px; font-weight: 600; padding: 12px 32px; border-radius: 6px;">
                                            Login to Dashboard →
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="color: #6b7280; font-size: 14px; margin: 25px 0 0; text-align: center;">
                                Need help? Contact us at <a href="mailto:support@vendormarket.com" style="color: #6366f1;">support@vendormarket.com</a>
                            </p>
                        </td>
                    </tr>

                    <!-- Footer -->
                    <tr>
                        <td style="background-color: #f9fafb; padding: 20px 40px; border-top: 1px solid #e5e7eb; text-align: center;">
                            <p style="color: #9ca3af; font-size: 12px; margin: 0;">
                                This email was sent by Sajilo Bazar. &copy; {{ date('Y') }} All rights reserved.
                            </p>
                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>
</body>
</html>
