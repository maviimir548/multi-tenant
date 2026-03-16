<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-md mx-auto py-16 px-6">
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h1 class="text-xl font-semibold">Login</h1>
            <p class="text-sm text-gray-600 mt-1">Sign in to your tenant workspace.</p>

            <form method="POST" action="{{ route('tenant.login.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium" for="email">Email</label>
                    <input id="email" name="email" type="email" value="{{ old('email') }}" class="mt-1 w-full rounded-md border-gray-300" required autofocus>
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

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="remember" class="rounded border-gray-300">
                        Remember me
                    </label>

                    <a class="text-sm text-gray-700 hover:text-gray-900" href="{{ route('tenant.register') }}">Create account</a>
                </div>

                <button type="submit" class="w-full rounded-md bg-black text-white px-4 py-2 text-sm font-medium">
                    Sign in
                </button>
            </form>
        </div>
    </div>
</body>
</html>
