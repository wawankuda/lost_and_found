<?php

namespace App\Http\Controllers;

use App\Models\Item;

class HomeController extends Controller
{
    public function index()
    {
        $latestItems = Item::latest('reported_date')->latest('id')->take(3)->get();

        return view('home', compact('latestItems'));
    }

    public function tentang()
    {
        return view('tentang');
    }
}
