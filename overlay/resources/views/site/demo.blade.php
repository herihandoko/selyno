@extends('site.layout')
@section('main')
<main class="section-wrap prototype-page"><h1>{{ $record->name }} — Demo</h1><p>{{ $t('Continue to the configured product demo.','Lanjutkan ke demo produk yang dikonfigurasi.') }}</p><a class="button button-primary" rel="noopener noreferrer" href="{{ $record->demo_url }}">{{ $t('Open demo','Buka demo') }} ↗</a>@if($record->inquiry_enabled)<a class="button" href="{{ $path('/products/'.$record->slug) }}#product-inquiry">{{ $t("I'm interested",'Saya tertarik') }}</a>@endif</main>
@endsection
