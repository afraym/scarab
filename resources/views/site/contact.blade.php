@extends('site.layout')
@php use App\Support\Site; @endphp
@section('content')
<main id="content" class="section-tight">
    <div class="wrap split">
        <div>
            @if ($sent)
                <div class="success"><h2>Message received</h2><p>Your reference is {{ $sent }}.</p></div>
            @endif
            <form class="form-card" method="post" action="{{ route('contact.store') }}">
                @csrf
                <p class="hp"><label>Company <input type="text" name="company" tabindex="-1" autocomplete="off"></label></p>
                <div class="fields">
                    <label class="field"><span>Name</span><input name="name" required></label>
                    <label class="field"><span>Email</span><input type="email" name="email" required></label>
                    <label class="field full"><span>Phone</span><input name="phone"></label>
                    <label class="field full"><span>Message</span><textarea name="message" required></textarea></label>
                </div>
                <p style="margin-top:16px"><button class="btn btn-gold" type="submit">Send</button></p>
            </form>
        </div>
        <aside class="side-card">
            <h2 style="margin-top:0">{{ Site::setting('site_name') }}</h2>
            <p><a href="mailto:{{ Site::setting('email') }}">{{ Site::setting('email') }}</a></p>
            <p><a href="tel:{{ Site::setting('phone_href') }}">{{ Site::setting('phone') }}</a></p>
            <p>{{ Site::setting('address') }}</p>
        </aside>
    </div>
</main>
@endsection
