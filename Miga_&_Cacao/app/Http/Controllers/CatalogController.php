<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\BcvExchangeRate;
use App\Support\StoreAddress;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        private readonly BcvExchangeRate $bcvRate,
        private readonly StoreAddress $storeAddress,
    ) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categorySlug = trim((string) $request->query('category', ''));
        $type = trim((string) $request->query('type', ''));

        $selectedCategory = null;

        if ($categorySlug !== '') {
            $selectedCategory = Category::query()
                ->where('is_active', true)
                ->where('slug', $categorySlug)
                ->first();

            if (! $selectedCategory) {
                abort(404);
            }
        }

        if (! array_key_exists($type, Product::TYPES)) {
            $type = '';
        }

        $products = Product::query()
            ->with('category')
            ->active()
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            }))
            ->when($selectedCategory, fn ($query) => $query->where('category_id', $selectedCategory->id))
            ->when($type !== '', fn ($query) => $query->ofType($type))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(12)
            ->withQueryString();

        return view('catalog.index', [
            'products' => $products,
            'categories' => $this->activeCategories(),
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'type' => $type,
            'bcvRate' => $this->bcvRate->current(),
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }

    public function show(Product $product): View
    {
        if (! $product->is_active) {
            abort(404);
        }

        $product->load('category');

        return view('catalog.show', [
            'product' => $product,
            'relatedProducts' => $this->relatedProducts($product),
            'bcvRate' => $this->bcvRate->current(),
            'storeAddress' => $this->storeAddress->summary(),
        ]);
    }

    /**
     * @return Collection<int, Category>
     */
    private function activeCategories(): Collection
    {
        return Category::query()
            ->where('is_active', true)
            ->withCount(['products' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * @return Collection<int, Product>
     */
    private function relatedProducts(Product $product): Collection
    {
        return Product::query()
            ->with('category')
            ->active()
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->getKey())
            ->orderBy('sort_order')
            ->orderBy('name')
            ->take(4)
            ->get();
    }
}
