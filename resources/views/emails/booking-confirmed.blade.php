<!DOCTYPE html>
<html>

<head>
    <meta charset="UTF-8">
    <title>Booking Confirmed</title>
</head>

<body style="margin:0;padding:0;background:#f5f5f5;font-family:Arial,sans-serif;">

<table width="100%" cellpadding="0" cellspacing="0" style="background:#f5f5f5;padding:40px 0;">
    <tr>
        <td align="center">

            <table width="650" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:10px;overflow:hidden;">

                <tr>
                    <td style="background:#101010;color:#fff;padding:25px;text-align:center;">
                        <h1 style="margin:0;">
                            🎉 Booking Confirmed
                        </h1>
                    </td>
                </tr>

                <tr>
                    <td style="padding:35px;">

                        <h2>Hello {{ $booking->full_name }},</h2>

                        <p>
                            Thank you for choosing us.
                        </p>

                        <p>
                            We are delighted to inform you that your booking has been
                            <strong style="color:green;">CONFIRMED</strong>.
                        </p>

                        <hr>

                        <h3>Booking Details</h3>

                        <table width="100%" cellpadding="8">

                            <tr>
                                <td><strong>Service</strong></td>
                                <td>{{ ucfirst($booking->service_category) }}</td>
                            </tr>

                            <tr>
                                <td><strong>Sub Category</strong></td>
                                <td>{{ $booking->sub_category }}</td>
                            </tr>

                            @if($booking->package_name)
                            <tr>
                                <td><strong>Package</strong></td>
                                <td>{{ $booking->package_name }}</td>
                            </tr>
                            @endif

                            <tr>
                                <td><strong>Event Date</strong></td>
                                <td>{{ \Carbon\Carbon::parse($booking->event_date)->format('d M Y') }}</td>
                            </tr>

                            <tr>
                                <td><strong>Event Time</strong></td>
                                <td>{{ $booking->event_time }}</td>
                            </tr>

                        </table>

                        <hr>

                        <p>
                            Our team will contact you shortly regarding the remaining booking process.
                        </p>

                        <p>
                            If you have any questions, simply reply to this email.
                        </p>

                        <br>

                        <p>
                            Regards,<br>
                            <strong>Sarabala</strong>
                        </p>

                    </td>
                </tr>

            </table>

        </td>
    </tr>
</table>

</body>
</html>