@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="cards-3">
            @foreach ($activities as $activity)
                <article class="info-card">
                    <span class="info-card-media">
                        <img src="{{ Site::media($activity->image) }}" alt="" loading="lazy">
                    </span>
                    <div class="info-card-body">
                        <span class="tag">From {{ Site::money($activity->price) }}</span>
                        <h3>{{ $activity->label }}</h3>
                        <p>{{ $activity->note }}</p>
                        <p style="margin-top:12px"><a class="btn btn-gold-sm" href="{{ route('contact') }}">Ask to add this</a></p>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</main>
@endsection
