document.querySelectorAll('[data-analytics-feed]').forEach(feed => {
    const button = feed.querySelector('[data-feed-next]');
    if (!button) return;

    const rows = feed.querySelector('[data-feed-rows]');
    const status = feed.querySelector('[data-feed-status]');
    let next = button.dataset.feedNext;
    let automatic = true;

    async function loadRows() {
        if (!next || button.disabled) return;
        button.disabled = true;
        button.textContent = 'Chargement…';
        rows.setAttribute('aria-busy', 'true');

        try {
            const response = await fetch(next, { headers: { Accept: 'application/json' } });
            if (!response.ok) throw new Error();
            const batch = await response.json();
            rows.insertAdjacentHTML('beforeend', batch.html);
            next = batch.next;
            status.textContent = rows.rows.length + ' lignes affichées' + (next ? '' : ' · fin de la liste');
            button.hidden = !next;
            button.textContent = 'Voir la suite';
            if (!next) {
                observer?.disconnect();
                if (document.activeElement === button) {
                    status.tabIndex = -1;
                    status.focus({ preventScroll: true });
                }
            }
        } catch {
            automatic = false;
            status.textContent = 'Le chargement a échoué.';
            button.textContent = 'Réessayer';
        } finally {
            rows.removeAttribute('aria-busy');
            button.disabled = false;
        }
    }

    const observer = 'IntersectionObserver' in window
        ? new IntersectionObserver(entries => {
            if (automatic && entries.some(entry => entry.isIntersecting)) loadRows();
        }, { rootMargin: '0px 0px 100px 0px' })
        : null;
    button.addEventListener('click', loadRows);
    button.hidden = false;
    observer?.observe(button);
});

const panel = document.querySelector('[data-year-panel]');
const yearForm = panel.querySelector('[data-year-form]');
const chart = panel.querySelector('[data-year-chart]');
const yearStatus = panel.querySelector('[data-year-status]');
let reportRequest;

yearForm.addEventListener('change', () => yearForm.requestSubmit());
yearForm.addEventListener('submit', async event => {
    event.preventDefault();
    reportRequest?.abort();
    const request = new AbortController();
    reportRequest = request;

    const url = new URL(yearForm.dataset.endpoint);
    url.searchParams.set('year', yearForm.elements.year.value);
    url.searchParams.set('metric', yearForm.elements.metric.value);
    chart.setAttribute('aria-busy', 'true');
    yearStatus.hidden = false;
    yearStatus.textContent = 'Chargement du graphique…';

    try {
        const response = await fetch(url, { signal: request.signal, headers: { Accept: 'application/json' } });
        if (!response.ok) throw new Error();
        const { html } = await response.json();
        if (request.signal.aborted) return;
        chart.innerHTML = html;
        const report = chart.querySelector('[data-year-report]');
        const pageUrl = new URL(location.href);
        for (const key of ['year', 'metric']) {
            pageUrl.searchParams.set(key, report.dataset[key]);
            document.querySelector('[data-current-' + key + ']').value = report.dataset[key];
        }
        history.replaceState(null, '', pageUrl);
        yearStatus.hidden = true;
    } catch {
        if (request.signal.aborted) return;
        yearStatus.textContent = 'Graphique indisponible. Cliquez sur Afficher pour réessayer.';
    } finally {
        if (!request.signal.aborted) chart.removeAttribute('aria-busy');
    }
});

chart.addEventListener('click', event => {
    const month = event.target.closest('[data-month]');
    if (!month) return;

    const report = month.closest('[data-year-report]');
    report.querySelector('[aria-pressed="true"]').setAttribute('aria-pressed', 'false');
    month.setAttribute('aria-pressed', 'true');
    report.querySelector('[data-month-value]').textContent = month.dataset.value;
    report.querySelector('[data-month-label]').textContent = month.dataset.month;
});
