@php $pageId = $pageId ?? ''; @endphp
<a class="skip-link" href="#content">Skip to content</a>
<header class="site-header">
    <div class="header-inner">
        <a class="brand" href="{{ route('home') }}">
            <img
                class="brand-logo"
                src="{{ asset('assets/images/logo.png') }}"
                alt="Scarab Egypt Tours"
                width="104"
                height="102"
            >
        </a>
        <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-nav">
            <span></span><span></span><span></span>
            <span class="sr-only">Menu</span>
        </button>
        <nav class="nav" id="site-nav" aria-label="Primary">
            <ul class="nav-list">
                <li class="nav-item"><a class="{{ $pageId === 'home' ? 'is-active' : '' }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item has-sub">
                    <a class="{{ $pageId === 'nile' ? 'is-active' : '' }}" href="{{ route('nile') }}">Nile Cruises</a>
                    <div class="dropdown">
                        <a href="{{ route('nile') }}">All Nile cruises</a>
                        <a href="{{ route('cruise', 'standard') }}">Standard &amp; Luxury</a>
                        <a href="{{ route('cruise', 'dahabiya') }}">Dahabiya</a>
                        <a href="{{ route('cruise', 'sandal') }}">Sandal</a>
                        <a href="{{ route('cruise', 'felucca') }}">Felucca</a>
                    </div>
                </li>
                <li class="nav-item has-sub">
                    <a class="{{ $pageId === 'monuments' ? 'is-active' : '' }}" href="{{ route('monuments') }}">Monuments</a>
                    <div class="dropdown">
                        <a href="{{ route('monuments') }}">Monuments guide</a>
                        <a href="{{ route('destination', 'cairo') }}">Cairo</a>
                        <a href="{{ route('destination', 'luxor') }}">Luxor</a>
                        <a href="{{ route('destination', 'aswan') }}">Aswan</a>
                    </div>
                </li>
                <li class="nav-item"><a class="{{ $pageId === 'itineraries' ? 'is-active' : '' }}" href="{{ route('itineraries') }}">Itineraries</a></li>
                <li class="nav-item has-sub">
                    <a class="{{ $pageId === 'desert' ? 'is-active' : '' }}" href="{{ route('desert') }}">Desert &amp; Safari</a>
                    <div class="dropdown">
                        <a href="{{ route('desert') }}">Desert trips</a>
                        <a href="{{ route('activities') }}">Safari &amp; activities</a>
                    </div>
                </li>
                <li class="nav-item"><a class="{{ $pageId === 'blog' ? 'is-active' : '' }}" href="{{ route('blog') }}">Blog</a></li>
                <li class="nav-item"><a class="{{ $pageId === 'booking' ? 'is-active' : '' }}" href="{{ route('booking') }}">Booking</a></li>
                <li class="nav-item"><a class="{{ $pageId === 'contact' ? 'is-active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
            </ul>
        </nav>
    </div>
</header>
