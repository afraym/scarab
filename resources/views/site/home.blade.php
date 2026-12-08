@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content">
    <section class="hero">
        <div class="hero-media">
            @if (($hero['type'] ?? '') === 'video')
                <video autoplay muted loop playsinline poster="{{ $hero['poster'] }}">
                    <source src="{{ $hero['src'] }}" type="{{ $hero['mime'] }}">
                </video>
            @else
                <img src="{{ $hero['src'] }}" alt="The Nile at golden hour">
            @endif
            <div class="hero-shade"></div>
        </div>
        <div class="hero-inner">
            <h1>{{ Site::setting('hero_title', 'Discover the Magic of Ancient Egypt') }}</h1>
            <p class="hero-lead">{{ Site::setting('hero_lead', 'Book Your Unforgettable Nile Cruise & Historical Journey') }}</p>
            <a class="btn btn-gold" href="{{ route('booking') }}">Choose a tour</a>
        </div>
        @include('site.partials.search-form', ['collapsible' => true])
    </section>

    <section class="featured">
        <div class="wrap cards-4">
            @foreach ($featured as $i => $tour)
                @include('site.partials.tour-card', ['tour' => $tour, 'number' => $i + 1])
            @endforeach
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <p class="eyebrow">The river</p>
                <h2>Four ways to be on the Nile</h2>
                <p>A ship, a private dahabiya, a sandal, or a felucca.</p>
            </div>
            <div class="cards-4">
                @foreach ($cruiseTypes as $tile)
                    <a class="style-tile" href="{{ route('cruise', $tile) }}">
                        <img src="{{ Site::media($tile->image) }}" alt="{{ $tile->title }}" loading="lazy">
                        <span><strong>{{ $tile->title }}</strong><em>{{ $tile->lead }}</em></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <p class="eyebrow">Places</p>
                <h2>Cairo, Luxor, Aswan</h2>
            </div>
            <div class="cards-3">
                @foreach ($destinations as $place)
                    <a class="place-card" href="{{ route('destination', $place) }}">
                        <img src="{{ Site::media($place->image) }}" alt="{{ $place->title }}" loading="lazy">
                        <span><strong>{{ $place->title }}</strong><em>{{ $place->lead }}</em></span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section">
        <div class="wrap">
            <div class="section-head">
                <p class="eyebrow">Journal</p>
                <h2>Notes from the route</h2>
            </div>
            <div class="cards-3">
                @foreach ($posts as $post)
                    <a class="post-card" href="{{ route('article', $post) }}">
                        <span class="post-card-media"><img src="{{ Site::media($post->image) }}" alt="" loading="lazy"></span>
                        <span class="post-card-body">
                            <span class="tag">{{ $post->category }}</span>
                            <h3>{{ $post->title }}</h3>
                            <p>{{ $post->excerpt }}</p>
                        </span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>
</main>
@endsection
