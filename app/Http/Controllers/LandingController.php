<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(Request $request): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->where('stock', '>', 0)
            ->latest()
            ->limit(8)
            ->get();
        $latestOrder = $request->user()?->orders()->latest()->first();

        return view('home.index', compact('products', 'latestOrder'));
    }
}
