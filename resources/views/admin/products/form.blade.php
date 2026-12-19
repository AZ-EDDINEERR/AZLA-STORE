@extends('admin.layout')
@section('title',$product->exists?'Modifier le produit':'Ajouter un produit')
@section('content')
<div class="admin-top"><h1>{{ $product->exists?'Modifier le produit':'Nouveau produit' }}</h1><a href="{{ route('admin.products.index') }}">← Retour</a></div>
@if($errors->any())<div class="errors admin-panel">{{ $errors->first() }}</div>@endif
<form class="admin-form" method="POST" enctype="multipart/form-data" action="{{ $product->exists?route('admin.products.update',$product):route('admin.products.store') }}">
@csrf @if($product->exists)@method('PUT')@endif
<div class="form-grid">
<label>Nom du produit<input name="name" value="{{ old('name',$product->name) }}" required></label>
<label>Catégorie
<select name="category" required>
@foreach(['T-shirts','Chemises','Pantalons','Jeans','Vestes','Accessoires'] as $category)<option value="{{ $category }}" @selected(old('category',$product->category)===$category)>{{ $category }}</option>@endforeach
</select></label>
<label>Prix (MAD)<input type="number" step="0.01" name="price" value="{{ old('price',$product->price) }}" required></label>
<label>Ancien prix (MAD)<input type="number" step="0.01" name="old_price" value="{{ old('old_price',$product->old_price) }}"></label>
<label style="grid-column:1/-1">Image du produit
@if($product->image)<img src="{{ str_starts_with($product->image,'http')?$product->image:asset('storage/'.$product->image) }}" alt="" style="width:100px;height:100px;object-fit:cover;border-radius:8px;margin:8px 0">@endif
<input type="file" name="image" accept="image/*" {{ $product->exists?'':'required' }}>
</label>
<label>Tailles<input name="sizes" value="{{ old('sizes',$product->sizes ?? 'S,M,L,XL') }}" required></label>
<label>Badge (ex: PROMO, -20%)<input name="badge" value="{{ old('badge',$product->badge) }}"></label>
<label style="grid-column:1/-1">Description<textarea name="description" rows="4">{{ old('description',$product->description) }}</textarea></label>
<label class="check-row"><input type="checkbox" name="is_featured" value="1" @checked(old('is_featured',$product->is_featured))> Produit à la une</label>
<label class="check-row"><input type="checkbox" name="is_new" value="1" @checked(old('is_new',$product->is_new))> Nouveauté</label>
<label class="check-row"><input type="checkbox" name="in_stock" value="1" @checked(old('in_stock',$product->exists?$product->in_stock:true))> En stock</label>
</div>
<button class="btn btn-dark" type="submit" style="margin-top:20px">{{ $product->exists?'Mettre à jour':'Ajouter le produit' }}</button>
</form>
@endsection
