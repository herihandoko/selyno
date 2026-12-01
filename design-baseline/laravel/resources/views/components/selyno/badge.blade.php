@props(['variant'=>'success'])
<span {{ $attributes->class(['ds-badge','ds-'. $variant]) }}>{{ $slot }}</span>
