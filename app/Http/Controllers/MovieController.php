<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Movie;

class MovieController extends Controller
{
    public function index(Request $request)
    {
        // Default language
        $language = $request->header('Accept-Language', 'en-US');

        $movies = Movie::where('language', $language)
                        ->paginate(10);

        return response()->json($movies);
    }
}
