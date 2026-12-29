@extends('layouts.admin')

@section('title', 'Tambah Produk')

@section('content')
<div class="flex flex-col gap-6 max-w-3xl">
  <!-- Breadcrumb & Header -->
  <header class="flex flex-col gap-2">
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-on-surface-variant">
      <a href="{{ route('admin.products.index') }}" class="hover:text-light-primary hover:underline underline-offset-4">Kelola Produk</a>
      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
      <span class="text-light-primary">Tambah Produk</span>
    </nav>

    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">
      Tambah Produk Baru
    </h1>
    <p class="font-body text-body-md text-light-on-surface-variant">
      Lengkapi informasi produk unit usaha untuk ditambahkan ke katalog Portal-Politan.
    </p>
  </header>

  <!-- Form Card -->
  <section class="bg-light-surface border border-light-outline-variant rounded-md p-5 sm:p-6">
    <form
      method="POST"
      action="{{ route('admin.products.store') }}"
      enctype="multipart/form-data">
      @csrf
      @include('admin.products._form', ['submitLabel' => 'Simpan Produk'])
    </form>
  </section>
</div>
@endsection
