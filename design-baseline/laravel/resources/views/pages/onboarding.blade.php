@extends('layouts.site')
@section('title', 'Workspace onboarding — SELYNO')
@section('content')
<link rel="stylesheet" href="{{ asset('css/onboarding.css') }}">
<header class="site-header"><a class="brand" href="{{ url('/') }}"><img class="brand-mark" src="{{ asset('images/selyno-logo.svg') }}" alt=""><span>SELYNO<span class="brand-light">LABS</span></span></a></header><main class="ob" id="onboarding" data-assets="{{ asset('') }}" data-dashboard="{{ url('/app') }}"><div class="ob-intro"><div class="eyebrow">SELYNO / GET STARTED</div><h1 id="ob-title"></h1><p id="ob-sub"></p></div><ol id="ob-steps" class="ob-steps"></ol><section class="ob-panel" id="ob-content" aria-labelledby="ob-title"></section><p id="ob-error" role="alert"></p><div class="ob-actions"><button class="button button-secondary" id="ob-back" type="button"></button><button class="button button-primary" id="ob-next" type="button"></button></div><p class="ob-note" id="ob-note"></p></main><script src="{{ asset('js/onboarding.js') }}" defer></script>
@endsection
