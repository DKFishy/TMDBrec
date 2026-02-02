<?php

namespace App\Jobs;

use App\Models\Genre;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Http;

class FetchGenresJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public string $language,
        public string $type,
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
            ->get(config('services.tmdb.url') . "/genre/{$this->type}/list", [
                'language' => $this->language,
            ]);

        if (! $response->successful()) {
            throw new \Exception('TMDB genre fetch failed');
        }
        
        \Log::info('TMDB genres raw response', [
          'type' => $this->type,
          'lang' => $this->language,
          'status' => $response->status(),
          'body' => $response->body(),
        ]);

        $genres = $response->json('genres');

        foreach ($genres as $genre) {
            Genre::updateOrCreate(
                [
                    'tmdb_id' => $genre['id'],
                    'language' => $this->language,
                    'type' => $this->type,
                ],
                [
                    'name' => $genre['name'],
                ]
            );
        }
    }
}