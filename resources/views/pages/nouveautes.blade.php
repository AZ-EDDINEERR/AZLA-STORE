@extends('layouts.public')
@section('title','Nouveautés')
@section('content')
<section class="section">
    <div class="section-heading"><div><p class="eyebrow dark">JUST ARRIVÉ</p><h2>Nouveautés</h2></div></div>
    <div class="product-grid">@forelse($products as $product)@include('partials.product-card',['product'=>$product])@empty<p>Aucune nouveauté pour le moment.</p>@endforelse</div>
    <div style="margin-top:30px">{{ $products->links() }}</div>
</section>
@endsection
