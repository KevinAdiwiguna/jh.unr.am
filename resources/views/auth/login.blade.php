<x-layouts.auth title="Sign in">
    <form method="POST" action="{{ route('login.store') }}" class="mt-8 grid gap-5">
        @csrf

        @if ($errors->any())
            <div class="alert--warning" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <div>
            <label for="email" class="field-label">Email address</label>
            <input
                id="email"
                name="email"
                type="email"
                value="{{ old('email') }}"
                required
                autofocus
                autocomplete="username"
                class="field-input @error('email') border-[#b3261e] @enderror"
            >
            @error('email')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label for="password" class="field-label">Password</label>
            <input
                id="password"
                name="password"
                type="password"
                required
                autocomplete="current-password"
                class="field-input @error('password') border-[#b3261e] @enderror"
            >
            @error('password')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <label class="flex items-center gap-2.5 text-sm text-slate">
            <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="size-4 rounded border-rule">
            Keep me signed in on this device
        </label>

        <button type="submit" class="btn btn-primary w-full">
            Sign in
        </button>
    </form>
</x-layouts.auth>
