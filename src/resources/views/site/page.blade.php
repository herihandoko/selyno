@extends('site.layout')
@section('main')
<main class="section-wrap prototype-page"><h1>{{ $l($record,'title') }}</h1><div class="prototype-panel prose-safe">{{ strip_tags($l($record,'body')) }}</div></main>
@endsection
