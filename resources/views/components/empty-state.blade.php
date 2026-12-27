@props(['icon' => 'bi-inbox', 'title' => 'Belum ada data', 'text' => null])

<div {{ $attributes->class(['rb-empty']) }}>
    <span class="rb-empty-icon"><i class="bi {{ $icon }}"></i></span>
    <strong>{{ $title }}</strong>
    @if ($text)
        <p>{{ $text }}</p>
    @endif
    {{ $slot }}
</div>
