@extends('site.layout')
@section('main')
<main class="section-wrap prototype-page"><h1>Blog</h1><div class="product-grid">@forelse($articles as $a)<article class="product-card"><img class="product-thumbnail" alt="" src="{{ $media->resolve($a->featured_image) }}"><h2><a href="{{ $path('/blog/'.$a->slug) }}">{{ $l($a,'title') }}</a></h2><p>{{ $l($a,'excerpt') }}</p></article>@empty<p>{{ $t('No articles yet.','Belum ada artikel.') }}</p>@endforelse</div><nav class="hero-actions">@if($articles->previousPageUrl())<a class="button" href="{{ $articles->previousPageUrl() }}">←</a>@endif @if($articles->nextPageUrl())<a class="button" href="{{ $articles->nextPageUrl() }}">→</a>@endif</nav></main>
@endsection
