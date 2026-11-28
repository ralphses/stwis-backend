<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Account Lock</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            color: #343a40;
            line-height: 1.5;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #D5DFE4;
            border-radius: 5px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .button {
            display: inline-block;
            padding: 10px 20px;
            color: #ffffff;
            background-color: #2ECA8B;
            text-decoration: none;
            border-radius: 4px;
            margin-top: 20px;
        }
        .footer {
            margin-top: 30px;
            font-size: 12px;
            color: #6c757d;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Hello, {{ $user->name }}</h2>
    <p>You have requested to lock your account. Locking your account will restrict access until you choose to unlock it.</p>
    <p>Please confirm if you want to proceed with locking your account by clicking the button below:</p>
    <a href="{{ $confirmationUrl }}" class="button">Confirm Account Lock</a>
    <p>If you did not intend to lock your account, please ignore this email or contact our support team for assistance.</p>
    <div class="footer">
        <p>Thank you,<br>{{ config('app.name') }} Team</p>
    </div>
</div>
</body>
</html>
