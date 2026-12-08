@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="filters" data-filter-group="#monument-grid" data-query="region">
            <button class="chip is-active" type="button" data-filter="all">All</button>
            <button class="chip" type="button" data-filter="cairo">Cairo</button>
            <button class="chip" type="button" data-filter="luxor">Luxor</button>
            <button class="chip" type="button" data-filter="aswan">Aswan</button>
            <button class="chip" type="button" data-filter="nile">Along the Nile</button>
        </div>
        <div class="cards-3" id="monument-grid">
            @foreach ($monuments as $monument)
                <a class="info-card" data-item="{{ $monument->region }}" href="{{ route('monument', $monument) }}">
                    <span class="info-card-media"><img src="{{ Site::media($monument->image) }}" alt="{{ $monument->title }}" loading="lazy"></span>
                    <span class="info-card-body">
                        <span class="tag">{{ $monument->place }}</span>
                        <h3>{{ $monument->title }}</h3>
                        <p>{{ $monument->summary }}</p>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</main>
@endsection
