<?php

namespace App\Http\Controllers;

use App\Models\Game;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $category = (string) $request->query('category', 'all');

        $query = Game::query();

        if ($category !== '' && strtolower($category) !== 'all') {
            $query->whereRaw('LOWER(category) = ?', [strtolower($category)]);
        }

        if ($search !== '') {
            $like = '%' . strtolower($search) . '%';
            $query->where(function ($q) use ($like) {
                $q->whereRaw('LOWER(title) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(`desc`) LIKE ?', [$like])
                    ->orWhereRaw('LOWER(platform) LIKE ?', [$like]);
            });
        }

        $items = $query->orderBy('id')->get();
        $wishlistIds = session('wishlist', []);

        return view('playshelf.catalog', [
            'items' => $items,
            'search' => $search,
            'category' => $category,
            'wishlistIds' => $wishlistIds,
        ]);
    }

    public function show(string $slug)
    {
        $item = Game::where('slug', $slug)->firstOrFail();
        $wishlistIds = session('wishlist', []);

        return view('playshelf.detail', [
            'item' => $item,
            'inWishlist' => in_array($item->id, $wishlistIds),
        ]);
    }
}