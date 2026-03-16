@extends('tenant.layout')

@section('title', 'Dashboard')

@section('content')
    <div class="rounded-2xl bg-gradient-to-r from-slate-900 to-slate-800 text-white p-6 sm:p-8 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl sm:text-3xl font-semibold tracking-tight">Dashboard</h1>
                <p class="text-sm text-slate-200 mt-2">Tenant: <span class="font-mono">{{ tenant('id') }}</span></p>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('tenant.reviews.index') }}" class="inline-flex items-center rounded-md bg-white text-slate-900 px-4 py-2 text-sm font-semibold hover:bg-slate-100">View Reviews</a>
                <a href="{{ route('tenant.integrations.index') }}" class="inline-flex items-center rounded-md bg-white/10 px-4 py-2 text-sm font-semibold text-white hover:bg-white/15">Integrations</a>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-6">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-600">Total reviews</div>
            <div class="text-3xl font-semibold mt-2 tracking-tight">{{ $totalReviews }}</div>
            <div class="text-xs text-slate-500 mt-2">All platforms combined</div>
        </div>
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="text-sm text-slate-600">Unanswered reviews</div>
            <div class="text-3xl font-semibold mt-2 tracking-tight">{{ $unansweredReviews }}</div>
            <div class="text-xs text-slate-500 mt-2">Focus on these first</div>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 lg:grid-cols-3 gap-4">
        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm lg:col-span-2">
            <div class="flex items-start justify-between gap-4">
                <div>
                    <div class="font-semibold tracking-tight">Connect your platforms</div>
                    <div class="text-sm text-slate-600 mt-1">Integrations will import reviews automatically into this tenant.</div>
                </div>
                <a href="{{ route('tenant.integrations.index') }}" class="shrink-0 inline-flex items-center rounded-md border border-slate-300 bg-white px-3 py-2 text-sm font-medium hover:bg-slate-50">Manage</a>
            </div>
            <div class="mt-4 grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Google Business Profile</div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Yelp</div>
                <div class="rounded-lg border border-slate-200 bg-slate-50 px-3 py-2">Facebook</div>
            </div>
        </div>

        <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="font-semibold tracking-tight">Next steps</div>
            <div class="mt-3 text-sm text-slate-600">
                Create a location, import reviews, then generate AI reply drafts.
            </div>
            <div class="mt-4">
                <a href="{{ route('tenant.reviews.index') }}" class="inline-flex items-center rounded-md bg-slate-900 text-white px-4 py-2 text-sm font-semibold hover:bg-slate-800">Open Reviews</a>
            </div>
        </div>
    </div>
@endsection
