@extends('layouts.public')
@section('title','Contact')
@section('content')
<section class="contact-section">
    <div class="contact-info">
        <p class="eyebrow dark">RESTONS EN CONTACT</p><h2>Besoin d’aide ?</h2><p>{{ $settings->about ?? '' }}</p>
        <ul>
            <li><span>T</span><div><small>Téléphone</small><strong>{{ $settings->phone ?? '-' }}</strong></div></li>
            <li><span>A</span><div><small>Adresse</small><strong>{{ $settings->address ?? '-' }}</strong></div></li>
            <li><span>H</span><div><small>Horaires</small><strong>{{ $settings->opening_hours ?? '-' }}</strong></div></li>
        </ul>
    </div>
    <form class="contact-form rounded-xl shadow-lg" method="POST" action="{{ route('contact.submit') }}">
        @csrf
        @if(session('contact_success'))<div class="form-success">{{ session('contact_success') }}</div>@endif
        <div class="field-row"><label>Nom<input name="name" value="{{ old('name') }}" required></label><label>Téléphone<input name="phone" value="{{ old('phone') }}" required></label></div>
        <label>Message<textarea name="message" rows="5" required>{{ old('message') }}</textarea></label>
        <button class="btn btn-dark" type="submit">Envoyer le message</button>
    </form>
</section>
<section class="store-map">
    <iframe
        title="Carte du magasin"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
        src="https://www.google.com/maps?q={{ urlencode($settings->address ?? 'Morocco') }}&output=embed">
    </iframe>
</section>
@endsection
