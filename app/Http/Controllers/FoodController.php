<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Food;

class FoodController extends Controller
{
    // Show add meal page
    public function index()
    {
        $foods = Food::orderBy('name')->get();
        return view('add-meal', compact('foods'));
    }

    // AJAX search
    public function search(Request $request)
    {
        $query = $request->input('query', '');

        if ($query) {
            $foods = Food::where('name', 'like', "%{$query}%")
                ->orderBy('name')
                ->get();
        } else {
            $foods = collect();
        }

        return response()->json($foods);
    }
}
