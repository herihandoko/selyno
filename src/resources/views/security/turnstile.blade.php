@if(config('selyno.turnstile_enabled'))
<div class="cf-turnstile" data-sitekey="{{ config('selyno.turnstile_site_key') }}" data-action="{{ $action }}" data-theme="auto"></div>
@error('challenge')<p role="alert">{{ $message }}</p>@enderror
@once
<script src="https://challenges.cloudflare.com/turnstile/v0/api.js" async defer></script>
@endonce
@endif
