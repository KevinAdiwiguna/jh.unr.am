<x-layouts.public title="Contact" description="Contact details for research collaboration, academic invitations, and supervision enquiries.">

    <section class="shell pt-28 md:pt-32">
        <div class="grid grid-cols-12 gap-10">
            <div class="col-span-12 lg:col-span-5">
                <p class="label-mono">Contact / collaboration</p>
                <h1 class="display-name mt-4 !text-[clamp(2.2rem,5vw,3.4rem)]">Get in touch</h1>
                <p class="prose-editorial mt-4">
                    Research collaboration, academic invitations, conference participation, and supervision
                    enquiries are welcome.
                </p>

                <dl class="mt-10 grid gap-5 border-t border-rule pt-6 text-sm">
                    <div>
                        <dt class="label-mono">Email</dt>
                        <dd class="mt-1.5">
                            <a href="mailto:{{ $profile->email ?? config('site.email') }}" class="link-inline text-[0.98rem]">
                                {{ $profile->email ?? config('site.email') }}
                            </a>
                        </dd>
                    </div>

                    <div>
                        <dt class="label-mono">Office</dt>
                        <dd class="mt-1.5 leading-relaxed text-ink-soft">{{ $profile->office_address }}</dd>
                    </div>

                    <div>
                        <dt class="label-mono">Telephone</dt>
                        <dd class="mt-1.5 font-mono text-[0.85rem] text-ink-soft">{{ $profile->office_phone }}</dd>
                    </div>

                    <div>
                        <dt class="label-mono">Fax</dt>
                        <dd class="mt-1.5 font-mono text-[0.85rem] text-ink-soft">{{ $profile->fax }}</dd>
                    </div>

                    <div>
                        <dt class="label-mono">Institution</dt>
                        <dd class="mt-1.5 leading-relaxed text-ink-soft">{{ $profile->department }},<br>{{ $profile->institution }}</dd>
                    </div>
                </dl>
            </div>

            <div class="col-span-12 lg:col-span-7">
                <div class="rounded-[var(--radius-cell)] border border-rule bg-cell p-6 md:p-8">
                    <h2 class="text-[1.25rem] font-medium tracking-tight">Send a message</h2>
                    <p class="mt-1.5 text-sm text-slate">Fields marked with an asterisk are required.</p>

                    @if (session('status'))
                        <div class="alert alert--success mt-5" role="status">
                            {{ session('status') }}
                        </div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert--warning mt-5" role="alert">
                            <p class="font-medium">The message could not be sent.</p>
                            <ul class="mt-1.5 list-inside list-disc">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('contact.store') }}" class="mt-6 grid gap-4">
                        @csrf

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="field-label">Name *</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="field-input @error('name') border-danger @enderror">
                                @error('name') <p class="field-error">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label for="email" class="field-label">Email *</label>
                                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="field-input @error('email') border-danger @enderror">
                                @error('email') <p class="field-error">{{ $message }}</p> @enderror
                            </div>
                        </div>

                        <div>
                            <label for="organization" class="field-label">Organisation</label>
                            <input id="organization" name="organization" type="text" value="{{ old('organization') }}" autocomplete="organization" class="field-input">
                            @error('organization') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="subject" class="field-label">Subject *</label>
                            <input id="subject" name="subject" type="text" value="{{ old('subject') }}" required class="field-input @error('subject') border-danger @enderror">
                            @error('subject') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div>
                            <label for="message" class="field-label">Message *</label>
                            <textarea id="message" name="message" rows="6" required class="field-input @error('message') border-danger @enderror">{{ old('message') }}</textarea>
                            @error('message') <p class="field-error">{{ $message }}</p> @enderror
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <button type="submit" class="btn btn-primary">Send message</button>
                            <p class="text-xs text-slate">Messages are delivered to the office inbox.</p>
                        </div>
                    </form>
                </div>

                <p class="mt-4 text-xs leading-relaxed text-slate">
                    Personal contact details are published only where they are already part of the public academic
                    record. Please use the institutional email for all correspondence.
                </p>
            </div>
        </div>
    </section>

</x-layouts.public>
