// Livery's script. Everything works without it: it marks the part of a story being read, names it in the bar on
// small screens, and lets a tile grow into the story it opens.
const $$ = (q, el = document) => [...el.querySelectorAll(q)];
const stripe = document.querySelector('.stripe'),
    now = document.querySelector('.now');

if (stripe) {
    const lists = $$('.stripe ol, .now ol'),
        places = $$('[data-part]', stripe).map((li) => document.getElementById(li.dataset.part)),
        words = now.querySelector('[data-now]'),
        story = places[0];
    let waiting = false;
    const mark = () => {
        waiting = false;
        const line = innerHeight * 0.4,
            box = story.getBoundingClientRect();
        let on = 0;
        places.forEach((el, i) => {
            if (el && el.getBoundingClientRect().top <= line) on = i;
        });
        lists.forEach((list) =>
            [...list.children].forEach((li, i) => {
                li.classList.toggle('done', i < on);
                li.classList.toggle('here', i === on);
                if (i === on) li.firstElementChild.setAttribute('aria-current', 'true');
                else li.firstElementChild.removeAttribute('aria-current');
            }),
        );
        const here = lists[0].children[on];
        lists[0].scrollTop = here.offsetTop - lists[0].clientHeight / 2;
        const name = here.textContent.trim();
        if (words.textContent !== name) words.textContent = name;
        now.style.setProperty('--read', Math.min(1, Math.max(0, (line - box.top) / box.height)));
    };
    const later = () => {
        if (!waiting) {
            waiting = true;
            requestAnimationFrame(mark);
        }
    };
    addEventListener('scroll', later, { passive: true });
    addEventListener('resize', later);
    now.addEventListener('click', (e) => {
        if (e.target.closest('a')) now.open = false;
    });
    mark();
}

// The story a tile opens carries the same name, so the browser moves one into the other. One without the feature simply changes page.
addEventListener('click', (e) => {
    const tile = e.target.closest('.tile a')?.closest('.tile');
    if (!tile) return;
    $$('.hood').forEach((el) => {
        el.style.viewTransitionName = 'none';
    });
    $$('.tile').forEach((el) => {
        el.style.viewTransitionName = '';
    });
    tile.style.viewTransitionName = 'hood';
});

// The switch shows one button at a time, so the focus moves to the one that takes its place.
addEventListener('click', (e) => {
    const group = e.target.closest('[data-teme-scheme]')?.parentElement;
    if (group)
        $$('[data-teme-scheme]', group)
            .find((button) => button.offsetParent)
            ?.focus();
});

// The small-screen menu hangs from the bar and fills what is left of the screen under it.
document.querySelector('.all')?.addEventListener('toggle', (e) => {
    const bar = e.target.closest('.bar');
    bar.style.setProperty('--sheet-top', `${Math.max(0, bar.getBoundingClientRect().bottom)}px`);
});

// Escape and a click elsewhere fold the menu, the search and the list of sister sites.
const folds = $$('.bar details, .network details');
addEventListener('keydown', (e) => {
    if (e.key === 'Escape')
        folds.forEach((d) => {
            if (d.open) {
                d.open = false;
                d.firstElementChild.focus();
            }
        });
});
addEventListener('click', (e) =>
    folds.forEach((d) => {
        if (d.open && !d.contains(e.target)) d.open = false;
    }),
);
folds
    .filter((d) => d.matches('.find'))
    .forEach((d) =>
        d.addEventListener('toggle', () => {
            if (d.open) d.querySelector('input').focus();
        }),
    );

// A diagram on the front page moves with its slider. The page draws it as it stands first (views/cards/own/diagram.blade.php).
const DIAGRAMS = {
    // The engine is 220 kg and the rest of the car 1,050 kg, halfway between wheels 245 apart.
    balance(x) {
        const back = Math.round(((1050 * 122.5 + 220 * x) / (1270 * 245)) * 100),
            wide = 3.92 * back;
        return {
            move: { engine: { x: 62 + x }, bar: { x: +(412 - wide).toFixed(2), width: +wide.toFixed(2) } },
            say: { back, front: 100 - back },
        };
    },
    // The time a nose this long, in meters, takes to go by at 300 km/h.
    nose(m) {
        const n = m * 14,
            at = (part) => +(296 - n * part).toFixed(2);
        return {
            move: {
                nose: {
                    d: `M0 70 H${at(1)} C${at(0.55)} 72 ${at(0.28)} 106 296 130 C300 138 294 144 284 144 H0 Z`,
                },
                bar: { width: 27 * m },
            },
            say: { time: (m / (300 / 3.6)).toFixed(2) },
        };
    },
};
$$('[data-diagram]').forEach((el) => {
    const slider = el.querySelector('input');
    slider.parentElement.hidden = false;
    slider.addEventListener('input', () => {
        const { move, say } = DIAGRAMS[el.dataset.diagram](+slider.value);
        for (const [name, to] of Object.entries(move))
            for (const [k, v] of Object.entries(to))
                el.querySelector(`[data-move=${name}]`).setAttribute(k, v);
        for (const [name, n] of Object.entries(say)) el.querySelector(`[data-say=${name}]`).textContent = n;
    });
});
