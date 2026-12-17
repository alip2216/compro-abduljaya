<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use App\Models\Project;
use App\Models\Review;
use App\Models\Service;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan KPI utama dan antrean moderasi ulasan terbaru pada dashboard admin.
     */
    public function index(): View
    {
        $approvedAverage = Review::approved()->avg('rating');

        $stats = [
            'services_total' => Service::count(),
            'services_active' => Service::active()->count(),
            'projects_total' => Project::count(),
            'projects_published' => Project::published()->count(),
            'reviews_total' => Review::count(),
            'reviews_approved' => Review::approved()->count(),
            'reviews_pending' => Review::pending()->count(),
            'reviews_avg_rating' => $approvedAverage !== null ? round((float) $approvedAverage, 1) : 0.0,
            'faqs_active' => Faq::active()->count(),
            'faqs_total' => Faq::count(),
        ];

        $pendingReviews = Review::pending()
            ->latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'pendingReviews'));
    }
}
