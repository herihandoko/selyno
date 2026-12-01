@extends('site.layout')
@section('main')
<main class="section-wrap prototype-page" id="catalog"><div class="eyebrow">{{ $t('PRODUCT LINEUP','KATALOG PRODUK') }}</div><h1>{{ $t('Tools for better work.','Solusi untuk pekerjaan lebih baik.') }}</h1><livewire:product-catalog :locale="$locale" /></main>
@endsection
