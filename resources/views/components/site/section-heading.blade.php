@props([
    'label' => null,
    'title' => null,
    'count' => null,
    'href' => null,
    'hrefLabel' => null,
])

<div {{ $attributes->merge(['class' => 'flex flex-wrap items-end justify-between gap-4']) }}>
    <div>
        @if ($label)
            <p class="label-mono" data-reveal>{{ $label }}</p>
        @endif

        @if ($title)
            <h2 class="section-title mt-2" data-reveal="mask" data-reveal-delay="0.06">{{ $title }}</h2>
        @endif
    </div>

    <div class="flex items-baseline gap-4" data-reveal data-reveal-delay="0.12">
        @if ($count !== null)
            <p class="meta-line">{{ $count }}</p>
        @endif

        @if ($href && $hrefLabel)
            <a href="{{ $href }}" class="link-inline text-sm">{{ $hrefLabel }}</a>
        @endif
    </div>
</div>
