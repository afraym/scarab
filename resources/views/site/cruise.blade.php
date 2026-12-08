@extends('site.layout')
@section('content')
<main id="content" class="section-tight">
    <div class="wrap split">
        <article class="prose">
            <ul class="checklist">
                @foreach ($cruise->points ?? [] as $point)
                    <li>{{ is_array($point) ? ($point['value'] ?? reset($point)) : $point }}</li>
                @endforeach
            </ul>
            <h2>Weeks you can book</h2>
            <div class="cards-2">
                @foreach ($tours as $tour)
                    @include('site.partials.tour-card', ['tour' => $tour])
                @endforeach
            </div>
        </article>
        <aside class="side-card">
            <p class="eyebrow">Plan it</p>
            <h2 style="margin-top:0">Ask for this boat</h2>
            <a class="btn btn-gold" href="{{ route('nile') }}">See cruise tours</a>
        </aside>
    </div>
</main>
@endsection
