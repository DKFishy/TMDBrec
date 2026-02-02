<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Jobs\FetchMoviesJob;
use App\Jobs\FetchSeriesJob;
use App\Jobs\FetchGenresJob;

class FetchTmdbData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'tmdb:fetch';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Fetch TMDB data and dispatch jobs';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $languages = ['en-US', 'pl-PL', 'de-DE'];  
        $types = ['movie', 'tv'];  
        
        foreach ($languages as $lang) {
            FetchMoviesJob::dispatch($lang, 50);
            FetchSeriesJob::dispatch($lang, 10);
        }
        
   

        foreach ($languages as $lang) {
            foreach ($types as $type) {
                FetchGenresJob::dispatch($lang, $type);
            }
        }
        
        $this->info('All TMDB jobs dispatched successfully.');
    }
}
