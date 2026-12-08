@php use App\Support\Site; @endphp
<article class="tour-card">
    <a class="tour-card-media" href="{{ route('tour', $tour) }}">
        <img src="{{ Site::media($tour->image) }}" alt="{{ $tour->title }}" loading="{{ ($number ?? 2) === 1 ? 'eager' : 'lazy' }}">
        @isset($number)<span class="num-badge">{{ $number }}</span>@endisset
    </a>
    <div class="tour-card-body">
        <h3><a href="{{ route('tour', $tour) }}">{{ $tour->title }}</a></h3>
        <div class="tour-meta">
            <span class="tour-days">{{ $tour->days_label }}</span>
            <span class="tour-price">{{ Site::money($tour->price) }}</span>
        </div>
        <div class="tour-actions">
            <a class="btn btn-outline" href="{{ route('tour', $tour) }}">View Details</a>
            <a class="btn btn-gold-sm" href="{{ route('tour.book', $tour) }}">Book Now</a>
        </div>
    </div>
</article>
