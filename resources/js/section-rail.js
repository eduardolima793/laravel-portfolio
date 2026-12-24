const rail = document.querySelector('.section-rail');

if (rail) {
    const main = rail.parentElement;
    const points = rail.querySelector('[data-section-points]');
    const anchors = [...main.querySelectorAll(':scope > :is(h1, h2, section, article, .signal-contact)')]
        .map(section => section.querySelector('h1, h2, .signal-contact-link') ?? section);

    if (anchors.length) {
        const markers = Array.from({ length: anchors.length + 1 }, () => {
            const marker = document.createElement('span');
            marker.className = 'section-rail-point';
            points.append(marker);
            return marker;
        });

        function positionRail() {
            const bounds = main.getBoundingClientRect();
            const stops = anchors.map(anchor => {
                const heading = anchor.getBoundingClientRect();
                return heading.top - bounds.top + Math.min(heading.height / 2, 20);
            });
            const start = stops[0];
            const end = Math.max(bounds.height - 12, stops.at(-1) + 32);
            const distance = end - start;

            stops.push(end);
            rail.style.setProperty('--rail-top', `${start}px`);
            rail.style.setProperty('--rail-distance', `${distance}px`);
            rail.style.setProperty('--rail-duration', `${Math.min(22, Math.max(6, distance / 140))}s`);
            markers.forEach((marker, index) => {
                marker.style.insetBlockStart = `${stops[index] - start}px`;
            });
            rail.hidden = false;
        }

        new ResizeObserver(positionRail).observe(main);
        document.fonts.ready.then(positionRail);
    }
}
