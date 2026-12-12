@php
    $singularLabel = \Illuminate\Support\Str::headline($singular);
    $editing = $record->exists;
@endphp

<x-layouts.admin :title="($editing ? 'Edit ' : 'New ').$singularLabel">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route($prefix.'.index') }}" class="text-xs text-slate underline underline-offset-4">&larr; All {{ \Illuminate\Support\Str::plural($singularLabel) }}</a>

        @if ($editing)
            <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">
                Record #{{ $record->getKey() }}
            </p>
        @endif
    </div>

    <form
        method="POST"
        action="{{ $editing ? route($prefix.'.update', $record) : route($prefix.'.store') }}"
        enctype="multipart/form-data"
        class="mt-4 grid gap-4 lg:grid-cols-[1fr_18rem]"
    >
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="admin-card grid gap-4 p-5">
            @foreach ($fields as $field)
                @php
                    $name = $field['name'];
                    $value = $field['value'] ?? null;
                    $hasError = $errors->has($name);
                @endphp

                @if ($field['type'] === 'checkbox')
                    <label class="flex items-center gap-2 text-sm">
                        <input type="hidden" name="{{ $name }}" value="0">
                        <input
                            type="checkbox"
                            name="{{ $name }}"
                            value="1"
                            @checked((bool) $value)
                            class="size-4 rounded border-rule"
                        >
                        {{ $field['label'] }}
                    </label>
                @elseif ($field['type'] === 'textarea')
                    <div>
                        <label for="{{ $name }}" class="field-label">{{ $field['label'] }}</label>
                        <textarea
                            id="{{ $name }}"
                            name="{{ $name }}"
                            rows="4"
                            class="field-input @if ($hasError) border-[#b3261e] @endif"
                        >{{ old($name, $value) }}</textarea>
                        @if ($field['hint'] ?? null) <p class="mt-1 text-xs text-slate">{{ $field['hint'] }}</p> @endif
                        @error($name) <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                @elseif ($field['type'] === 'select')
                    <div>
                        <label for="{{ $name }}" class="field-label">{{ $field['label'] }}</label>
                        <select id="{{ $name }}" name="{{ $name }}" class="field-input @if ($hasError) border-[#b3261e] @endif">
                            @if (! ($field['required'] ?? false))
                                <option value="">—</option>
                            @endif
                            @foreach (($field['options'] ?? []) as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" @selected((string) old($name, $value) === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                        @error($name) <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                @elseif (in_array($field['type'], ['image', 'file'], true))
                    <div>
                        <label for="{{ $name }}" class="field-label">{{ $field['label'] }}</label>

                        @if ($value)
                            <div class="mb-2 flex items-center gap-3">
                                @if ($field['type'] === 'image')
                                    <img
                                        src="{{ asset('storage/'.$value) }}"
                                        alt=""
                                        class="size-16 rounded-lg border border-rule object-cover"
                                    >
                                @else
                                    <a href="{{ asset('storage/'.$value) }}" target="_blank" rel="noopener" class="link-inline text-xs">
                                        Current file
                                    </a>
                                @endif

                                @if (! ($field['required'] ?? false))
                                    <label class="flex items-center gap-2 text-xs text-slate">
                                        <input type="checkbox" name="remove_{{ $name }}" value="1" class="size-4 rounded border-rule">
                                        Remove
                                    </label>
                                @endif
                            </div>
                        @endif

                        <input
                            id="{{ $name }}"
                            name="{{ $name }}"
                            type="file"
                            accept="{{ $field['type'] === 'image' ? 'image/jpeg,image/png,image/webp' : '.pdf,.doc,.docx,.ppt,.pptx,.xls,.xlsx,.txt,.csv' }}"
                            class="field-input !py-2 @if ($hasError) border-[#b3261e] @endif"
                        >
                        @if ($field['hint'] ?? null) <p class="mt-1 text-xs text-slate">{{ $field['hint'] }}</p> @endif
                        @error($name) <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                @else
                    <div>
                        <label for="{{ $name }}" class="field-label">{{ $field['label'] }}</label>
                        <input
                            id="{{ $name }}"
                            name="{{ $name }}"
                            type="{{ match ($field['type']) { 'number' => 'number', 'date' => 'date', 'email' => 'email', default => 'text' } }}"
                            value="{{ old($name, $value) }}"
                            @if ($field['type'] === 'number') step="any" @endif
                            class="field-input @if ($hasError) border-[#b3261e] @endif"
                        >
                        @if ($field['hint'] ?? null) <p class="mt-1 text-xs text-slate">{{ $field['hint'] }}</p> @endif
                        @error($name) <p class="field-error">{{ $message }}</p> @enderror
                    </div>
                @endif
            @endforeach
        </div>

        <aside class="grid content-start gap-4">
            @if ($prefix === 'admin.gallery-albums' && $editing)
                <div class="admin-card p-5">
                    <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Album photographs</p>
                    <p class="mt-2 text-xs leading-relaxed text-slate">
                        Photographs are managed as individual records so each caption, credit, and permission can be verified.
                    </p>
                    <a href="{{ route('admin.gallery-items.index', ['album' => $record->getKey()]) }}" class="btn btn-primary mt-3 w-full !min-h-9 !text-xs">
                        Manage photographs
                    </a>
                    <a href="{{ route('admin.gallery-items.create') }}" class="btn btn-ghost mt-2 w-full !min-h-9 !text-xs">
                        Add a photograph
                    </a>
                </div>
            @endif

            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Actions</p>
                <button type="submit" class="btn btn-primary mt-3 w-full">{{ $editing ? 'Save changes' : 'Create record' }}</button>

                @if ($editing)
                    <p class="mt-3 text-xs leading-relaxed text-slate">
                        Last updated {{ $record->updated_at?->format('j M Y, H:i') }}.
                    </p>
                @endif
            </div>

            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Content governance</p>
                <p class="mt-2 text-xs leading-relaxed text-slate">
                    Set the status to <strong>Published</strong> only when the record has been checked against a
                    source document. Draft and pending records stay hidden from visitors.
                </p>
            </div>
        </aside>
    </form>
</x-layouts.admin>
