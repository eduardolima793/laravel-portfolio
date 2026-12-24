<svg class="signal-backdrop" viewBox="0 0 1440 680" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
    <defs>
        <pattern id="signal-background-grid" width="40" height="40" patternUnits="userSpaceOnUse">
            <path d="M40 0H0V40" fill="none"/>
        </pattern>
        <path id="signal-background-top" d="M-50 95H236Q254 95 254 113V168Q254 186 272 186H512Q530 186 530 168V100Q530 82 548 82H1490" pathLength="100"/>
        <path id="signal-background-center" d="M-50 315H285Q303 315 303 333V388Q303 406 321 406H680Q698 406 698 388V319Q698 301 716 301H1490" pathLength="100"/>
        <path id="signal-background-bottom" d="M-50 588H462Q480 588 480 570V533Q480 515 498 515H941Q959 515 959 533V582Q959 600 977 600H1490" pathLength="100"/>
    </defs>
    <rect class="signal-backdrop-grid" width="1440" height="680" fill="url(#signal-background-grid)"/>
    <g class="signal-backdrop-cables"><use href="#signal-background-top"/><use href="#signal-background-center"/><use href="#signal-background-bottom"/></g>
    <g class="signal-backdrop-packets"><use href="#signal-background-top"/><use href="#signal-background-center"/><use href="#signal-background-bottom"/></g>
    <g class="signal-backdrop-junctions">
        <circle cx="254" cy="140" r="3"/><circle cx="530" cy="130" r="4"/><circle cx="303" cy="365" r="3"/>
        <circle cx="698" cy="345" r="4"/><circle cx="480" cy="551" r="3"/><circle cx="959" cy="558" r="4"/>
    </g>
</svg>
