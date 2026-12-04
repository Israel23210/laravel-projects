<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StorefrontController extends Controller
{
    public function index(Request $request): View
    {
        return view('shop.index', [
            'productsByCategory' => Product::query()->orderBy('id')->get()->groupBy('category'),
            'cartCount' => array_sum($request->session()->get('cart', [])),
        ]);
    }
}
