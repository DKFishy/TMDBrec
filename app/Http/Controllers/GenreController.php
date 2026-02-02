<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Genre;

class GenreController extends Controller
{
    public function index(Request $request)
    {
        // Default language
        $language = $request->header('Accept-Language', 'en-US');

        $genres = Genre::where('language', $language);

        return response()->json($genres);
    }
}
