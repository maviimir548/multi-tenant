<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\ReviewReply;
use App\Services\AiReplyGenerator;
use Illuminate\Http\Request;

class ReviewReplySuggestionController extends Controller
{
    public function store(Request $request, Review $review, AiReplyGenerator $generator)
    {
        $validated = $request->validate([
            'tone' => ['nullable', 'string', 'max:50'],
        ]);

        $review->loadMissing('location');

        $body = $generator->generateDraftReply($review, $validated['tone'] ?? null);

        $reply = new ReviewReply();
        $reply->review()->associate($review);
        $reply->body = $body;
        $reply->status = 'draft';
        $reply->save();

        return response()->json($reply, 201);
    }
}
