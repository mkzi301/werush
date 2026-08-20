<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>WeRush Order Update: #{{ $order->order_number }}</title>
    <style>
        body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
        table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
        img { -ms-interpolation-mode: bicubic; }
        body { margin: 0; padding: 0; width: 100% !important; background-color: #0b0b0c; font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; }
    </style>
</head>
<body style="background-color: #0b0b0c; margin: 0; padding: 40px 0;">
    <table border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center">
                <table border="0" cellpadding="0" cellspacing="0" width="600" style="background-color: #111112; border: 1px solid #d4a017; border-radius: 4px; overflow: hidden; box-shadow: 0 4px 12px rgba(0,0,0,0.5);">
                    <!-- Header -->
                    <tr>
                        <td align="center" style="padding: 40px 0 20px 0; background-color: #0b0b0c; border-bottom: 1px solid rgba(212, 160, 23, 0.15);">
                            <div style="font-size: 28px; font-weight: 300; letter-spacing: 0.25em; color: #d4a017; text-transform: uppercase; margin: 0;">
                                WeRush
                            </div>
                            <div style="font-size: 9px; font-weight: 300; letter-spacing: 0.4em; color: #a3a3a6; text-transform: uppercase; margin-top: 5px;">
                                Luxury Fragrance House
                            </div>
                        </td>
                    </tr>
                    <!-- Body -->
                    <tr>
                        <td style="padding: 40px 40px 30px 40px; color: #e4e4e7; font-size: 14px; line-height: 1.6; font-weight: 300;">
                            <h2 style="font-size: 20px; font-weight: 300; letter-spacing: 0.1em; color: #d4a017; text-transform: uppercase; margin-top: 0; margin-bottom: 20px;">
                                Order Status Update
                            </h2>
                            <p style="margin-bottom: 20px;">
                                Hello {{ $name }},
                            </p>
                            <p style="margin-bottom: 20px;">
                                The status of your order <strong>#{{ $order->order_number }}</strong> has been updated to:
                            </p>
                            <div style="background-color: #0b0b0c; border-left: 3px solid #d4a017; padding: 15px; margin-bottom: 25px; font-size: 16px; color: #fff; letter-spacing: 0.05em; font-weight: 400;">
                                {{ $status->label() }}
                            </div>

                            @if($notes)
                                <p style="margin-bottom: 20px;">
                                    <strong>Concierge Message:</strong><br>
                                    <span style="font-style: italic; color: #a3a3a6;">"{{ $notes }}"</span>
                                </p>
                            @endif

                            @if($order->courier && $order->tracking_number)
                                <div style="background-color: rgba(212, 160, 23, 0.05); border: 1px solid rgba(212, 160, 23, 0.15); padding: 15px; margin-bottom: 25px;">
                                    <span style="font-size: 11px; text-transform: uppercase; color: #d4a017; letter-spacing: 0.1em; display: block;">Tracking Information</span>
                                    <strong style="color: #fff; font-size: 13px;">{{ $order->courier->label() }}</strong>: {{ $order->tracking_number }}
                                </div>
                            @endif

                            <!-- Action Button -->
                            <table border="0" cellpadding="0" cellspacing="0" width="100%">
                                <tr>
                                    <td align="center" style="padding-bottom: 30px;">
                                        <a href="{{ route('shop.orders.show', $order->id) }}" target="_blank" style="background-color: #d4a017; color: #0b0b0c; font-size: 12px; font-weight: 600; text-decoration: none; text-transform: uppercase; letter-spacing: 0.2em; padding: 16px 36px; border-radius: 2px; display: inline-block; box-shadow: 0 4px 6px rgba(212,160,23,0.2);">
                                            View Order Details
                                        </a>
                                    </td>
                                </tr>
                            </table>

                            <p style="margin-bottom: 0; border-top: 1px solid rgba(212, 160, 23, 0.1); padding-top: 20px;">
                                Warm regards,<br>
                                <strong style="color: #d4a017;">WeRush Concierge</strong>
                             </p>
                        </td>
                    </tr>
                    <!-- Footer -->
                    <tr>
                        <td style="padding: 30px 40px; background-color: #0b0b0c; border-top: 1px solid rgba(212, 160, 23, 0.15); text-align: center; font-size: 11px; color: #71717a; line-height: 1.5; font-weight: 300;">
                            <p style="margin-bottom: 0;">
                                For support inquiries, please contact <a href="mailto:support@werush.com" style="color: #d4a017; text-decoration: none;">support@werush.com</a>.
                            </p>
                            <p style="margin-top: 15px; font-size: 9px; letter-spacing: 0.1em; color: #52525b; text-transform: uppercase;">
                                &copy; 2026 WeRush Luxury Fragrance House. All Rights Reserved.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
