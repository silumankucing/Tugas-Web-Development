@props(['name', 'size' => 20])

<svg class="icon" width="{{ $size }}" height="{{ $size }}" viewBox="0 0 24 24" fill="none"
    stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
    @switch($name)
        @case('arrow-right')
            <path d="M5 12h14" /><path d="m13 6 6 6-6 6" />
            @break

        @case('arrow-up-right')
            <path d="M7 17 17 7" /><path d="M8 7h9v9" />
            @break

        @case('chevron-left')
            <path d="m15 18-6-6 6-6" />
            @break

        @case('chevron-right')
            <path d="m9 18 6-6-6-6" />
            @break

        @case('search')
            <circle cx="11" cy="11" r="7" /><path d="m20 20-3.6-3.6" />
            @break

        @case('sort')
            <path d="M8 6h10" /><path d="M8 12h7" /><path d="M8 18h4" />
            <path d="M4 4v16" /><path d="m2 18 2 2 2-2" />
            @break

        @case('calendar')
            <rect x="3" y="5" width="18" height="16" rx="3" /><path d="M8 3v4" /><path d="M16 3v4" />
            <path d="M3 10h18" />
            @break

        @case('message')
            <path d="M21 12a8 8 0 0 1-8 8H8l-4 2 1.2-4.4A8 8 0 1 1 21 12Z" />
            @break

        @case('folder')
            <path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v8a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Z" />
            @break

        @case('layers')
            <path d="m12 3 9 5-9 5-9-5 9-5Z" /><path d="m3 13 9 5 9-5" />
            <path d="m3 17.5 9 5 9-5" />
            @break

        @case('briefcase')
            <rect x="3" y="7" width="18" height="13" rx="3" /><path d="M9 7V5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2v2" />
            <path d="M3 12h18" />
            @break

        @case('grid')
            <rect x="3" y="3" width="8" height="8" rx="2" /><rect x="13" y="3" width="8" height="8" rx="2" />
            <rect x="3" y="13" width="8" height="8" rx="2" /><rect x="13" y="13" width="8" height="8" rx="2" />
            @break

        @case('plus')
            <path d="M12 5v14" /><path d="M5 12h14" />
            @break

        @case('pencil')
            <path d="m16.5 3.5 4 4L8 20l-5 1 1-5Z" /><path d="m14 6 4 4" />
            @break

        @case('trash')
            <path d="M4 7h16" /><path d="M10 11v6" /><path d="M14 11v6" />
            <path d="M6 7l1 13a2 2 0 0 0 2 2h6a2 2 0 0 0 2-2l1-13" />
            <path d="M9 7V4h6v3" />
            @break

        @case('eye')
            <path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z" />
            <circle cx="12" cy="12" r="3" />
            @break

        @case('check')
            <path d="m4 12.5 5 5L20 6.5" />
            @break

        @case('alert')
            <path d="M10.3 3.9 1.8 18a2 2 0 0 0 1.7 3h17a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z" />
            <path d="M12 9v4" /><path d="M12 17h.01" />
            @break

        @case('x')
            <path d="M18 6 6 18" /><path d="m6 6 12 12" />
            @break

        @case('menu')
            <path d="M4 6h16" /><path d="M4 12h16" /><path d="M4 18h16" />
            @break

        @case('home')
            <path d="m3 11 9-8 9 8" /><path d="M5 10v10h14V10" />
            @break

        @case('dashboard')
            <rect x="3" y="3" width="8" height="10" rx="2" /><rect x="13" y="3" width="8" height="6" rx="2" />
            <rect x="13" y="11" width="8" height="10" rx="2" /><rect x="3" y="15" width="8" height="6" rx="2" />
            @break

        @case('layout-dashboard')
            <rect x="3" y="3" width="18" height="18" rx="3" /><path d="M9 3v18" /><path d="M9 9h12" />
            @break

        @case('book')
            <path d="M4 5a2 2 0 0 1 2-2h13v18H6a2 2 0 0 0-2 2Z" /><path d="M4 19a2 2 0 0 1 2-2h13" />
            @break

        @case('code')
            <path d="m8 8-4 4 4 4" /><path d="m16 8 4 4-4 4" /><path d="m14 4-4 16" />
            @break

        @case('user')
            <circle cx="12" cy="8" r="4" /><path d="M4 21a8 8 0 0 1 16 0" />
            @break

        @case('mail')
            <rect x="3" y="5" width="18" height="14" rx="3" /><path d="m4 7 8 6 8-6" />
            @break

        @case('map-pin')
            <path d="M12 21s7-6.2 7-11a7 7 0 1 0-14 0c0 4.8 7 11 7 11Z" /><circle cx="12" cy="10" r="2.5" />
            @break

        @case('clock')
            <circle cx="12" cy="12" r="9" /><path d="M12 7v5l3 2" />
            @break

        @case('external-link')
            <path d="M14 3h7v7" /><path d="M21 3 11 13" />
            <path d="M19 14v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h4" />
            @break

        @case('sparkles')
            <path d="M12 3l1.8 4.7L18.5 9.5 13.8 11.3 12 16l-1.8-4.7L5.5 9.5l4.7-1.8Z" />
            <path d="M19 15l.9 2.1L22 18l-2.1.9L19 21l-.9-2.1L16 18l2.1-.9Z" />
            @break

        @case('github')
            <path d="M9 19c-4 1.5-4-2.5-6-3m12 6v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12.3 12.3 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.6.6-.6 1.2-.5 2V22" />
            @break

        @case('linkedin')
            <rect x="3" y="3" width="18" height="18" rx="3" /><path d="M8 10v7" /><path d="M8 7v.01" />
            <path d="M12 17v-4a2 2 0 0 1 4 0v4" />
            @break

        @case('instagram')
            <rect x="3" y="3" width="18" height="18" rx="5" /><circle cx="12" cy="12" r="4" />
            <path d="M17.5 6.5v.01" />
            @break

        @default
            <circle cx="12" cy="12" r="9" />
    @endswitch
</svg>
