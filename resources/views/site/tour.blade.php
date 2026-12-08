@extends('site.layout')
@php
    use App\Support\Site;
    $gallery = $tour->galleryImages();
@endphp
@section('content')
<main id="content" class="section-tight">
    @if (count($gallery))
        <div class="wrap" style="margin-bottom:28px">
            <div class="tour-gallery" data-gallery>
                <div class="tour-gallery-main">
                    <button type="button" class="tour-gallery-hero" data-gallery-open aria-label="Open gallery">
                        <img src="{{ Site::media($gallery[0]) }}" alt="{{ $tour->title }}" data-gallery-main-image>
                    </button>
                    @if (count($gallery) > 1)
                        <button type="button" class="gallery-arrow prev" data-gallery-slide="-1" aria-label="Previous photo">‹</button>
                        <button type="button" class="gallery-arrow next" data-gallery-slide="1" aria-label="Next photo">›</button>
                        <span class="tour-gallery-count" data-gallery-counter>1 / {{ count($gallery) }}</span>
                    @endif
                </div>
                @if (count($gallery) > 1)
                    <div class="tour-gallery-thumbs">
                        @foreach ($gallery as $i => $path)
                            <button type="button"
                                    class="tour-gallery-thumb{{ $i === 0 ? ' is-active' : '' }}"
                                    data-gallery-goto="{{ $i }}"
                                    aria-label="Photo {{ $i + 1 }}">
                                <img src="{{ Site::media($path) }}" alt="" loading="lazy">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    @endif

    <div class="wrap split">
        <article>
            <p class="lead">{{ $tour->summary }}</p>
            <h2>Highlights</h2>
            <ul class="checklist">
                @foreach ($tour->highlights ?? [] as $item)<li>{{ is_array($item) ? ($item['value'] ?? reset($item)) : $item }}</li>@endforeach
            </ul>
            <h2>The days</h2>
            @foreach ($tour->itinerary ?? [] as $index => $day)
                <div class="day">
                    <div class="day-label">Day {{ $index + 1 }}</div>
                    <div>
                        <h3>{{ $day['title'] ?? ($day[0] ?? '') }}</h3>
                        <p>{{ $day['body'] ?? ($day[1] ?? '') }}</p>
                    </div>
                </div>
            @endforeach
            <div class="cards-2" style="margin-top:22px">
                <div class="panel">
                    <h3>Included</h3>
                    <ul class="checklist">@foreach ($tour->included ?? [] as $item)<li>{{ is_array($item) ? ($item['value'] ?? reset($item)) : $item }}</li>@endforeach</ul>
                </div>
                <div class="panel">
                    <h3>Not included</h3>
                    <ul class="checklist">@foreach ($tour->excluded ?? [] as $item)<li>{{ is_array($item) ? ($item['value'] ?? reset($item)) : $item }}</li>@endforeach</ul>
                </div>
            </div>
        </article>
        <aside class="side-card">
            <p class="price">{{ Site::money($tour->price) }}</p>
            <p class="fine">Adult · {{ $tour->days_label }}</p>
            @if ($tour->childBrackets())
                <ul class="checklist" style="margin:12px 0">
                    @foreach ($tour->childBrackets() as $bracket)
                        <li>{{ $bracket['label'] }}: {{ Site::money($bracket['price']) }}</li>
                    @endforeach
                </ul>
            @endif
            <a class="btn btn-gold" href="{{ route('tour.book', $tour) }}">Book Now</a>
        </aside>
    </div>
</main>

@if (count($gallery) > 1)
<div class="lightbox" id="tour-lightbox" hidden>
    <button type="button" class="lightbox-close" data-gallery-close aria-label="Close">&times;</button>
    <button type="button" class="lightbox-nav prev" data-gallery-prev aria-label="Previous">‹</button>
    <figure class="lightbox-figure">
        <img src="" alt="{{ $tour->title }}" data-gallery-image>
        <figcaption data-gallery-caption></figcaption>
    </figure>
    <button type="button" class="lightbox-nav next" data-gallery-next aria-label="Next">›</button>
</div>
@endif
@endsection

@push('scripts')
@if (count($gallery))
<script>
window.TOUR_GALLERY = @json(collect($gallery)->map(fn ($path) => Site::media($path))->values());
</script>
<script src="{{ asset('assets/js/gallery.js') }}"></script>
@endif
@endpush
