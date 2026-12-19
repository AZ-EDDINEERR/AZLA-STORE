@extends('admin.layout')
@section('title','Paramètres')
@section('content')
<div class="admin-top"><h1>Informations du magasin</h1><a href="/" target="_blank" class="actions">Voir le site</a></div>
@if(session('success'))<div class="success-alert">{{ session('success') }}</div>@endif
<form class="admin-form" method="POST" enctype="multipart/form-data" action="{{ route('admin.settings.update') }}">
@csrf @method('PUT')
<div class="form-grid">
    <label>Nom du magasin<input name="store_name" value="{{ old('store_name',$settings->store_name) }}" required></label>
    <label>Téléphone<input name="phone" value="{{ old('phone',$settings->phone) }}"></label>
    <label>WhatsApp (format international sans +)<input name="whatsapp" value="{{ old('whatsapp',$settings->whatsapp) }}"></label>
    <label>Email<input type="email" name="email" value="{{ old('email',$settings->email) }}"></label>
    <label>Adresse<input name="address" value="{{ old('address',$settings->address) }}"></label>
    <label>Horaires<input name="opening_hours" value="{{ old('opening_hours',$settings->opening_hours) }}"></label>
    <label>Logo du magasin
    @if($settings->logo)<img src="{{ str_starts_with($settings->logo,'http')?$settings->logo:asset('storage/'.$settings->logo) }}" alt="" style="width:70px;height:70px;object-fit:cover;border-radius:8px;margin:8px 0">@endif
    <input type="file" name="logo" accept="image/*"></label>
    <label>Image principale
    @if($settings->hero_image)<img src="{{ str_starts_with($settings->hero_image,'http')?$settings->hero_image:asset('storage/'.$settings->hero_image) }}" alt="" style="width:120px;height:70px;object-fit:cover;border-radius:8px;margin:8px 0">@endif
    <input type="file" name="hero_image" accept="image/*"></label>
    <label>Images supplémentaires du bandeau
    @if(!empty($settings->hero_images))
        <div style="display:flex;gap:8px;margin:8px 0">
        @foreach($settings->hero_images as $heroImage)<img src="{{ asset('storage/'.$heroImage) }}" alt="" style="width:80px;height:50px;object-fit:cover;border-radius:6px">@endforeach
        </div>
    @endif
    <input type="file" name="hero_images[]" accept="image/*" multiple></label>
    <label>Titre principal<input name="hero_title" value="{{ old('hero_title',$settings->hero_title) }}"></label>
    <label>Sous-titre<input name="hero_subtitle" value="{{ old('hero_subtitle',$settings->hero_subtitle) }}"></label>
    <label>Facebook (lien complet)<input type="url" name="facebook" placeholder="https://facebook.com/azla-store" value="{{ old('facebook',$settings->facebook) }}"></label>
    <label>Instagram (lien complet)<input type="url" name="instagram" placeholder="https://instagram.com/azla-store" value="{{ old('instagram',$settings->instagram) }}"></label>
    <label style="grid-column:1/-1">Présentation<textarea name="about" rows="4">{{ old('about',$settings->about) }}</textarea></label>
</div>
<button class="btn btn-dark" type="submit" style="margin-top:20px">Enregistrer</button>
</form>
@endsection
