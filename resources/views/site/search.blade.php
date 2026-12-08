@extends('site.layout')
@section('content')
<main id="content" class="section-tight">
    <div class="wrap search-slot">@include('site.partials.search-form')</div>
    <div class="wrap" style="margin-top:28px">
        <p class="lead">{{ $results->count() }} journey{{ $results->count() === 1 ? '' : 's' }}</p>
        @if ($results->isEmpty())
            <div class="note">Nothing matched those filters. <a href="{{ route('booking') }}">Browse all tours to book</a>.</div>
        @else
            <div class="cards-3">
                @foreach ($results as $tour)
                    @include('site.partials.tour-card', ['tour' => $tour])
                @endforeach
            </div>
        @endif
    </div>
</main>
@endsection
