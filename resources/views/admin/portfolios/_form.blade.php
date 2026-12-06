@php
    $isEdit = $portfolio->exists;
    $currentImage = \App\Support\Media::url($portfolio->image);
    $action = $isEdit ? route('admin.portfolios.update', $portfolio) : route('admin.portfolios.store');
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
            <label for="title">Judul Portofolio <span class="req">*</span></label>
            <input id="title" type="text" name="title" required maxlength="255"
                value="{{ old('title', $portfolio->title) }}" placeholder="Contoh: Aplikasi Kasir Toko Online"
                @error('title') aria-invalid="true" @enderror>
            @error('title')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="slug">Slug</label>
            <input id="slug" type="text" name="slug" maxlength="255"
                value="{{ old('slug', $portfolio->slug) }}" placeholder="dibuat-otomatis-dari-judul"
                @error('slug') aria-invalid="true" @enderror>
            <p class="form-hint">
                Kosongkan agar slug dibuat otomatis dari judul. Gunakan huruf kecil, angka, dan tanda hubung.
            </p>
            @error('slug')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-field">
            <label for="description">Deskripsi Proyek <span class="req">*</span></label>
            <textarea id="description" name="description" rows="10" required maxlength="5000"
                placeholder="Jelaskan latar belakang, fitur utama, dan hasil dari proyek ini..."
                @error('description') aria-invalid="true" @enderror>{{ old('description', $portfolio->description) }}</textarea>
            <p class="form-hint">Minimal 20 karakter. Gunakan baris baru untuk memisahkan paragraf.</p>
            @error('description')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <aside class="editor-side">
        <div class="form-card">
            <h2 class="form-card-title">Publikasi</h2>

            <div class="form-field">
                <label for="published_at">Tanggal Publikasi</label>
                <input id="published_at" type="datetime-local" name="published_at"
                    value="{{ old('published_at', $portfolio->published_at?->format('Y-m-d\TH:i')) }}"
                    @error('published_at') aria-invalid="true" @enderror>
                @error('published_at')
                    <p class="field-error">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="form-card">
            <h2 class="form-card-title">Teknologi <span class="req">*</span></h2>
            <p class="form-hint form-hint-top">Pilih minimal satu teknologi yang digunakan.</p>

            <div class="checkbox-grid">
                @foreach ($technologies as $technology)
                    <label class="checkbox">
                        <input type="checkbox" name="technologies[]" value="{{ $technology->id }}"
                            @checked(in_array($technology->id, $selectedTechnologies, true))>
                        <span class="checkbox-box"><x-icon name="check" :size="12" /></span>
                        <span class="checkbox-label">{{ $technology->name }}</span>
                    </label>
                @endforeach
            </div>

            @error('technologies')
                <p class="field-error">{{ $message }}</p>
            @enderror
            @error('technologies.*')
                <p class="field-error">{{ $message }}</p>
            @enderror
        </div>

        <div class="form-card">
            <h2 class="form-card-title">Gambar Portofolio</h2>

            <div class="form-field">
                <label class="file-drop" for="image">
                    <x-icon name="layers" :size="22" />
                    <span>Pilih gambar (JPG, PNG, WebP)</span>
                    <small>Maksimal 5 MB. Rasio ideal 16:9.</small>
                    <input id="image" type="file" name="image" accept="image/jpeg,image/png,image/webp"
                        data-image-input data-preview-target="image-preview"
                        @error('image') aria-invalid="true" @enderror>
                </label>

                @error('image')
                    <p class="field-error">{{ $message }}</p>
                @enderror

                <div class="image-preview" id="image-preview" @if (! $currentImage) hidden @endif>
                    <img src="{{ $currentImage ?? '' }}" alt="Pratinjau gambar portofolio"
                        data-preview-image @if (! $currentImage) hidden @endif>
                    <p class="image-preview-empty" data-preview-empty @if ($currentImage) hidden @endif>
                        Pratinjau gambar akan muncul di sini.
                    </p>
                </div>

                @if ($isEdit && $currentImage)
                    <p class="form-hint">Biarkan kosong bila tidak ingin mengganti gambar saat ini.</p>
                @endif
            </div>
        </div>
    </aside>
</div>

<div class="form-actions">
    <a class="btn btn-ghost" href="{{ route('admin.portfolios.index') }}">Batal</a>
    <button class="btn btn-primary" type="submit">
        <x-icon name="check" :size="16" /> {{ $isEdit ? 'Simpan Perubahan' : 'Simpan Portofolio' }}
    </button>
</div>
