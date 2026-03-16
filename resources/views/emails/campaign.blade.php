<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $campaign->name }}</title>
    <style>
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }
        .content {
            padding: 30px;
            background: #ffffff;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #666;
            font-size: 12px;
            border-top: 1px solid #eee;
        }
        .button {
            display: inline-block;
            padding: 12px 24px;
            background: #667eea;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            margin: 10px 0;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>{{ $campaign->company->name ?? 'Real Estate' }}</h1>
        </div>
        
        <div class="content">
            {!! $content !!}
        </div>
        
        <div class="footer">
            <p>&copy; {{ date('Y') }} {{ $campaign->company->name ?? 'Real Estate' }}. All rights reserved.</p>
            <p>
                <a href="{{ route('unsubscribe', ['lead' => $lead->id]) }}" style="color: #666;">Unsubscribe</a> | 
                <a href="{{ route('preferences', ['lead' => $lead->id]) }}" style="color: #666;">Update Preferences</a>
            </p>
        </div>
    </div>
    
    <!-- Tracking Pixel -->
    <img src="{{ $campaignMessage->tracking_pixel_url }}" width="1" height="1" style="display:none;" alt="">
</body>
</html>