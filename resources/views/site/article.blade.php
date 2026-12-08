@extends('site.layout')
@section('content')
<main id="content" class="section-tight">
    <div class="wrap split">
        <article class="prose">
            @foreach ($post->body ?? [] as $block)
                @php
                    $type = $block['type'] ?? ($block[0] ?? 'p');
                    $text = $block['text'] ?? ($block[1] ?? '');
                @endphp
                @if ($type === 'h2')
                    <h2>{{ $text }}</h2>
                @elseif ($type === 'ul')
                    <ul>
                        @foreach (preg_split('/\r\n|\r|\n/', (string) $text) as $line)
                            @if (trim($line) !== '')<li>{{ trim($line) }}</li>@endif
                        @endforeach
                    </ul>
                @else
                    <p>{{ $text }}</p>
                @endif
            @endforeach
        </article>
        <aside>
            <div class="side-card">
                <p class="eyebrow">Plan from this</p>
                <h2 style="margin-top:0">Talk to us about the week</h2>
                <a class="btn btn-gold" href="{{ route('booking') }}">Browse tours to book</a>
            </div>
            <div style="margin-top:18px">
                @foreach ($related as $item)
                    <p><a href="{{ route('article', $item) }}">{{ $item->title }}</a></p>
                @endforeach
            </div>
        </aside>
    </div>
</main>
@endsection
