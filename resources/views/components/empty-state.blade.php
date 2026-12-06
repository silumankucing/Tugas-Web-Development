@props(['title' => 'Belum ada data', 'message' => null, 'icon' => 'folder', 'action' => null, 'actionLabel' => 'Tambah data'])

<div class="empty-state">
    <span class="empty-icon"><x-icon :name="$icon" :size="28" /></span>
    <h3>{{ $title }}</h3>

    @if ($message)
        <p>{{ $message }}</p>
    @endif

    @if ($action)
        <a class="btn btn-primary btn-sm" href="{{ $action }}">
            <x-icon name="plus" :size="16" /> {{ $actionLabel }}
        </a>
    @endif
</div>
