<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width" />
    <title>Le Bal des Pilotes - Le Gala des 30 ans de l'AGEPAC</title>
    <meta name="description" content="" />

    <link rel="icon" href="/icon.svg" type="image/svg+xml" />
    <link rel="icon" href="/favicon.ico" sizes="any" />
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" />
    <link rel="manifest" href="/manifest.webmanifest" />
    <meta name="theme-color" content="rgb(0, 10, 51)" />

    <link rel="stylesheet" href="https://rsms.me/inter/inter.css" />
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;700&display=swap" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @if (config('services.cloudflare-analytics.token'))
        <script
            defer
            src="https://static.cloudflareinsights.com/beacon.min.js"
            data-cf-beacon='{"token": "{{ config('services.cloudflare-analytics.token') }}"}'
        ></script>
    @endif
</head>
