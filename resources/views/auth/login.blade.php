<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>Login Admin — Portal-Politan</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Wix+Madefor+Display:wght@600;700&family=Instrument+Sans:wght@400;500;600&family=Spline+Sans+Mono:wght@500&family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">

  <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
  <script src="{{ asset('tailwind-config.js') }}"></script>
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <style>[x-cloak] { display: none !important; }</style>
  <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-light-surface-container-low text-light-on-background font-body antialiased min-h-screen flex flex-col justify-between">

  <!-- Top Utility Bar -->
  <header class="w-full px-4 sm:px-6 lg:px-8 py-4 sm:py-6 flex items-center justify-between max-w-7xl mx-auto gap-3">
    <a href="{{ route('home') }}" class="inline-flex items-center gap-1.5 font-label text-label-lg text-light-primary hover:text-light-secondary transition-colors duration-state-change">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
      <span>Kembali ke Beranda</span>
    </a>
    <span class="hidden sm:inline font-label text-label-sm text-light-on-surface-variant">Unit Usaha Politeknik Pertanian</span>
  </header>

  <!-- Centered Auth Card -->
  <main class="flex-1 flex items-center justify-center px-4 sm:px-6 py-6 sm:py-10">
    <div class="w-full max-w-md bg-light-surface-container-lowest border border-light-outline-variant rounded-lg p-6 sm:p-8 flex flex-col gap-6 shadow-sm">
      <!-- Brand Header -->
      <div class="flex flex-col items-center text-center gap-2.5">
        <span class="w-12 h-12 rounded-md bg-light-primary text-light-on-primary inline-flex items-center justify-center">
          <span class="material-symbols-outlined text-[26px]" aria-hidden="true">eco</span>
        </span>
        <h1 class="font-headline text-headline-md text-light-on-surface text-balance">
          Portal-Politan &mdash; Login Admin
        </h1>
        <p class="font-body text-body-md text-light-on-surface-variant text-pretty">
          Masuk untuk mengakses Panel Admin Kelola Produk (<span class="font-mono text-[13px] px-1 py-0.5 rounded-sm bg-light-secondary-container text-light-on-secondary-container">products</span>) unit usaha kampus.
        </p>
      </div>

      <!-- Flash Success (e.g., after logout) -->
      @if(session('success'))
        <div role="status" class="rounded-DEFAULT border border-light-primary/30 bg-light-secondary-container px-4 py-3 flex items-start gap-2.5 text-light-on-secondary-container">
          <span class="material-symbols-outlined text-[20px] text-light-primary shrink-0" aria-hidden="true">check_circle</span>
          <span class="font-body text-body-md">{{ session('success') }}</span>
        </div>
      @endif

      <!-- Auth Error Alert -->
      @if($errors->any())
        <div role="alert" class="rounded-DEFAULT border border-light-error bg-light-error-container px-4 py-3 flex items-start gap-2.5 text-light-on-error-container">
          <span class="material-symbols-outlined text-[20px] shrink-0" aria-hidden="true">error</span>
          <div class="flex flex-col gap-0.5 font-body text-body-md">
            @foreach($errors->all() as $error)
              <span>{{ $error }}</span>
            @endforeach
          </div>
        </div>
      @endif

      <!-- Login Form -->
      <form
        method="POST"
        action="{{ route('login.attempt') }}"
        x-data="{ showPassword: false }"
        class="flex flex-col gap-4"
        novalidate>
        @csrf

        <!-- Email -->
        <label class="flex flex-col gap-1.5">
          <span class="font-label text-label-lg text-light-on-surface">Email</span>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">mail</span>
            <input
              id="email"
              name="email"
              type="email"
              value="{{ old('email') }}"
              autocomplete="email"
              required
              autofocus
              placeholder="admin@portal-politan.ac.id"
              class="w-full rounded-DEFAULT border {{ $errors->has('email') ? 'border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary' }} bg-light-surface pl-10 pr-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:ring-1">
          </div>
        </label>

        <!-- Password with Alpine toggle -->
        <div class="flex flex-col gap-1.5">
          <label for="password" class="font-label text-label-lg text-light-on-surface">Password</label>
          <div class="relative flex items-center">
            <span class="material-symbols-outlined text-[18px] text-light-on-surface-variant absolute left-3 pointer-events-none" aria-hidden="true">lock</span>
            <input
              id="password"
              name="password"
              :type="showPassword ? 'text' : 'password'"
              type="password"
              autocomplete="current-password"
              required
              placeholder="Masukkan kata sandi"
              class="w-full rounded-DEFAULT border {{ $errors->has('password') ? 'border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary' }} bg-light-surface pl-10 pr-11 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:ring-1">
            <button
              type="button"
              @click="showPassword = !showPassword"
              :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
              class="absolute right-2 w-8 h-8 rounded-DEFAULT inline-flex items-center justify-center text-light-on-surface-variant hover:bg-light-surface-container cursor-pointer">
              <span class="material-symbols-outlined text-[18px]" aria-hidden="true" x-text="showPassword ? 'visibility_off' : 'visibility'">visibility</span>
            </button>
          </div>
        </div>

        <!-- Remember Me -->
        <label class="inline-flex items-center gap-2 select-none cursor-pointer w-fit">
          <input
            type="checkbox"
            name="remember"
            value="1"
            {{ old('remember') ? 'checked' : '' }}
            class="rounded-sm border-light-outline-variant text-light-primary focus:ring-light-primary">
          <span class="font-body text-body-md text-light-on-surface-variant">Ingat sesi saya</span>
        </label>

        <!-- Submit -->
        <button
          type="submit"
          class="w-full mt-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change cursor-pointer">
          <span>Masuk</span>
          <span class="material-symbols-outlined text-[18px]" aria-hidden="true">login</span>
        </button>
      </form>

      <!-- Info Note -->
      <div class="pt-4 border-t border-light-outline-variant flex items-start gap-2.5">
        <span class="material-symbols-outlined text-[18px] text-light-primary shrink-0 mt-0.5" aria-hidden="true">info</span>
        <p class="font-body text-label-sm text-light-on-surface-variant text-pretty">
          Kredensial terverifikasi akan mengarahkan Anda langsung ke Panel Admin Kelola Produk untuk menambah, mengubah, atau menghapus data katalog.
        </p>
      </div>
    </div>
  </main>

  <footer class="w-full px-4 sm:px-6 lg:px-8 py-4 sm:py-6 text-center">
    <span class="font-body text-label-sm text-light-on-surface-variant">&copy; {{ date('Y') }} Portal-Politan &mdash; Politeknik Pertanian</span>
  </footer>

</body>
</html>
