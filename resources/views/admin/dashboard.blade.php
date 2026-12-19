@extends('admin.layout')
@section('title','Tableau de bord')
@section('content')
<div class="admin-top">
    <h1>Tableau de bord</h1>
    <form method="POST" action="{{ route('admin.logout') }}">@csrf<button class="actions danger" style="border:0;background:none;cursor:pointer">Déconnexion</button></form>
</div>
<div class="admin-grid">
    <div class="stat-card"><small>Produits</small><strong>{{ $stats['products'] }}</strong></div>
    <div class="stat-card"><small>À la une</small><strong>{{ $stats['featured'] }}</strong></div>
    <div class="stat-card"><small>Nouveautés</small><strong>{{ $stats['new'] }}</strong></div>
    <div class="stat-card"><small>Non disponibles</small><strong>{{ $stats['out'] }}</strong></div>
</div>
<section class="admin-panel">
    <div class="admin-top"><h2 style="margin:0;font-family:Georgia,serif">Derniers produits</h2><a class="btn btn-dark" href="{{ route('admin.products.create') }}">Ajouter</a></div>
    <table class="admin-table">
        <thead><tr><th>Image</th><th>Produit</th><th>Catégorie</th><th>Prix</th><th>Stock</th><th></th></tr></thead>
        <tbody>
        @foreach($products as $product)
            <tr><td><img class="thumb" src="{{ str_starts_with($product->image,'http')?$product->image:asset('storage/'.$product->image) }}" alt=""></td><td>{{ $product->name }}</td><td>{{ $product->category }}</td><td>{{ number_format($product->price,0,',',' ') }} MAD</td><td>{{ $product->in_stock?'En stock':'Épuisé' }}</td><td><div class="actions"><a href="{{ route('admin.products.edit',$product) }}">Modifier</a></div></td></tr>
        @endforeach
        </tbody>
    </table>
</section>
@endsection
