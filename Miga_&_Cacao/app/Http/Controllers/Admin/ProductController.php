<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\Category;
use App\Models\Product;
use App\Services\BcvExchangeRate;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function __construct(private readonly BcvExchangeRate $bcvRate) {}

    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $categoryFilter = trim((string) $request->query('category', ''));

        $products = Product::query()
            ->with('category')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                    ->orWhere('short_description', 'like', "%{$search}%");
            }))
            ->when($categoryFilter !== '', fn ($query) => $query->where('category_id', $categoryFilter))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'search' => $search,
            'categoryFilter' => $categoryFilter,
            'categories' => $this->allCategories(),
            'bcvRate' => $this->bcvRate->current(),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product([
                'type' => Product::TYPE_INSUMO,
                'stock' => 0,
                'is_active' => true,
                'is_featured' => false,
                'sort_order' => 0,
            ]),
            'categories' => $this->allCategories(),
            'productTypes' => Product::TYPES,
        ]);
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $product = Product::create([
            'category_id' => $validated['category_id'],
            ...$this->catalogFields($validated),
            'name' => $validated['name'],
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $request->file('image')?->store('products', 'public'),
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Producto «{$product->name}» creado correctamente.");
    }

    public function edit(Product $product): View
    {
        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $this->allCategories(),
            'productTypes' => Product::TYPES,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $validated = $request->validated();

        $image = $product->image;

        if ($request->hasFile('image')) {
            Category::deleteStoredImage($product->image);
            $image = $request->file('image')->store('products', 'public');
        } elseif ($request->boolean('remove_image')) {
            Category::deleteStoredImage($product->image);
            $image = null;
        }

        $product->update([
            'category_id' => $validated['category_id'],
            ...$this->catalogFields($validated, $product),
            'name' => $validated['name'],
            'short_description' => $validated['short_description'] ?? null,
            'description' => $validated['description'] ?? null,
            'price' => $validated['price'],
            'image' => $image,
            'is_featured' => $request->boolean('is_featured'),
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $validated['sort_order'] ?? 0,
        ]);

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Producto «{$product->name}» actualizado correctamente.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        $productName = $product->name;
        Category::deleteStoredImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', "Producto «{$productName}» eliminado correctamente.");
    }

    /**
     * @param  array<string, mixed>  $validated
     * @return array{type: string, unit: ?string, stock: ?int}
     */
    private function catalogFields(array $validated, ?Product $product = null): array
    {
        $type = $validated['type'] ?? $product?->type ?? Product::TYPE_INSUMO;
        $unit = trim((string) ($validated['unit'] ?? ''));

        $stock = null;

        if ($type === Product::TYPE_INSUMO) {
            $stock = array_key_exists('stock', $validated)
                ? (int) ($validated['stock'] ?? 0)
                : (int) ($product?->stock ?? 0);
        }

        return [
            'type' => $type,
            'unit' => $unit !== '' ? $unit : null,
            'stock' => $stock,
        ];
    }

    /**
     * @return Collection<int, Category>
     */
    private function allCategories(): Collection
    {
        return Category::query()
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }
}
