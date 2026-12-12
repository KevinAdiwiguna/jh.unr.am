@php
    $singularLabel = \Illuminate\Support\Str::headline($singular);
@endphp

<x-layouts.admin :title="$singularLabel.' records'">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <form method="GET" class="flex items-center gap-2">
            <label for="q" class="sr-only">Search</label>
            <input id="q" name="q" type="search" value="{{ request('q') }}" placeholder="Search title" class="field-input !min-h-9 !w-64 !text-sm">
            <button type="submit" class="btn btn-ghost !min-h-9 !px-3 !text-xs">Search</button>
        </form>

        <a href="{{ route($prefix.'.create') }}" class="btn btn-primary !min-h-9 !px-4 !text-xs">New {{ $singular }}</a>
    </div>

    <div class="admin-card mt-4 overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    @foreach ($columns as $column)
                        <th>{{ \Illuminate\Support\Str::headline($column) }}</th>
                    @endforeach
                    <th class="text-right">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($records as $record)
                    <tr>
                        @foreach ($columns as $column)
                            @php
                                $value = $record->getAttribute($column);
                            @endphp

                            <td class="{{ $column === 'title' ? 'max-w-md' : '' }}">
                                @if ($column === 'title')
                                    {{ \Illuminate\Support\Str::limit((string) $value, 100) }}
                                @elseif ($value instanceof \BackedEnum)
                                    <x-site.status-badge :status="$value" />
                                @elseif ($column === 'status')
                                    <x-site.status-badge :status="$record->status" />
                                @elseif (is_bool($value))
                                    {{ $value ? 'Yes' : 'No' }}
                                @elseif ($value === null || $value === '')
                                    <span class="text-slate">—</span>
                                @else
                                    {{ \Illuminate\Support\Str::limit((string) $value, 60) }}
                                @endif
                            </td>
                        @endforeach

                        <td class="text-right">
                            <div class="flex items-center justify-end gap-3">
                                @php
                                    $publicRoute = match ($prefix) {
                                        'admin.publications' => $record->isPublished() ? route('publications.show', $record) : null,
                                        'admin.projects' => $record->isPublished() ? route('projects.show', $record) : null,
                                        'admin.courses' => $record->isPublished() ? route('teaching.show', $record) : null,
                                        'admin.gallery-albums' => $record->isPublished() ? route('gallery.show', $record) : null,
                                        default => null,
                                    };
                                @endphp

                                @if ($publicRoute)
                                    <a href="{{ $publicRoute }}" target="_blank" class="text-xs text-slate underline underline-offset-4">View</a>
                                @endif
                                <a href="{{ route($prefix.'.edit', $record) }}" class="text-xs underline underline-offset-4">Edit</a>

                                <form method="POST" action="{{ route($prefix.'.destroy', $record) }}" onsubmit="return confirm('Delete this record? This cannot be undone.');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-[#b3261e] underline underline-offset-4">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ count($columns) + 1 }}" class="py-10 text-center text-sm text-slate">
                            No records yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $records->links('vendor.pagination.site') }}
    </div>
</x-layouts.admin>
