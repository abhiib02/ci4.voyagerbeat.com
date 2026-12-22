<?php

/**
 * @var object $data
 */
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Booking Confirmation Form Link</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #ffffff;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            border: 1px solid #ccc;
            padding: 30px;
            background-color: #f9f9f9;
        }

        h2 {
            color: #222;
            border-bottom: 1px solid #ccc;
            padding-bottom: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        td,
        th {
            padding: 8px 6px;
            vertical-align: top;
        }

        th {
            text-align: left;
            background-color: #f0f0f0;
        }

        .logo {
            text-align: center;
            margin-bottom: 20px;
        }

        .footer {
            font-size: 12px;
            color: #555;
            text-align: center;
            margin-top: 30px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="logo">
            <img src="<?= getenv('app.LogoPath') ?>" alt="<?= getenv('app.Name') ?>" width="100">
            <h2>Booking Confirmation Form Link</h2>
            <p><strong><?= getenv('app.Name') ?></strong></p>
        </div>
        <p> Please Fill Up this Form , This Form is Important as it will ask you for multiple Details that is relevent for your trip, security and safety. </p>
        <a style="font-size: 12px;" href="<?= esc($data->bookingConfirmationFormURL) ?>">Confirm Your Booking By Filling Up this form</a>
        <p style="font-size: 12px; color: #666;">* This is a system generated Booking Confirmation Receipt.</p>

        <div class="footer">
            <p>For any queries, please contact us at <a href="tel:<?= env('app.defaultContact') ?>"><?= env('app.defaultContact') ?></a> or mail us at <a href="mailto:<?= env('app.defaultMail') ?>"><?= env('app.defaultMail') ?></a></p>
        </div>
    </div>
</body>

</html>