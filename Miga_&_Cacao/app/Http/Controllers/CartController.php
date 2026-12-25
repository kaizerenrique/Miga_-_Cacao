<?php

namespace App\Http\Controllers;

use App\Support\StoreAddress;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly StoreAddress $storeAddress) {}

    public function index(): View
    {
        return view('cart.index', [
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }
}
