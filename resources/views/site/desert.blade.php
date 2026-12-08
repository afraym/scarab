@extends('site.layout')
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="cards-2">
            @foreach ($tours as $tour)
                @include('site.partials.tour-card', ['tour' => $tour])
            @endforeach
        </div>
        <p style="margin-top:22px"><a class="btn btn-gold" href="{{ route('booking') }}">Book a desert tour</a></p>
    </div>
</main>
@endsection
