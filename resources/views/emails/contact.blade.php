<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>New Contact Message</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f8fafc;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            background: linear-gradient(135deg, #6366F1 0%, #8B5CF6 50%, #EC4899 100%);
            padding: 30px;
            border-radius: 16px 16px 0 0;
            text-align: center;
        }
        .header h1 {
            color: #ffffff;
            margin: 0;
            font-size: 24px;
            font-weight: 700;
        }
        .body-content {
            background: #ffffff;
            padding: 30px;
            border-radius: 0 0 16px 16px;
            box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
        }
        .field {
            margin-bottom: 20px;
        }
        .field-label {
            font-size: 12px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: #94a3b8;
            margin-bottom: 4px;
        }
        .field-value {
            font-size: 16px;
            color: #1e293b;
            line-height: 1.5;
        }
        .divider {
            border: none;
            border-top: 1px solid #e2e8f0;
            margin: 24px 0;
        }
        .message-box {
            background: #f8fafc;
            border-left: 4px solid #6366F1;
            padding: 16px;
            border-radius: 8px;
            margin-top: 8px;
        }
        .footer {
            text-align: center;
            padding-top: 24px;
            color: #94a3b8;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📬 New Contact Message</h1>
        </div>
        <div class="body-content">
            <div class="field">
                <div class="field-label">Name</div>
                <div class="field-value">{{ $data['first_name'] }} {{ $data['last_name'] }}</div>
            </div>

            <div class="field">
                <div class="field-label">Email</div>
                <div class="field-value">
                    <a href="mailto:{{ $data['email'] }}" style="color: #6366F1;">{{ $data['email'] }}</a>
                </div>
            </div>

            @if($data['phone'])
            <div class="field">
                <div class="field-label">Phone</div>
                <div class="field-value">{{ $data['phone'] }}</div>
            </div>
            @endif

            <div class="field">
                <div class="field-label">Subject</div>
                <div class="field-value">{{ ucfirst(str_replace('-', ' ', $data['subject'])) }}</div>
            </div>

            <hr class="divider">

            <div class="field">
                <div class="field-label">Message</div>
                <div class="message-box">
                    <div class="field-value">{{ $data['message'] }}</div>
                </div>
            </div>

            <hr class="divider">

            <div class="footer">
                <p>Sent from the Wiz STEAM Contact Form</p>
                <p style="font-size: 12px; margin-top: 4px;">
                    <a href="mailto:{{ $data['email'] }}" style="color: #6366F1;">Reply to {{ $data['first_name'] }} {{ $data['last_name'] }}</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
