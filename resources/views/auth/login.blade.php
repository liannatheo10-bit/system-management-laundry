<x-guest-layout>

    <h4 class="text-center mb-4 fw-semibold">LOGIN</h4>

    <form method="POST" action="{{ route('login') }}">
        @csrf

        {{-- EMAIL --}}
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-person text-secondary"></i>
                </span>
                <input type="email"
                       name="email"
                       class="form-control"
                       placeholder="Email"
                       value="{{ old('email') }}"
                       required
                       autofocus>
            </div>
            <x-input-error :messages="$errors->get('email')" class="mt-1" />
        </div>

        {{-- PASSWORD --}}
        <div class="mb-3">
            <div class="input-group">
                <span class="input-group-text bg-white">
                    <i class="bi bi-lock text-secondary"></i>
                </span>
                <input type="password"
                       name="password"
                       class="form-control"
                       placeholder="Password"
                       required>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-1" />
        </div>

        
        <div class="d-flex justify-content-center mt-3">
        <button type="submit" class="btn btn-primary w-50">
            Login
        </button>
        </div>
    </form>

</x-guest-layout>
