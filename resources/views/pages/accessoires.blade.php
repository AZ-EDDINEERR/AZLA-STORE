@extends('layouts.public')
@section('title','Accessoires')
@section('content')
<section class="section">
    <div class="section-heading"><div><p class="eyebrow dark">LES DÉTAILS QUI COMPTE</p><h2>Accessoires</h2></div></div>
    <div class="product-grid">@forelse($products as $product)@include('partials.product-card',['product'=>$product])@empty<p>Aucun accessoire disponible.</p>@endforelse</div>
</section>
@endsection
