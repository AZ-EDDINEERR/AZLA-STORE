@extends('layouts.public')
@section('title','Vêtements')
@section('content')
<section class="section section-tinted">
    <div class="section-heading"><div><p class="eyebrow dark">LA COLLECTION</p><h2>Vêtements</h2></div></div>
    <div class="filters" style="margin-bottom:28px">
        @foreach($categories as $category)<a class="filter" href="?category={{ urlencode($category) }}">{{ $category }}</a>@endforeach
    </div>
    @php $selected = request('category'); $shown = $selected ? $products->where('category',$selected) : $products; @endphp
    <div class="product-grid">@forelse($shown as $product)@include('partials.product-card',['product'=>$product])@empty<p>Aucun vêtement disponible.</p>@endforelse</div>
</section>
@endsection
