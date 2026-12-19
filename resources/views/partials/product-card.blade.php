<article class="product-card" data-category="{{ $product->category }}">
    <div class="product-image">
        @if($product->badge)<span class="product-badge">{{ $product->badge }}</span>@endif
        <img src="{{ str_starts_with($product->image,'http')?$product->image:asset('storage/'.$product->image) }}" alt="{{ $product->name }}" loading="lazy">
        @if($settings->whatsapp ?? false)
            <a class="quick-buy" href="https://wa.me/{{ $settings->whatsapp }}?text={{ urlencode('Je souhaite commander : '.$product->name.' — '.$product->price.' MAD') }}" target="_blank">Commander</a>
        @else
            <span class="quick-buy">Voir l’article</span>
        @endif
    </div>
    <div class="product-meta">
        <p>{{ $product->category }}</p>
        <h3>{{ $product->name }}</h3>
        <div class="price">
            <strong>{{ number_format($product->price, 0, ',', ' ') }} MAD</strong>
            @if($product->old_price)<del>{{ number_format($product->old_price, 0, ',', ' ') }} MAD</del>@endif
        </div>
    </div>
</article>
