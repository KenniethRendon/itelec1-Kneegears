<?php

namespace App\Http\Controllers;

use App\Models\MenuItem;

class PageController extends Controller
{
    public function home()
    {
        $featured = MenuItem::with('category')
            ->where('is_available', true)
            ->inRandomOrder()
            ->take(4)
            ->get();

        return view('home', compact('featured'));
    }

    public function about()
    {
        return view('about');
    }
}
