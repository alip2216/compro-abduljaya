<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreManualReviewRequest;
use App\Models\Review;
use App\Services\SecureImageService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = (string) $request->query('status', 'all');
        if (! in_array($statusFilter, ['all', 'pending', 'approved', 'rejected'], true)) {
            $statusFilter = 'all';
        }

        $reviews = Review::query()
            ->when($statusFilter !== 'all', static fn ($query) => $query->where('status', $statusFilter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => Review::count(),
            'pending' => Review::where('status', 'pending')->count(),
            'approved' => Review::where('status', 'approved')->count(),
            'rejected' => Review::where('status', 'rejected')->count(),
        ];

        return view('admin.reviews.index', compact('reviews', 'counts', 'statusFilter'));
    }

    public function approve(Review $review): RedirectResponse
    {
        $review->status = 'approved';
        $review->reviewed_at = now();
        $review->save();

        return back()->with('success', 'Ulasan berhasil disetujui dan ditayangkan.');
    }

    public function reject(Review $review): RedirectResponse
    {
        $review->status = 'rejected';
        $review->reviewed_at = now();
        $review->save();

        return back()->with('success', 'Ulasan ditolak dan tidak akan ditampilkan.');
    }

    public function storeManual(StoreManualReviewRequest $request, SecureImageService $imageService): RedirectResponse
    {
        $validated = $request->validated();
        $photoPath = null;

        if ($request->hasFile('photo')) {
            $photoPath = $imageService->store($request->file('photo'), 'reviews', 600);
        }

        $review = new Review([
            'customer_name' => $validated['customer_name'],
            'service_label' => $validated['service_label'] ?? null,
            'rating' => (int) $validated['rating'],
            'comment' => $validated['comment'],
            'photo_path' => $photoPath,
        ]);

        // Status moderasi ditetapkan eksplisit di controller (dikecualikan dari $fillable)
        $review->source = 'admin_manual';
        $review->status = 'approved';
        $review->reviewed_at = now();
        $review->save();

        return redirect()
            ->route('admin.reviews.index', ['status' => 'approved'])
            ->with('success', 'Testimoni manual berhasil ditambahkan dan langsung disetujui.');
    }

    public function destroy(Review $review, SecureImageService $imageService): RedirectResponse
    {
        $photoPath = $review->photo_path;
        $review->delete();

        $imageService->delete($photoPath);

        return back()->with('success', 'Ulasan berhasil dihapus permanen.');
    }
}
