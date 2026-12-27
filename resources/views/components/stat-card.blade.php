@props(['label', 'value', 'hint' => null, 'icon' => 'bi-graph-up', 'tone' => 'primary', 'href' => null])

@php $tag = $href ? 'a' : 'div'; @endphp

<{{ $tag }} @if ($href) href="{{ $href }}" @endif {{ $attributes->class(['rb-stat-card', 'rb-stat-'.$tone]) }}>
    <div class="rb-stat-body">
        <span class="rb-stat-label">{{ $label }}</span>
        <strong class="rb-stat-value">{{ $value }}</strong>
        @if ($hint)
            <span class="rb-stat-hint">{{ $hint }}</span>
        @endif
    </div>
    <span class="rb-stat-icon"><i class="bi {{ $icon }}"></i></span>
</{{ $tag }}>
