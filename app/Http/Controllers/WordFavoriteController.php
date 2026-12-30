<?php

namespace App\Http\Controllers;

use App\Models\UserWordInteraction;
use App\Models\Word;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class WordFavoriteController extends Controller
{
    /**
     * Alterna el estado de favorito de una palabra para el usuario autenticado.
     */
    public function __invoke(Request $request, Word $word): JsonResponse
    {
        $user = $request->user();

        $interaction = UserWordInteraction::query()->firstOrNew([
            'user_id' => $user->id,
            'word_id' => $word->id,
        ]);

        $interaction->is_favorite = ! (bool) $interaction->is_favorite;
        $interaction->seen_at ??= now();
        $interaction->save();

        return response()->json([
            'word_id' => $word->id,
            'is_favorite' => $interaction->is_favorite,
        ]);
    }
}
