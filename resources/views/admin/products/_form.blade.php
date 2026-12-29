@php
  $isEdit = isset($product) && $product->exists;
  $currentImageUrl = $isEdit ? $product->image_url : null;
@endphp

@if($errors->any())
  <div role="alert" class="mb-5 rounded-DEFAULT border border-light-error bg-light-error-container text-light-on-error-container px-4 py-3 flex items-start gap-2.5">
    <span class="material-symbols-outlined text-[20px] shrink-0 mt-0.5" aria-hidden="true">error</span>
    <div class="flex flex-col gap-1">
      <span class="font-label text-label-lg">Mohon periksa kembali isian formulir:</span>
      <ul class="list-disc list-inside font-body text-body-md space-y-0.5">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  </div>
@endif

<div
  x-data="{
    previewUrl: null,
    fileName: '',
    fileError: '',
    handleFile(event) {
      this.fileError = '';
      const file = event.target.files[0];
      if (!file) {
        this.previewUrl = null;
        this.fileName = '';
        return;
      }
      if (file.size > 2048 * 1024) {
        this.fileError = 'Ukuran file melebihi 2 MB. Pilih gambar yang lebih kecil.';
        event.target.value = '';
        this.previewUrl = null;
        this.fileName = '';
        return;
      }
      this.fileName = file.name;
      const reader = new FileReader();
      reader.onload = (e) => { this.previewUrl = e.target.result; };
      reader.readAsDataURL(file);
    }
  }"
  class="flex flex-col gap-5">

  <!-- Nama Produk -->
  <div class="flex flex-col gap-1.5">
    <label for="name" class="font-label text-label-lg text-light-on-surface">
      Nama Produk <span class="text-light-error">*</span>
    </label>
    <input
      id="name"
      name="name"
      type="text"
      required
      maxlength="255"
      value="{{ old('name', $product->name ?? '') }}"
      placeholder="Contoh: Beras Organik Pandan Wangi 5kg"
      class="w-full rounded-DEFAULT border {{ $errors->has('name') ? 'border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary' }} bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:ring-1">
    @error('name')
      <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
    @enderror
  </div>

  <!-- Kategori, Harga, Stok -->
  <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    <div class="flex flex-col gap-1.5">
      <label for="category" class="font-label text-label-lg text-light-on-surface">Kategori</label>
      <select
        id="category"
        name="category"
        class="w-full rounded-DEFAULT border {{ $errors->has('category') ? 'border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary' }} bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface focus:ring-1">
        <option value="">&mdash; Pilih Kategori (Opsional) &mdash;</option>
        @foreach($categories as $category)
          <option value="{{ $category }}" {{ old('category', $product->category ?? '') === $category ? 'selected' : '' }}>
            {{ $category }}
          </option>
        @endforeach
      </select>
      @error('category')
        <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
      @enderror
    </div>

    <div class="flex flex-col gap-1.5">
      <label for="price" class="font-label text-label-lg text-light-on-surface">
        Harga (Rp) <span class="text-light-error">*</span>
      </label>
      <input
        id="price"
        name="price"
        type="number"
        min="0"
        step="1"
        required
        value="{{ old('price', $isEdit ? $product->price : 0) }}"
        placeholder="78000"
        class="w-full rounded-DEFAULT border {{ $errors->has('price') ? 'border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary' }} bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:ring-1">
      @error('price')
        <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
      @enderror
    </div>

    <div class="flex flex-col gap-1.5">
      <label for="stock" class="font-label text-label-lg text-light-on-surface">
        Stok <span class="text-light-error">*</span>
      </label>
      <input
        id="stock"
        name="stock"
        type="number"
        min="0"
        step="1"
        required
        value="{{ old('stock', $isEdit ? $product->stock : 0) }}"
        placeholder="42"
        class="w-full rounded-DEFAULT border {{ $errors->has('stock') ? 'border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary' }} bg-light-surface px-3.5 py-2.5 font-mono text-mono-md text-light-on-surface focus:ring-1">
      @error('stock')
        <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
      @enderror
    </div>
  </div>

  <!-- Deskripsi -->
  <div class="flex flex-col gap-1.5">
    <label for="description" class="font-label text-label-lg text-light-on-surface">Deskripsi</label>
    <textarea
      id="description"
      name="description"
      rows="4"
      maxlength="5000"
      placeholder="Deskripsi singkat keunggulan, berat, dan komposisi produk..."
      class="w-full rounded-DEFAULT border {{ $errors->has('description') ? 'border-light-error focus:border-light-error focus:ring-light-error' : 'border-light-outline-variant focus:border-light-primary focus:ring-light-primary' }} bg-light-surface px-3.5 py-2.5 font-body text-body-md text-light-on-surface placeholder:text-light-on-surface-variant/70 focus:ring-1">{{ old('description', $product->description ?? '') }}</textarea>
    @error('description')
      <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
    @enderror
  </div>

  <!-- Upload Gambar -->
  <div class="flex flex-col gap-2">
    <label for="image" class="font-label text-label-lg text-light-on-surface">Gambar Produk (Opsional)</label>

    <div class="rounded-DEFAULT border border-dashed {{ $errors->has('image') ? 'border-light-error bg-light-error-container/20' : 'border-light-outline bg-light-surface-container-low' }} p-4 flex flex-col sm:flex-row sm:items-center gap-4">
      <!-- Live preview or current image -->
      <div class="w-28 h-20 rounded-DEFAULT border border-light-outline-variant bg-light-surface overflow-hidden inline-flex items-center justify-center shrink-0">
        <template x-if="previewUrl">
          <img :src="previewUrl" alt="Preview gambar baru" class="w-full h-full object-cover">
        </template>
        <template x-if="!previewUrl">
          @if($currentImageUrl)
            <img src="{{ $currentImageUrl }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
          @else
            <span class="material-symbols-outlined text-[28px] text-light-primary" aria-hidden="true">cloud_upload</span>
          @endif
        </template>
      </div>

      <div class="flex flex-col gap-2 min-w-0 flex-1">
        <input
          id="image"
          name="image"
          type="file"
          accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
          @change="handleFile($event)"
          class="block w-full font-body text-body-md text-light-on-surface-variant file:mr-3 file:py-2 file:px-3.5 file:rounded-DEFAULT file:border file:border-light-primary/40 file:text-label-sm file:font-label file:bg-light-surface file:text-light-primary hover:file:bg-light-secondary-container file:cursor-pointer cursor-pointer">
        <p class="font-body text-label-sm text-light-on-surface-variant">
          Format yang diizinkan: <span class="font-mono">jpg, jpeg, png, webp</span>. Ukuran maksimal <strong>2048 KB (2 MB)</strong>.
        </p>
        <p x-show="fileName" x-cloak class="font-mono text-[12px] text-light-primary truncate">
          File dipilih: <span x-text="fileName"></span>
        </p>
        <p x-show="fileError" x-cloak class="font-body text-label-sm text-light-error" x-text="fileError"></p>
      </div>
    </div>

    @error('image')
      <p class="font-body text-label-sm text-light-error">{{ $message }}</p>
    @enderror

    @if($isEdit && $currentImageUrl)
      <label class="inline-flex items-center gap-2 select-none cursor-pointer w-fit mt-1">
        <input
          type="checkbox"
          name="remove_image"
          value="1"
          {{ old('remove_image') ? 'checked' : '' }}
          class="rounded-sm border-light-outline-variant text-light-error focus:ring-light-error">
        <span class="font-body text-label-sm text-light-on-surface-variant">Hapus gambar saat ini</span>
      </label>
    @endif
  </div>

  <!-- Action Buttons -->
  <div class="pt-4 border-t border-light-outline-variant flex flex-col-reverse sm:flex-row sm:items-center justify-end gap-2.5">
    <a
      href="{{ route('admin.products.index') }}"
      class="inline-flex items-center justify-center px-5 py-2.5 rounded-DEFAULT border border-light-outline-variant bg-light-surface text-light-on-surface font-label text-label-lg hover:bg-light-surface-container-low transition-colors duration-state-change">
      Batal
    </a>
    <button
      type="submit"
      class="inline-flex items-center justify-center gap-1.5 px-5 py-2.5 rounded-DEFAULT bg-light-primary text-light-on-primary font-label text-label-lg hover:bg-light-secondary transition-colors duration-state-change cursor-pointer">
      <span class="material-symbols-outlined text-[18px]" aria-hidden="true">save</span>
      <span>{{ $submitLabel ?? 'Simpan Produk' }}</span>
    </button>
  </div>
</div>
