@php
    $points = [
        [96, 224], [224, 608], [352, 96], [416, 416], [480, 672],
        [544, 224], [608, 544], [672, 96], [736, 352], [800, 736],
        [864, 224], [928, 608], [1056, 352], [1184, 160], [1184, 672],
    ];
@endphp
<svg class="pulse-grid" viewBox="0 0 1280 832" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">
    <defs>
        <pattern id="pulse-grid-spacing" width="64" height="64" patternUnits="userSpaceOnUse">
            <circle class="pulse-grid-dot" cx="32" cy="32" r="1.25"/>
        </pattern>
    </defs>
    <rect width="1280" height="832" fill="url(#pulse-grid-spacing)"/>
    <g class="pulse-grid-signals">
        @foreach($points as [$x, $y])
            <circle cx="{{ $x }}" cy="{{ $y }}" r="2.6" style="--pulse-order: {{ $loop->index }}"/>
        @endforeach
    </g>
</svg>
