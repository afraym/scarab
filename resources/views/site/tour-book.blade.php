@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap">
        @if ($sent)
            <div class="success">
                <p class="eyebrow">Request received</p>
                <h2>Your reference is {{ $sent }}</h2>
                <p>We received your booking request for <strong>{{ $tour->title }}</strong>. We will confirm availability and the final price by email.</p>
                <p><a class="btn btn-gold" href="{{ route('tour', $tour) }}">Back to the tour</a></p>
            </div>
        @else
            @if ($errors->any())
                <div class="errors">
                    @foreach ($errors->all() as $error)<div>{{ $error }}</div>@endforeach
                </div>
            @endif

            <form class="builder tour-book-form" method="post" action="{{ route('tour.book.store', $tour) }}" id="tour-book" data-adult-price="{{ (float) $tour->price }}">
                @csrf
                <div>
                    <p class="hp"><label>Company <input type="text" name="company" tabindex="-1" autocomplete="off"></label></p>

                    <section class="form-card">
                        <h2>Travelers</h2>
                        <p class="fine" style="margin-top:0">Adult price: <strong>{{ Site::money($tour->price) }}</strong> each · {{ $tour->days_label }}</p>

                        <div class="party-row">
                            <div>
                                <strong>Adults</strong>
                                <span class="fine">12+ years · {{ Site::money($tour->price) }} each</span>
                            </div>
                            <div class="qty">
                                <button type="button" class="qty-btn" data-qty="-1" data-target="adults" aria-label="Fewer adults">−</button>
                                <input id="adults" type="number" name="adults" min="1" max="20" value="{{ old('adults', 2) }}" required>
                                <button type="button" class="qty-btn" data-qty="1" data-target="adults" aria-label="More adults">+</button>
                            </div>
                        </div>

                        @forelse ($brackets as $bracket)
                            <div class="party-row" data-bracket
                                 data-key="{{ $bracket['key'] }}"
                                 data-price="{{ $bracket['price'] }}"
                                 data-label="{{ $bracket['label'] }}">
                                <div>
                                    <strong>{{ $bracket['label'] }}</strong>
                                    <span class="fine">
                                        Ages {{ $bracket['age_from'] }}–{{ $bracket['age_to'] }}
                                        · {{ Site::money($bracket['price']) }} each
                                    </span>
                                </div>
                                <div class="qty">
                                    <button type="button" class="qty-btn" data-qty="-1" data-target="{{ $bracket['key'] }}" aria-label="Fewer">−</button>
                                    <input type="number"
                                           name="children[{{ $bracket['key'] }}]"
                                           id="{{ $bracket['key'] }}"
                                           min="0" max="20"
                                           value="{{ old('children.'.$bracket['key'], 0) }}">
                                    <button type="button" class="qty-btn" data-qty="1" data-target="{{ $bracket['key'] }}" aria-label="More">+</button>
                                </div>
                            </div>
                        @empty
                            <p class="note">No child age prices are set for this tour yet. You can still book for adults, or ask us about children in the notes.</p>
                        @endforelse
                    </section>

                    <section class="form-card">
                        <h2>Travel dates</h2>
                        <div class="fields">
                            <label class="field"><span>From</span><input type="date" name="start" value="{{ old('start') }}"></label>
                            <label class="field"><span>To</span><input type="date" name="end" value="{{ old('end') }}"></label>
                        </div>
                    </section>

                    <section class="form-card">
                        <h2>Your details</h2>
                        <div class="fields">
                            <label class="field"><span>Name</span><input name="name" value="{{ old('name') }}" required autocomplete="name"></label>
                            <label class="field"><span>Email</span><input type="email" name="email" value="{{ old('email') }}" required autocomplete="email"></label>
                            <label class="field"><span>Phone / WhatsApp</span><input name="phone" value="{{ old('phone') }}" required autocomplete="tel"></label>
                            <label class="field"><span>Country</span><input name="country" value="{{ old('country') }}" autocomplete="country-name"></label>
                            <label class="field full"><span>Notes</span><textarea name="notes" rows="4">{{ old('notes') }}</textarea></label>
                        </div>
                        <p style="margin-top:16px"><button class="btn btn-gold" type="submit">Send booking request</button></p>
                    </section>
                </div>

                <aside class="summary-card" aria-live="polite">
                    <p class="eyebrow">Estimate</p>
                    <h2>{{ $tour->title }}</h2>
                    <ul class="sum-lines" id="quote-lines"></ul>
                    <p class="total" id="quote-total">{{ Site::money($tour->price * 2) }}</p>
                    <p class="fine">This is an estimate from the prices on this tour. We confirm the final amount before you pay.</p>
                    <p style="margin-top:14px"><a class="btn btn-line light" href="{{ route('tour', $tour) }}">Tour details</a></p>
                </aside>
            </form>
        @endif
    </div>
</main>
@endsection

@push('scripts')
<script src="{{ asset('assets/js/tour-book.js') }}"></script>
@endpush
