@extends('tenant.layout')

@section('title', 'Reviews')

@section('content')
    <div class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold tracking-tight">Reviews</h1>
                <p class="text-sm text-slate-600 mt-1">Latest reviews for this tenant.</p>
            </div>
            <a href="{{ route('tenant.integrations.index') }}" class="inline-flex items-center rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">Integrations</a>
        </div>
    </div>

    <div class="mt-6 bg-white border border-slate-200 rounded-xl overflow-hidden shadow-sm">
        <table class="min-w-full text-sm">
            <thead class="bg-slate-50 text-slate-600">
                <tr>
                    <th class="text-left font-medium px-4 py-3">Platform</th>
                    <th class="text-left font-medium px-4 py-3">Location</th>
                    <th class="text-left font-medium px-4 py-3">Rating</th>
                    <th class="text-left font-medium px-4 py-3">Author</th>
                    <th class="text-left font-medium px-4 py-3">Reviewed</th>
                    <th class="text-left font-medium px-4 py-3">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach ($reviews as $review)
                    <tr class="hover:bg-slate-50/50">
                        <td class="px-4 py-3">{{ $review->platform }}</td>
                        <td class="px-4 py-3">{{ $review->location?->name }}</td>
                        <td class="px-4 py-3">{{ $review->rating ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $review->author_name ?? '-' }}</td>
                        <td class="px-4 py-3">{{ optional($review->reviewed_at)->format('Y-m-d H:i') ?? '-' }}</td>
                        <td class="px-4 py-3">
                            @if ($review->replied_at)
                                <span class="inline-flex items-center rounded-full bg-green-50 text-green-700 px-2 py-0.5 text-xs">Replied</span>
                            @else
                                <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-700 px-2 py-0.5 text-xs">Unanswered</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a class="inline-flex items-center rounded-md bg-slate-900 text-white px-3 py-1.5 text-sm font-medium hover:bg-slate-800" href="{{ route('tenant.reviews.show', $review) }}">Open</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $reviews->links() }}
    </div>
@endsection
