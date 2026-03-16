<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Tenant')</title>
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-900">
    <div class="bg-gradient-to-r from-slate-900 to-slate-800">
        <div class="max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('tenant.dashboard') }}" class="font-semibold tracking-tight text-white">ReviewPulse</a>

                <nav class="text-sm flex items-center gap-2">
                    <a href="{{ route('tenant.dashboard') }}" class="rounded-md px-3 py-1.5 text-slate-200 hover:bg-white/10 hover:text-white">Dashboard</a>
                    <a href="{{ route('tenant.reviews.index') }}" class="rounded-md px-3 py-1.5 text-slate-200 hover:bg-white/10 hover:text-white">Reviews</a>
                    <a href="{{ route('tenant.integrations.index') }}" class="rounded-md px-3 py-1.5 text-slate-200 hover:bg-white/10 hover:text-white">Integrations</a>
                </nav>
            </div>

            <div class="text-sm flex items-center gap-3">
                @auth
                    <span class="text-slate-200">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('tenant.logout') }}">
                        @csrf
                        <button class="rounded-md bg-white/10 px-3 py-1.5 text-white hover:bg-white/15">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>

    <main class="max-w-6xl mx-auto px-6 py-8">
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
                <div class="font-medium">Please fix the following:</div>
                <ul class="list-disc pl-5 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
