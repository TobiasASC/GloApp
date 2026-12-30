<?php

namespace App\Http\Controllers;

use App\Models\Word;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Muestra el feed vertical aleatorio de flashcards en Inicio.
     */
    public function __invoke(Request $request): View
    {
        $words = Word::query()
            ->with('category')
            ->inRandomOrder()
            ->limit(30)
            ->get();

        $favoriteWordIds = $request->user()
            ? $request->user()->favoriteWords()->pluck('words.id')->all()
            : [];

        return view('home.index', [
            'words' => $words,
            'favoriteWordIds' => $favoriteWordIds,
        ]);
    }
}
