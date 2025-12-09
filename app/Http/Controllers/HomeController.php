<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $products = Product::limit(4)->get();
        return view('pages.index', compact('products'));
    }

    public function kategori()
    {
        $categories = [
            ['name' => 'Fashion', 'icon' => '👕', 'count' => 1234],
            ['name' => 'Elektronik', 'icon' => '📱', 'count' => 856],
            ['name' => 'Rumah Tangga', 'icon' => '🏠', 'count' => 2145],
            ['name' => 'Kecantikan', 'icon' => '💄', 'count' => 967],
            ['name' => 'Olahraga', 'icon' => '⚽', 'count' => 543],
            ['name' => 'Buku', 'icon' => '📚', 'count' => 1876],
            ['name' => 'Gaming', 'icon' => '🎮', 'count' => 432],
            ['name' => 'Makanan', 'icon' => '🍔', 'count' => 789],
        ];

        return view('pages.kategori', compact('categories'));
    }

    public function promo()
    {
        $products = Product::where('is_promo', true)->get();
        return view('pages.promo', compact('products'));
    }

    public function tentang()
    {
        return view('pages.tentang');
    }

    public function keranjang()
    {
        return view('pages.keranjang');
    }

    public function login()
    {
        return view('pages.login');
    }
}
