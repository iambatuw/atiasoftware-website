@props([
    'name' => '',
    'class' => 'h-5 w-5',
])

@switch($name)
    @case('kasa')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
            <rect x="3.5" y="4" width="17" height="11" rx="2" fill="#E1F0FA" stroke="#228DCD" />
            <path stroke="#355872" stroke-linecap="round" d="M7.5 19h9M10 15v4M14 15v4M7.5 8.5h4M7.5 11.5h2.5" />
            <rect x="14" y="8" width="3" height="3.5" rx="0.6" fill="#228DCD" stroke="#228DCD" />
        </svg>
        @break
    @case('barkod')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="#355872" stroke-width="1.65" aria-hidden="true">
            <path stroke="#228DCD" stroke-linecap="round" d="M4 7V5.5A1.5 1.5 0 015.5 4H7M17 4h1.5A1.5 1.5 0 0120 5.5V7M20 17v1.5a1.5 1.5 0 01-1.5 1.5H17M7 20H5.5A1.5 1.5 0 014 18.5V17" />
            <path stroke-linecap="round" d="M7.5 8v8M10.5 8v8M13.5 8v8M16.5 8v8" />
        </svg>
        @break
    @case('terazi')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
            <path stroke="#228DCD" fill="#E1F0FA" stroke-linecap="round" stroke-linejoin="round" d="M5 7.5h14l-1 2.5H6L5 7.5z" />
            <path stroke="#355872" stroke-linecap="round" d="M12 10v3.5" />
            <rect x="4" y="13.5" width="16" height="6" rx="1.5" fill="#E1F0FA" stroke="#355872" />
            <path stroke="#228DCD" stroke-linecap="round" d="M8.5 16.5h7" />
        </svg>
        @break
    @case('okc')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.65" aria-hidden="true">
            <rect x="6" y="3" width="12" height="18" rx="2.5" fill="#E1F0FA" stroke="#355872" />
            <rect x="8.5" y="6" width="7" height="4.5" rx="1" fill="#FFFFFF" stroke="#228DCD" />
            <path stroke="#355872" stroke-linecap="round" d="M9 14h1.5M13.5 14H15M9 17h1.5M13.5 17H15" />
        </svg>
        @break
    @case('masa')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <circle cx="12" cy="6" r="2" fill="#E1F0FA" stroke="#228DCD" stroke-width="1.5" />
            <rect x="4" y="9.5" width="16" height="3" rx="1" fill="#E1F0FA" stroke="#355872" stroke-width="1.5" />
            <path d="M12 12.5v6.5M8.5 19h7" stroke="#355872" stroke-width="1.6" stroke-linecap="round" />
            <path d="M4.5 13v6M7 13v3M19.5 13v6M17 13v3" stroke="#228DCD" stroke-width="1.5" stroke-linecap="round" />
        </svg>
        @break
    @case('kumas')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 28 24" aria-hidden="true">
            <path d="M7 5h12.5a3 3.5 0 010 7H7" fill="#E1F0FA" stroke="#228DCD" stroke-width="1.5" stroke-linejoin="round" />
            <ellipse cx="7" cy="8.5" rx="3" ry="3.5" fill="#FFFFFF" stroke="#355872" stroke-width="1.5" />
            <circle cx="7" cy="8.5" r="1.1" fill="#228DCD" />
            <path d="M19.5 12v5.5A2 2 0 0117.5 19.5H6a2 2 0 01-2-2V12" fill="#E1F0FA" stroke="#355872" stroke-width="1.45" stroke-linejoin="round" />
            <path d="M8.5 14.8h6M8.5 17.2h4" stroke="#228DCD" stroke-width="1.4" stroke-linecap="round" />
            <circle cx="23.5" cy="14" r="2.2" fill="#E1F0FA" stroke="#228DCD" stroke-width="1.35" />
            <circle cx="23.5" cy="18.2" r="2.2" fill="#FFFFFF" stroke="#355872" stroke-width="1.35" />
        </svg>
        @break
    @case('depo')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 28 24" aria-hidden="true">
            <path d="M3 9.5L14 3.5l11 6V20a1 1 0 01-1 1H4a1 1 0 01-1-1V9.5z" fill="#E1F0FA" stroke="#355872" stroke-width="1.5" stroke-linejoin="round" />
            <rect x="7" y="11" width="14" height="10" fill="#FFFFFF" stroke="#355872" stroke-width="1.35" />
            <path d="M7 15.8h14M14 11v10" stroke="#228DCD" stroke-width="1.35" />
            <rect x="8.8" y="12.5" width="3.4" height="2" rx="0.4" fill="#228DCD" />
            <rect x="15.8" y="17.2" width="3.4" height="2.2" rx="0.4" fill="#355872" />
        </svg>
        @break
    @case('efatura')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M7 3.5h7.5L19 8v11.5a1.5 1.5 0 01-1.5 1.5H7A1.5 1.5 0 015.5 19.5V5A1.5 1.5 0 017 3.5z" fill="#E1F0FA" stroke="#355872" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M14.5 3.5V8H19" stroke="#355872" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M9.5 13.5l2 2 3.5-4" stroke="#228DCD" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
    @case('mali-muhur')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M12 2.75l1.95 1.15 2.25-.1 1.05 2 2 1.05-.1 2.25L20.3 11l-1.15 1.95.1 2.25-2 1.05-1.05 2-2.25-.1L12 19.3l-1.95-1.15-2.25.1-1.05-2-2-1.05.1-2.25L3.7 11l1.15-1.95-.1-2.25 2-1.05 1.05-2 2.25.1L12 2.75z" fill="#E1F0FA" stroke="#228DCD" stroke-width="1.45" stroke-linejoin="round" />
            <circle cx="12" cy="11" r="4.25" fill="#FFFFFF" stroke="#355872" stroke-width="1.35" />
            <path d="M10.15 11.1l1.25 1.25 2.55-2.65" stroke="#228DCD" stroke-width="1.65" stroke-linecap="round" stroke-linejoin="round" />
            <path d="M9.2 18.6v2.65l2.8-1.25 2.8 1.25V18.6" stroke="#355872" stroke-width="1.45" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
    @case('eirsaliye')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M3.5 6.5h11v9.5h-11V6.5z" fill="#E1F0FA" stroke="#355872" stroke-width="1.5" stroke-linejoin="round" />
            <path d="M14.5 9.5h3.8L20.5 12v4h-6V9.5z" fill="#FFFFFF" stroke="#228DCD" stroke-width="1.5" stroke-linejoin="round" />
            <circle cx="7.5" cy="17.5" r="1.75" fill="#FFFFFF" stroke="#355872" stroke-width="1.5" />
            <circle cx="17" cy="17.5" r="1.75" fill="#FFFFFF" stroke="#355872" stroke-width="1.5" />
        </svg>
        @break
    @case('emutabakat')
        <svg class="{{ $class }}" fill="none" viewBox="0 0 24 24" aria-hidden="true">
            <rect x="4" y="4" width="16" height="16" rx="2.5" fill="#E1F0FA" stroke="#355872" stroke-width="1.5" />
            <path d="M8 9.5h4.5M8 14.5h3.5" stroke="#355872" stroke-width="1.5" stroke-linecap="round" />
            <path d="M14.5 13l1.5 1.5 2.5-3" stroke="#228DCD" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
        @break
@endswitch
