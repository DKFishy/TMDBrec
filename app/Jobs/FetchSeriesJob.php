<?php

namespace App\Jobs;

use App\Models\Serie;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class FetchSeriesJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $language,
        public int $limit = 10    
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
            ->get(config('services.tmdb.url') . '/tv/popular', [
                'language' => $this->language,
                'page' => 1,
            ]);

        if (! $response->successful()) {
            throw new \Exception('TMDB request failed');
        }

        $series = collect($response->json('results'))->take($this->limit);

        foreach ($series as $serie) {
            Serie::updateOrCreate(
                [
                    'tmdb_id' => $serie['id'],
                    'language' => $this->language,
                ],
                [
                    'name' => $serie['name'],
                    'overview' => $serie['overview'],
                    'first_air_date' => $serie['first_air_date'] ?? null,
                    'genre_ids' => json_encode($serie['genre_ids'] ?? []),
                ]
            );
        }
    }
}
