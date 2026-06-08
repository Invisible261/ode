<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>404 · Page Not Found · ODE</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;800&family=DM+Mono&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0d0f12;
            font-family: 'DM Mono', monospace;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            color: #e8eaed;
        }
        .error-container {
            text-align: center;
            max-width: 500px;
            padding: 40px;
        }
        .error-code {
            font-family: 'Syne', sans-serif;
            font-size: 120px;
            font-weight: 800;
            color: #c9a84c;
            letter-spacing: -4px;
            margin-bottom: 20px;
        }
        .error-title {
            font-size: 24px;
            margin-bottom: 16px;
        }
        .error-message {
            color: #8b9099;
            margin-bottom: 32px;
            line-height: 1.6;
        }
        .btn-home {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #c9a84c;
            color: #0d0f12;
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-family: 'DM Mono', monospace;
            font-weight: 500;
            transition: background 0.2s;
        }
        .btn-home:hover {
            background: #f0cc7a;
        }
        .brand-mark {
            width: 60px;
            height: 60px;
            background: #c9a84c;
            border-radius: 12px;
            margin: 0 auto 24px;
            display: grid;
            place-items: center;
        }
    </style>
</head>
<body>
<div class="error-container">
    <div class="brand-mark">
        <svg width="28" height="28" viewBox="0 0 16 16" fill="none">
            <circle cx="8" cy="8" r="5" stroke="#0d0f12" stroke-width="1.5"/>
            <circle cx="8" cy="8" r="2" fill="#0d0f12"/>
            <path d="M8 1v2M8 13v2M1 8h2M13 8h2" stroke="#0d0f12" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
    </div>
    <div class="error-code">404</div>
    <div class="error-title">Page not found</div>
    <div class="error-message">
        The page you are looking for doesn't exist or has been moved.
    </div>
    <a href="/" class="btn-home">
        <svg width="14" height="14" viewBox="0 0 16 16" fill="none">
            <path d="M1 8h14M8 1l7 7-7 7" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
        </svg>
        Return to Dashboard
    </a>
</div>
</body>
</html>