@php
$origin = rtrim(config('app.url'),'/');
$canonical = $origin.'/'.trim(request()->path(),'/');
$demo = request()->routeIs('site.demo');
$pageNumber = request()->routeIs('site.blog','site.catalog') ? max(1,(int)request()->query('page',1)) : 1;
$suffix = $pageNumber > 1 ? '?page='.$pageNumber : '';
$indexable = config('selyno.indexable') && !$demo;
$schema = ['@context'=>'https://schema.org','@type'=>'Organization','name'=>'SELYNO Labs','url'=>url('/en')];
if(request()->routeIs('site.article')) $schema=['@context'=>'https://schema.org','@type'=>'Article','headline'=>$l($record,'title'),'url'=>$canonical,'dateModified'=>$record->updated_at?->toAtomString()];
if(request()->routeIs('site.product') && $record->availability==='available') $schema=['@context'=>'https://schema.org','@type'=>'SoftwareApplication','name'=>$l($record,'title'),'description'=>$l($record,'description'),'url'=>$canonical];
$ga = $config->analytics_enabled && preg_match('/^G-[A-Z0-9]+$/D',(string)$config->ga_measurement_id) ? $config->ga_measurement_id : '';
@endphp
<meta name="robots" content="{{ $indexable ? 'index,follow' : 'noindex,nofollow' }}">
<link rel="canonical" href="{{ $canonical.$suffix }}">
@foreach(['en','id'] as $language)<link rel="alternate" hreflang="{{ $language }}" href="{{ url('/'.$language.'/'.implode('/',array_slice(request()->segments(),1))).$suffix }}">@endforeach
<link rel="alternate" hreflang="x-default" href="{{ url('/en/'.implode('/',array_slice(request()->segments(),1))).$suffix }}">
<meta property="og:title" content="{{ $title }}"><meta property="og:description" content="{{ $description }}"><meta property="og:url" content="{{ $canonical.$suffix }}"><meta property="og:type" content="{{ request()->routeIs('site.article')?'article':'website' }}"><meta property="og:image" content="{{ $media->resolve($record->og_image ?? $config->og_image) }}">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:title" content="{{ $title }}"><meta name="twitter:description" content="{{ $description }}"><meta name="twitter:image" content="{{ $media->resolve($record->og_image ?? $config->og_image) }}">
@if($config->bing_verification_token)<meta name="msvalidate.01" content="{{ $config->bing_verification_token }}">@endif
@php
$crumbs=[['@type'=>'ListItem','position'=>1,'name'=>$locale==='id'?'Beranda':'Home','item'=>$origin.'/'.$locale]];
if(request()->routeIs('site.product','site.article')) { $isProduct=request()->routeIs('site.product'); $crumbs[]=['@type'=>'ListItem','position'=>2,'name'=>$isProduct?($locale==='id'?'Produk':'Products'):'Blog','item'=>$origin.'/'.$locale.($isProduct?'/products':'/blog')]; $crumbs[]=['@type'=>'ListItem','position'=>3,'name'=>$l($record,'title'),'item'=>$canonical]; }
@endphp
@if(count($crumbs)>1)<script type="application/ld+json">{!! json_encode(['@context'=>'https://schema.org','@type'=>'BreadcrumbList','itemListElement'=>$crumbs], JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>@endif
@if($config->search_console_token)<meta name="google-site-verification" content="{{ $config->search_console_token }}">@endif
<script type="application/ld+json">{!! json_encode($schema, JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT|JSON_INVALID_UTF8_SUBSTITUTE) !!}</script>
@php
$gtm = $config->gtm_enabled && preg_match('/^GTM-[A-Z0-9]+$/D',(string)$config->gtm_id) ? $config->gtm_id : '';
$clarity = $config->clarity_enabled && preg_match('/^[a-zA-Z0-9]+$/D',(string)$config->clarity_id) ? $config->clarity_id : '';
$meta = $config->meta_pixel_enabled && preg_match('/^[0-9]+$/D',(string)$config->meta_pixel_id) ? $config->meta_pixel_id : '';
$linkedin = $config->linkedin_insight_enabled && preg_match('/^[0-9]+$/D',(string)$config->linkedin_insight_id) ? $config->linkedin_insight_id : '';
@endphp
@if(true)
<script defer src="{{ asset('js/site-analytics.js') }}" data-attribution="{{ route('site.attribution') }}" data-csrf="{{ csrf_token() }}" data-ga="{{ $gtm ? '' : $ga }}" data-gtm="{{ $gtm }}" data-clarity="{{ $clarity }}" data-meta="{{ $meta }}" data-linkedin="{{ $linkedin }}" data-product="{{ request()->routeIs('site.product','site.demo') ? $record->slug : '' }}" data-success="{{ session('lead_success')?'1':'0' }}"></script>
@endif
