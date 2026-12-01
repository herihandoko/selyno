@props(['variant'=>'primary','type'=>'button'])
<button type="{{ $type }}" {{ $attributes->class(['ds-button', 'primary'=>$variant==='primary','danger'=>$variant==='danger']) }}>{{ $slot }}</button>
