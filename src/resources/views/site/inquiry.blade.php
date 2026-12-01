@if($record->inquiry_enabled)
<section id="product-inquiry" class="landing-section">
@if(session('lead_success'))<p role="status">{{ $t('Thank you! Your inquiry has been received.','Terima kasih! Permintaan Anda telah diterima.') }}</p>@endif
<dialog class="lead-dialog" id="lead-dialog" aria-labelledby="lead-title">
<button type="button" class="lead-close" data-lead-close aria-label="{{ $t('Close','Tutup') }}">×</button>
<div class="lead-kicker">SELYNO LABS</div><h2 id="lead-title">{{ $t("Let's make work flow.",'Mari permudah pekerjaan Anda.') }}</h2>
<p>{{ $record->name }}</p>
<form data-clarity-mask="true" method="POST" action="{{ route('site.inquiry',['locale'=>$locale,'slug'=>$record->slug]) }}">
@csrf
<label>{{ $t('Email address','Alamat email') }}<input type="email" name="email" required maxlength="254" autocomplete="email" value="{{ old('email') }}"></label>
@error('email')<p class="lead-error">{{ $message }}</p>@enderror
<label>{{ $t('WhatsApp number (with country code)','Nomor WhatsApp (dengan kode negara)') }}<input type="tel" name="whatsapp" required maxlength="30" autocomplete="tel" placeholder="+628123456789" value="{{ old('whatsapp') }}"></label>
@error('whatsapp')<p class="lead-error">{{ $message }}</p>@enderror
<div hidden><label>Website<input name="website" tabindex="-1" autocomplete="off"></label></div>
<label class="lead-consent"><input type="checkbox" name="consent" value="1" required @checked(old('consent'))><span>{{ $t('I agree to be contacted about this product and have read the','Saya setuju dihubungi mengenai produk ini dan telah membaca') }} <a href="{{ $path('/privacy-policy') }}" target="_blank" rel="noopener">{{ $t('Privacy Policy','Kebijakan Privasi') }}</a>.</span></label>
@error('consent')<p class="lead-error">{{ $message }}</p>@enderror
@error('website')<p class="lead-error">{{ $message }}</p>@enderror
@include('security.turnstile',['action'=>'inquiry'])
<button class="lead-primary" type="submit">{{ $t("I'm interested",'Saya tertarik') }}</button>
<small>{{ $t('No payment required.','Tidak perlu pembayaran.') }}</small>
</form></dialog>
<button type="button" class="button button-primary" data-lead-open>{{ $l($record,'cta') ?: $t("I'm interested",'Saya tertarik') }}</button>
<noscript>{{ $t('Please enable JavaScript to open the inquiry form.','Aktifkan JavaScript untuk membuka formulir.') }}</noscript>
</section>
<script defer src="{{ asset('js/lead-inquiry.js') }}" data-reopen="{{ $errors->any() ? '1' : '0' }}"></script>
@endif
