@props(['slug','product','locale'=>'en'])
<article {{ $attributes->class(['product-card ecosystem-card']) }}>
<img class="product-thumbnail" src="{{ asset('images/products/'.$slug.'.svg') }}" alt="{{ $product['name'] }} UI concept" loading="lazy">
<div class="product-top"><span class="product-icon ecosystem-icon"><svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path d="{{ $product['icon'] }}"/></svg></span><span class="status-pill muted-pill">{{ $locale === 'id' ? ($product['status'] === 'Prototype' ? 'PROTOTIPE' : 'KONSEP') : strtoupper($product['status']) }}</span></div>
<div class="product-info"><div class="product-category">{{ $product[$locale === 'id' ? 'label_id' : 'label'] }}</div><h3>{{ $product['name'] }}</h3><p>{{ $product[$locale === 'id' ? 'description_id' : 'description'] }}</p><a class="card-link" href="{{ url('/products/'.$slug) }}">{{ $locale === 'id' ? 'Lihat produk' : 'View product' }} ↗</a></div>
</article>
