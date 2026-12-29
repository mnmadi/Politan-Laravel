<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Panel Admin') — Portal-Politan</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=Spline+Sans+Mono:wght@500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script src="{{ asset('tailwind-config.js') }}"></script>
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <style>[x-cloak] { display: none !important; }</style>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body
  x-data="{ mobileMenuOpen: false }"
  @keydown.escape.window="mobileMenuOpen = false"
  class="bg-light-surface-container-low text-light-on-background font-body antialiased min-h-screen flex flex-col lg:flex-row overflow-x-hidden">

  <a href="#konten-utama" class="skip-link">Lewati ke konten utama</a>

  <!-- Mobile Top Bar (< lg) -->
  <header class="lg:hidden bg-light-surface border-b border-light-outline-variant px-4 py-3 flex items-center justify-between sticky top-0 z-30">
    <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5 min-w-0">
      <span class="w-9 h-9 rounded-DEFAULT bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">eco</span>
      </span>
      <div class="flex flex-col min-w-0">
        <span class="font-headline text-title-md text-light-primary leading-tight truncate">Portal-Politan</span>
        <span class="font-label text-label-sm text-light-on-surface-variant leading-tight">Panel Admin</span>
      </div>
    </a>

    <button
      type="button"
      @click="mobileMenuOpen = true"
      :aria-expanded="mobileMenuOpen.toString()"
      aria-controls="admin-mobile-drawer"
      aria-label="Buka menu admin"
      class="w-10 h-10 rounded-DEFAULT border border-light-outline-variant bg-light-surface-container-low text-light-on-surface inline-flex items-center justify-center cursor-pointer shrink-0">
      <span class="material-symbols-outlined text-[22px]" aria-hidden="true">menu</span>
    </button>
  </header>

  <!-- Mobile Drawer (< lg) -->
  <div
    id="admin-mobile-drawer"
    x-cloak
    x-show="mobileMenuOpen"
    x-transition.opacity.duration.150ms
    class="lg:hidden fixed inset-0 z-40 flex"
    role="dialog"
    aria-modal="true"
    aria-label="Menu navigasi admin">
    <div @click="mobileMenuOpen = false" class="fixed inset-0 bg-light-inverse-surface/50" aria-hidden="true"></div>

    <nav
      x-show="mobileMenuOpen"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="-translate-x-full"
      x-transition:enter-end="translate-x-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="translate-x-0"
      x-transition:leave-end="-translate-x-full"
      class="relative z-50 w-72 max-w-[85vw] bg-light-surface h-full border-r border-light-outline-variant p-5 flex flex-col justify-between shadow-xl">
      <div class="flex flex-col gap-6">
        <div class="flex items-center justify-between gap-2 pb-4 border-b border-light-outline-variant">
          <div class="flex items-center gap-2.5">
            <span class="w-8 h-8 rounded-DEFAULT bg-light-primary text-light-on-primary inline-flex items-center justify-center">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">eco</span>
            </span>
            <span class="font-headline text-title-md text-light-primary">Menu Admin</span>
          </div>
          <button
            type="button"
            @click="mobileMenuOpen = false"
            aria-label="Tutup menu admin"
            class="w-8 h-8 rounded-DEFAULT inline-flex items-center justify-center text-light-on-surface-variant hover:bg-light-surface-container cursor-pointer">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">close</span>
          </button>
        </div>

        <div class="flex flex-col gap-1.5">
          <a
            href="{{ route('admin.products.index') }}"
            @if(request()->routeIs('admin.products.index', 'admin.products.edit')) aria-current="page" @endif
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.products.index', 'admin.products.edit') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
            <span>Kelola Produk</span>
          </a>

          <a
            href="{{ route('admin.products.create') }}"
            @if(request()->routeIs('admin.products.create')) aria-current="page" @endif
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT font-label text-label-lg transition-colors duration-state-change {{ request()->routeIs('admin.products.create') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_box</span>
            <span>Tambah Produk</span>
          </a>

          <a
            href="{{ route('home') }}"
            class="flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg transition-colors duration-state-change">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
            <span>Beranda Publik</span>
          </a>
        </div>
      </div>

      <div class="pt-4 border-t border-light-outline-variant flex flex-col gap-3">
        @auth
          <div class="px-3 py-2 rounded-DEFAULT bg-light-surface-container-low border border-light-outline-variant">
            <p class="font-label text-label-sm text-light-on-surface truncate">{{ auth()->user()->name }}</p>
            <p class="font-body text-[12px] text-light-on-surface-variant truncate">{{ auth()->user()->email }}</p>
          </div>
        @endauth

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button
            type="submit"
            class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT text-light-error hover:bg-light-error-container font-label text-label-lg transition-colors duration-state-change cursor-pointer">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
            <span>Keluar</span>
          </button>
        </form>
      </div>
    </nav>
  </div>

  <!-- Sidebar Desktop (lg+) -->
  <aside class="hidden lg:flex w-64 bg-light-surface border-r border-light-outline-variant min-h-screen flex-col justify-between shrink-0 sticky top-0 h-screen">
    <div class="p-6 flex flex-col gap-8">
      <a href="{{ route('admin.products.index') }}" class="flex items-center gap-2.5">
        <span class="w-9 h-9 rounded-DEFAULT bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">eco</span>
        </span>
        <div class="flex flex-col min-w-0">
          <span class="font-headline text-title-md text-light-primary leading-tight">Portal-Politan</span>
          <span class="font-label text-label-sm text-light-on-surface-variant leading-tight">Panel Admin</span>
        </div>
      </a>

      <nav aria-label="Menu admin" class="flex flex-col gap-1.5">
        <a
          href="{{ route('admin.products.index') }}"
          @if(request()->routeIs('admin.products.index', 'admin.products.edit')) aria-current="page" @endif
          class="flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT font-label text-label-lg whitespace-nowrap transition-colors duration-state-change {{ request()->routeIs('admin.products.index', 'admin.products.edit') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
          <span>Kelola Produk</span>
        </a>

        <a
          href="{{ route('admin.products.create') }}"
          @if(request()->routeIs('admin.products.create')) aria-current="page" @endif
          class="flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT font-label text-label-lg whitespace-nowrap transition-colors duration-state-change {{ request()->routeIs('admin.products.create') ? 'bg-light-primary text-light-on-primary' : 'text-light-on-surface-variant hover:bg-light-surface-container-low' }}">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">add_box</span>
          <span>Tambah Produk</span>
        </a>

        <a
          href="{{ route('home') }}"
          class="flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT text-light-on-surface-variant hover:bg-light-surface-container-low font-label text-label-lg whitespace-nowrap transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
          <span>Beranda Publik</span>
        </a>
      </nav>
    </div>

    <div class="p-6 border-t border-light-outline-variant flex flex-col gap-3">
      @auth
        <div class="px-3 py-2.5 rounded-DEFAULT bg-light-surface-container-low border border-light-outline-variant flex items-center gap-2.5">
          <span class="w-8 h-8 rounded-full bg-light-secondary-container text-light-primary inline-flex items-center justify-center shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">person</span>
          </span>
          <div class="min-w-0 flex-1">
            <p class="font-label text-label-sm text-light-on-surface truncate">{{ auth()->user()->name }}</p>
            <p class="font-body text-[12px] text-light-on-surface-variant truncate">{{ auth()->user()->email }}</p>
          </div>
        </div>
      @endauth

      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button
          type="submit"
          class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-DEFAULT text-light-error hover:bg-light-error-container font-label text-label-lg transition-colors duration-state-change cursor-pointer">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
          <span>Keluar</span>
        </button>
      </form>
    </div>
  </aside>

  <!-- Main Workspace -->
  <div class="flex-1 flex flex-col min-w-0">
    <main id="konten-utama" class="flex-1 p-4 sm:p-6 lg:p-8 flex flex-col gap-6 min-w-0">
      <!-- Flash Messages -->
      @if(session('success'))
        <div
          x-data="{ show: true }"
          x-show="show"
          x-transition
          role="status"
          aria-live="polite"
          class="rounded-DEFAULT border border-light-primary/30 bg-light-secondary-container text-light-on-secondary-container px-4 py-3 flex items-center justify-between gap-3">
          <div class="flex items-center gap-2.5 min-w-0">
            <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">check_circle</span>
            <span class="font-body text-body-md">{{ session('success') }}</span>
          </div>
          <button
            type="button"
            @click="show = false"
            aria-label="Tutup notifikasi"
            class="w-7 h-7 rounded-DEFAULT inline-flex items-center justify-center text-light-on-secondary-container hover:bg-light-surface-container-high cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
          </button>
        </div>
      @endif

      @if(session('error'))
        <div
          x-data="{ show: true }"
          x-show="show"
          x-transition
          role="alert"
          class="rounded-DEFAULT border border-light-error bg-light-error-container text-light-on-error-container px-4 py-3 flex items-center justify-between gap-3">
          <div class="flex items-center gap-2.5 min-w-0">
            <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
            <span class="font-body text-body-md">{{ session('error') }}</span>
          </div>
          <button
            type="button"
            @click="show = false"
            aria-label="Tutup notifikasi"
            class="w-7 h-7 rounded-DEFAULT inline-flex items-center justify-center text-light-on-error-container hover:bg-light-error/10 cursor-pointer shrink-0">
            <span class="material-symbols-outlined text-[18px]" aria-hidden="true">close</span>
          </button>
        </div>
      @endif

      @yield('content')
    </main>

    <footer class="px-4 sm:px-6 lg:px-8 py-4 border-t border-light-outline-variant bg-light-surface text-center sm:text-left flex flex-col sm:flex-row items-center justify-between gap-2">
      <span class="font-body text-label-sm text-light-on-surface-variant">&copy; {{ date('Y') }} Portal-Politan &mdash; Unit Usaha Politeknik Pertanian</span>
      <span class="font-mono text-[12px] text-light-on-surface-variant">Tabel: products</span>
    </footer>
  </div>

</body>
</html>
