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
     * Menampilkan ringkasan statistik awal dashboard admin.
     */
    public function index(): View
    {
        $stats = [
            'services_total' => Service::count(),
            'services_active' => Service::active()->count(),
            'projects_total' => Project::count(),
            'projects_published' => Project::published()->count(),
            'reviews_approved' => Review::approved()->count(),
            'reviews_pending' => Review::pending()->count(),
            'faqs_active' => Faq::active()->count(),
            'faqs_total' => Faq::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
