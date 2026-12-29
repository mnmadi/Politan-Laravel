@extends('layouts.public')

@section('title', 'Portal-Politan — Unit Usaha & Informasi Politeknik Pertanian')
@section('meta_description', 'Portal-Politan: Portal informasi resmi dan katalog produk unit usaha Politeknik Pertanian ramah lingkungan.')
@section('body_class', 'bg-light-background')
@section('skip_label', 'Lewati ke konten utama')

@section('content')
<main id="konten-utama" class="flex-1">
  <!-- Hero Section -->
  <section id="beranda" class="bg-light-surface-container-low border-b border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg py-10 md:py-section grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-gutter-xl items-center">
      <div class="order-1 lg:order-2 lg:col-span-6">
        <figure class="rounded-lg overflow-hidden border border-light-outline-variant bg-light-surface-container-lowest shadow-ambient">
          <img
            src="{{ asset('assets/images/hero-kampus.png') }}"
            alt="Kawasan kampus Politeknik Pertanian dengan rumah kaca modern dan lahan riset hijau"
            class="w-full aspect-video object-cover block">
        </figure>
      </div>

      <div class="order-2 lg:order-1 lg:col-span-6 flex flex-col gap-5 md:gap-gutter-lg items-start min-w-0">
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-light-secondary-container border border-light-outline-variant text-light-on-secondary-container font-label text-label-sm">
          <span class="material-symbols-outlined text-[16px] text-light-primary" aria-hidden="true">verified</span>
          <span>Politeknik Pertanian Ramah Lingkungan</span>
        </span>

        <h1 class="font-headline text-display-lg-mobile sm:text-[40px] sm:leading-[48px] lg:text-display-lg text-light-on-surface text-balance">
          Portal-Politan: Unit Usaha &amp; Informasi Politeknik Pertanian
        </h1>

        <p class="font-body text-body-lg text-light-on-surface-variant text-pretty max-w-prose">
          Menghubungkan hasil riset agribisnis kampus, produk pertanian organik unggulan, dan informasi akademik terkini dalam satu portal terpadu.
        </p>

        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 sm:gap-gutter-md pt-gutter-xs w-full sm:w-auto">
          <a href="{{ route('catalog') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg shadow-sm hover:bg-light-secondary transition-colors duration-state-change ease-state-change">
            <span>Lihat Katalog Produk</span>
            <span class="material-symbols-outlined text-title-md" aria-hidden="true">arrow_forward</span>
          </a>
          <a href="#profil" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3.5 rounded-DEFAULT bg-light-surface border border-light-primary text-light-primary font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change ease-state-change">
            <span>Tentang Institusi</span>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- Profil & Sambutan Pimpinan -->
  <section id="profil" class="py-12 md:py-section bg-light-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg flex flex-col gap-gutter-xl">
      <article class="rounded-lg border border-light-outline-variant bg-light-surface-container-low p-5 sm:p-gutter-lg md:p-gutter-xl grid grid-cols-1 md:grid-cols-12 gap-6 md:gap-gutter-xl items-center">
        <div class="md:col-span-3 flex justify-center">
          <img
            src="{{ asset('assets/images/direktur.png') }}"
            alt="Dr. Ir. Hendra Wijaya, M.P., Direktur Politeknik Pertanian"
            class="w-36 h-36 sm:w-44 sm:h-44 rounded-lg object-cover border border-light-outline-variant shrink-0">
        </div>
        <div class="md:col-span-9 flex flex-col gap-4 md:gap-gutter-md min-w-0">
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Profil Singkat &amp; Sambutan</span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-md text-light-on-surface">
            Sambutan Pimpinan
          </h2>
          <blockquote class="font-body text-body-md sm:text-body-lg text-light-on-surface text-pretty">
            &ldquo;Melalui Portal-Politan, kami membuka akses seluas-luasnya bagi masyarakat untuk mengenal inovasi pendidikan vokasi pertanian sekaligus menikmati produk hasil unit usaha mahasiswa dan dosen yang berkualitas, higienis, dan berkelanjutan.&rdquo;
          </blockquote>
          <div class="flex flex-col gap-0.5">
            <span class="font-title text-title-md text-light-primary">Dr. Ir. Hendra Wijaya, M.P.</span>
            <span class="font-body text-body-md text-light-on-surface-variant">Direktur Politeknik Pertanian</span>
          </div>
        </div>
      </article>

      <!-- Ringkasan Angka Institusi -->
      <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-gutter-md md:gap-gutter-lg" aria-label="Statistik singkat Politan">
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-4 sm:p-gutter-lg flex flex-col gap-1">
          <span class="font-headline text-headline-md md:text-[32px] font-bold text-light-primary tabular-nums">4</span>
          <span class="font-body text-body-md text-light-on-surface-variant">Program Studi Vokasi</span>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-4 sm:p-gutter-lg flex flex-col gap-1">
          <span class="font-headline text-headline-md md:text-[32px] font-bold text-light-primary tabular-nums">{{ $totalProducts }}</span>
          <span class="font-body text-body-md text-light-on-surface-variant">Produk Unit Usaha</span>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-4 sm:p-gutter-lg flex flex-col gap-1">
          <span class="font-headline text-headline-md md:text-[32px] font-bold text-light-primary tabular-nums">35+</span>
          <span class="font-body text-body-md text-light-on-surface-variant">Kelompok Tani Mitra</span>
        </div>
        <div class="rounded-md border border-light-outline-variant bg-light-surface-container-lowest p-4 sm:p-gutter-lg flex flex-col gap-1">
          <span class="font-headline text-headline-md md:text-[32px] font-bold text-light-primary tabular-nums">12 Ha</span>
          <span class="font-body text-body-md text-light-on-surface-variant">Lahan Praktik Terpadu</span>
        </div>
      </div>
    </div>
  </section>

  <!-- Ringkasan Unit Usaha Kampus / Katalog Produk Unggulan (Live MySQL) -->
  <section id="katalog-produk" class="py-12 md:py-section bg-light-surface-container-low border-y border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg flex flex-col gap-gutter-xl">
      <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
        <div class="flex flex-col gap-gutter-xs min-w-0">
          <span class="font-label text-label-sm text-light-primary uppercase tracking-wider">Unit Usaha Kampus</span>
          <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">
            Katalog Produk Unggulan
          </h2>
          <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant max-w-prose">
            Produk agribisnis segar dan olahan hasil unit usaha Politeknik Pertanian yang tersimpan langsung pada tabel <code class="font-mono text-body-md px-1.5 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container">products</code>.
          </p>
        </div>
        <a href="{{ route('catalog') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:text-light-secondary hover:underline underline-offset-4 shrink-0">
          <span>Lihat Semua Produk ({{ $totalProducts }})</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_forward</span>
        </a>
      </div>

      @if($featuredProducts->isEmpty())
        <div class="rounded-md border border-dashed border-light-outline-variant bg-light-surface p-8 md:p-12 text-center flex flex-col items-center gap-3">
          <span class="w-12 h-12 rounded-full bg-light-secondary-container text-light-primary inline-flex items-center justify-center">
            <span class="material-symbols-outlined text-[26px]" aria-hidden="true">inventory_2</span>
          </span>
          <h3 class="font-headline text-title-lg text-light-on-surface">Katalog produk belum memiliki data</h3>
          <p class="font-body text-body-md text-light-on-surface-variant max-w-md">
            Produk unit usaha kampus akan tampil otomatis di sini begitu ditambahkan melalui Panel Admin.
          </p>
          @auth
            <a href="{{ route('admin.products.create') }}" class="mt-1 inline-flex items-center gap-1.5 px-gutter-md py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
              <span>Tambah Produk Pertama</span>
            </a>
          @else
            <a href="{{ route('login') }}" class="mt-1 inline-flex items-center gap-1.5 px-gutter-md py-2.5 rounded-DEFAULT border border-light-primary text-light-primary font-label text-label-lg hover:bg-light-secondary-container transition-colors">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
              <span>Masuk sebagai Admin</span>
            </a>
          @endauth
        </div>
      @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-gutter-lg items-stretch">
          @foreach($featuredProducts as $product)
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

                <h3 class="font-headline text-title-md text-light-on-surface leading-snug line-clamp-2">
                  {{ $product->name }}
                </h3>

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
                    <span>Detail</span>
                  </button>
                </div>
              </div>
            </article>
          @endforeach
        </div>
      @endif

      <div class="flex justify-center pt-1">
        <a href="{{ route('catalog') }}" class="inline-flex items-center justify-center gap-gutter-sm px-gutter-lg py-3 rounded-DEFAULT bg-light-surface border border-light-primary text-light-primary font-label text-label-lg hover:bg-light-primary hover:text-light-on-primary transition-colors duration-state-change">
          <span class="material-symbols-outlined text-[20px]" aria-hidden="true">inventory_2</span>
          <span>Buka Katalog Lengkap &amp; Pencarian</span>
        </a>
      </div>
    </div>
  </section>

  <!-- Visi & Misi -->
  <section aria-labelledby="heading-visi-misi" class="py-12 md:py-section bg-light-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg">
      <h2 id="heading-visi-misi" class="sr-only">Visi dan Misi Institusi</h2>
      <div class="grid grid-cols-1 md:grid-cols-2 gap-5 md:gap-gutter-xl">
        <article class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-6 md:p-gutter-xl flex flex-col gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-DEFAULT bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">visibility</span>
            </span>
            <h3 class="font-headline text-headline-md text-light-on-surface">Visi Institusi</h3>
          </div>
          <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant text-pretty">
            Menjadi politeknik pertanian unggul yang berdaya saing global dalam pengembangan teknologi agroindustri berkelanjutan dan kewirausahaan hijau pada tahun 2035.
          </p>
        </article>

        <article class="rounded-md border border-light-outline-variant bg-light-surface-container-low p-6 md:p-gutter-xl flex flex-col gap-gutter-md">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-DEFAULT bg-light-primary text-light-on-primary inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">flag</span>
            </span>
            <h3 class="font-headline text-headline-md text-light-on-surface">Misi Utama</h3>
          </div>
          <ul class="flex flex-col gap-gutter-sm font-body text-body-md text-light-on-surface-variant">
            <li class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-light-primary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
              <span>Menyelenggarakan pendidikan vokasi pertanian berbasis praktik lapangan dan riset terapan.</span>
            </li>
            <li class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-light-primary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
              <span>Mengembangkan unit usaha kampus yang ramah lingkungan dan memberdayakan petani lokal.</span>
            </li>
            <li class="flex items-start gap-gutter-sm">
              <span class="material-symbols-outlined text-light-primary text-title-md shrink-0 mt-0.5" aria-hidden="true">check_circle</span>
              <span>Membangun kemitraan strategis dengan industri agribisnis nasional dan UMKM pangan.</span>
            </li>
          </ul>
        </article>
      </div>
    </div>
  </section>

  <!-- Program Studi -->
  <section id="program-studi" class="py-12 md:py-section bg-light-surface-container-low border-y border-light-outline-variant">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg flex flex-col gap-gutter-xl">
      <div class="flex flex-col gap-gutter-xs">
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Program Studi</h2>
        <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant">
          Pilihan pendidikan vokasi terapan untuk mencetak praktisi pertanian modern.
        </p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-gutter-lg items-stretch">
        <a href="{{ route('catalog', ['kategori' => 'Pangan & Beras']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 md:p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors duration-state-change h-full">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-DEFAULT bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">agriculture</span>
            </span>
            <div class="min-w-0">
              <h3 class="font-headline text-title-md text-light-on-surface">D3 Agribisnis</h3>
              <p class="font-label text-label-sm text-light-primary">Akreditasi Unggul</p>
            </div>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Manajemen usaha tani modern, rantai pasok pangan, dan kewirausahaan agribisnis.
          </p>
        </a>

        <a href="{{ route('catalog', ['kategori' => 'Pangan & Beras']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 md:p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors duration-state-change h-full">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-DEFAULT bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">grass</span>
            </span>
            <div class="min-w-0">
              <h3 class="font-headline text-title-md text-light-on-surface">D4 Tanaman Pangan</h3>
              <p class="font-label text-label-sm text-light-primary">Akreditasi Baik Sekali</p>
            </div>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Teknologi budidaya padi organik, pemuliaan benih unggul, dan pertanian presisi.
          </p>
        </a>

        <a href="{{ route('catalog', ['kategori' => 'Hortikultura']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 md:p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors duration-state-change h-full">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-DEFAULT bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">potted_plant</span>
            </span>
            <div class="min-w-0">
              <h3 class="font-headline text-title-md text-light-on-surface">D3 Hortikultura</h3>
              <p class="font-label text-label-sm text-light-primary">Akreditasi Unggul</p>
            </div>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Sistem hidroponik rumah kaca, budidaya sayuran organik, dan pascapanen segar.
          </p>
        </a>

        <a href="{{ route('catalog', ['kategori' => 'Perkebunan']) }}" class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md p-5 md:p-gutter-lg flex flex-col gap-gutter-sm hover:border-light-primary transition-colors duration-state-change h-full">
          <div class="flex items-center gap-gutter-sm">
            <span class="w-10 h-10 rounded-DEFAULT bg-light-secondary-container text-light-on-secondary-container inline-flex items-center justify-center shrink-0">
              <span class="material-symbols-outlined text-title-lg" aria-hidden="true">park</span>
            </span>
            <div class="min-w-0">
              <h3 class="font-headline text-title-md text-light-on-surface">D4 Perkebunan</h3>
              <p class="font-label text-label-sm text-light-primary">Akreditasi Baik Sekali</p>
            </div>
          </div>
          <p class="font-body text-body-md text-light-on-surface-variant">
            Pengelolaan komoditas kopi, kakao, dan agroforestri ramah lingkungan.
          </p>
        </a>
      </div>
    </div>
  </section>

  <!-- Berita & Pengumuman -->
  <section id="berita" class="py-12 md:py-section bg-light-background">
    <div class="max-w-7xl mx-auto px-4 sm:px-gutter-lg flex flex-col gap-gutter-xl">
      <div class="flex flex-col gap-gutter-xs">
        <h2 class="font-headline text-headline-lg-mobile md:text-headline-lg text-light-on-surface">Berita &amp; Pengumuman</h2>
        <p class="font-body text-body-md md:text-body-lg text-light-on-surface-variant">
          Kabar terbaru kegiatan akademik, riset lapangan, dan agenda unit usaha kampus.
        </p>
      </div>

      <div class="grid grid-cols-1 md:grid-cols-3 gap-5 md:gap-gutter-lg items-stretch">
        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
          <div class="aspect-video overflow-hidden border-b border-light-outline-variant">
            <img src="{{ asset('assets/images/berita-panen.png') }}" alt="Mahasiswa melaksanakan panen raya padi organik" class="w-full h-full object-cover">
          </div>
          <div class="p-5 md:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-label text-label-sm text-light-primary">Kegiatan Kampus</span>
              <time datetime="2026-12-24" class="font-body text-label-sm text-light-on-surface-variant">24 Des 2026</time>
            </div>
            <h3 class="font-headline text-title-lg text-light-on-surface">Panen Raya Padi Organik Lahan Praktik Terpadu</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Mahasiswa semester akhir berhasil memanen 4,2 ton gabah organik varietas Pandan Wangi dengan efisiensi air irigasi tetes.
            </p>
          </div>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
          <div class="aspect-video overflow-hidden border-b border-light-outline-variant">
            <img src="{{ asset('assets/images/berita-greenhouse.png') }}" alt="Instalasi rumah kaca hidroponik modern tenaga surya" class="w-full h-full object-cover">
          </div>
          <div class="p-5 md:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-label text-label-sm text-light-primary">Inovasi Riset</span>
              <time datetime="2026-12-18" class="font-body text-label-sm text-light-on-surface-variant">18 Des 2026</time>
            </div>
            <h3 class="font-headline text-title-lg text-light-on-surface">Peresmian Greenhouse Hidroponik Tenaga Surya</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Fasilitas baru ini mendukung praktik budidaya sayuran bebas residu sekaligus memasok kebutuhan pasar lokal.
            </p>
          </div>
        </article>

        <article class="bg-light-surface-container-lowest border border-light-outline-variant rounded-md overflow-hidden flex flex-col h-full">
          <div class="aspect-video overflow-hidden border-b border-light-outline-variant">
            <img src="{{ asset('assets/images/berita-pelatihan.png') }}" alt="Pelatihan agribisnis bagi petani dan UMKM mitra" class="w-full h-full object-cover">
          </div>
          <div class="p-5 md:p-gutter-lg flex flex-col gap-gutter-sm flex-1">
            <div class="flex items-center justify-between gap-gutter-sm">
              <span class="font-label text-label-sm text-light-primary">Pengumuman</span>
              <time datetime="2026-12-12" class="font-body text-label-sm text-light-on-surface-variant">12 Des 2026</time>
            </div>
            <h3 class="font-headline text-title-lg text-light-on-surface">Pelatihan Pengemasan Produk Pangan UMKM Mitra</h3>
            <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
              Unit Usaha Portal-Politan mendampingi 35 kelompok tani dalam standardisasi kemasan ramah lingkungan dan pemasaran digital.
            </p>
          </div>
        </article>
      </div>
    </div>
  </section>
</main>
@endsection
