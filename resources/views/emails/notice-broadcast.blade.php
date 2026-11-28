<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $notice->title }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            background-color: #f3f4f6;
            margin: 0;
            padding: 20px;
            color: #1f2937;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            border: 1px solid #e5e7eb;
        }
        .header {
            padding: 24px 30px;
            border-bottom: 1px solid #f3f4f6;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .brand-name {
            font-size: 18px;
            font-weight: 800;
            color: #111827;
            letter-spacing: -0.5px;
        }
        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        .badge-danger { background-color: #fee2e2; color: #991b1b; }
        .badge-warning { background-color: #fef3c7; color: #92400e; }
        .badge-success { background-color: #d1fae5; color: #065f46; }
        .badge-info { background-color: #dbeafe; color: #1e40af; }
        .body {
            padding: 30px;
        }
        .title {
            font-size: 20px;
            font-weight: 700;
            color: #111827;
            margin-top: 0;
            margin-bottom: 16px;
            line-height: 1.3;
        }
        .content {
            font-size: 14px;
            line-height: 1.7;
            color: #4b5563;
            white-space: pre-line;
            margin-bottom: 24px;
        }
        .btn {
            display: inline-block;
            padding: 12px 28px;
            background: linear-gradient(135deg, #2563eb, #1d4ed8);
            color: #ffffff !important;
            text-decoration: none;
            border-radius: 8px;
            font-weight: 600;
            font-size: 14px;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.2);
        }
        .footer {
            background-color: #f9fafb;
            padding: 20px 30px;
            border-top: 1px solid #f3f4f6;
            font-size: 12px;
            color: #9ca3af;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <div class="brand-name">{{ $brandName ?? config('app.name', 'Voice SMS Portal') }}</div>
            @php
                $badgeClass = match($notice->type) {
                    'danger' => 'badge-danger',
                    'warning' => 'badge-warning',
                    'success' => 'badge-success',
                    default => 'badge-info',
                };
                $badgeLabel = match($notice->type) {
                    'danger' => 'Urgent Alert',
                    'warning' => 'Important Warning',
                    'success' => 'Offer / Update',
                    default => 'Notice',
                };
            @endphp
            <span class="badge {{ $badgeClass }}">{{ $badgeLabel }}</span>
        </div>

        <div class="body">
            <h1 class="title">{{ $notice->title }}</h1>
            <div class="content">{{ $notice->content }}</div>

            <div style="text-align: center; margin-top: 30px;">
                <a href="{{ $loginUrl }}" class="btn">Login to Voice Portal &rarr;</a>
            </div>
        </div>

        <div class="footer">
            <p style="margin: 0 0 6px 0;">This is an automated announcement sent to all active accounts.</p>
            <p style="margin: 0;">&copy; {{ date('Y') }} {{ $brandName ?? config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
