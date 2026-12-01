@extends('site.layout')
@section('main')
<main class="section-wrap prototype-page"><h1>{{ $l($record,'title') }}</h1><div class="prototype-panel prose-safe">{{ strip_tags($l($record,'body')) }}</div><section class="landing-section"><h2>{{ $t('Related articles','Artikel terkait') }}</h2>@foreach($related as $a)<p><a href="{{ $path('/blog/'.$a->slug) }}">{{ $l($a,'title') }}</a></p>@endforeach</section></main>
@endsection
