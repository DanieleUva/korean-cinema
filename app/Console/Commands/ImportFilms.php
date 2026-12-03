<?php

namespace App\Console\Commands;

use App\Models\Film;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class ImportFilms extends Command
{
    protected $signature = 'films:import';

    protected $description = 'Importa i film coreani da TMDB nel database';

    protected array $films = [
        ['title' => 'Joint Security Area', 'year' => 2000, 'director' => 'Park Chan-wook'],
        ['title' => 'Sympathy for Mr. Vengeance', 'year' => 2002, 'director' => 'Park Chan-wook'],
        ['title' => 'Oldboy', 'year' => 2003, 'director' => 'Park Chan-wook'],
        ['title' => 'Lady Vengeance', 'year' => 2005, 'director' => 'Park Chan-wook'],
        ['title' => 'Thirst', 'year' => 2009, 'director' => 'Park Chan-wook'],
        ['title' => 'The Handmaiden', 'year' => 2016, 'director' => 'Park Chan-wook'],
        ['title' => 'Decision to Leave', 'year' => 2022, 'director' => 'Park Chan-wook'],
        ['title' => 'Memories of Murder', 'year' => 2003, 'director' => 'Bong Joon-ho'],
        ['title' => 'The Host', 'year' => 2006, 'director' => 'Bong Joon-ho'],
        ['title' => 'Mother', 'year' => 2009, 'director' => 'Bong Joon-ho'],
        ['title' => 'Snowpiercer', 'year' => 2013, 'director' => 'Bong Joon-ho'],
        ['title' => 'Okja', 'year' => 2017, 'director' => 'Bong Joon-ho'],
        ['title' => 'Parasite', 'year' => 2019, 'director' => 'Bong Joon-ho'],
        ['title' => 'A Tale of Two Sisters', 'year' => 2003, 'director' => 'Kim Jee-woon'],
        ['title' => 'I Saw the Devil', 'year' => 2010, 'director' => 'Kim Jee-woon'],
        ['title' => 'Poetry', 'year' => 2010, 'director' => 'Lee Chang-dong'],
        ['title' => 'The Wailing', 'year' => 2016, 'director' => 'Na Hong-jin'],
        ['title' => 'Train to Busan', 'year' => 2016, 'director' => 'Yeon Sang-ho'],
        ['title' => 'Burning', 'year' => 2018, 'director' => 'Lee Chang-dong'],
        ['title' => 'The Chaser', 'year' => 2008, 'director' => 'Na Hong-jin'],
        ['title' => 'A Bittersweet Life', 'year' => 2005, 'director' => 'Kim Jee-woon'],
        ['title' => 'The Man from Nowhere', 'year' => 2010, 'director' => 'Lee Jeong-beom'],
        ['title' => 'Exhuma', 'year' => 2024, 'director' => 'Jang Jae-hyun'],
        ['title' => 'Secret Sunshine', 'year' => 2007, 'director' => 'Lee Chang-dong'],
        ['title' => 'The Yellow Sea', 'year' => 2010, 'director' => 'Na Hong-jin'],
        ['title' => 'The Call', 'year' => 2020, 'director' => 'Lee Chung-hyun'],
        ['title' => 'Spring, Summer, Fall, Winter... and Spring', 'year' => 2003, 'director' => 'Kim Ki-duk'],
        ['title' => 'A Taxi Driver', 'year' => 2017, 'director' => 'Jang Hoon'],
        ['title' => 'No Other Choice', 'year' => 2025, 'director' => 'Park Chan-wook'],
        ['title' => '1987: When the Day Comes', 'year' => 2017, 'director' => 'Jang Joon-hwan'],
        ['title' => 'The Attorney', 'year' => 2013, 'director' => 'Yang Woo-suk'],
        ['title' => 'Silenced', 'year' => 2011, 'director' => 'Hwang Dong-hyuk'],
        ['title' => 'Broker', 'year' => 2022, 'director' => 'Hirokazu Kore-eda'],
        ['title' => 'Oasis', 'year' => 2002, 'director' => 'Lee Chang-dong'],
        ['title' => 'Peppermint Candy', 'year' => 1999, 'director' => 'Lee Chang-dong'],
        ['title' => 'Castaway on the Moon', 'year' => 2009, 'director' => 'Lee Hae-jun'],
    ];

    public function handle(): int
    {
        $apiKey = config('services.tmdb.key');

        if (! $apiKey) {
            $this->error('Manca TMDB_API_KEY nel file .env');
            return self::FAILURE;
        }

        foreach ($this->films as $entry) {
            $result = Http::get('https://api.themoviedb.org/3/search/movie', [
                'api_key' => $apiKey,
                'query' => $entry['title'],
                'year' => $entry['year'],
                'language' => 'it-IT',
            ])->json('results.0');

            if (! $result) {
                $this->warn("Non trovato su TMDB: {$entry['title']}");
                continue;
            }

            $details = Http::get("https://api.themoviedb.org/3/movie/{$result['id']}", [
                'api_key' => $apiKey,
                'language' => 'it-IT',
            ])->json();

            $overview = $details['overview'] ?? '';

            if ($overview === '') {
                $overview = Http::get("https://api.themoviedb.org/3/movie/{$result['id']}", [
                    'api_key' => $apiKey,
                    'language' => 'en-US',
                ])->json('overview') ?? '';
            }

            Film::updateOrCreate(
                ['tmdb_id' => $details['id']],
                [
                    'title' => $details['title'],
                    'original_title' => $details['original_title'] ?? null,
                    'slug' => Str::slug($details['title'].'-'.$entry['year']),
                    'director' => $entry['director'],
                    'release_date' => $details['release_date'] ?: null,
                    'overview' => $overview,
                    'poster_path' => $details['poster_path'] ?? null,
                    'backdrop_path' => $details['backdrop_path'] ?? null,
                    'vote_average' => $details['vote_average'] ?? null,
                    'runtime' => $details['runtime'] ?? null,
                    'genres' => collect($details['genres'] ?? [])->pluck('name')->all(),
                ]
            );

            $this->info("Importato: {$details['title']}");
        }

        $this->info('Import completato!');
        return self::SUCCESS;
    }
}