<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Serie;

class SerieController extends Controller
{
    public function index(Request $request)
    {
        // Default language
        $language = $request->header('Accept-Language', 'en-US');

        $series = Serie::where('language', $language)
                        ->paginate(10); 
                        
        return response()->json($series);
    }
}
