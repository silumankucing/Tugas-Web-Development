@php
    $isEdit = $blog->exists;
    $currentCover = \App\Support\Media::url($blog->cover_image);
@endphp

@if ($errors->any())
    <div class="alert alert-danger" role="alert">
        <span class="alert-icon"><x-icon name="alert" :size="18" /></span>
        <div>
            <strong>Data belum bisa disimpan.</strong>
            <ul class="alert-list">
                @foreach ($errors->all() as $message)
                    <li>{{ $message }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif

<div class="editor-grid">
    <div class="editor-main">
        <div class="form-field">
            <label for="title">Judul Artikel <span class="req">*</span></label>
            <input id="title" type="text" name="title" required maxlength="255"
                value="{{ old('title', $blog->title) }}" placeholder="Contoh: Tips Merapikan Struktur Proyek Laravel"
                @error('title') aria-invalid="true" @enderror>
            @error('title')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="slug">Slug</label>
            <input id="slug" type="text" name="slug" maxlength="255"
                value="{{ old('slug', $blog->slug) }}" placeholder="dibuat-otomatis-dari-judul"
                @error('slug') aria-invalid="true" @enderror>
            <p class="form-hint">Kosongkan agar slug dibuat otomatis dari judul.</p>
            @error('slug')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="content">Isi Artikel <span class="req">*</span></label>
            <textarea id="content" name="content" rows="14" required
                placeholder="Tulis isi artikel di sini..."
                @error('content') aria-invalid="true" @enderror>{{ old('content', $blog->content) }}</textarea>
            <p class="form-hint">Minimal 50 karakter. Pisahkan paragraf dengan baris baru.</p>
            @error('content')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <aside class="editor-side">
        <div class="form-card">
            <h2 class="form-card-title">Kategori <span class="req">*</span></h2>

            <div class="form-field">
                <label for="category_id" class="sr-only">Kategori</label>
                <select id="category_id" name="category_id" required @error('category_id') aria-invalid="true" @enderror>
                    <option value="" disabled @selected(! old('category_id', $blog->category_id))>Pilih kategori</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            @selected((int) old('category_id', $blog->category_id) === $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
                @error('category_id')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-card">
            <h2 class="form-card-title">Publikasi</h2>

            <div class="form-field">
                <label for="published_at">Tanggal Publikasi</label>
                <input id="published_at" type="datetime-local" name="published_at"
                    value="{{ old('published_at', $blog->published_at?->format('Y-m-d\TH:i')) }}"
                    @error('published_at') aria-invalid="true" @enderror>
                @error('published_at')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-card">
            <h2 class="form-card-title">Gambar Sampul</h2>

            <div class="form-field">
                <label class="file-drop" for="cover_image">
                    <x-icon name="book" :size="22" />
                    <span>Pilih gambar (JPG, PNG, WebP)</span>
                    <small>Maksimal 5 MB. Rasio ideal 16:9.</small>
                    <input id="cover_image" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp"
                        data-image-input data-preview-target="cover-preview"
                        @error('cover_image') aria-invalid="true" @enderror>
                </label>

                @error('cover_image')
                    <p class="field-error">{{ $message }}</p>
                @enderror

                <div class="image-preview" id="cover-preview" @if (! $currentCover) hidden @endif>
                    <img src="{{ $currentCover ?? '' }}" alt="Pratinjau gambar sampul"
                        data-preview-image @if (! $currentCover) hidden @endif>
                    <p class="image-preview-empty" data-preview-empty @if ($currentCover) hidden @endif>
                        Pratinjau gambar akan muncul di sini.
                    </p>
                </div>

                @if ($isEdit && $currentCover)
                    <p class="form-hint">Biarkan kosong bila tidak ingin mengganti gambar sampul saat ini.</p>
                @endif
            </div>
        </div>
    </aside>
</div>

<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('admin.blogs.index') }}">Batal</a>
    <button class="btn btn-primary" type="submit">
        <x-icon name="check" :size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Artikel' }}
    </button>
</div>
