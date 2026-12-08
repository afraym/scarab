<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login — Scarab Tours</title>
    <style>
        :root { color-scheme: light; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            font-family: Georgia, "Times New Roman", serif;
            background: linear-gradient(160deg, #081424, #0c1e36 45%, #163a5c);
            color: #f4efe4;
        }
        .card {
            width: min(420px, calc(100% - 32px));
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(198,160,74,0.35);
            border-radius: 18px;
            padding: 28px 24px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.35);
            backdrop-filter: blur(8px);
        }
        h1 { margin: 0 0 8px; font-size: 1.6rem; color: #e7c98a; }
        p { margin: 0 0 20px; opacity: 0.8; }
        label { display: block; margin: 0 0 6px; font-size: 0.92rem; }
        input[type=email], input[type=password] {
            width: 100%;
            box-sizing: border-box;
            height: 44px;
            border-radius: 10px;
            border: 0;
            padding: 0 12px;
            margin-bottom: 14px;
            font: inherit;
        }
        .row { display: flex; align-items: center; gap: 8px; margin: 4px 0 18px; font-size: 0.92rem; }
        button {
            width: 100%;
            height: 46px;
            border: 0;
            border-radius: 10px;
            cursor: pointer;
            font: inherit;
            font-weight: 700;
            letter-spacing: 0.04em;
            text-transform: uppercase;
            background: linear-gradient(180deg, #f2d48a, #c9a24e);
            color: #1d160c;
        }
        .error {
            background: rgba(180,40,40,0.25);
            border: 1px solid rgba(255,120,120,0.4);
            color: #ffd7d7;
            padding: 10px 12px;
            border-radius: 10px;
            margin-bottom: 14px;
        }
        .hint { margin-top: 14px; font-size: 0.85rem; opacity: 0.7; }
    </style>
</head>
<body>
    <form class="card" method="post" action="{{ url('/panel-login') }}">
        @csrf
        <h1>Scarab Admin</h1>
        <p>Classic login (no JavaScript required)</p>

        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        <label for="email">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email', 'admin@scarabtours.com') }}" required autofocus>

        <label for="password">Password</label>
        <input id="password" type="password" name="password" required>

        <label class="row">
            <input type="checkbox" name="remember" value="1">
            Remember me
        </label>

        <button type="submit">Sign in</button>
        <p class="hint">Default: admin@scarabtours.com / password</p>
    </form>
</body>
</html>
