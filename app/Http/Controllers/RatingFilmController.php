<?php

namespace App\Http\Controllers;

use App\Models\Film;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/**
 * Оценки (рейтинг) фильмов: просмотр и удаление.
 */
class RatingFilmController extends Controller
{
    /** Список всех оценок или оценок выбранного фильма */
    public function index(?Film $film = null): View
    {
        $ratings = Rating::with(['film', 'user'])
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->latest()
            ->paginate(20);

        $summary = Rating::query()
            ->when($film, fn ($q) => $q->where('film_id', $film->id))
            ->selectRaw('COUNT(*) as total, AVG(ball) as average')
            ->first();

        return view('admin.ratings.index', compact('ratings', 'film', 'summary'));
    }

    /** Удаление оценки */
    public function destroy(Rating $rating): RedirectResponse
    {
        $rating->delete();

        return back()->with('success', "Оценка #{$rating->id} удалена.");
    }
}
