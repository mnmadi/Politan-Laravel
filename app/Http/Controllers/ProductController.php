<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ProductController extends Controller
{
    /**
     * Daftar kategori produk unit usaha kampus (selaras dengan public/app.js & design).
     *
     * @var list<string>
     */
    private const CATEGORIES = [
        'Pangan & Beras',
        'Perkebunan',
        'Pupuk & Sarana',
        'Hasil Hutan',
        'Hortikultura',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $selectedCategory = trim((string) $request->query('category', 'all'));

        $products = Product::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('name', 'like', "%{$search}%")
                        ->orWhere('category', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($selectedCategory !== '' && $selectedCategory !== 'all', function ($query) use ($selectedCategory) {
                $query->where('category', $selectedCategory);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalProducts = Product::count();
        $inStockProducts = Product::where('stock', '>', 0)->count();
        $outOfStockProducts = Product::where('stock', 0)->count();

        $categories = collect(self::CATEGORIES)
            ->merge(Product::whereNotNull('category')->distinct()->pluck('category'))
            ->unique()
            ->values()
            ->all();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => $categories,
            'search' => $search,
            'selectedCategory' => $selectedCategory,
            'totalProducts' => $totalProducts,
            'inStockProducts' => $inStockProducts,
            'outOfStockProducts' => $outOfStockProducts,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.products.create', [
            'product' => new Product,
            'categories' => self::CATEGORIES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        if ($request->hasFile('image')) {
            $validated['image'] = $this->storeProductImage($request->file('image'), $validated['name']);
        }

        $product = Product::create($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "'.$product->name.'" berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product): View
    {
        $categories = collect(self::CATEGORIES)
            ->when($product->category, fn ($c) => $c->push($product->category))
            ->unique()
            ->values()
            ->all();

        return view('admin.products.edit', [
            'product' => $product,
            'categories' => $categories,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product): RedirectResponse
    {
        $validated = $this->validateProduct($request);

        if ($request->hasFile('image')) {
            $this->deleteProductImage($product->image);
            $validated['image'] = $this->storeProductImage($request->file('image'), $validated['name']);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteProductImage($product->image);
            $validated['image'] = null;
        }

        $product->update($validated);

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "'.$product->name.'" berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product): RedirectResponse
    {
        $name = $product->name;

        $this->deleteProductImage($product->image);
        $product->delete();

        return redirect()
            ->route('admin.products.index')
            ->with('success', 'Produk "'.$name.'" berhasil dihapus dari katalog.');
    }

    /**
     * Validasi input form produk.
     *
     * @return array<string, mixed>
     */
    private function validateProduct(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['nullable', 'string', 'max:100'],
            'price' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'stock' => ['required', 'integer', 'min:0', 'max:4294967295'],
            'description' => ['nullable', 'string', 'max:5000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama produk wajib diisi.',
            'name.max' => 'Nama produk maksimal 255 karakter.',
            'category.max' => 'Kategori maksimal 100 karakter.',
            'price.required' => 'Harga produk wajib diisi.',
            'price.integer' => 'Harga harus berupa angka bulat.',
            'price.min' => 'Harga tidak boleh kurang dari 0.',
            'price.max' => 'Harga melebihi batas maksimum.',
            'stock.required' => 'Stok produk wajib diisi.',
            'stock.integer' => 'Stok harus berupa angka bulat.',
            'stock.min' => 'Stok tidak boleh kurang dari 0.',
            'stock.max' => 'Stok melebihi batas maksimum.',
            'description.max' => 'Deskripsi maksimal 5000 karakter.',
            'image.image' => 'File yang diunggah harus berupa gambar.',
            'image.mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'image.max' => 'Ukuran gambar maksimal 2048 KB (2 MB).',
        ]);
    }

    private function storeProductImage(UploadedFile $file, string $productName): string
    {
        $directory = public_path('uploads/products');
        File::ensureDirectoryExists($directory);

        $slug = Str::slug(Str::limit($productName, 40, ''));
        $prefix = $slug !== '' ? $slug : 'produk';
        $extension = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $filename = $prefix.'-'.time().'-'.Str::lower(Str::random(6)).'.'.$extension;

        $file->move($directory, $filename);

        return 'uploads/products/'.$filename;
    }

    private function deleteProductImage(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'uploads/products/')) {
            return;
        }

        $filename = basename($relativePath);
        $fullPath = public_path('uploads/products/'.$filename);

        if (File::exists($fullPath) && File::isFile($fullPath)) {
            File::delete($fullPath);
        }
    }
}
