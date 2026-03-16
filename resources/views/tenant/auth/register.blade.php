<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-md mx-auto py-16 px-6">
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h1 class="text-xl font-semibold">Create account</h1>
            <p class="text-sm text-gray-600 mt-1">Register a staff user for this tenant.</p>

            <form method="POST" action="{{ route('tenant.register.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium" for="name">Name</label>
                    <input id="name" name="name" value="{{ old('name') }}" class="mt-1 w-full rounded-md border-gray-300" required autofocus>
                    @error('name')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border-gray-300" required>
                    @error('email')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium" for="password">Password</label>
                    <input id="password" name="password" type="password" class="mt-1 w-full rounded-md border-gray-300" required>
                    @error('password')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label class="block text-sm font-medium" for="password_confirmation">Confirm password</label>
                    <input id="password_confirmation" name="password_confirmation" type="password" class="mt-1 w-full rounded-md border-gray-300" required>
                </div>

                <button type="submit" class="w-full rounded-md bg-black text-white px-4 py-2 text-sm font-medium">
                    Register
                </button>

                <p class="text-sm text-gray-700 text-center">
                    Already have an account?
                    <a class="underline" href="{{ route('tenant.login') }}">Login</a>
                </p>
            </form>
        </div>
    </div>
</body>
</html>
