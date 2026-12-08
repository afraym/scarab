@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="cards-4" style="margin-bottom:42px">
            @foreach ($types as $type)
                <a class="style-tile" href="{{ route('cruise', $type->slug) }}">
                    <img src="{{ Site::media($type->image) }}" alt="{{ $type->title }}" loading="lazy">
                    <span><strong>{{ $type->title }}</strong><em>Read the difference</em></span>
                </a>
            @endforeach
        </div>
        <div class="cards-3">
            @foreach ($tours as $tour)
                @include('site.partials.tour-card', ['tour' => $tour])
            @endforeach
        </div>
    </div>
</main>
@endsection
