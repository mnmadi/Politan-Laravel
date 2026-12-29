@extends('layouts.public')

@section('title', 'Katalog Produk — Portal-Politan')
@section('meta_description', 'Katalog produk unit usaha kampus Politeknik Pertanian — cari, filter kategori, dan lihat detail stok serta harga produk.')
@section('body_class', 'bg-light-surface-container-low')
@section('skip_label', 'Lewati ke katalog produk')

@section('content')
<main id="konten-utama" class="flex-1 bg-light-surface-container-low">
  <!-- Page Header -->
  <section class="bg-light-surface border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg py-8 md:py-10 flex flex-col gap-4">
      <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 text-label-sm font-label text-light-on-surface-variant">
        <a href="{{ route('home') }}" class="hover:text-light-primary hover:underline underline-offset-4">Beranda</a>
        <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
        <span class="text-light-primary">Katalog Produk</span>
      </nav>

      <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div class="flex flex-col gap-1.5 min-w-0">
          <h1 class="font-headline text-display-lg-mobile md:text-headline-lg text-light-on-surface">
            Katalog Produk Unit Usaha
          </h1>
          <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant max-w-prose">
            Daftar produk hasil riset dan unit usaha kampus Politeknik Pertanian berdasarkan tabel <code class="font-mono text-body-md px-1.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container">products</code>.
          </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
          <div class="px-3.5 py-2 rounded-md bg-light-surface-container-low border border-light-outline-variant flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-light-primary" aria-hidden="true">inventory_2</span>
            <span class="font-mono text-mono-md text-light-on-surface tabular-nums">{{ $totalProducts }} produk</span>
          </div>
          <div class="px-3.5 py-2 rounded-md bg-light-primary-container/60 border border-light-outline-variant flex items-center gap-2">
            <span class="material-symbols-outlined text-[18px] text-light-on-primary-container" aria-hidden="true">check_circle</span>
            <span class="font-mono text-mono-md text-light-on-primary-container tabular-nums">{{ $availableProducts }} tersedia</span>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Search, Filters & Grid -->
  <section aria-label="Daftar dan filter produk" class="max-w-7xl mx-auto px-4 sm:px-gutter-lg py-6 md:py-10 flex flex-col gap-6">
    <!-- Control Bar -->
    <form method="GET" action="{{ route('catalog') }}" class="rounded-md bg-light-surface border border-light-outline-variant p-4 md:p-5 flex flex-col gap-4">
      @if($selectedCategory !== '' && $selectedCategory !== 'all')
        <input type="hidden" name="kategori" value="{{ $selectedCategory }}">
      @endif

      <div class="grid grid-cols-1 md:grid-cols-12 gap-3">
        <!-- Search -->
        <div class="md:col-span-6 relative">
          <label for="search-input" class="sr-only">Cari nama, kategori, atau deskripsi produk</label>
          <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" aria-hidden="true">search</span>
          <input
            id="search-input"
            type="search"
            name="search"
            value="{{ $search }}"
            placeholder="Cari produk (mis. beras, kopi, kompos)..."
            autocomplete="off"
            class="w-full pl-10 pr-4 py-2.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface placeholder:text-light-on-surface-variant/70 font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
        </div>

        <!-- Stock Filter -->
        <div class="md:col-span-3">
          <label for="stock-filter" class="sr-only">Filter status stok</label>
          <select
            id="stock-filter"
            name="stok"
            onchange="this.form.submit()"
            class="w-full px-3 py-2.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="all" {{ $stockFilter === 'all' ? 'selected' : '' }}>Semua Status Stok</option>
            <option value="available" {{ $stockFilter === 'available' ? 'selected' : '' }}>Tersedia</option>
            <option value="out" {{ $stockFilter === 'out' ? 'selected' : '' }}>Habis</option>
          </select>
        </div>

        <!-- Sort -->
        <div class="md:col-span-3 flex gap-2">
          <label for="sort-select" class="sr-only">Urutkan produk</label>
          <select
            id="sort-select"
            name="urut"
            onchange="this.form.submit()"
            class="flex-1 px-3 py-2.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface font-body text-body-md focus:border-light-primary focus:ring-1 focus:ring-light-primary">
            <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Urutan: Terbaru</option>
            <option value="price-asc" {{ $sort === 'price-asc' ? 'selected' : '' }}>Harga: Terendah</option>
            <option value="price-desc" {{ $sort === 'price-desc' ? 'selected' : '' }}>Harga: Tertinggi</option>
            <option value="name-asc" {{ $sort === 'name-asc' ? 'selected' : '' }}>Nama: A&ndash;Z</option>
            <option value="stock-desc" {{ $sort === 'stock-desc' ? 'selected' : '' }}>Stok: Terbanyak</option>
          </select>
          <button
            type="submit"
            class="px-3.5 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-sm hover:bg-light-secondary transition-colors cursor-pointer shrink-0">
            Cari
          </button>
        </div>
      </div>

      <!-- Category Pills -->
      <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 pt-3 border-t border-light-outline-variant">
        <div class="flex items-center gap-2 overflow-x-auto no-scrollbar py-0.5" role="group" aria-label="Filter kategori produk">
          <a
            href="{{ route('catalog', array_filter(['search' => $search, 'stok' => $stockFilter !== 'all' ? $stockFilter : null, 'urut' => $sort !== 'latest' ? $sort : null])) }}"
            class="px-3 py-1.5 rounded-full border font-label text-label-sm whitespace-nowrap transition-colors {{ $selectedCategory === '' || $selectedCategory === 'all' ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary hover:text-light-primary' }}">
            Semua
          </a>
          @foreach($categories as $category)
            <a
              href="{{ route('catalog', array_filter(['kategori' => $category, 'search' => $search, 'stok' => $stockFilter !== 'all' ? $stockFilter : null, 'urut' => $sort !== 'latest' ? $sort : null])) }}"
              class="px-3 py-1.5 rounded-full border font-label text-label-sm whitespace-nowrap transition-colors {{ $selectedCategory === $category ? 'bg-light-primary text-light-on-primary border-light-primary' : 'bg-light-surface text-light-on-surface-variant border-light-outline-variant hover:border-light-primary hover:text-light-primary' }}">
              {{ $category }}
            </a>
          @endforeach
        </div>

        @if($hasActiveFilter)
          <a
            href="{{ route('catalog') }}"
            class="inline-flex items-center justify-center gap-1 px-3 py-1.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-low text-light-on-surface font-label text-label-sm hover:border-light-primary hover:text-light-primary transition-colors shrink-0 self-start sm:self-auto">
            <span class="material-symbols-outlined text-[16px]" aria-hidden="true">restart_alt</span>
            <span>Reset Filter</span>
          </a>
        @endif
      </div>
    </form>

    <!-- Result Counter -->
    <div class="flex items-center justify-between gap-3">
      <p class="font-body text-body-md text-light-on-surface-variant tabular-nums" aria-live="polite">
        Menampilkan <strong>{{ $products->count() }}</strong> dari <strong>{{ $products->total() }}</strong> produk
        @if($selectedCategory !== '' && $selectedCategory !== 'all')
          di kategori <strong>{{ $selectedCategory }}</strong>
        @endif
      </p>
    </div>

    <!-- Product Grid / Empty State -->
    @if($products->isEmpty())
      <div class="rounded-md bg-light-surface border border-light-outline-variant p-8 md:p-12 text-center flex flex-col items-center gap-3">
        <span class="w-14 h-14 rounded-full bg-light-secondary-container text-light-primary inline-flex items-center justify-center">
          <span class="material-symbols-outlined text-[30px]" aria-hidden="true">{{ $hasActiveFilter ? 'search_off' : 'inventory_2' }}</span>
        </span>
        @if($hasActiveFilter)
          <h2 class="font-headline text-title-lg text-light-on-surface">Produk tidak ditemukan</h2>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
            Tidak ada produk yang cocok dengan kata kunci atau filter yang dipilih. Coba ubah pencarian atau tampilkan semua kategori.
          </p>
          <a
            href="{{ route('catalog') }}"
            class="mt-1 inline-flex items-center justify-center gap-1.5 px-gutter-md py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">refresh</span>
            <span>Tampilkan Semua Produk</span>
          </a>
        @else
          <h2 class="font-headline text-title-lg text-light-on-surface">Belum ada produk tersedia</h2>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
            Produk unit usaha kampus yang ditambahkan melalui Panel Admin akan otomatis tampil pada halaman katalog ini.
          </p>
          @auth
            <a
              href="{{ route('admin.products.create') }}"
              class="mt-1 inline-flex items-center justify-center gap-1.5 px-gutter-md py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span>Tambah Produk Pertama</span>
            </a>
          @endauth
        @endif
      </div>
    @else
      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 md:gap-gutter-lg items-stretch">
        @foreach($products as $product)
          @php
            $detailPayload = [
                'id' => $product->id,
                'name' => $product->name,
                'category' => $product->category ?? '',
                'price' => $product->formatted_price,
                'stock' => $product->stock,
                'description' => $product->description ?? '',
                'image' => $product->image_url ?? '',
                'updated' => $product->updated_at?->format('d M Y') ?? '-',
            ];
          @endphp
          <article class="product-card rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden flex flex-col h-full">
            <div class="aspect-[4/3] w-full overflow-hidden border-b border-light-outline-variant bg-light-surface-container-low relative flex items-center justify-center">
              @if($product->image_url)
                <img
                  src="{{ $product->image_url }}"
                  alt="{{ $product->name }}"
                  loading="lazy"
                  class="w-full h-full object-cover">
              @else
                <div class="flex flex-col items-center gap-1 text-light-on-surface-variant">
                  <span class="material-symbols-outlined text-[36px]" aria-hidden="true">image</span>
                  <span class="font-body text-label-sm">Tanpa foto</span>
                </div>
              @endif

              <span class="absolute top-2.5 right-2.5 inline-flex items-center px-2 py-0.5 rounded-full font-label text-[11px] font-semibold shadow-sm {{ $product->stock > 0 ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-error-container text-light-on-error-container' }}">
                {{ $product->stock > 0 ? 'Stok: '.$product->stock : 'Habis' }}
              </span>
            </div>

            <div class="p-4 flex flex-col gap-2 flex-1">
              @if($product->category)
                <span class="self-start inline-flex items-center px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-primary/15 font-label text-label-sm">
                  {{ $product->category }}
                </span>
              @endif

              <h2 class="font-headline text-title-md text-light-on-surface leading-snug line-clamp-2">
                {{ $product->name }}
              </h2>

              @if($product->description)
                <p class="font-body text-body-md text-light-on-surface-variant line-clamp-2">
                  {{ $product->description }}
                </p>
              @endif

              <div class="mt-auto pt-3 border-t border-light-outline-variant flex items-center justify-between gap-2">
                <span class="font-mono text-title-md font-semibold text-light-primary tabular-nums">
                  {{ $product->formatted_price }}
                </span>
                <button
                  type="button"
                  @click="openDetail(@js($detailPayload))"
                  class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-DEFAULT border border-light-primary/40 bg-light-surface text-light-primary hover:bg-light-secondary-container font-label text-label-sm transition-colors cursor-pointer">
                  <span>Lihat Detail</span>
                </button>
              </div>
            </div>
          </article>
        @endforeach
      </div>

      @if($products->hasPages())
        <div class="pt-2">
          {{ $products->links() }}
        </div>
      @endif
    @endif
  </section>
</main>
@endsection
