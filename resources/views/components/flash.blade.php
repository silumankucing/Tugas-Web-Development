@if (session('success') || session('error') || session('status'))
    <div class="flash-stack" data-flash-region aria-live="polite">
        @if (session('success'))
            <div class="alert alert-success" role="status">
                <span class="alert-icon"><x-icon name="check" :size="18" /></span>
                <p>{{ session('success') }}</p>
                <button type="button" class="alert-close" data-dismiss aria-label="Tutup notifikasi">
                    <x-icon name="x" :size="16" />
                </button>
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger" role="alert">
                <span class="alert-icon"><x-icon name="alert" :size="18" /></span>
                <p>{{ session('error') }}</p>
                <button type="button" class="alert-close" data-dismiss aria-label="Tutup notifikasi">
                    <x-icon name="x" :size="16" />
                </button>
            </div>
        @endif

        @if (session('status'))
            <div class="alert alert-info" role="status">
                <span class="alert-icon"><x-icon name="sparkles" :size="18" /></span>
                <p>{{ session('status') }}</p>
                <button type="button" class="alert-close" data-dismiss aria-label="Tutup notifikasi">
                    <x-icon name="x" :size="16" />
                </button>
            </div>
        @endif
    </div>
@endif
