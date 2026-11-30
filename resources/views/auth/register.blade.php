
<x-guest-layout>

    <div class="auth-heading">
        <h2>CREATE ADMIN ACCOUNT</h2>
        <p>Create a new APEX ORCA administrator account.</p>
    </div>

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>

            <input
                id="name"
                type="text"
                name="name"
                class="form-control"
                value="{{ old('name') }}"
                placeholder="Enter your full name"
                required
                autofocus
                autocomplete="name"
            >

            @error('name')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Email -->
        <div class="mb-3">
            <label for="email" class="form-label">Email Address</label>

            <input
                id="email"
                type="email"
                name="email"
                class="form-control"
                value="{{ old('email') }}"
                placeholder="Enter your email"
                required
                autocomplete="username"
            >

            @error('email')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
            <label for="password" class="form-label">Password</label>

            <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                placeholder="Enter your password"
                required
                autocomplete="new-password"
            >

            @error('password')
                <div class="text-danger small mt-1">{{ $message }}</div>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="mb-4">
            <label for="password_confirmation" class="form-label">
                Confirm Password
            </label>

            <input
                id="password_confirmation"
                type="password"
                name="password_confirmation"
                class="form-control"
                placeholder="Confirm your password"
                required
                autocomplete="new-password"
            >
        </div>

        <!-- Button -->
        <button type="submit" class="btn btn-auth w-100">
            CREATE ACCOUNT
        </button>

    </form>

</x-guest-layout>
