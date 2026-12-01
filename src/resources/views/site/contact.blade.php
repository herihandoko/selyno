@extends('site.layout')
@section('main')
<main class="section-wrap prototype-page"><h1>{{ $t('Contact','Kontak') }}</h1><div class="prototype-panel">@if($config->contact_email)<p><a href="mailto:{{ $config->contact_email }}">{{ $config->contact_email }}</a></p>@endif @if($config->contact_whatsapp)<p>{{ $config->contact_whatsapp }}</p>@endif<p>{{ $t('For product inquiries, visit the product catalog.','Untuk pertanyaan produk, kunjungi katalog produk.') }}</p><a class="button button-primary" href="{{ $path('/products') }}">{{ $t('Explore Products','Jelajahi Produk') }}</a></div></main>
@endsection
