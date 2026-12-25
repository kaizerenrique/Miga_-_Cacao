<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Seeder;

class CatalogSeeder extends Seeder
{
    /**
     * Seed the initial store categories and products.
     *
     * Uses firstOrCreate by slug so it is safe to run on every deployment
     * without overwriting changes made from the admin panel.
     */
    public function run(): void
    {
        $categories = [
            'insumos-para-reposteria' => [
                'name' => 'Insumos para repostería',
                'description' => 'Harinas, endulzantes, leudantes y bases para tus recetas.',
                'image' => 'images/landing/category-insumos.jpg',
                'sort_order' => 1,
            ],
            'chocolates-y-coberturas' => [
                'name' => 'Chocolates y coberturas',
                'description' => 'Chocolate real, coberturas y cacao para acabados intensos.',
                'image' => 'images/landing/category-chocolate.jpg',
                'sort_order' => 2,
            ],
            'decoracion-y-detalles' => [
                'name' => 'Decoración y detalles',
                'description' => 'Chispas, mangas, moldes y acabados para dar personalidad.',
                'image' => 'images/landing/category-decoracion.jpg',
                'sort_order' => 3,
            ],
            'postres-por-encargo' => [
                'name' => 'Postres por encargo',
                'description' => 'Pasteles, tartas y postres hechos a medida para cada ocasión.',
                'image' => 'images/landing/category-postres.jpg',
                'sort_order' => 4,
            ],
        ];

        $categoriesBySlug = [];

        foreach ($categories as $slug => $data) {
            $categoriesBySlug[$slug] = Category::query()->firstOrCreate(
                ['slug' => $slug],
                $data + ['is_active' => true],
            );
        }

        $products = [
            [
                'slug' => 'cupcakes-artesanales',
                'category' => 'postres-por-encargo',
                'name' => 'Cupcakes artesanales',
                'short_description' => 'Bizcocho húmedo de cacao con buttercream y toppings a elección.',
                'type' => 'por_encargo',
                'price' => 12.00,
                'unit' => '6 unidades',
                'stock' => null,
                'image' => 'images/landing/product-cupcakes.jpg',
                'is_featured' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'galletas-de-mantequilla',
                'category' => 'postres-por-encargo',
                'name' => 'Galletas de mantequilla',
                'short_description' => 'Crujientes por fuera y tiernas por dentro, horneadas en pequeños lotes.',
                'type' => 'por_encargo',
                'price' => 8.00,
                'unit' => '12 unidades',
                'stock' => null,
                'image' => 'images/landing/product-galletas.jpg',
                'is_featured' => true,
                'sort_order' => 2,
            ],
            [
                'slug' => 'brownies-de-cacao-intenso',
                'category' => 'postres-por-encargo',
                'name' => 'Brownies de cacao intenso',
                'short_description' => 'Chocolate profundo y centro fundente, ideales para compartir.',
                'type' => 'por_encargo',
                'price' => 10.00,
                'unit' => '9 porciones',
                'stock' => null,
                'image' => 'images/landing/product-brownies.jpg',
                'is_featured' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'cheesecake-de-frutos-rojos',
                'category' => 'postres-por-encargo',
                'name' => 'Cheesecake de frutos rojos',
                'short_description' => 'Base crocante, crema sedosa y un toque frutal que equilibra.',
                'type' => 'por_encargo',
                'price' => 22.00,
                'unit' => '12 porciones',
                'stock' => null,
                'image' => 'images/landing/product-cheesecake.jpg',
                'is_featured' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'harina-de-trigo-1kg',
                'category' => 'insumos-para-reposteria',
                'name' => 'Harina de trigo 1 kg',
                'short_description' => 'Harina todo uso ideal para bizcochos, panes y galletas.',
                'type' => 'insumo',
                'price' => 1.50,
                'unit' => '1 kg',
                'stock' => 24,
                'image' => null,
                'is_featured' => false,
                'sort_order' => 5,
            ],
            [
                'slug' => 'chocolate-de-cobertura-500g',
                'category' => 'chocolates-y-coberturas',
                'name' => 'Chocolate de cobertura 500 g',
                'short_description' => 'Cobertura de chocolate semiamargo para baños y rellenos.',
                'type' => 'insumo',
                'price' => 4.50,
                'unit' => '500 g',
                'stock' => 15,
                'image' => null,
                'is_featured' => false,
                'sort_order' => 6,
            ],
            [
                'slug' => 'chispas-de-chocolate-250g',
                'category' => 'decoracion-y-detalles',
                'name' => 'Chispas de chocolate 250 g',
                'short_description' => 'Chispas para decorar galletas, cupcakes y postres.',
                'type' => 'insumo',
                'price' => 2.75,
                'unit' => '250 g',
                'stock' => 30,
                'image' => null,
                'is_featured' => false,
                'sort_order' => 7,
            ],
        ];

        foreach ($products as $product) {
            $category = $categoriesBySlug[$product['category']] ?? null;

            if (! $category) {
                continue;
            }

            Product::query()->firstOrCreate(
                ['slug' => $product['slug']],
                [
                    'category_id' => $category->id,
                    'name' => $product['name'],
                    'short_description' => $product['short_description'],
                    'type' => $product['type'],
                    'price' => $product['price'],
                    'unit' => $product['unit'],
                    'stock' => $product['stock'],
                    'image' => $product['image'],
                    'is_featured' => $product['is_featured'],
                    'is_active' => true,
                    'sort_order' => $product['sort_order'],
                ],
            );
        }
    }
}
