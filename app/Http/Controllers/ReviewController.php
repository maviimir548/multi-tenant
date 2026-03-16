<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'location_id' => ['nullable', 'integer'],
            'platform' => ['nullable', 'string', 'max:50'],
            'unanswered' => ['nullable', 'boolean'],
        ]);

        $query = Review::query()->orderByDesc('reviewed_at')->orderByDesc('id');

        if (! empty($validated['location_id'])) {
            $query->where('location_id', $validated['location_id']);
        }

        if (! empty($validated['platform'])) {
            $query->where('platform', $validated['platform']);
        }

        if (array_key_exists('unanswered', $validated) && $validated['unanswered']) {
            $query->whereNull('replied_at');
        }

        $query->with(['location', 'replies']);

        return response()->json($query->paginate(20));
    }

    public function show(Review $review)
    {
        $review->load(['location', 'reviewProfile', 'replies']);

        return response()->json($review);
    }
}
