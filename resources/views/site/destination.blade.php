@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap prose" style="margin-bottom:28px">
        @foreach ($place->body ?? [] as $block)
            @php $type = $block['type'] ?? 'p'; $text = $block['text'] ?? ''; @endphp
            @if ($type === 'h2')<h2>{{ $text }}</h2>@else<p>{{ $text }}</p>@endif
        @endforeach
    </div>
    @if ($monuments->count())
        <div class="wrap" style="margin-bottom:28px">
            <h2>In the guide</h2>
            <div class="cards-3">
                @foreach ($monuments as $monument)
                    <a class="info-card" href="{{ route('monument', $monument) }}">
                        <span class="info-card-media"><img src="{{ Site::media($monument->image) }}" alt="" loading="lazy"></span>
                        <span class="info-card-body"><h3>{{ $monument->title }}</h3><p>{{ $monument->summary }}</p></span>
                    </a>
                @endforeach
            </div>
        </div>
    @endif
    @if ($tours->count())
        <div class="wrap">
            <h2>Journeys that include {{ $place->title }}</h2>
            <div class="cards-3">
                @foreach ($tours as $tour)
                    @include('site.partials.tour-card', ['tour' => $tour])
                @endforeach
            </div>
        </div>
    @endif
</main>
@endsection
