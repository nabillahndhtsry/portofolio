@php
    $iconType = $type ?? 'plus';
@endphp
<span class="circle-icon-btn" aria-hidden="true">
    @if ($iconType === 'plus')
        <svg width="11" height="11" viewBox="0 0 12 12" fill="none">
            <line x1="6" y1="1.5" x2="6" y2="10.5" stroke="currentColor" stroke-width="1.2"/>
            <line x1="1.5" y1="6" x2="10.5" y2="6" stroke="currentColor" stroke-width="1.2"/>
        </svg>
    @elseif ($iconType === 'arrow-left')
        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
            <line x1="9.5" y1="6" x2="2.5" y2="6" stroke="currentColor" stroke-width="1.2"/>
            <polyline points="5.5,3 2.5,6 5.5,9" stroke="currentColor" stroke-width="1.2" fill="none"/>
        </svg>
    @else
        <svg width="12" height="12" viewBox="0 0 12 12" fill="none">
            <line x1="2.5" y1="6" x2="9.5" y2="6" stroke="currentColor" stroke-width="1.2"/>
            <polyline points="6.5,3 9.5,6 6.5,9" stroke="currentColor" stroke-width="1.2" fill="none"/>
        </svg>
    @endif
</span>
