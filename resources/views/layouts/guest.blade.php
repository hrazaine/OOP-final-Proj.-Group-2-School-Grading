<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#123d2b">
    <title>{{ config('app.name', 'School Grading System') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        :root{--green:#123d2b;--gold:#d7ad45;--cream:#f7f6f0;--ink:#1b2921}
        *{box-sizing:border-box}body{margin:0;background:var(--cream);color:var(--ink);font-family:'DM Sans',sans-serif}.topline{height:7px;background:var(--gold)}
        .auth-page{min-height:calc(100vh - 7px);position:relative;overflow:hidden;padding-bottom:48px}.auth-page:before{content:"";position:absolute;left:-220px;bottom:-340px;width:620px;height:620px;border:1px solid #dce2d8;border-radius:50%;box-shadow:0 0 0 36px var(--cream),0 0 0 37px #e8ebe3,0 0 0 74px var(--cream),0 0 0 75px #e8ebe3;pointer-events:none}
        .auth-shell{width:min(1160px,calc(100% - 56px));margin:auto;position:relative}.auth-header{height:106px;display:flex;align-items:center;justify-content:space-between;border-bottom:1px solid #e5e7df}.auth-brand{display:flex;align-items:center;gap:14px;text-decoration:none}.auth-crest{width:52px;height:60px;display:grid;place-items:center;color:var(--gold)}.auth-brand-copy{line-height:1.2}.auth-brand-copy strong{display:block;font-size:14px;letter-spacing:.11em;color:var(--green)}.auth-brand-copy span{display:block;margin-top:6px;color:#78837b;font-size:10px;letter-spacing:.17em;text-transform:uppercase}.auth-nav{display:flex;gap:10px}.auth-nav a,.auth-submit{padding:12px 22px;background:var(--green);color:white;border:1px solid var(--green);border-radius:4px;font-size:13px;font-weight:600;text-decoration:none;transition:background .2s}.auth-nav a:hover,.auth-submit:hover{background:#20573d}.auth-nav a.secondary{background:transparent;color:var(--green)}.auth-nav a.secondary:hover{background:#e9eee8}
        .auth-content{width:min(480px,100%);margin:76px auto 0}.auth-heading{text-align:center;margin-bottom:28px}.auth-heading h1{font-family:'Playfair Display',Georgia,serif;color:var(--green);font-size:42px;line-height:1.1;margin:0;font-weight:600}.auth-heading p{color:#a8842e;font-family:'Playfair Display',Georgia,serif;font-size:22px;margin:9px 0 0}.auth-card{background:rgba(255,255,255,.78);border:1px solid #e4e5dc;border-radius:8px;padding:32px;box-shadow:0 14px 45px rgba(18,61,43,.06)}
        .auth-card label{color:#30453a;font-size:13px;font-weight:600}.auth-card input[type=email],.auth-card input[type=text],.auth-card input[type=password]{display:block;width:100%;margin-top:7px;border:1px solid #d5dbd2;border-radius:4px;background:#fff;padding:11px 12px;color:var(--ink);font:inherit;outline:none}.auth-card input:focus{border-color:#688b76;box-shadow:0 0 0 3px rgba(18,61,43,.1)}.auth-card input[type=checkbox]{accent-color:var(--green)}.auth-card .text-sm{font-size:13px}.auth-card .text-gray-600{color:#68766d}.auth-card .underline{text-decoration:underline;text-underline-offset:3px}.auth-card .mt-1{margin-top:7px}.auth-card .mt-2{margin-top:8px}.auth-card .mt-4{margin-top:20px}.auth-card .block{display:block}.auth-card .inline-flex{display:inline-flex}.auth-card .items-center{align-items:center}.auth-card .justify-end{justify-content:flex-end}.auth-card .flex{display:flex}.auth-card .w-full{width:100%}.auth-card .mb-4{margin-bottom:16px}.auth-card .ms-2{margin-left:8px}.auth-card .ms-3{margin-left:12px}.auth-card .ms-4{margin-left:16px}.auth-card .mt-4.flex{gap:16px;flex-wrap:wrap}.auth-card button{cursor:pointer}.auth-card .text-red-600{color:#b42318}.auth-card .space-y-1>*+*{margin-top:4px}
        @media(max-width:600px){.auth-shell{width:calc(100% - 36px)}.auth-header{height:88px}.auth-brand{gap:8px}.auth-crest{width:42px}.auth-brand-copy strong{font-size:10px}.auth-brand-copy span{font-size:8px}.auth-nav{gap:6px}.auth-nav a{padding:10px 12px;font-size:11px}.auth-content{margin-top:48px}.auth-heading h1{font-size:36px}.auth-card{padding:24px 20px}}
    </style>
</head>
<body>
<div class="topline"></div>
<main class="auth-page">
    <div class="auth-shell">
        <header class="auth-header">
            <a class="auth-brand" href="{{ url('/') }}" aria-label="School Grading System home">
                <span class="auth-crest" aria-hidden="true"><svg viewBox="0 0 48 56" width="46" height="54" fill="none"><path d="M24 2 43 9v15c0 13-8 22-19 29C13 46 5 37 5 24V9l19-7Z" stroke="currentColor" stroke-width="2"/><path d="M14 35V20l10-7 10 7v15M18 35V24h12v11M11 39h26" stroke="currentColor" stroke-width="1.7"/><path d="M24 17v4m-4-2h8" stroke="currentColor" stroke-width="1.5"/></svg></span>
                <span class="auth-brand-copy"><strong>SCHOOL GRADING SYSTEM</strong><span>Student Portal</span></span>
            </a>
            <nav class="auth-nav" aria-label="Account access">
                <a class="secondary" href="{{ route('register') }}">Sign in</a>
                <a href="{{ route('login') }}">Log in <span aria-hidden="true">&rarr;</span></a>
            </nav>
        </header>
        <section class="auth-content">
            {{ $slot }}
        </section>
    </div>
</main>
</body>
</html>
