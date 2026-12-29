<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="@yield('meta_description', 'Portal-Politan: Portal informasi resmi dan katalog produk unit usaha Politeknik Pertanian ramah lingkungan.')">
  <title>@yield('title', 'Portal-Politan — Unit Usaha & Informasi Politeknik Pertanian')</title>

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
  x-data="{
    mobileMenuOpen: false,
    detailOpen: false,
    detail: {
      id: '',
      name: '',
      category: '',
      price: '',
      stock: 0,
      description: '',
      image: '',
      updated: ''
    },
    openDetail(product) {
      this.detail = product;
      this.detailOpen = true;
    },
    closeDetail() {
      this.detailOpen = false;
    }
  }"
  @keydown.escape.window="mobileMenuOpen = false; detailOpen = false"
  class="@yield('body_class', 'bg-light-background') text-light-on-background font-body antialiased min-h-screen flex flex-col">

  <a href="#konten-utama" class="skip-link">@yield('skip_label', 'Lewati ke konten utama')</a>

  <!-- Navbar -->
  <header class="sticky top-0 z-30 bg-light-surface/95 backdrop-blur border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg h-16 md:h-20 flex items-center justify-between gap-3">
      <!-- Brand -->
      <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0 min-w-0">
        <span class="w-9 h-9 md:w-10 md:h-10 rounded-DEFAULT bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
          <span class="material-symbols-outlined text-[20px] md:text-title-lg" aria-hidden="true">eco</span>
        </span>
        <span class="font-headline text-[18px] md:text-title-lg font-semibold text-light-primary truncate">Portal-Politan</span>
      </a>

      <!-- Desktop Navigation -->
      <nav aria-label="Navigasi utama" class="hidden md:flex items-center gap-6 lg:gap-gutter-xl">
        <a href="{{ route('home') }}#beranda"
           class="font-label text-label-lg {{ request()->routeIs('home') ? 'text-light-primary underline underline-offset-4 decoration-2' : 'text-light-on-surface hover:text-light-primary hover:underline underline-offset-4' }} transition-colors duration-state-change">
          Beranda
        </a>
        <a href="{{ route('home') }}#profil"
           class="font-label text-label-lg text-light-on-surface hover:text-light-primary hover:underline underline-offset-4 transition-colors duration-state-change">
          Profil
        </a>
        <a href="{{ route('home') }}#program-studi"
           class="font-label text-label-lg text-light-on-surface hover:text-light-primary hover:underline underline-offset-4 transition-colors duration-state-change">
          Program Studi
        </a>
        <a href="{{ route('catalog') }}"
           @if(request()->routeIs('catalog')) aria-current="page" @endif
           class="font-label text-label-lg {{ request()->routeIs('catalog') ? 'text-light-primary underline underline-offset-4 decoration-2' : 'text-light-on-surface hover:text-light-primary hover:underline underline-offset-4' }} transition-colors duration-state-change">
          Katalog Produk
        </a>
        <a href="{{ route('home') }}#berita"
           class="font-label text-label-lg text-light-on-surface hover:text-light-primary hover:underline underline-offset-4 transition-colors duration-state-change">
          Berita
        </a>
      </nav>

      <!-- Actions -->
      <div class="flex items-center gap-2 shrink-0">
        @auth
          <a href="{{ route('admin.products.index') }}"
             class="inline-flex items-center justify-center gap-1.5 px-3 md:px-gutter-md py-2 md:py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-sm md:text-label-lg shadow-sm hover:bg-light-secondary transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-[18px] md:text-title-md" aria-hidden="true">dashboard</span>
            <span class="hidden sm:inline">Panel Admin</span>
            <span class="sm:hidden">Admin</span>
          </a>
        @else
          <a href="{{ route('login') }}"
             class="inline-flex items-center justify-center gap-1.5 px-3 md:px-gutter-md py-2 md:py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-sm md:text-label-lg shadow-sm hover:bg-light-secondary transition-colors duration-state-change ease-state-change">
            <span class="material-symbols-outlined text-[18px] md:text-title-md" aria-hidden="true">admin_panel_settings</span>
            <span class="hidden sm:inline">Login Admin</span>
            <span class="sm:hidden">Admin</span>
          </a>
        @endauth

        <button
          type="button"
          @click="mobileMenuOpen = !mobileMenuOpen"
          :aria-expanded="mobileMenuOpen.toString()"
          aria-controls="mobile-menu"
          aria-label="Buka menu navigasi"
          class="md:hidden w-10 h-10 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface inline-flex items-center justify-center hover:bg-light-surface-container-low cursor-pointer">
          <span class="material-symbols-outlined text-[24px]" aria-hidden="true" x-text="mobileMenuOpen ? 'close' : 'menu'">menu</span>
        </button>
      </div>
    </div>

    <!-- Mobile Navigation Panel -->
    <nav
      id="mobile-menu"
      x-cloak
      x-show="mobileMenuOpen"
      x-transition
      aria-label="Navigasi mobile"
      class="md:hidden border-t border-light-outline-variant bg-light-surface">
      <div class="px-4 py-3 flex flex-col gap-1">
        <a href="{{ route('home') }}#beranda" @click="mobileMenuOpen = false"
           class="px-3 py-2.5 rounded-DEFAULT font-label text-label-lg {{ request()->routeIs('home') ? 'bg-light-secondary-container text-light-primary' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
          Beranda
        </a>
        <a href="{{ route('home') }}#profil" @click="mobileMenuOpen = false"
           class="px-3 py-2.5 rounded-DEFAULT text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">
          Profil
        </a>
        <a href="{{ route('home') }}#program-studi" @click="mobileMenuOpen = false"
           class="px-3 py-2.5 rounded-DEFAULT text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">
          Program Studi
        </a>
        <a href="{{ route('catalog') }}" @click="mobileMenuOpen = false"
           @if(request()->routeIs('catalog')) aria-current="page" @endif
           class="px-3 py-2.5 rounded-DEFAULT font-label text-label-lg {{ request()->routeIs('catalog') ? 'bg-light-secondary-container text-light-primary' : 'text-light-on-surface hover:bg-light-surface-container-low' }}">
          Katalog Produk
        </a>
        <a href="{{ route('home') }}#berita" @click="mobileMenuOpen = false"
           class="px-3 py-2.5 rounded-DEFAULT text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low">
          Berita
        </a>
      </div>
    </nav>
  </header>

  @yield('content')

  <!-- Footer -->
  <footer class="bg-light-primary text-light-on-primary mt-auto">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg py-10 md:py-12 grid grid-cols-1 md:grid-cols-12 gap-8 md:gap-gutter-xl">
      <div class="md:col-span-5 flex flex-col gap-gutter-sm">
        <div class="flex items-center gap-gutter-sm">
          <span class="material-symbols-outlined text-headline-md" aria-hidden="true">eco</span>
          <span class="font-headline text-title-lg">Portal-Politan</span>
        </div>
        <p class="font-body text-body-md text-light-on-primary/90 max-w-prose">
          Politeknik Pertanian &mdash; Pusat Pendidikan Vokasi Agribisnis &amp; Unit Usaha Produk Pertanian Ramah Lingkungan.
        </p>
      </div>

      <div class="md:col-span-4 flex flex-col gap-gutter-sm">
        <h3 class="font-headline text-title-md">Alamat &amp; Kontak</h3>
        <address class="not-italic flex flex-col gap-1 font-body text-body-md text-light-on-primary/90">
          <span>Jl. Agroindustri Lestari No. 14, Kampus Terpadu Politeknik Pertanian</span>
          <span>Telp: (021) 555-0194 &middot; info@portal-politan.ac.id</span>
        </address>
      </div>

      <div class="md:col-span-3 flex flex-col gap-gutter-sm">
        <h3 class="font-headline text-title-md">Tautan Cepat</h3>
        <nav aria-label="Tautan cepat footer" class="flex flex-col gap-gutter-xs">
          <a href="{{ route('home') }}#beranda" class="font-body text-body-md text-light-on-primary underline-offset-4 hover:underline">Beranda</a>
          <a href="{{ route('home') }}#profil" class="font-body text-body-md text-light-on-primary underline-offset-4 hover:underline">Profil Institusi</a>
          <a href="{{ route('home') }}#program-studi" class="font-body text-body-md text-light-on-primary underline-offset-4 hover:underline">Program Studi</a>
          <a href="{{ route('catalog') }}" class="font-body text-body-md text-light-on-primary underline-offset-4 hover:underline">Katalog Produk</a>
          @auth
            <a href="{{ route('admin.products.index') }}" class="font-body text-body-md text-light-on-primary underline-offset-4 hover:underline">Panel Admin</a>
          @else
            <a href="{{ route('login') }}" class="font-body text-body-md text-light-on-primary underline-offset-4 hover:underline">Login Admin</a>
          @endauth
        </nav>
      </div>
    </div>
    <div class="border-t border-light-on-primary/20">
      <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg py-gutter-md flex flex-col sm:flex-row items-center justify-between gap-2">
        <span class="font-body text-label-sm text-light-on-primary/90">&copy; {{ date('Y') }} Portal-Politan &mdash; Politeknik Pertanian. Seluruh hak cipta dilindungi.</span>
      </div>
    </div>
  </footer>

  <!-- Modal Detail Produk (Alpine.js) -->
  <div
    x-cloak
    x-show="detailOpen"
    x-transition.opacity.duration.150ms
    role="dialog"
    aria-modal="true"
    aria-labelledby="detail-title"
    class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4">
    <div @click="closeDetail()" class="fixed inset-0 bg-light-inverse-surface/55 backdrop-blur-[2px]" aria-hidden="true"></div>

    <div
      x-show="detailOpen"
      x-transition:enter="transition ease-out duration-200"
      x-transition:enter-start="opacity-0 scale-95 translate-y-2"
      x-transition:enter-end="opacity-100 scale-100 translate-y-0"
      x-transition:leave="transition ease-in duration-150"
      x-transition:leave-start="opacity-100 scale-100 translate-y-0"
      x-transition:leave-end="opacity-0 scale-95 translate-y-2"
      class="relative z-10 bg-light-surface-container-lowest border border-light-outline-variant rounded-md w-full max-w-xl max-h-[90vh] flex flex-col overflow-hidden shadow-xl">
      <div class="flex items-start justify-between gap-4 px-5 py-4 border-b border-light-outline-variant shrink-0">
        <div class="min-w-0">
          <div class="flex flex-wrap items-center gap-2 mb-1.5">
            <span x-show="detail.category" x-text="detail.category" class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-light-secondary-container border border-light-outline-variant text-light-on-secondary-container font-label text-label-sm"></span>
            <span class="font-mono text-label-sm text-light-on-surface-variant" x-text="'ID #' + detail.id"></span>
          </div>
          <h2 id="detail-title" class="font-headline text-title-lg text-light-on-surface" x-text="detail.name"></h2>
        </div>
        <button type="button" @click="closeDetail()" aria-label="Tutup detail produk" class="w-9 h-9 rounded-DEFAULT inline-flex items-center justify-center text-light-on-surface-variant hover:bg-light-surface-container cursor-pointer shrink-0">
          <span class="material-symbols-outlined text-title-lg" aria-hidden="true">close</span>
        </button>
      </div>

      <div class="p-5 flex flex-col gap-4 overflow-y-auto">
        <div class="aspect-[16/10] w-full rounded-DEFAULT overflow-hidden border border-light-outline-variant bg-light-surface-container-low shrink-0 flex items-center justify-center">
          <template x-if="detail.image">
            <img :src="detail.image" :alt="detail.name" class="w-full h-full object-cover">
          </template>
          <template x-if="!detail.image">
            <div class="flex flex-col items-center gap-1 text-light-on-surface-variant">
              <span class="material-symbols-outlined text-[40px]" aria-hidden="true">image</span>
              <span class="font-body text-label-sm">Belum ada foto produk</span>
            </div>
          </template>
        </div>

        <div class="flex flex-wrap items-center justify-between gap-3">
          <span class="font-mono text-headline-md text-light-primary tabular-nums" x-text="detail.price"></span>
          <span
            class="inline-flex items-center gap-1 px-3 py-1 rounded-full font-label text-label-sm tabular-nums"
            :class="detail.stock > 0 ? 'bg-light-primary-container text-light-on-primary-container' : 'bg-light-error-container text-light-on-error-container'"
            x-text="detail.stock > 0 ? 'Tersedia (' + detail.stock + ' unit)' : 'Stok Habis (0)'">
          </span>
        </div>

        <p class="font-body text-body-md text-light-on-surface-variant text-pretty" x-text="detail.description || 'Belum ada deskripsi untuk produk ini.'"></p>
      </div>

      <div class="flex items-center justify-between gap-3 px-5 py-3.5 border-t border-light-outline-variant bg-light-surface-container-low shrink-0">
        <span class="font-body text-label-sm text-light-on-surface-variant" x-text="'Diperbarui: ' + detail.updated"></span>
        <div class="flex items-center gap-2">
          @if(request()->routeIs('home'))
            <a href="{{ route('catalog') }}" class="font-label text-label-lg text-light-primary hover:underline underline-offset-4 mr-1">Lihat Katalog</a>
          @endif
          <button type="button" @click="closeDetail()" class="px-gutter-md py-2 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors cursor-pointer">
            Tutup
          </button>
        </div>
      </div>
    </div>
  </div>

</body>
</html>
