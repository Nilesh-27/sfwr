<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>New Contact Submission</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
        .container { max-width: 600px; margin: 20px auto; padding: 20px; border: 1px solid #ddd; border-radius: 5px; }
        .header { background: #4CAF50; color: white; padding: 20px; border-radius: 5px 5px 0 0; }
        .content { padding: 20px; background: #f9f9f9; }
        .field { margin: 15px 0; }
        .label { font-weight: bold; color: #4CAF50; }
        .message-box { background: white; padding: 15px; border: 1px solid #ddd; border-radius: 5px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>New Contact Form Submission</h2>
        </div>
        <div class="content">
            <div class="field">
                <span class="label">Name:</span> {{ $contactName }}
            </div>
            <div class="field">
                <span class="label">Email:</span> {{ $contactEmail }}
            </div>
            <div class="field">
                <span class="label">Message:</span>
                <div class="message-box">
                    {{ $contactMessage }}
                </div>
            </div>
            <div class="field" style="margin-top: 25px; font-size: 12px; color: #999;">
                Please respond to {{ $contactEmail }} directly.
            </div>
        </div>
    </div>
</body>
</html>
