@php
    $appName = config('app.name', 'Vanijyam ERP');
    $fullTitle = isset($pageTitle) && $pageTitle ? "{$appName} - {$pageTitle}" : $appName;
    $desc = $pageDescription ?? 'Multi-Company Accounting, Inventory, Production, and Compliance ERP.';
@endphp
<title>{{ $fullTitle }}</title>
<meta name="description" content="{{ $desc }}">
<meta name="theme-color" content="#5c1610">
<link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='14' fill='%235c1610'/%3E%3Cpath d='M12 18L30 52L48 18H39L30 37L21 18H12Z' fill='%23ffffff'/%3E%3Crect x='28' y='16' width='6' height='14' rx='1' fill='%23c98e27'/%3E%3C/svg%3E">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $appName }}">
<meta property="og:title" content="{{ $fullTitle }}">
<meta property="og:description" content="{{ $desc }}">
<meta property="og:url" content="{{ url()->current() }}">
<meta name="twitter:card" content="summary">
<meta name="twitter:title" content="{{ $fullTitle }}">
<meta name="twitter:description" content="{{ $desc }}">
