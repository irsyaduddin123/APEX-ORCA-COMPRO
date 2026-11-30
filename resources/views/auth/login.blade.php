
<x-guest-layout>

    <div class="auth-heading">
        <h2>ADMIN LOGIN</h2>
        <p>Sign in to manage APEX ORCA website.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="alert alert-success">
            {{ session('status') }}
        </div>
    @endif

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="alert alert-danger">
            Email atau password yang dimasukkan tidak valid.
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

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
                autofocus
                autocomplete="username"
            >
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
                autocomplete="current-password"
            >
        </div>

        <!-- Remember Me -->
        <div class="d-flex justify-content-between align-items-center mb-4">

            <div class="form-check">
                <input
                    id="remember_me"
                    type="checkbox"
                    class="form-check-input"
                    name="remember"
                >

                <label class="form-check-label" for="remember_me">
                    Remember me
                </label>
            </div>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="forgot-link">
                    Forgot password?
                </a>
            @endif

        </div>

        <!-- Login Button -->
        <button type="submit" class="btn btn-auth w-100">
            SIGN IN
        </button>

    </form>

</x-guest-layout>
