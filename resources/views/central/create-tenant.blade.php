<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Create Tenant</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-gray-50 text-gray-900">
    <div class="max-w-lg mx-auto py-12 px-6">
        <div class="bg-white border border-gray-200 rounded-lg p-6">
            <h1 class="text-xl font-semibold">Create a Tenant</h1>
            <p class="text-sm text-gray-600 mt-1">Creates a tenant on <span class="font-mono">{subdomain}.127.0.0.1.nip.io</span>.</p>

            <form method="POST" action="{{ route('central.tenants.store') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label class="block text-sm font-medium" for="subdomain">Subdomain</label>
                    <input id="subdomain" name="subdomain" value="{{ old('subdomain') }}" class="mt-1 w-full rounded-md border-gray-300" placeholder="acme" required>
                    @error('subdomain')
                        <p class="text-sm text-red-600 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <button type="submit" class="inline-flex items-center justify-center rounded-md bg-black text-white px-4 py-2 text-sm font-medium">
                    Create & Go To Login
                </button>
            </form>
        </div>
    </div>
</body>
</html>
