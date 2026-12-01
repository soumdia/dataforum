<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') — Data Forum</title>
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    <style>
        :root { --bg: #FFFFFF; --text: #0F172A; --muted: #475569; --accent: #0E7490; --border: rgba(148,163,184,0.16); }
        @media (prefers-color-scheme: dark) { :root { --bg: #05070D; --text: #E6EDF7; --muted: #94A3B8; --accent: #67E8F9; } }
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: var(--bg); color: var(--text); font: 16px/1.65 Inter, system-ui, sans-serif; padding: 16px; box-sizing: border-box; }
        main { max-width: 560px; }
        p.code { font-family: ui-monospace, monospace; font-size: 13px; color: var(--muted); margin: 0 0 8px; }
        h1 { font-size: 30px; line-height: 1.2; margin: 0 0 12px; }
        p { color: var(--muted); }
        a { display: inline-flex; align-items: center; min-height: 44px; color: var(--accent); font-weight: 600; }
        a:focus-visible { outline: 2px solid var(--accent); outline-offset: 3px; }
    </style>
</head>
<body>
    <main>
        <p class="code">Erreur @yield('code')</p>
        <h1>@yield('heading')</h1>
        <p>@yield('message')</p>
        <a href="/">Retour à l’accueil</a>
    </main>
</body>
</html>
