@php
$t = fn($en,$id) => $locale==='id' ? $id : $en;
$l = fn($r,$f) => $content->localized($r,$f,$locale);
$path = fn($p='') => url('/'.$locale.$p);
$title = (isset($record) ? ($l($record,'seo_title') ?: $l($record,'title')) : '') ?: ($l($config,'seo_title') ?: 'SELYNO Labs — Make Work Flow.');
$description = (isset($record) ? $l($record,'seo_description') : '') ?: $l($config,'seo_description') ?: $l($config,'hero_subtitle');
$nav = function($location,$defaults) use($content,$l){$items=$content->navigation($location);return \App\Models\NavigationItem::where('location',$location)->exists() ? $items->map(fn($n)=>[$l($n,'label'),$n->url])->all() : $defaults;};
$other=$locale==='en'?'id':'en';
@endphp
<!doctype html><html lang="{{ $locale }}"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>{{ $title }}</title><meta name="description" content="{{ $description }}">@include('site.seo')<link rel="icon" href="{{ asset('images/favicon.png') }}"><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">
@foreach(['selyno','public-site','human-ui','brand-final','final-qa','leads','dynamic-site','marketing-consent'] as $css)<link rel="stylesheet" href="{{ asset('css/'.$css.'.css') }}">@endforeach
<script src="{{ asset('js/theme.js') }}"></script>@livewireStyles</head><body>
<header class="site-header qa-public"><a class="brand" href="{{ $path() }}"><img class="brand-mark" alt="" src="{{ asset('images/selyno-logo.svg') }}"><span>SELYNO<span class="brand-light">LABS</span></span></a><button class="menu-toggle" aria-expanded="false" aria-label="{{ $t('Open navigation','Buka navigasi') }}">☰</button><nav class="main-nav">
@foreach($nav('header',[[$t('Products','Produk'),'/products'],['Blog','/blog'],[$t('About','Tentang'),'/about'],[$t('Contact','Kontak'),'/contact']]) as [$label,$url])
@if($url==='/products')<details class="qa-products"><summary>{{ $label }}</summary><div class="qa-mega"><a href="{{ $path($url) }}">{{ $t('All products','Semua produk') }}</a>@foreach($content->products()->get() as $p)<a href="{{ $path('/products/'.$p->slug) }}">{{ $p->name }}</a>@endforeach</div></details>@else<a href="{{ $path($url) }}">{{ $label }}</a>@endif
@endforeach
</nav><a class="button" href="{{ url('/'.$other.'/'.implode('/',array_slice(request()->segments(),1))) }}">{{ strtoupper($other) }}</a></header>
@yield('main')
<footer class="site-footer brand-footer"><div><a class="brand" href="{{ $path() }}"><img class="brand-mark" alt="" src="{{ asset('images/selyno-logo.svg') }}">SELYNO LABS</a><p>Make Work Flow.</p></div>
@foreach(['footer_products'=>[$t('Products','Produk'),[[$t('All products','Semua produk'),'/products']]],'footer_company'=>[$t('Company','Perusahaan'),[[$t('About','Tentang'),'/about'],['Blog','/blog'],[$t('Contact','Kontak'),'/contact']]],'footer_legal'=>['Legal',[[$t('Privacy','Privasi'),'/privacy-policy'],[$t('Terms','Ketentuan'),'/terms']]]] as $loc=>[$heading,$defaults])<div><strong>{{ $heading }}</strong>@foreach($nav($loc,$defaults) as [$label,$url])<a href="{{ $path($url) }}">{{ $label }}</a>@endforeach</div>@endforeach<small>© {{ date('Y') }} SELYNO Labs.</small></footer>
<script defer src="{{ asset('js/dynamic-site.js') }}"></script>@livewireScripts</body></html>
