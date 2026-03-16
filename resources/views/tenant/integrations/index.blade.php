@extends('tenant.layout')

@section('title', 'Integrations')

@section('content')
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Integrations</h1>
                <p class="text-sm text-slate-600 mt-1">Connect review platforms to automatically import reviews.</p>
            </div>

            <a href="{{ route('tenant.dashboard') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">Back</a>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="font-medium">Google Business Profile</div>
                <span class="inline-flex items-center rounded-full bg-gray-100 text-gray-700 px-2 py-0.5 text-xs">Coming soon</span>
            </div>
            <p class="text-sm text-slate-600 mt-3">OAuth connection, locations sync, and review import.</p>
            <button type="button" disabled class="mt-4 w-full rounded-md bg-gray-200 text-gray-600 px-4 py-2 text-sm font-medium cursor-not-allowed">Connect</button>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="font-medium">Yelp</div>
                <span class="inline-flex items-center rounded-full bg-gray-100 text-gray-700 px-2 py-0.5 text-xs">Coming soon</span>
            </div>
            <p class="text-sm text-slate-600 mt-3">Business auth + polling/webhooks (depending on API access).</p>
            <button type="button" disabled class="mt-4 w-full rounded-md bg-gray-200 text-gray-600 px-4 py-2 text-sm font-medium cursor-not-allowed">Connect</button>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <div class="font-medium">Facebook / Instagram</div>
                <span class="inline-flex items-center rounded-full bg-gray-100 text-gray-700 px-2 py-0.5 text-xs">Coming soon</span>
            </div>
            <p class="text-sm text-slate-600 mt-3">Page connection and reviews/messages ingestion.</p>
            <button type="button" disabled class="mt-4 w-full rounded-md bg-gray-200 text-gray-600 px-4 py-2 text-sm font-medium cursor-not-allowed">Connect</button>
        </div>
    </div>

    <div class="mt-8 rounded-xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-900 shadow-sm">
        <div class="font-medium">What happens later</div>
        <div class="mt-2 text-blue-800">
            When you enable an integration, the system will store tokens securely per tenant, sync locations, and periodically pull new reviews into your tenant database.
        </div>
    </div>
@endsection
