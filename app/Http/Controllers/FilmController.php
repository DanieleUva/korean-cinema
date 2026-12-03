<?php

namespace App\Http\Controllers;

use App\Models\Film;

class FilmController extends Controller
{
    public function index()
    {
        $parkChanWook = Film::where('director', 'Park Chan-wook')
            ->orderBy('release_date')
            ->get();

        $bongJoonHo = Film::where('director', 'Bong Joon-ho')
            ->orderBy('release_date')
            ->get();

        $altri = Film::whereNotIn('director', ['Park Chan-wook', 'Bong Joon-ho'])
            ->orderByDesc('vote_average')
            ->get();

        $heroFilm = $bongJoonHo->firstWhere('title', 'Parasite') ?? $parkChanWook->first();

        return view('films.index', compact('parkChanWook', 'bongJoonHo', 'altri', 'heroFilm'));
    }
}