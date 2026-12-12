<x-layouts.admin title="Messages">
    <div class="admin-card overflow-x-auto">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>From</th>
                    <th>Subject</th>
                    <th>Received</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($messages as $message)
                    <tr>
                        <td>
                            <p class="font-medium">{{ $message->name }}</p>
                            <p class="text-xs text-slate">{{ $message->email }}</p>
                        </td>
                        <td class="max-w-sm">{{ \Illuminate\Support\Str::limit($message->subject, 80) }}</td>
                        <td class="whitespace-nowrap text-xs text-slate">{{ $message->created_at?->format('j M Y') }}</td>
                        <td>
                            <span class="badge {{ $message->status === \App\Enums\MessageStatus::New ? 'badge--pending' : 'badge--archived' }}">
                                {{ $message->status?->label() }}
                            </span>
                        </td>
                        <td class="text-right">
                            <a href="{{ route('admin.messages.show', $message) }}" class="text-xs underline underline-offset-4">Open</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-10 text-center text-sm text-slate">No messages yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $messages->links('vendor.pagination.site') }}</div>
</x-layouts.admin>
