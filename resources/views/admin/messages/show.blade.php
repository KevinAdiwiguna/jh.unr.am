<x-layouts.admin title="Message">
    <a href="{{ route('admin.messages.index') }}" class="text-xs text-slate underline underline-offset-4">&larr; All messages</a>

    <div class="mt-4 grid gap-4 lg:grid-cols-[1fr_18rem]">
        <div class="admin-card p-6">
            <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">{{ $message->created_at?->format('j F Y, H:i') }}</p>
            <h2 class="mt-3 text-[1.2rem] font-medium tracking-tight">{{ $message->subject }}</h2>

            <dl class="mt-4 grid gap-1 text-sm">
                <div><dt class="inline text-slate">From:</dt> <dd class="inline">{{ $message->name }}</dd></div>
                <div><dt class="inline text-slate">Email:</dt> <dd class="inline"><a href="mailto:{{ $message->email }}" class="link-inline">{{ $message->email }}</a></dd></div>
                @if ($message->organization)
                    <div><dt class="inline text-slate">Organisation:</dt> <dd class="inline">{{ $message->organization }}</dd></div>
                @endif
            </dl>

            <div class="prose-editorial mt-6 border-t border-rule pt-5 text-sm">
                {!! nl2br(e($message->message)) !!}
            </div>
        </div>

        <aside class="grid content-start gap-4">
            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Status</p>

                <form method="POST" action="{{ route('admin.messages.update', $message) }}" class="mt-3 grid gap-2">
                    @csrf
                    @method('PUT')

                    <select name="status" class="field-input">
                        @foreach (['new' => 'New', 'read' => 'Read', 'archived' => 'Archived'] as $value => $label)
                            <option value="{{ $value }}" @selected($message->status?->value === $value)>{{ $label }}</option>
                        @endforeach
                    </select>

                    <button type="submit" class="btn btn-ghost w-full">Update status</button>
                </form>
            </div>

            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Remove</p>
                <form method="POST" action="{{ route('admin.messages.destroy', $message) }}" onsubmit="return confirm('Delete this message permanently?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-ghost mt-3 w-full !border-[#e7c3c0] !text-[#b3261e]">Delete message</button>
                </form>
            </div>
        </aside>
    </div>
</x-layouts.admin>
