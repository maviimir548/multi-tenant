<?php

namespace App\Http\Controllers;

use App\Models\Review;
use Inertia\Inertia;

class TenantDashboardController extends Controller
{
    public function index()
    {
        $totalReviews = Review::query()->count();
        $unansweredReviews = Review::query()->whereNull('replied_at')->count();

        return Inertia::render('Tenant/Dashboard', [
            'totalReviews' => $totalReviews,
            'unansweredReviews' => $unansweredReviews,
        ]);
    }
}
