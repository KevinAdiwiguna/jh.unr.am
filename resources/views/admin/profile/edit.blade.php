<x-layouts.admin title="Profile">
    <form method="POST" action="{{ route('admin.profile.update') }}" enctype="multipart/form-data" class="grid gap-4 lg:grid-cols-[1fr_18rem]">
        @csrf
        @method('PUT')

        <div class="grid gap-4">
            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Identity</p>

                <div class="mt-4 grid gap-4 md:grid-cols-2">
                    @foreach ([
                        ['name', 'Full name', 'text'],
                        ['title', 'Academic title', 'text'],
                        ['department', 'Department / programme', 'text'],
                        ['institution', 'Institution', 'text'],
                        ['location', 'Location', 'text'],
                        ['email', 'Institutional email', 'email'],
                    ] as [$field, $label, $type])
                        <div>
                            <label for="{{ $field }}" class="field-label">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="{{ $type }}" value="{{ old($field, $profile->{$field}) }}" class="field-input">
                            @error($field) <p class="field-error">{{ $message }}</p> @enderror
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Contact</p>

                <div class="mt-4 grid gap-4 md:grid-cols-3">
                    @foreach ([
                        ['office_phone', 'Office telephone'],
                        ['mobile_phone', 'Mobile telephone'],
                        ['fax', 'Fax'],
                    ] as [$field, $label])
                        <div>
                            <label for="{{ $field }}" class="field-label">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ old($field, $profile->{$field}) }}" class="field-input">
                        </div>
                    @endforeach
                </div>

                <div class="mt-4">
                    <label for="office_address" class="field-label">Office address</label>
                    <textarea id="office_address" name="office_address" rows="3" class="field-input">{{ old('office_address', $profile->office_address) }}</textarea>
                </div>

                <div class="mt-4">
                    <label for="office_address_secondary" class="field-label">Secondary address</label>
                    <textarea id="office_address_secondary" name="office_address_secondary" rows="2" class="field-input">{{ old('office_address_secondary', $profile->office_address_secondary) }}</textarea>
                </div>
            </div>

            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Biographies</p>

                <div class="mt-4 grid gap-4">
                    <div>
                        <label for="bio_short" class="field-label">Short biography (40–60 words)</label>
                        <textarea id="bio_short" name="bio_short" rows="3" class="field-input">{{ old('bio_short', $profile->bio_short) }}</textarea>
                    </div>
                    <div>
                        <label for="bio_extended" class="field-label">Extended biography (100–150 words)</label>
                        <textarea id="bio_extended" name="bio_extended" rows="5" class="field-input">{{ old('bio_extended', $profile->bio_extended) }}</textarea>
                    </div>
                    <div>
                        <label for="bio_full" class="field-label">Full biography (250–400 words)</label>
                        <textarea id="bio_full" name="bio_full" rows="10" class="field-input">{{ old('bio_full', $profile->bio_full) }}</textarea>
                    </div>
                    <div>
                        <label for="research_summary" class="field-label">Research summary</label>
                        <textarea id="research_summary" name="research_summary" rows="2" class="field-input">{{ old('research_summary', $profile->research_summary) }}</textarea>
                    </div>
                </div>
            </div>
        </div>

        <aside class="grid content-start gap-4">
            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Publication status</p>

                <label for="status" class="field-label mt-3">Status</label>
                <select id="status" name="status" class="field-input">
                    @foreach ($statuses as $value => $label)
                        <option value="{{ $value }}" @selected(old('status', $profile->status?->value) === $value)>{{ $label }}</option>
                    @endforeach
                </select>

                <button type="submit" class="btn btn-primary mt-4 w-full">Save profile</button>
            </div>

            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Documents</p>

                <div class="mt-3 grid gap-3">
                    <div>
                        <label for="photo" class="field-label">Portrait image</label>

                        @if ($profile->photo_path)
                            <div class="mb-2 flex items-center gap-3">
                                <img
                                    src="{{ asset('storage/'.$profile->photo_path) }}"
                                    alt=""
                                    class="size-16 rounded-lg border border-rule object-cover"
                                >
                                <label class="flex items-center gap-2 text-xs text-slate">
                                    <input type="checkbox" name="remove_photo" value="1" class="size-4 rounded border-rule">
                                    Remove
                                </label>
                            </div>
                        @endif

                        <input id="photo" name="photo" type="file" accept="image/jpeg,image/png,image/webp" class="field-input !py-2">
                        <p class="mt-1 text-xs text-slate">JPG, PNG, or WebP up to 8 MB. The portrait is shown at 4:5.</p>
                    </div>

                    <div>
                        <label for="cv" class="field-label">CV document</label>

                        @if ($profile->cv_path)
                            <div class="mb-2 flex items-center gap-3">
                                <a href="{{ asset('storage/'.$profile->cv_path) }}" target="_blank" rel="noopener" class="link-inline text-xs">
                                    Current CV
                                </a>
                                <label class="flex items-center gap-2 text-xs text-slate">
                                    <input type="checkbox" name="remove_cv" value="1" class="size-4 rounded border-rule">
                                    Remove
                                </label>
                            </div>
                        @endif

                        <input id="cv" name="cv" type="file" accept="application/pdf" class="field-input !py-2">
                        <p class="mt-1 text-xs text-slate">PDF up to 20 MB.</p>
                    </div>

                    <div>
                        <label for="cv_version" class="field-label">CV version label</label>
                        <input id="cv_version" name="cv_version" type="text" value="{{ old('cv_version', $profile->cv_version) }}" class="field-input">
                    </div>

                    <div>
                        <label for="cv_updated_at" class="field-label">CV updated</label>
                        <input id="cv_updated_at" name="cv_updated_at" type="date" value="{{ old('cv_updated_at', $profile->cv_updated_at?->format('Y-m-d')) }}" class="field-input">
                    </div>
                </div>
            </div>

            <div class="admin-card p-5">
                <p class="font-mono text-[0.62rem] uppercase tracking-[0.12em] text-slate">Scholarly identifiers</p>

                <div class="mt-3 grid gap-3">
                    @foreach ([
                        ['orcid', 'ORCID'],
                        ['google_scholar_url', 'Google Scholar URL'],
                        ['linkedin_url', 'LinkedIn URL'],
                    ] as [$field, $label])
                        <div>
                            <label for="{{ $field }}" class="field-label">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" type="text" value="{{ old($field, $profile->{$field}) }}" class="field-input">
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </form>
</x-layouts.admin>
