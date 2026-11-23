<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class WishlistController extends Controller
{
    public function index()
    {
        $ids = session('wishlist', []);
        $games = empty($ids)
            ? collect()
            : Game::whereIn('id', $ids)->orderBy('id')->get();

        return view('playshelf.wishlist', [
            'games' => $games,
        ]);
    }

    public function toggle(Request $request, Game $game)
    {
        $wishlist = session('wishlist', []);

        if (in_array($game->id, $wishlist)) {
            $wishlist = array_values(array_diff($wishlist, [$game->id]));
            $message = "'{$game->title}' dihapus dari Wishlist.";
        } else {
            $wishlist[] = $game->id;
            $wishlist = array_values(array_unique($wishlist));
            $message = "'{$game->title}' ditambahkan ke Wishlist.";
        }

        session(['wishlist' => $wishlist]);

        return back()->with('status', $message);
    }
}