@extends('layouts.site')
@section('title', 'SELYNO — products')
@section('body-class', '')
@section('content')
<header class="site-header"><a class="brand" href="{{ url('/') }}"><img class="brand-mark" src="{{ asset('images/selyno-logo.svg') }}" alt=""/><span>SELYNO<span class="brand-light">LABS</span></span></a><button class="menu-toggle" aria-label="Open navigation" aria-expanded="false">☰</button><nav class="main-nav"><a href="{{ url('/products') }}">Products</a><a href="{{ url('/') }}#approach">Our approach</a><a href="{{ url('/') }}#about">About</a></nav></header><main class="section-wrap prototype-page"><div class="eyebrow">PRODUCT LINEUP</div><h1>Tools for better work.</h1><p>Explore our planned software products.</p><livewire:selyno.product-catalog /></main>
@endsection
