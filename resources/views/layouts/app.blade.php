<!doctype html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? 'Ronda Ghibellina' }}</title>
    <meta name="description" content="{{ $description ?? 'Ronda Ghibellina: trail running a Castiglion Fiorentino, tra creste, boschi e sentieri della Val di Chio.' }}">
    @isset($canonical)
        <link rel="canonical" href="{{ $canonical }}">
    @endisset
    <link rel="icon" type="image/png" href="/images/ronda-ghibellina/favicon.png">

    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Ronda Ghibellina' }}">
    <meta property="og:description" content="{{ $description ?? 'Ronda Ghibellina: trail running a Castiglion Fiorentino, tra creste, boschi e sentieri della Val di Chio.' }}">
    <meta property="og:url" content="{{ $canonical ?? url()->current() }}">
    <meta property="og:image" content="{{ asset('images/ronda-ghibellina/hero.webp') }}">
    <meta property="og:locale" content="it_IT">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? 'Ronda Ghibellina' }}">
    <meta name="twitter:description" content="{{ $description ?? 'Ronda Ghibellina: trail running a Castiglion Fiorentino, tra creste, boschi e sentieri della Val di Chio.' }}">
    <meta name="twitter:image" content="{{ asset('images/ronda-ghibellina/hero.webp') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Barlow+Condensed:wght@200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="/style.css?v=68">
    <link rel="stylesheet" href="/iscritti-home.css?v=1.4">
    @stack('head')
</head>

<body class="has-topbar sgranar-theme {{ $bodyClass ?? '' }}">
    <div class="site-header">
        @include('partials.navbar')
    </div>

    @yield('content')

    @include('partials.footer')
    @include('partials.cookie-banner')

    @stack('scripts')
</body>
</html>
