@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        <div class="filters" data-filter-group="#blog-grid" data-query="category">
            <button class="chip is-active" type="button" data-filter="all">All</button>
            <button class="chip" type="button" data-filter="planning">Planning</button>
            <button class="chip" type="button" data-filter="nile">Nile</button>
            <button class="chip" type="button" data-filter="culture">Culture</button>
            <button class="chip" type="button" data-filter="desert">Desert</button>
        </div>
        <div class="cards-3" id="blog-grid">
            @foreach ($posts as $post)
                <a class="post-card" data-item="{{ $post->category }}" href="{{ route('article', $post) }}">
                    <span class="post-card-media"><img src="{{ Site::media($post->image) }}" alt="" loading="lazy"></span>
                    <span class="post-card-body">
                        <span class="tag">{{ $post->category }} · {{ $post->date_label }}</span>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ $post->excerpt }}</p>
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</main>
@endsection
