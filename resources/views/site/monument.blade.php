@extends('site.layout')
@section('content')
<main id="content" class="section-tight">
    <div class="wrap split">
        <article class="prose">
            <h2>What to look at</h2>
            <ul class="checklist">@foreach ($monument->see ?? [] as $item)<li>{{ is_array($item) ? ($item['value'] ?? reset($item)) : $item }}</li>@endforeach</ul>
            <h2>Before you go</h2>
            <ul class="checklist">@foreach ($monument->tips ?? [] as $item)<li>{{ is_array($item) ? ($item['value'] ?? reset($item)) : $item }}</li>@endforeach</ul>
        </article>
        <aside class="side-card">
            <p class="eyebrow">{{ $monument->place }}</p>
            <h2 style="margin-top:0">See it with a guide</h2>
            <a class="btn btn-gold" href="{{ route('booking') }}">Book a related tour</a>
        </aside>
    </div>
</main>
@endsection
