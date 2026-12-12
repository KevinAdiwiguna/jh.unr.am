@props(['status'])

@php
    $value = $status instanceof \BackedEnum ? $status : null;
    $label = $value?->label() ?? (string) $status;

    $tone = match (true) {
        $value instanceof \App\Enums\ContentStatus => match ($value) {
            \App\Enums\ContentStatus::Published => 'published',
            \App\Enums\ContentStatus::PendingVerification => 'pending',
            \App\Enums\ContentStatus::Archived => 'archived',
            default => 'draft',
        },
        $value instanceof \App\Enums\SupervisionAvailability => $value->tone(),
        default => 'neutral',
    };
@endphp

<span {{ $attributes->merge(['class' => 'badge badge--'.$tone]) }}>{{ $label }}</span>
