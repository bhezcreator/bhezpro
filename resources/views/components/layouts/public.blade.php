<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="{{ $description ?? 'BHEZPRO - Développement web, applications métiers et solutions digitales sur mesure.' }}">
    <meta name="theme-color" content="#071A35">

    <title>{{ $title ?? 'BHEZPRO — Créons le digital de demain' }}</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/12_favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script>
        (() => {
            let theme = null;
            try {
                theme = localStorage.getItem('kedev-theme');
            } catch {}
            document.documentElement.dataset.theme = theme ||
                (matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
        })();
    </script>
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    <script src="{{ asset('assets/js/main.js') }}" defer data-navigate-once></script>
</head>

<body>

    <x-site.header />

    <main>
        {{ $slot }}
    </main>

    <x-site.footer />

</body>

</html>
