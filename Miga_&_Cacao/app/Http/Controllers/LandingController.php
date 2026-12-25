<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\BcvExchangeRate;
use App\Support\StoreAddress;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __construct(
        private readonly BcvExchangeRate $bcvRate,
        private readonly StoreAddress $storeAddress,
    ) {}

    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(4)
            ->get();

        $featuredProducts = Product::query()
            ->with('category')
            ->where('is_active', true)
            ->where('is_featured', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(8)
            ->get();

        return view('landing.index', [
            'categories' => $categories,
            'featuredProducts' => $featuredProducts,
            'bcvRate' => $this->bcvRate->current(),
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }
}
