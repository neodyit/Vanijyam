@php
    $variant = $variant ?? 'full'; // 'icon', 'wordmark', 'full'
    $size = $size ?? 34;
    $dark = $dark ?? false;
    $textColor = $dark ? '#ffffff' : '#5c1610';
    $goldColor = '#c98e27';
@endphp
<span style="display:inline-flex;align-items:center;gap:9px;vertical-align:middle;">
    @if ($variant === 'icon' || $variant === 'full')
        <svg width="{{ $size }}" height="{{ $size }}" viewBox="0 0 64 64" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
            <rect width="64" height="64" rx="14" fill="{{ $dark ? 'rgba(255,255,255,0.08)' : '#fdf6ec' }}" stroke="{{ $goldColor }}" stroke-width="2"/>
            <path d="M12 18L30 52L48 18H39L30 37L21 18H12Z" fill="{{ $dark ? '#ffffff' : '#5c1610' }}"/>
            <rect x="25" y="24" width="4" height="10" rx="1" fill="{{ $goldColor }}"/>
            <rect x="31" y="19" width="4" height="15" rx="1" fill="{{ $goldColor }}"/>
            <rect x="37" y="14" width="4" height="16" rx="1" fill="{{ $goldColor }}"/>
            <path d="M11 36C20 42 36 38 51 22" stroke="{{ $goldColor }}" stroke-width="3" stroke-linecap="round"/>
            <path d="M46 21L52 21L51 27" stroke="{{ $goldColor }}" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    @endif
    @if ($variant === 'wordmark' || $variant === 'full')
        <span style="display:inline-flex;flex-direction:column;line-height:1.05;">
            <span style="font-family:Georgia, 'Times New Roman', serif;font-weight:800;font-size:1.12rem;color:{{ $textColor }};letter-spacing:.01em;">Vanijyam</span>
            <span style="font-size:.64rem;font-weight:800;letter-spacing:.22em;color:{{ $goldColor }};text-transform:uppercase;">ERP</span>
        </span>
    @endif
</span>
