@extends('layouts.public')
@section('title','Promotions')
@section('content')
<section class="section section-tinted">
    <div class="section-heading"><div><p class="eyebrow dark">OFFRES LIMITÉES</p><h2>Promotions</h2></div></div>
    <div class="product-grid">@forelse($products as $product)@include('partials.product-card',['product'=>$product])@empty<p>Aucune promotion en cours.</p>@endforelse</div>
</section>
@endsection
