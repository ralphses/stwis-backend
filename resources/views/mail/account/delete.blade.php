<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirm Account Deletion</title>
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
            background-color: #D9534F;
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
    <p>You have requested to permanently delete your account. This action is irreversible and will result in the permanent loss of all your data associated with your account.</p>
    <p>If you are certain you want to delete your account, please confirm by clicking the button below:</p>
    <a href="{{ $confirmationUrl }}" class="button">Confirm Account Deletion</a>
    <p>If you did not intend to delete your account, please ignore this email or contact our support team immediately.</p>
    <div class="footer">
        <p>Thank you,<br>{{ config('app.name') }} Team</p>
    </div>
</div>
</body>
</html>
