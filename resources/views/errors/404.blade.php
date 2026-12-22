<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    @include('partials.head-meta', ['pageTitle' => 'Page Not Found'])
    <style>
        body { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif; min-height: 100vh; display: flex; align-items: center; justify-content: center; background: #fdf6ec; color: #1e0b09; padding: 20px; margin: 0; }
        .box { background: #fff; border: 1px solid #e6c896; border-radius: 16px; padding: 36px; max-width: 440px; width: 100%; text-align: center; box-shadow: 0 20px 50px rgba(92,22,16,.1); }
        h1 { font-size: 3rem; color: #5c1610; margin: 12px 0 6px; }
        p { color: #64748b; font-size: .9rem; margin-bottom: 20px; }
        a { display: inline-block; background: #5c1610; color: #fff; padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 700; font-size: .88rem; }
    </style>
</head>
<body>
<div class="box">
    @include('partials.logo', ['variant' => 'full', 'size' => 36])
    <h1>404</h1>
    <p>The page or record you are looking for could not be found.</p>
    <a href="{{ url('/dashboard') }}">Back to Dashboard</a>
</div>
</body>
</html>
