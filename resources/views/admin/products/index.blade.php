@extends('layouts.admin')

@section('title', 'Kelola Katalog Produk')

@section('content')
<div
  x-data="{
    deleteModalOpen: false,
    deleteAction: '',
    deleteName: '',
    openDelete(action, name) {
      this.deleteAction = action;
      this.deleteName = name;
      this.deleteModalOpen = true;
    },
    closeDelete() {
      this.deleteModalOpen = false;
    }
  }"
  @keydown.escape.window="closeDelete()"
  class="flex flex-col gap-6">

  <!-- Page Header -->
  <header class="flex flex-col sm:flex-row sm:items-end justify-between gap-4">
    <div class="flex flex-col gap-1">
      <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">
        Kelola Katalog Produk
      </h1>
      <p class="font-body text-body-md text-light-on-surface-variant">
        Kelola data produk unit usaha Politeknik Pertanian yang tersimpan pada tabel <code class="font-mono text-[13px] px-1.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container">products</code>.
      </p>
    </div>

    <a
      href="{{ route('admin.products.create') }}"
      class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-secondary transition-colors duration-state-change w-full sm:w-auto shrink-0">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
      <span>Tambah Produk</span>
    </a>
  </header>

  <!-- Summary Cards -->
  <section aria-label="Ringkasan produk" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
    <div class="bg-light-surface border border-light-outline-variant rounded-md p-4 flex items-center gap-3.5">
      <span class="w-10 h-10 rounded-DEFAULT bg-light-secondary-container text-light-primary inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">inventory_2</span>
      </span>
      <div class="min-w-0">
        <p class="font-label text-label-sm text-light-on-surface-variant">Total Produk</p>
        <p class="font-mono text-title-lg font-semibold text-light-on-surface tabular-nums">{{ $totalProducts }}</p>
      </div>
    </div>

    <div class="bg-light-surface border border-light-outline-variant rounded-md p-4 flex items-center gap-3.5">
      <span class="w-10 h-10 rounded-DEFAULT bg-light-primary-container/70 text-light-on-primary-container inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">check_circle</span>
      </span>
      <div class="min-w-0">
        <p class="font-label text-label-sm text-light-on-surface-variant">Stok Tersedia</p>
        <p class="font-mono text-title-lg font-semibold text-light-primary tabular-nums">{{ $inStockProducts }}</p>
      </div>
    </div>

    <div class="bg-light-surface border border-light-outline-variant rounded-md p-4 flex items-center gap-3.5">
      <span class="w-10 h-10 rounded-DEFAULT bg-light-error-container/70 text-light-error inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[22px]" aria-hidden="true">production_quantity_limits</span>
      </span>
      <div class="min-w-0">
        <p class="font-label text-label-sm text-light-on-surface-variant">Stok Habis</p>
        <p class="font-mono text-title-lg font-semibold text-light-error tabular-nums">{{ $outOfStockProducts }}</p>
      </div>
    </div>
  </section>

  <!-- Search & Filter Toolbar -->
  <section aria-label="Pencarian dan filter produk" class="bg-light-surface border border-light-outline-variant rounded-md p-4">
    <form method="GET" action="{{ route('admin.products.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
      <label class="flex-1 relative flex items-center">
        <span class="sr-only">Cari produk</span>
        <span class="material-symbols-outlined text-[20px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">search</span>
        <input
          type="search"
          name="search"
          value="{{ $search }}"
          placeholder="Cari nama produk, kategori, atau deskripsi..."
          class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:border-light-primary focus:ring-1 focus:ring-light-primary">
      </label>

      <div class="sm:w-52">
        <label for="category-filter" class="sr-only">Filter kategori</label>
        <select
          id="category-filter"
          name="category"
          onchange="this.form.submit()"
          class="w-full rounded-DEFAULT border border-light-outline-variant bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:border-light-primary focus:ring-1 focus:ring-light-primary">
          <option value="all" {{ $selectedCategory === 'all' || $selectedCategory === '' ? 'selected' : '' }}>Semua Kategori</option>
          @foreach($categories as $category)
            <option value="{{ $category }}" {{ $selectedCategory === $category ? 'selected' : '' }}>
              {{ $category }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="flex items-center gap-2 shrink-0">
        <button
          type="submit"
          class="flex-1 sm:flex-none inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change cursor-pointer">
          <span>Cari</span>
        </button>

        @if($search !== '' || ($selectedCategory !== '' && $selectedCategory !== 'all'))
          <a
            href="{{ route('admin.products.index') }}"
            class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change">
            Reset
          </a>
        @endif
      </div>
    </form>
  </section>

  <!-- Data Container -->
  <section aria-label="Tabel data produk" class="w-full rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden">
    <div class="px-4 sm:px-5 py-4 border-b border-light-outline-variant bg-light-surface flex items-center justify-between gap-3">
      <div class="flex items-center gap-2.5 min-w-0">
        <h2 class="font-headline text-title-md text-light-on-surface truncate">Daftar Produk</h2>
        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-primary/20 font-label text-label-sm shrink-0">
          {{ $products->total() }} produk
        </span>
      </div>
      <span class="hidden sm:inline font-body text-label-sm text-light-on-surface-variant">
        Diurutkan dari terbaru
      </span>
    </div>

    @if($products->isEmpty())
      <!-- Empty State -->
      <div class="px-6 py-12 flex flex-col items-center text-center gap-3">
        <span class="w-12 h-12 rounded-full bg-light-surface-container text-light-primary inline-flex items-center justify-center">
          <span class="material-symbols-outlined text-[26px]" aria-hidden="true">inventory_2</span>
        </span>
        @if($search !== '' || ($selectedCategory !== '' && $selectedCategory !== 'all'))
          <h3 class="font-headline text-title-md text-light-on-surface">Produk tidak ditemukan</h3>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
            Tidak ada produk yang cocok dengan kata kunci atau filter kategori saat ini.
          </p>
          <div class="flex flex-wrap items-center justify-center gap-2 pt-1">
            <a
              href="{{ route('admin.products.index') }}"
              class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">
              Reset Filter
            </a>
            <a
              href="{{ route('admin.products.create') }}"
              class="inline-flex items-center gap-1.5 px-4 py-2 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span>Tambah Produk</span>
            </a>
          </div>
        @else
          <h3 class="font-headline text-title-md text-light-on-surface">Belum ada produk</h3>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
            Tambahkan produk unit usaha kampus pertama agar muncul pada katalog Portal-Politan.
          </p>
          <a
            href="{{ route('admin.products.create') }}"
            class="mt-1 inline-flex items-center gap-1.5 px-4 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
            <span>Tambah Produk Pertama</span>
          </a>
        @endif
      </div>
    @else
      <!-- Desktop Table View (md+) -->
      <div class="hidden md:block w-full overflow-x-auto">
        <table class="w-full text-left border-collapse">
          <thead class="bg-light-surface-container-low border-b border-light-outline-variant">
            <tr>
              <th scope="col" class="px-4 py-3.5 font-label text-label-lg text-light-on-surface">Gambar</th>
              <th scope="col" class="px-4 py-3.5 font-label text-label-lg text-light-on-surface">Nama Produk</th>
              <th scope="col" class="px-4 py-3.5 font-label text-label-lg text-light-on-surface">Kategori</th>
              <th scope="col" class="px-4 py-3.5 font-label text-label-lg text-light-on-surface">Harga</th>
              <th scope="col" class="px-4 py-3.5 font-label text-label-lg text-light-on-surface">Stok</th>
              <th scope="col" class="px-4 py-3.5 text-right font-label text-label-lg text-light-on-surface">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-light-outline-variant">
            @foreach($products as $product)
              <tr class="hover:bg-light-surface-container-low transition-colors duration-state-change">
                <td class="px-4 py-3">
                  @if($product->image_url)
                    <img
                      src="{{ $product->image_url }}"
                      alt="{{ $product->name }}"
                      class="w-16 h-12 rounded-DEFAULT object-cover border border-light-outline-variant bg-light-surface-container-low">
                  @else
                    <div class="w-16 h-12 rounded-DEFAULT border border-dashed border-light-outline-variant bg-light-surface-container-low inline-flex items-center justify-center text-light-on-surface-variant" aria-label="Tanpa gambar">
                      <span class="material-symbols-outlined text-[20px]" aria-hidden="true">image</span>
                    </div>
                  @endif
                </td>
                <td class="px-4 py-3 max-w-xs">
                  <p class="font-title text-title-md text-light-on-surface">{{ $product->name }}</p>
                  @if($product->description)
                    <p class="font-body text-label-sm text-light-on-surface-variant line-clamp-1 mt-0.5">{{ $product->description }}</p>
                  @endif
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  @if($product->category)
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-primary/20 font-label text-label-sm">
                      {{ $product->category }}
                    </span>
                  @else
                    <span class="font-body text-label-sm text-light-on-surface-variant">&mdash;</span>
                  @endif
                </td>
                <td class="px-4 py-3 whitespace-nowrap font-mono text-mono-md text-light-on-surface tabular-nums">
                  {{ $product->formatted_price }}
                </td>
                <td class="px-4 py-3 whitespace-nowrap">
                  @if($product->stock > 0)
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-leaf-tint text-light-primary font-mono text-[13px] tabular-nums">
                      {{ $product->stock }} unit
                    </span>
                  @else
                    <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-mono text-[13px] tabular-nums">
                      Habis (0)
                    </span>
                  @endif
                </td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                  <div class="inline-flex items-center gap-2">
                    <a
                      href="{{ route('admin.products.edit', $product) }}"
                      aria-label="Edit {{ $product->name }}"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-DEFAULT border border-light-primary/40 bg-light-surface text-light-primary hover:bg-light-secondary-container font-label text-label-sm transition-colors duration-state-change">
                      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                      <span>Edit</span>
                    </a>
                    <button
                      type="button"
                      @click="openDelete(@js(route('admin.products.destroy', $product)), @js($product->name))"
                      aria-label="Hapus {{ $product->name }}"
                      class="inline-flex items-center gap-1 px-3 py-1.5 rounded-DEFAULT border border-light-error/40 bg-light-error-container/30 text-light-error hover:bg-light-error-container font-label text-label-sm transition-colors duration-state-change cursor-pointer">
                      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                      <span>Hapus</span>
                    </button>
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>

      <!-- Mobile Stacked Card View (< md) -->
      <div class="md:hidden p-4 flex flex-col gap-3">
        @foreach($products as $product)
          <article class="rounded-md border border-light-outline-variant bg-light-surface p-3.5 flex flex-col gap-3">
            <div class="flex items-start gap-3">
              @if($product->image_url)
                <img
                  src="{{ $product->image_url }}"
                  alt="{{ $product->name }}"
                  class="w-16 h-12 rounded-DEFAULT object-cover border border-light-outline-variant shrink-0">
              @else
                <div class="w-16 h-12 rounded-DEFAULT border border-dashed border-light-outline-variant bg-light-surface-container-low inline-flex items-center justify-center text-light-on-surface-variant shrink-0">
                  <span class="material-symbols-outlined text-[20px]" aria-hidden="true">image</span>
                </div>
              @endif
              <div class="flex flex-col gap-1 min-w-0 flex-1">
                @if($product->category)
                  <span class="inline-flex self-start items-center px-2 py-0.5 rounded-full bg-light-secondary-container text-light-on-secondary-container border border-light-primary/20 font-label text-label-sm">
                    {{ $product->category }}
                  </span>
                @endif
                <h3 class="font-title text-title-md text-light-on-surface leading-snug">{{ $product->name }}</h3>
              </div>
            </div>

            <div class="flex items-center justify-between pt-2 border-t border-light-outline-variant">
              <span class="font-mono text-mono-md text-light-primary tabular-nums">{{ $product->formatted_price }}</span>
              @if($product->stock > 0)
                <span class="font-mono text-[13px] text-light-on-surface-variant tabular-nums">Stok: {{ $product->stock }}</span>
              @else
                <span class="inline-flex items-center px-2 py-0.5 rounded-full bg-light-error-container text-light-on-error-container font-mono text-[12px] tabular-nums">Habis</span>
              @endif
            </div>

            <div class="grid grid-cols-2 gap-2">
              <a
                href="{{ route('admin.products.edit', $product) }}"
                class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-DEFAULT border border-light-primary/40 bg-light-surface text-light-primary hover:bg-light-secondary-container font-label text-label-sm">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">edit</span>
                <span>Edit</span>
              </a>
              <button
                type="button"
                @click="openDelete(@js(route('admin.products.destroy', $product)), @js($product->name))"
                class="inline-flex items-center justify-center gap-1 px-3 py-2 rounded-DEFAULT border border-light-error/40 bg-light-error-container/30 text-light-error hover:bg-light-error-container font-label text-label-sm cursor-pointer">
                <span class="material-symbols-outlined text-[16px]" aria-hidden="true">delete</span>
                <span>Hapus</span>
              </button>
            </div>
          </article>
        @endforeach
      </div>

      <!-- Pagination -->
      @if($products->hasPages())
        <div class="px-4 sm:px-5 py-3.5 border-t border-light-outline-variant bg-light-surface">
          {{ $products->links() }}
        </div>
      @endif
    @endif
  </section>

  <!-- Delete Confirmation Modal (Alpine.js) -->
  <div
    x-cloak
    x-show="deleteModalOpen"
    x-transition.opacity.duration.150ms
    role="alertdialog"
    aria-modal="true"
    aria-labelledby="delete-modal-title"
    class="fixed inset-0 z-50 flex items-center justify-center p-4">
    <div @click="closeDelete()" class="fixed inset-0 bg-light-inverse-surface/55 backdrop-blur-[2px]" aria-hidden="true"></div>

    <div
      x-show="deleteModalOpen"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 scale-95 translate-y-2"
      x-transition:enter-end="opacity-100 scale-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 scale-100 translate-y-0"
      x-transition:leave-end="opacity-0 scale-95 translate-y-2"
      class="relative z-10 w-full max-w-md rounded-md border border-light-outline-variant bg-light-surface-container-lowest overflow-hidden shadow-xl">
      <div class="px-6 pt-6 pb-4 flex items-start gap-3">
        <span class="w-10 h-10 rounded-full bg-light-error-container text-light-error inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[22px]" aria-hidden="true">warning</span>
        </span>
        <div class="flex flex-col gap-1">
          <h2 id="delete-modal-title" class="font-headline text-title-lg text-light-on-surface">Hapus Produk?</h2>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Apakah Anda yakin ingin menghapus <strong class="font-semibold text-light-on-surface" x-text="deleteName"></strong> dari katalog unit usaha? Tindakan ini tidak dapat dibatalkan.
          </p>
        </div>
      </div>

      <div class="flex items-center justify-end gap-2 px-6 py-4 border-t border-light-outline-variant bg-light-surface-container-low">
        <button
          type="button"
          @click="closeDelete()"
          class="px-4 py-2 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-lg hover:bg-light-surface-container cursor-pointer">
          Batal
        </button>
        <form :action="deleteAction" method="POST">
          @csrf
          @method('DELETE')
          <button
            type="submit"
            class="px-4 py-2 rounded-DEFAULT bg-light-error text-light-on-error font-label text-label-lg hover:opacity-90 cursor-pointer">
            Ya, Hapus
          </button>
        </form>
      </div>
    </div>
  </div>
</div>
@endsection
