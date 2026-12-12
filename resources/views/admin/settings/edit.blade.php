<x-layouts.admin title="Settings">
    <form method="POST" action="{{ route('admin.settings.update') }}" class="grid gap-4 lg:grid-cols-2">
        @csrf
        @method('PUT')

        <div class="admin-card p-5">
            <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Search and sharing</p>

            <div class="mt-4 grid gap-4">
                <div>
                    <label for="meta_title" class="field-label">Default meta title</label>
                    <input id="meta_title" name="meta_title" type="text" value="{{ old('meta_title', $values['meta_title']) }}" class="field-input">
                </div>

                <div>
                    <label for="meta_description" class="field-label">Meta description</label>
                    <textarea id="meta_description" name="meta_description" rows="3" class="field-input">{{ old('meta_description', $values['meta_description']) }}</textarea>
                </div>

                <div>
                    <label for="og_image" class="field-label">Social sharing image path</label>
                    <input id="og_image" name="og_image" type="text" value="{{ old('og_image', $values['og_image']) }}" class="field-input" placeholder="media/og.jpg">
                </div>
            </div>
        </div>

        <div class="admin-card p-5">
            <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Scholarly profiles</p>

            <div class="mt-4 grid gap-4">
                @foreach ([
                    ['social_google_scholar', 'Google Scholar'],
                    ['social_orcid', 'ORCID'],
                    ['social_linkedin', 'LinkedIn'],
                    ['social_researchgate', 'ResearchGate'],
                ] as [$field, $label])
                    <div>
                        <label for="{{ $field }}" class="field-label">{{ $label }} URL</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="url" value="{{ old($field, $values[$field]) }}" class="field-input">
                    </div>
                @endforeach
            </div>
        </div>

        <div class="admin-card p-5 lg:col-span-2">
            <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Page notes</p>

            <div class="mt-4 grid gap-4 md:grid-cols-3">
                <div>
                    <label for="collaboration_note" class="field-label">Collaboration note</label>
                    <textarea id="collaboration_note" name="collaboration_note" rows="3" class="field-input">{{ old('collaboration_note', $values['collaboration_note']) }}</textarea>
                </div>
                <div>
                    <label for="contact_note" class="field-label">Contact note</label>
                    <textarea id="contact_note" name="contact_note" rows="3" class="field-input">{{ old('contact_note', $values['contact_note']) }}</textarea>
                </div>
                <div>
                    <label for="footer_note" class="field-label">Footer note</label>
                    <textarea id="footer_note" name="footer_note" rows="3" class="field-input">{{ old('footer_note', $values['footer_note']) }}</textarea>
                </div>
            </div>

            <button type="submit" class="btn btn-primary mt-5">Save settings</button>
        </div>
    </form>
</x-layouts.admin>
