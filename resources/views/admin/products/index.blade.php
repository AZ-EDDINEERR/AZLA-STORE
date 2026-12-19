@extends('admin.layout')
@section('title','Produits')
@section('content')
<div class="admin-top"><h1>Produits</h1><a class="btn btn-dark" href="{{ route('admin.products.create') }}">Ajouter un produit</a></div>
@if(session('success'))<div class="success-alert">{{ session('success') }}</div>@endif
<section class="admin-panel">
<table class="admin-table">
<thead><tr><th>Image</th><th>Nom</th><th>Catégorie</th><th>Prix</th><th>Statut</th><th>Actions</th></tr></thead>
<tbody>
@forelse($products as $product)
<tr><td><img class="thumb" src="{{ str_starts_with($product->image,'http')?$product->image:asset('storage/'.$product->image) }}" alt=""></td><td><strong>{{ $product->name }}</strong></td><td>{{ $product->category }}</td><td>{{ number_format($product->price,0,',',' ') }} MAD</td><td>{{ $product->in_stock?'Disponible':'Épuisé' }}</td><td><div class="actions"><a href="{{ route('admin.products.edit',$product) }}">Modifier</a><form method="POST" action="{{ route('admin.products.destroy',$product) }}" onsubmit="return confirm('Supprimer ce produit ?')">@csrf @method('DELETE')<button class="danger" type="submit">Supprimer</button></form></div></td></tr>
@empty
<tr><td colspan="6">Aucun produit.</td></tr>
@endforelse
</tbody>
</table>
{{ $products->links() }}
</section>
@endsection
