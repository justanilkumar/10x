<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Doubt Submission</title>
    <style>
        body {
            background-color: #0b0f19;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #f8fafc;
            margin: 0;
            padding: 40px 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #111827;
            border: 1px solid #1f2937;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.3), 0 8px 10px -6px rgba(0, 0, 0, 0.3);
        }
        .header {
            background: linear-gradient(135deg, #0e7490 0%, #06b6d4 100%);
            padding: 30px;
            text-align: center;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: 0.5px;
            color: #ffffff;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0 0;
            font-size: 14px;
            color: #e0f7fa;
            opacity: 0.9;
        }
        .content {
            padding: 40px 30px;
        }
        .badge {
            display: inline-block;
            background-color: rgba(6, 182, 212, 0.1);
            border: 1px solid rgba(6, 182, 212, 0.3);
            color: #22d3ee;
            padding: 6px 14px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 25px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 30px;
        }
        .info-table td {
            padding: 12px 0;
            border-bottom: 1px solid #1f2937;
            font-size: 15px;
        }
        .info-label {
            color: #9ca3af;
            font-weight: 600;
            width: 130px;
        }
        .info-value {
            color: #f3f4f6;
            font-weight: 500;
        }
        .message-section {
            background-color: #1f2937;
            border-left: 4px solid #06b6d4;
            border-radius: 8px;
            padding: 20px;
            margin-top: 10px;
        }
        .message-title {
            font-size: 14px;
            font-weight: 700;
            color: #06b6d4;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
        }
        .message-body {
            font-size: 15px;
            line-height: 1.6;
            color: #e5e7eb;
            white-space: pre-wrap;
        }
        .footer {
            background-color: #0b0f19;
            padding: 24px;
            text-align: center;
            border-top: 1px solid #1f2937;
            font-size: 12px;
            color: #4b5563;
        }
        .footer a {
            color: #06b6d4;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>10X Knowledge</h1>
            <p>Admin Notification Center</p>
        </div>
        <div class="content">
            <span class="badge">Doubt Query</span>
            <p style="margin-top: 0; margin-bottom: 20px; font-size: 16px; color: #d1d5db; line-height: 1.5;">
                Hello Admin, a student has submitted a doubt query on the platform. Here are the details:
            </p>
            
            <table class="info-table">
                <tr>
                    <td class="info-label">Student Name</td>
                    <td class="info-value">{{ $data['name'] }}</td>
                </tr>
                <tr>
                    <td class="info-label">Email Address</td>
                    <td class="info-value">
                        <a href="mailto:{{ $data['email'] }}" style="color: #22d3ee; text-decoration: none;">{{ $data['email'] }}</a>
                    </td>
                </tr>
                <tr>
                    <td class="info-label">Contact Number</td>
                    <td class="info-value">{{ $data['phone'] }}</td>
                </tr>
            </table>

            <div class="message-section">
                <div class="message-title">Query / Doubt Message</div>
                <div class="message-body">{{ $data['message'] }}</div>
            </div>
        </div>
        <div class="footer">
            This is an automated notification from <a href="{{ url('/') }}">10X Knowledge Platform</a>.
        </div>
    </div>
</body>
</html>
