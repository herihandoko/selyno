@extends('site.layout')
@section('main')
<main class="section-wrap prototype-page"><h1>{{ $t('Contact','Kontak') }}</h1><div class="prototype-panel">@if($config->contact_email)<p><a href="mailto:{{ $config->contact_email }}">{{ $config->contact_email }}</a></p>@endif @if($config->contact_whatsapp)<p>{{ $config->contact_whatsapp }}</p>@endif<p>{{ $t('Product inquiry form is not yet available.','Form inquiry produk belum tersedia.') }}</p></div></main>
@endsection
