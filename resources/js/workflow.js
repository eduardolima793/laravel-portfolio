function initialiseWorkflow(consoleElement) {
    const scenarioList = consoleElement.querySelector('[data-scenarios]');
    const selectors = Array.from(scenarioList.querySelectorAll('[data-scenario]'));
    const flows = Array.from(consoleElement.querySelectorAll('[data-flow]'), element => ({
        element,
        nodes: Array.from(element.querySelectorAll('[data-node]')),
        descriptions: Array.from(element.querySelectorAll('[data-copy]')),
        wires: Array.from(element.querySelectorAll('[data-wire]')),
        button: element.querySelector('[data-play]'),
        label: element.querySelector('[data-play-label]'),
        done: element.querySelector('[data-done]'),
        reviewStep: Number(element.dataset.reviewStep ?? -1),
    }));

    let active = flows[0];
    let step = 0;
    let mode = 'ready';
    let timeout;
    const stepDuration = 1120;

    const labels = {
        ready: consoleElement.dataset.run,
        running: consoleElement.dataset.pause,
        paused: consoleElement.dataset.resume,
        review: consoleElement.dataset.review,
        complete: consoleElement.dataset.replay,
    };

    function render() {
        active.element.dataset.mode = mode;
        active.label.textContent = labels[mode];
        active.done.hidden = mode !== 'complete';
        active.nodes.forEach((node, index) => {
            if (index === step) {
                node.setAttribute('aria-current', 'step');
            } else {
                node.removeAttribute('aria-current');
            }
            node.classList.toggle('is-passed', index < step || mode === 'complete');
            active.descriptions[index].hidden = index !== step;
        });
        active.wires.forEach((wire, index) => {
            wire.classList.toggle('is-live', mode === 'running' && index === step);
            wire.classList.toggle('is-passed', index < step);
        });
    }

    function schedule() {
        render();
        timeout = window.setTimeout(advance, stepDuration);
    }

    function advance() {
        if (step === active.reviewStep) {
            mode = 'review';
        } else if (step === active.nodes.length - 1) {
            mode = 'complete';
        } else {
            step += 1;
            schedule();
            return;
        }
        render();
    }

    function play() {
        if (mode === 'running') {
            window.clearTimeout(timeout);
            mode = 'paused';
            render();
            return;
        }
        if (mode === 'review') {
            step += 1;
        }
        if (mode === 'ready' || mode === 'complete') {
            step = 0;
        }
        mode = 'running';
        schedule();
    }

    selectors.forEach((button, index) => {
        button.addEventListener('click', () => {
            if (flows[index] === active) {
                return;
            }
            window.clearTimeout(timeout);
            active = flows[index];
            mode = 'ready';
            step = 0;
            flows.forEach((flow, item) => {
                flow.element.hidden = flow !== active;
                selectors[item].setAttribute('aria-pressed', String(flow === active));
            });
            render();
        });
    });

    flows.forEach(flow => {
        flow.element.querySelectorAll('[data-static-node]').forEach(label => { label.hidden = true; });
        flow.nodes.forEach((node, index) => {
            node.hidden = false;
            node.addEventListener('click', () => {
                window.clearTimeout(timeout);
                step = index;
                mode = 'ready';
                render();
            });
        });
        flow.button.hidden = false;
        flow.button.addEventListener('click', play);
    });

    document.addEventListener('visibilitychange', () => {
        if (document.hidden && mode === 'running') {
            play();
        }
    });
    consoleElement.dataset.enhanced = '';
    scenarioList.hidden = false;
    render();
}

document.querySelectorAll('[data-workflow]').forEach(initialiseWorkflow);

const motionToggle = document.querySelector('[data-motion-toggle]');
const hero = motionToggle?.closest('[data-signal-hero]');

if (motionToggle && hero && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    function updateMotionToggle() {
        const label = hero.dataset.motion === 'paused' ? motionToggle.dataset.play : motionToggle.dataset.pause;
        motionToggle.setAttribute('aria-label', label);
        motionToggle.title = label;
    }

    updateMotionToggle();
    motionToggle.hidden = false;
    motionToggle.addEventListener('click', () => {
        hero.dataset.motion = hero.dataset.motion === 'paused' ? 'running' : 'paused';
        updateMotionToggle();
    });
}
