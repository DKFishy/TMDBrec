<?php

namespace App\Jobs;

use App\Models\Movie;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class FetchMoviesJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $language,
        public int $limit = 50    
    )
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $response = Http::withToken(config('services.tmdb.token'))
            ->get(config('services.tmdb.url') . '/movie/popular', [
                'language' => $this->language,
                'page' => 1,
            ]);

        if (! $response->successful()) {
            throw new \Exception('TMDB request failed');
        }

        $movies = collect($response->json('results'))->take($this->limit);

        foreach ($movies as $movie) {
            Movie::updateOrCreate(
                [
                    'tmdb_id' => $movie['id'],
                    'language' => $this->language,
                ],
                [
                    'title' => $movie['title'],
                    'overview' => $movie['overview'],
                    'release_date' => $movie['release_date'] ?? null,
                    'genre_ids' => json_encode($movie['genre_ids'] ?? []),
                ]
            );
        }
    }
}
