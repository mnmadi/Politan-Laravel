@extends('layouts.admin')

@section('title', 'Edit Produk')

@section('content')
<div class="flex flex-col gap-6 max-w-3xl">
  <!-- Breadcrumb & Header -->
  <header class="flex flex-col gap-2">
    <nav aria-label="Breadcrumb" class="flex items-center gap-1.5 font-label text-label-sm text-light-on-surface-variant">
      <a href="{{ route('admin.products.index') }}" class="hover:text-light-primary hover:underline underline-offset-4">Kelola Produk</a>
      <span class="material-symbols-outlined text-[16px]" aria-hidden="true">chevron_right</span>
      <span class="text-light-primary">Edit Produk</span>
    </nav>

    <h1 class="font-headline text-headline-lg-mobile sm:text-headline-lg text-light-on-surface">
      Edit Produk
    </h1>
    <p class="font-body text-body-md text-light-on-surface-variant">
      Perbarui detail, harga, stok, atau foto untuk <strong class="font-semibold text-light-on-surface">{{ $product->name }}</strong>.
    </p>
  </header>

  <!-- Form Card -->
  <section class="bg-light-surface border border-light-outline-variant rounded-md p-5 sm:p-6">
    <form
      method="POST"
      action="{{ route('admin.products.update', $product) }}"
      enctype="multipart/form-data">
      @csrf
      @method('PUT')
      @include('admin.products._form', ['submitLabel' => 'Perbarui Produk'])
    </form>
  </section>
</div>
@endsection
