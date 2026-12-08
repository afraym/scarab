@extends('site.layout')
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        <p class="lead">Pick a tour to open its booking form. Adult and child prices are set on each journey.</p>
        <div class="cards-3">
            @foreach ($tours as $tour)
                @include('site.partials.tour-card', ['tour' => $tour])
            @endforeach
        </div>
    </div>
</main>
@endsection
