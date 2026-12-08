@php
    use App\Support\Site;
    $pageId = $pageId ?? '';
    $pageTitle = $pageTitle ?? ($bannerTitle ?? 'Scarab Tours Egypt').' — Scarab Tours Egypt';
    $pageDescription = $pageDescription ?? 'Nile cruises, monuments, desert safaris, and tailor-made journeys with Scarab Tours Egypt.';
    $wa = preg_replace('/\D+/', '', (string) Site::setting('whatsapp', ''));
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $pageDescription }}">
    <link rel="icon" href="{{ asset('assets/favicon.svg') }}" type="image/svg+xml">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@500;600;700&family=Outfit:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,500;0,600;0,700;1,500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="{{ $pageId === 'home' ? 'is-home' : 'is-inner' }} page-{{ $pageId ?: 'page' }}">
@include('site.partials.header')
@if (!empty($bannerTitle))
<section class="page-hero" style="background-image:url('{{ Site::media($bannerImage ?? 'assets/images/hero.jpg') }}')">
    <div class="page-hero-shade"></div>
    <div class="wrap page-hero-content">
        @if (!empty($crumbs))
            <nav class="crumbs" aria-label="Breadcrumb">
                @foreach ($crumbs as $i => $crumb)
                    @if ($i > 0)<span aria-hidden="true">/</span>@endif
                    @if (!empty($crumb[1]))
                        <a href="{{ $crumb[1] }}">{{ $crumb[0] }}</a>
                    @else
                        <span>{{ $crumb[0] }}</span>
                    @endif
                @endforeach
            </nav>
        @endif
        <h1>{{ $bannerTitle }}</h1>
        @if (!empty($bannerLead))<p>{{ $bannerLead }}</p>@endif
    </div>
</section>
@endif
@yield('content')
@include('site.partials.footer')
<script src="{{ asset('assets/js/main.js') }}"></script>
@stack('scripts')
</body>
</html>
