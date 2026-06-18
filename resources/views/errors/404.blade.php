<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow">
    <title>Signal lost</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            min-height: 100vh;
            display: grid;
            place-items: center;
            padding: 2rem;
            font-family: system-ui, sans-serif;
            background: #030205;
            color: #e8f4fc;
        }
        .card {
            max-width: 28rem;
            text-align: center;
            border: 1px solid rgba(0, 240, 255, 0.25);
            border-radius: 12px;
            padding: 2rem 1.5rem;
            background: rgba(0, 12, 18, 0.9);
        }
        h1 {
            margin: 0 0 0.75rem;
            font-size: 1.25rem;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: #00f0ff;
        }
        p { margin: 0 0 1.25rem; color: rgba(180, 210, 230, 0.75); line-height: 1.6; }
        a {
            color: #00f0ff;
            text-decoration: none;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        a:hover { text-decoration: underline; }
    </style>
</head>
<body>
    <div class="card">
        <h1>Signal lost</h1>
        <p>This frequency does not exist. Return to the main channel.</p>
        <a href="{{ url('/') }}">Back home</a>
    </div>
</body>
</html>
