<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class HomeFeedController extends Controller
{
    /**
     * Devuelve una nueva tanda aleatoria de tarjetas para el scroll infinito de Inicio.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $excludedIds = collect(explode(',', (string) $request->query('exclude', '')))
            ->filter(fn (string $value): bool => ctype_digit($value))
            ->map(fn (string $value): int => (int) $value)
            ->unique()
            ->take(500)
            ->values();

        $words = Word::query()
            ->with('category')
            ->when($excludedIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $excludedIds->all()))
            ->inRandomOrder()
            ->limit(15)
            ->get();

        $resetCycle = false;

        if ($words->isEmpty()) {
            $resetCycle = true;
            $lastWordId = $excludedIds->last();

            $words = Word::query()
                ->with('category')
                ->when($lastWordId !== null && Word::query()->count() > 1, fn ($query) => $query->where('id', '!=', $lastWordId))
                ->inRandomOrder()
                ->limit(15)
                ->get();
        }

        $wordIds = $words->pluck('id')->all();

        $favoriteWordIds = $request->user() && $wordIds !== []
            ? $request->user()->favoriteWords()->whereIn('words.id', $wordIds)->pluck('words.id')->all()
            : [];

        $html = view('home.partials.cards', [
            'words' => $words,
            'showHint' => false,
        ])->render();

        return response()->json([
            'html' => $html,
            'word_ids' => $wordIds,
            'reset_cycle' => $resetCycle,
            'favorite_word_ids' => $favoriteWordIds,
        ]);
    }
}
