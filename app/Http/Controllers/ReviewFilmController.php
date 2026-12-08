<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/**
 * Отзывы к фильмам: просмотр, одобрение, удаление.
 */
class ReviewFilmController extends Controller
{
    /**
     * Список всех отзывов или отзывов выбранного фильма.
     * ?status=pending (на модерации) | approved (одобренные)
     */
    public function index(Request $request, ?Film $film = null): View
    {
        $status = $request->query('status');

        $reviews = Review::with(['film', 'user'])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->when($status === 'pending', fn ($q) => $q->where('is_approved', 0))
            ->when($status === 'approved', fn ($q) => $q->where('is_approved', 1))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.reviews.index', compact('reviews', 'film', 'status'));
    }

    /** Одобрение отзыва */
    public function approved(Review $review): RedirectResponse
    {
        $review->update(['is_approved' => 1]);

        return back()->with('success', "Отзыв #{$review->id} одобрен.");
    }

    /** Удаление отзыва (мягкое) */
    public function destroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', "Отзыв #{$review->id} удалён.");
    }
}
