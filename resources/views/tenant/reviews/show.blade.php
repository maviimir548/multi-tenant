@extends('tenant.layout')

@section('title', 'Review')

@section('content')
    <div class="flex items-start justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">Review #{{ $review->id }}</h1>
            <div class="text-sm text-slate-600 mt-1">
                <span class="font-medium">{{ $review->platform }}</span>
                @if ($review->location)
                    <span class="mx-1">·</span>
                    <span>{{ $review->location->name }}</span>
                @endif
            </div>
        </div>
        <a href="{{ route('tenant.reviews.index') }}" class="rounded-md border border-slate-300 bg-white px-4 py-2 text-sm font-medium hover:bg-slate-50">Back</a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mt-6">
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div class="text-sm text-slate-600">Customer review</div>
                    <div class="text-sm">
                        @if ($review->rating)
                            <span class="font-medium">{{ $review->rating }}/5</span>
                        @endif
                    </div>
                </div>

                <div class="mt-3">
                    <div class="text-sm text-slate-600">Author</div>
                    <div class="mt-1">{{ $review->author_name ?? '-' }}</div>
                </div>

                <div class="mt-4">
                    <div class="text-sm text-slate-600">Content</div>
                    <div class="mt-1 whitespace-pre-wrap">{{ $review->content ?? '(No content)' }}</div>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="text-sm text-slate-600">Replies</div>
                        <div class="text-xs text-slate-500 mt-1">Draft replies are saved in your tenant DB.</div>
                    </div>

                    <form method="POST" action="{{ route('tenant.reviews.reply_suggestion', $review) }}" class="flex items-center gap-2">
                        @csrf
                        <input name="tone" class="rounded-md border-slate-300 bg-white text-sm px-3 py-2" placeholder="Tone (optional)">
                        <button class="rounded-md bg-slate-900 text-white px-3 py-2 text-sm font-semibold hover:bg-slate-800">Generate AI Reply</button>
                    </form>
                </div>

                <div class="mt-4 space-y-3">
                    @forelse ($review->replies as $reply)
                        <div class="rounded-lg border border-slate-200 p-4">
                            <div class="flex items-center justify-between">
                                <div class="text-xs text-slate-500">Status: <span class="font-medium">{{ $reply->status }}</span></div>
                                <div class="text-xs text-slate-500">{{ $reply->created_at?->format('Y-m-d H:i') }}</div>
                            </div>
                            <div class="mt-2 whitespace-pre-wrap">{{ $reply->body }}</div>
                        </div>
                    @empty
                        <div class="text-sm text-slate-600">No replies yet.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white border border-slate-200 rounded-xl p-5 shadow-sm">
                <div class="text-sm text-slate-600">Reply status</div>
                <div class="mt-2">
                    @if ($review->replied_at)
                        <span class="inline-flex items-center rounded-full bg-green-50 text-green-700 px-2 py-0.5 text-xs">Replied</span>
                        <div class="text-xs text-slate-500 mt-2">{{ $review->replied_at?->format('Y-m-d H:i') }}</div>
                    @else
                        <span class="inline-flex items-center rounded-full bg-amber-50 text-amber-700 px-2 py-0.5 text-xs">Unanswered</span>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
