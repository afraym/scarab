@php
    $from = $filters['from'] ?? '';
    $to = $filters['to'] ?? '';
    $trip = $filters['trip'] ?? 'cruise';
    $place = $filters['place'] ?? 'cairo-luxor-aswan';
    $adults = max(1, (int) ($filters['adults'] ?? 2));
    $children = max(0, (int) ($filters['children'] ?? 0));
    $collapsible = ! empty($collapsible);
@endphp
<div
    class="search-shell{{ $collapsible ? ' search-shell--collapsible' : '' }}"
    @if ($collapsible) data-search-shell @endif
>
    @if ($collapsible)
        <button
            type="button"
            class="search-launch"
            data-search-toggle
            aria-expanded="false"
            aria-controls="hero-search-panel"
        >
            <span class="search-launch-glow" aria-hidden="true"></span>
            <span class="search-launch-scarab" aria-hidden="true">@include('site.partials.scarab')</span>
            <span class="search-launch-copy">
                <strong data-search-label-open>Plan your journey</strong>
                <strong data-search-label-close>Hide planner</strong>
                <em>Dates · destination · travelers</em>
            </span>
            <span class="search-launch-chevron" aria-hidden="true">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M6 9l6 6 6-6"/></svg>
            </span>
        </button>
    @endif

    <form
        class="search-card"
        action="{{ route('search') }}"
        method="get"
        role="search"
        @if ($collapsible) id="hero-search-panel" @endif
    >
        @if ($collapsible)
            <p class="search-panel-eyebrow">Find your tour</p>
        @endif
        <div class="search-dates">
            <div>
                <label for="search-from">From</label>
                <input id="search-from" type="date" name="from" value="{{ $from }}">
            </div>
            <div>
                <label for="search-to">To</label>
                <input id="search-to" type="date" name="to" value="{{ $to }}">
            </div>
        </div>
        <div class="search-place">
            <label for="search-trip">Destination</label>
            <div class="search-pair">
                <select id="search-trip" name="trip">
                    @foreach (['any' => 'Any journey', 'cruise' => 'Nile Cruise', 'monuments' => 'Monuments', 'desert' => 'Desert & Safari', 'itinerary' => 'Itinerary'] as $value => $label)
                        <option value="{{ $value }}" @selected($trip === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <select id="search-place" name="place" aria-label="Places">
                    @foreach (['any' => 'Anywhere', 'cairo-luxor-aswan' => 'Cairo, Luxor, Aswan', 'cairo' => 'Cairo', 'luxor' => 'Luxor', 'aswan' => 'Aswan', 'nile' => 'Nile route', 'desert' => 'Western Desert'] as $value => $label)
                        <option value="{{ $value }}" @selected($place === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="search-travelers">
            <label>Travelers</label>
            <div class="travelers" data-travelers>
                <button type="button" class="travelers-btn" aria-expanded="false">
                    <span data-travelers-label>{{ $adults }} Adults, {{ $children }} Children</span>
                </button>
                <div class="travelers-panel">
                    <div class="stepper">
                        <span>Adults</span>
                        <button type="button" data-step="-1" data-target="adults">−</button>
                        <strong data-count="adults">{{ $adults }}</strong>
                        <button type="button" data-step="1" data-target="adults">+</button>
                    </div>
                    <div class="stepper">
                        <span>Children</span>
                        <button type="button" data-step="-1" data-target="children">−</button>
                        <strong data-count="children">{{ $children }}</strong>
                        <button type="button" data-step="1" data-target="children">+</button>
                    </div>
                </div>
                <input type="hidden" name="adults" value="{{ $adults }}">
                <input type="hidden" name="children" value="{{ $children }}">
            </div>
        </div>
        <button class="btn-search" type="submit">Search Tours</button>
        <div class="search-scarab">@include('site.partials.scarab')</div>
    </form>
</div>
