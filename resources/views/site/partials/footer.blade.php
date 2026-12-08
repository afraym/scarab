@php
    use App\Support\Site;
    $wa = preg_replace('/\D+/', '', (string) Site::setting('whatsapp', ''));
@endphp
<footer class="site-footer">
    <div class="footer-brand">
        <a href="{{ route('home') }}">
            <img
                class="footer-logo"
                src="{{ asset('assets/images/logo.png') }}"
                alt="Scarab Egypt Tours"
                width="170"
                height="168"
            >
        </a>
    </div>
    <div class="footer-mark" aria-hidden="true">
        <img src="{{ asset('assets/images/logo.png') }}" alt="">
    </div>
    <div class="wrap footer-grid">
        <div>
            <h2>Quick Links</h2>
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('monuments') }}">Monuments guide</a>
            <a href="{{ route('itineraries') }}">Itineraries</a>
            <a href="{{ route('blog') }}">Travel blog</a>
            <a href="{{ route('booking') }}">Book a tour</a>
            <a href="{{ route('contact') }}">Contact</a>
        </div>
        <div>
            <h2>Nile Cruises</h2>
            <a href="{{ route('cruise', 'standard') }}">Standard &amp; Luxury</a>
            <a href="{{ route('cruise', 'dahabiya') }}">Dahabiya</a>
            <a href="{{ route('cruise', 'sandal') }}">Sandal</a>
            <a href="{{ route('cruise', 'felucca') }}">Felucca</a>
        </div>
        <div>
            <h2>Explore</h2>
            <a href="{{ route('destination', 'cairo') }}">Cairo</a>
            <a href="{{ route('destination', 'luxor') }}">Luxor</a>
            <a href="{{ route('destination', 'aswan') }}">Aswan</a>
            <a href="{{ route('desert') }}">Desert trips</a>
            <a href="{{ route('activities') }}">Safari &amp; activities</a>
        </div>
        <div>
            <h2>Contact</h2>
            <p class="footer-line"><a href="mailto:{{ Site::setting('email') }}">{{ Site::setting('email') }}</a></p>
            <p class="footer-line"><a href="tel:{{ Site::setting('phone_href') }}">{{ Site::setting('phone') }}</a></p>
            <p class="footer-line">{{ Site::setting('city') }}</p>
        </div>
    </div>
    <div class="wrap footer-base">
        <p>&copy; {{ date('Y') }} Scarab Tours Egypt. All Rights Reserved.</p>
    </div>
</footer>
@if ($wa)
    <a class="wa-float" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
        <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false">
            <path fill="currentColor" d="M12 3a9 9 0 0 0-7.8 13.5L3 21l4.7-1.2A9 9 0 1 0 12 3zm5.2 12.7c-.2.6-1.2 1.1-1.7 1.2-.4.1-.9.2-1.5 0-.3-.1-.7-.2-1.2-.5-2.1-.9-3.5-3-3.6-3.1-.1-.2-.9-1.2-.9-2.3s.6-1.6.8-1.8.4-.3.6-.3h.4c.1 0 .3 0 .5.4.2.5.6 1.6.7 1.7.1.1.1.3 0 .4-.1.2-.2.3-.3.5l-.2.3c-.1.1-.2.2-.1.4.1.2.6 1 1.3 1.6.9.8 1.6 1 1.8 1.1.2.1.3.1.4 0s.5-.6.6-.8.3-.2.5-.1 1.2.6 1.4.7.3.2.4.3.1.5 0 1.1z"/>
        </svg>
    </a>
@endif
