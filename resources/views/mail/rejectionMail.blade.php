<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Store Registration Update</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <style>
        body {
            margin: 0;
            padding: 0;
            background-color: #FAF7F2;
            font-family: Arial, Helvetica, sans-serif;
        }

        .wrapper {
            width: 100%;
            padding: 40px 0;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background-color: #ffffff;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 6px 25px rgba(0,0,0,0.08);
        }

        .header {
            background-color: #5A3200;
            padding: 25px;
            text-align: center;
        }

        .header img {
            height: 50px;
        }

        .body {
            padding: 32px;
            color: #3d3d3d;
            line-height: 1.7;
        }

        .body h2 {
            color: #5A3200;
            margin-top: 0;
        }

        .reason-box {
            background-color: #FFF4E6;
            border-left: 5px solid #E5533D;
            padding: 16px;
            border-radius: 8px;
            margin: 22px 0;
            color: #7a2b1c;
        }

        .reapply-box {
            background-color: #f0fff4;
            border-left: 5px solid #4CAF50;
            padding: 16px;
            border-radius: 8px;
            margin: 25px 0;
            color: #1e4620;
        }

        .cta {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 26px;
            background-color: #F4A43B;
            color: #5A3200;
            text-decoration: none;
            border-radius: 30px;
            font-weight: bold;
        }

        .footer {
            background-color: #FFF4E6;
            padding: 18px;
            text-align: center;
            font-size: 13px;
            color: #7a6a58;
        }

        .footer a {
            color: #5A3200;
            text-decoration: none;
            font-weight: bold;
        }

        @media (max-width: 600px) {
            .body {
                padding: 22px;
            }
        }
    </style>
</head>

<body>
<div class="wrapper">
    <div class="container">

        {{-- Header --}}
        <div class="header">
            <img src="{{asset("logo.png")}}" alt="Linate Logo">
        </div>

        {{-- Body --}}
        <div class="body">
            <h2>Hello {{ $userName }},</h2>

            <p>
                Thank you for applying to join <strong>{{ config('app.name') }}</strong> as a store partner.
                We truly appreciate your interest.
            </p>

            <p>
                After carefully reviewing your request, we regret to inform you that your store registration
                has been <strong>declined</strong> at this time.
            </p>

            <div class="reason-box">
                <strong>Reason for rejection:</strong><br>
                {{ $reason }}
            </div>

            <div class="reapply-box">
                <strong>You can apply again ✔</strong><br>
                Once the issue above is resolved, you are more than welcome to submit a new registration request.
                We’d be happy to review it again.
            </div>


            <p style="margin-top: 30px;">
                Kind regards,<br>
                <strong>Linate Team</strong>
            </p>
        </div>

        {{-- Footer --}}
        <div class="footer">
            © {{ date('Y') }} {{ config('app.name') }}. All rights reserved.<br>
            Need help? <a href="mailto:support@linate.com">Contact Support</a>
        </div>

    </div>
</div>
</body>
</html>
