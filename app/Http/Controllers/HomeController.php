<?php

namespace App\Http\Controllers;

use App\Models\Game;

class HomeController extends Controller
{
    public function index()
    {
        $latestGames = Game::latest('id')->take(3)->get();
        $wishlistIds = session('wishlist', []);

        return view('playshelf.home', [
            'latestGames' => $latestGames,
            'wishlistIds' => $wishlistIds,
        ]);
    }
}