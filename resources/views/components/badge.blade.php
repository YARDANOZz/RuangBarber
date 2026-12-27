@props(['tone' => 'neutral'])

<span {{ $attributes->class(['rb-badge', 'rb-badge-'.$tone]) }}>{{ $slot }}</span>
