<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ReviewReply;
use Illuminate\Http\Request;

class ReviewReplyController extends Controller
{
    public function store(Request $request, Review $review)
    {
        $validated = $request->validate([
            'body' => ['required', 'string'],
        ]);

        $reply = new ReviewReply();
        $reply->review()->associate($review);
        $reply->body = $validated['body'];
        $reply->status = 'draft';
        $reply->save();

        return response()->json($reply, 201);
    }

    public function update(Request $request, Review $review, ReviewReply $reply)
    {
        if ($reply->review_id !== $review->id) {
            abort(404);
        }

        $validated = $request->validate([
            'body' => ['sometimes', 'required', 'string'],
            'status' => ['sometimes', 'required', 'string', 'max:32'],
        ]);

        $reply->fill($validated);
        $reply->save();

        if ($reply->status === 'posted' && $review->replied_at === null) {
            $review->replied_at = now();
            $review->save();
        }

        return response()->json($reply);
    }
}
