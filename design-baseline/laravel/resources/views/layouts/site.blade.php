<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#090d18">
  <title>@yield('title', 'SELYNO Labs — Make Work Flow')</title>
  <meta name="description" content="SELYNO Labs builds thoughtful software that removes friction from everyday work.">
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/selyno.css') }}">
<link rel="icon" href="{{ asset('images/selyno-logo.svg') }}" type="image/svg+xml">@livewireStyles
<script src="{{ asset('js/theme.js') }}"></script><link rel="stylesheet" href="{{ asset('css/leads.css') }}"><script defer src="{{ asset('js/leads.js') }}"></script><link rel="stylesheet" href="{{ asset('css/human-ui.css') }}"></head>
<body class="@yield('body-class')">
  @yield('content')
  <script src="{{ asset('js/selyno.js') }}" defer></script>
@livewireScripts
</body></html>
