@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="filters" data-filter-group="#itinerary-grid" data-query="kind">
            <button class="chip is-active" type="button" data-filter="all">All</button>
            <button class="chip" type="button" data-filter="multi">Multi-day</button>
            <button class="chip" type="button" data-filter="day">Day programs</button>
        </div>
        <div class="cards-3" id="itinerary-grid">
            @foreach ($items as $item)
                <a class="info-card" data-item="{{ $item->kind }}" href="{{ route('itinerary', $item) }}">
                    <span class="info-card-media"><img src="{{ Site::media($item->image) }}" alt="" loading="lazy"></span>
                    <span class="info-card-body">
                        <span class="tag">{{ $item->days_label }}</span>
                        <h3>{{ $item->title }}</h3>
                        <p>{{ $item->summary }}</p>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</main>
@endsection
