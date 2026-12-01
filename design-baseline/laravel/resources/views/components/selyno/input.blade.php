@props(['label','name','type'=>'text'])
<label class="ds-field">{{ $label }}<input name="{{ $name }}" type="{{ $type }}" {{ $attributes }}></label>
