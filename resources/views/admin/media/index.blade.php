<x-layouts.admin title="Media">
    <div class="grid gap-4 lg:grid-cols-[18rem_1fr]">
        <div class="admin-card p-5">
            <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Upload</p>

            <form method="POST" action="{{ route('admin.media.store') }}" enctype="multipart/form-data" class="mt-4 grid gap-3">
                @csrf

                <div>
                    <label for="file" class="field-label">File</label>
                    <input id="file" name="file" type="file" accept=".jpg,.jpeg,.png,.webp,.pdf" required class="field-input !py-2 text-sm">
                    <p class="mt-1 text-xs text-slate">JPG, PNG, WebP, or PDF up to 5 MB.</p>
                    @error('file') <p class="field-error">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label for="alt" class="field-label">Alt text</label>
                    <input id="alt" name="alt" type="text" class="field-input" placeholder="Describe the image">
                </div>

                <button type="submit" class="btn btn-primary w-full">Upload file</button>
            </form>
        </div>

        <div class="grid content-start gap-4">
            <div class="grid grid-cols-2 gap-3 md:grid-cols-4">
                @forelse ($media as $medium)
                    <div class="admin-card overflow-hidden">
                        @if (str_starts_with((string) $medium->mime, 'image/'))
                            <img src="{{ $medium->url() }}" alt="{{ $medium->alt }}" class="aspect-square w-full object-cover">
                        @else
                            <div class="grid aspect-square place-items-center bg-ivory">
                                <span class="font-mono text-xs text-slate">PDF</span>
                            </div>
                        @endif

                        <div class="p-3">
                            <p class="truncate text-xs font-medium">{{ $medium->filename }}</p>
                            <p class="mt-0.5 truncate font-mono text-[0.62rem] text-slate">{{ $medium->path }}</p>

                            <div class="mt-2 flex items-center justify-between gap-2">
                                <button
                                    type="button"
                                    class="text-[0.68rem] underline underline-offset-4"
                                    onclick="navigator.clipboard.writeText('{{ $medium->path }}')"
                                >Copy path</button>

                                <form method="POST" action="{{ route('admin.media.destroy', $medium) }}" onsubmit="return confirm('Delete this file?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-[0.68rem] text-[#b3261e] underline underline-offset-4">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="admin-card col-span-full p-10 text-center text-sm text-slate">
                        No files uploaded yet.
                    </div>
                @endforelse
            </div>

            {{ $media->links('vendor.pagination.site') }}
        </div>
    </div>
</x-layouts.admin>
