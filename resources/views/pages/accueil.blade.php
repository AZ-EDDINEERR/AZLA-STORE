@extends('layouts.public')
@section('title','Accueil')
@section('content')
<section class="hero">
    @php
        $heroImages = collect();
        if ($settings->hero_image) {
            $heroImages->push(str_starts_with($settings->hero_image, 'http') ? $settings->hero_image : asset('storage/'.$settings->hero_image));
        }
        foreach ($settings->hero_images ?? [] as $additionalImage) {
            $heroImages->push(str_starts_with($additionalImage, 'http') ? $additionalImage : asset('storage/'.$additionalImage));
        }
        if ($heroImages->isEmpty()) {
            $heroImages->push('https://images.unsplash.com/photo-1441986300917-64674bd600d8');
        }
    @endphp
    <div class="hero-slides" aria-label="Bannière principale">
        @foreach($heroImages->take(6) as $index => $heroImage)
            <div class="hero-slide {{ $index === 0 ? 'active' : '' }}">
                <img src="{{ $heroImage }}" alt="{{ $settings->store_name ?? 'AZLA-STORE' }} collection">
            </div>
        @endforeach
    </div>
    <div class="hero-overlay"></div>
    <button class="hero-arrow hero-prev" type="button" aria-label="Image précédente">←</button>
    <button class="hero-arrow hero-next" type="button" aria-label="Image suivante">→</button>
    <div class="hero-content">
        <p class="eyebrow">NOUVELLE COLLECTION 2026</p>
        <h1>{{ $settings->hero_title ?? 'Votre style, votre signature.' }}</h1>
        <p>{{ $settings->hero_subtitle ?? 'Découvrez les dernières tendances pour homme et jeune.' }}</p>
        <div class="hero-actions">
            <a class="btn btn-light" href="{{ route('vetements') }}">Découvrir la collection</a>
            <a class="btn btn-outline" href="{{ route('nouveautes') }}">Voir les nouveautés</a>
        </div>
    </div>
</section>
<section class="product-carousel" aria-label="Produits en vedette">
    <button class="product-arrow product-prev" type="button" aria-label="Produits précédents">←</button>
    <div class="product-scroll">
        @foreach($featured as $product)
            <a class="product-scroll-card" href="{{ route('vetements') }}">
                <img src="{{ str_starts_with($product->image,'http')?$product->image:asset('storage/'.$product->image) }}" alt="{{ $product->name }}" loading="lazy">
                <span>{{ $product->name }}</span>
            </a>
        @endforeach
    </div>
    <button class="product-arrow product-next" type="button" aria-label="Produits suivants">→</button>
</section>
<section class="section">
    <div class="section-heading"><div><p class="eyebrow dark">JUST ARRIVÉ</p><h2>Produits populaires</h2></div><a href="{{ route('nouveautes') }}">Tout voir →</a></div>
    <div class="product-grid">
        @foreach($featured as $product)@include('partials.product-card',['product'=>$product])@endforeach
    </div>
</section>
<section class="promo"><div><p class="eyebrow">OFFRES SPÉCIALES</p><h2>Les essentiels<br>à prix doux.</h2><p>Profitez de promotions sélectionnées sur nos pièces préférées.</p></div><a class="btn btn-dark" href="{{ route('promotions') }}">Voir les promotions</a></section>
@endsection
