@props(['title', 'subtitle' => null])

<div {{ $attributes->class(['rb-page-head']) }}>
    <div>
        <h1>{{ $title }}</h1>
        @if ($subtitle)
            <p>{{ $subtitle }}</p>
        @endif
    </div>
    @if (! $slot->isEmpty())
        <div class="rb-page-actions">{{ $slot }}</div>
    @endif
</div>
