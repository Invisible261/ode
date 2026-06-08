<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ODE · Login</title>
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
        }
        .login-card {
            background: #13161b;
            border: 1px solid #252a33;
            border-radius: 16px;
            padding: 32px;
            width: 380px;
            box-shadow: 0 20px 35px -12px rgba(0,0,0,0.5);
        }
        .brand {
            text-align: center;
            margin-bottom: 32px;
        }
        .brand-mark {
            width: 48px;
            height: 48px;
            background: #c9a84c;
            border-radius: 12px;
            margin: 0 auto 12px;
            display: grid;
            place-items: center;
        }
        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 24px;
            letter-spacing: -0.5px;
            color: #e8eaed;
        }
        .brand-sub {
            font-size: 11px;
            color: #555d6b;
            margin-top: 4px;
        }
        .input-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.06em;
            color: #8b9099;
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            background: #1a1e25;
            border: 1px solid #252a33;
            border-radius: 8px;
            padding: 10px 12px;
            font-family: 'DM Mono', monospace;
            font-size: 13px;
            color: #e8eaed;
            outline: none;
            transition: border-color 0.2s;
        }
        input:focus {
            border-color: #c9a84c;
        }
        button {
            width: 100%;
            background: #c9a84c;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-family: 'DM Mono', monospace;
            font-weight: 600;
            font-size: 13px;
            color: #0d0f12;
            cursor: pointer;
            transition: background 0.2s;
        }
        button:hover {
            background: #f0cc7a;
        }
        .error {
            background: rgba(240,98,105,0.1);
            border: 1px solid rgba(240,98,105,0.3);
            border-radius: 8px;
            padding: 10px;
            margin-bottom: 20px;
            color: #f06269;
            font-size: 12px;
            text-align: center;
        }
        .demo-credentials {
            margin-top: 24px;
            padding-top: 16px;
            border-top: 1px solid #252a33;
            font-size: 11px;
            color: #555d6b;
            text-align: center;
        }
        .demo-credentials code {
            background: #1a1e25;
            padding: 2px 6px;
            border-radius: 4px;
            color: #c9a84c;
        }
    </style>
</head>
<body>
<div class="login-card">
    <div class="brand">
        <div class="brand-mark">
            <svg width="24" height="24" viewBox="0 0 16 16" fill="none">
                <circle cx="8" cy="8" r="5" stroke="#0d0f12" stroke-width="1.5"/>
                <circle cx="8" cy="8" r="2" fill="#0d0f12"/>
                <path d="M8 1v2M8 13v2M1 8h2M13 8h2" stroke="#0d0f12" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </div>
        <div class="brand-name">ODE</div>
        <div class="brand-sub">Owner Discovery Engine</div>
    </div>

    <?php if (isset($_SESSION['error'])): ?>
        <div class="error"><?= htmlspecialchars($_SESSION['error']) ?></div>
        <?php unset($_SESSION['error']); ?>
    <?php endif; ?>

    <form method="POST" action="/login">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" required autofocus>
        </div>
        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit">Sign In</button>
    </form>

    <div class="demo-credentials">
        Demo credentials (if installed via seed):<br>
        <code>admin@ode.local</code> / <code>admin123</code>
    </div>
</div>
</body>
</html>