@extends('site.layout')
@section('content')
<main id="content" class="section-tight">
    <div class="wrap split">
        <article>
            @foreach ($item->days_plan ?? [] as $index => $day)
                <div class="day">
                    <div class="day-label">{{ $item->kind === 'day' ? 'Part '.($index + 1) : 'Day '.($index + 1) }}</div>
                    <div>
                        <h3>{{ $day['title'] ?? ($day[0] ?? '') }}</h3>
                        <p>{{ $day['body'] ?? ($day[1] ?? '') }}</p>
                    </div>
                </div>
            @endforeach
        </article>
        <aside class="side-card">
            <p class="eyebrow">{{ $item->days_label }}</p>
            <h2 style="margin-top:0">Use this shape</h2>
            <a class="btn btn-gold" href="{{ $item->tour_slug ? route('tour.book', $item->tour_slug) : route('booking') }}">Book this trip</a>
        </aside>
    </div>
</main>
@endsection
