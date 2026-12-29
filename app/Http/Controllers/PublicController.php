<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PublicController extends Controller
{
    /**
     * Kategori default unit usaha kampus.
     *
     * @var list<string>
     */
    private const DEFAULT_CATEGORIES = [
        'Pangan & Beras',
        'Perkebunan',
        'Pupuk & Sarana',
        'Hasil Hutan',
        'Hortikultura',
    ];

    /**
     * Halaman beranda publik Portal-Politan.
     */
    public function home(): View
    {
        $totalProducts = Product::count();
        $featuredProducts = Product::query()
            ->latest()
            ->take(4)
            ->get();

        return view('home', [
            'totalProducts' => $totalProducts,
            'featuredProducts' => $featuredProducts,
        ]);
    }

    /**
     * Halaman katalog produk publik dengan pencarian, filter, dan pengurutan.
     */
    public function catalog(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('kategori', 'all'));
        $stockFilter = trim((string) $request->query('stok', 'all'));
        $sort = trim((string) $request->query('urut', 'latest'));

        $query = Product::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($selectedCategory !== '' && $selectedCategory !== 'all', function ($q) use ($selectedCategory) {
                $q->where('category', $selectedCategory);
            })
            ->when($stockFilter === 'available', fn ($q) => $q->where('stock', '>', 0))
            ->when($stockFilter === 'out', fn ($q) => $q->where('stock', 0));

        match ($sort) {
            'price-asc' => $query->orderBy('price', 'asc'),
            'price-desc' => $query->orderBy('price', 'desc'),
            'name-asc' => $query->orderBy('name', 'asc'),
            'stock-desc' => $query->orderBy('stock', 'desc'),
            default => $query->latest(),
        };

        $products = $query->paginate(12)->withQueryString();

        $totalProducts = Product::count();
        $availableProducts = Product::where('stock', '>', 0)->count();

        $categories = collect(self::DEFAULT_CATEGORIES)
            ->merge(Product::whereNotNull('category')->distinct()->pluck('category'))
            ->unique()
            ->values()
            ->all();

        $hasActiveFilter = $search !== ''
            || ($selectedCategory !== '' && $selectedCategory !== 'all')
            || ($stockFilter !== '' && $stockFilter !== 'all')
            || ($sort !== '' && $sort !== 'latest');

        return view('catalog', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'stockFilter' => $stockFilter,
            'sort' => $sort,
            'totalProducts' => $totalProducts,
            'availableProducts' => $availableProducts,
            'hasActiveFilter' => $hasActiveFilter,
        ]);
    }
}
