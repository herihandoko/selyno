<section data-livewire-catalog wire:ignore.self>
    <div class="catalog-toolbar">
        <div class="catalog-controls">
            <input class="catalog-search" type="search" wire:model.live.debounce.300ms="search" placeholder="{{ $locale === 'id' ? 'Cari produk…' : 'Search products…' }}" aria-label="{{ $locale === 'id' ? 'Cari produk' : 'Search products' }}">
            <div class="catalog-filters">
                @foreach(['all'=>['All products','Semua produk'],'automation'=>['Automation','Otomatisasi'],'developer'=>['Developer Tools','Alat pengembang'],'business'=>['Business','Bisnis'],'media'=>['Media','Media']] as $key => $labels)
                    <button type="button" wire:click="$set('category', '{{ $key }}')" aria-pressed="{{ $category === $key ? 'true' : 'false' }}" class="{{ $category === $key ? 'active' : '' }}">{{ $labels[$locale === 'id' ? 1 : 0] }}</button>
                @endforeach
            </div>
        </div>
        <p class="catalog-count" aria-live="polite">{{ count($products) }} {{ $locale === 'id' ? 'dari' : 'of' }} {{ $total }} {{ $locale === 'id' ? 'produk' : 'products' }}</p>
        <span wire:loading role="status">{{ $locale === 'id' ? 'Memuat…' : 'Loading…' }}</span>
    </div>
    <div class="product-grid marketplace-grid">
        @foreach($products as $slug => $product)
            <x-selyno.product-card :slug="$slug" :product="$product" :locale="$locale" wire:key="product-{{ $slug }}" />
        @endforeach
    </div>
    @if(!$products)<x-selyno.empty-state>{{ $locale === 'id' ? 'Tidak ada produk yang cocok.' : 'No matching products.' }}</x-selyno.empty-state>@endif
</section>
