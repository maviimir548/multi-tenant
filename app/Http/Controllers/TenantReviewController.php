<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Inertia\Inertia;

class TenantReviewController extends Controller
{
    public function index()
    {
        $reviews = Review::query()
            ->with(['location', 'replies'])
            ->orderByDesc('reviewed_at')
            ->orderByDesc('id')
            ->paginate(20);

        return Inertia::render('Tenant/Reviews/Index', [
            'reviews' => $reviews,
        ]);
    }

    public function show(Review $review)
    {
        $review->load(['location', 'reviewProfile', 'replies']);

        return Inertia::render('Tenant/Reviews/Show', [
            'review' => $review,
        ]);
    }
}
