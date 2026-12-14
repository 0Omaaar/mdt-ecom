{
    const preview = document.querySelector('[data-homepage-slides]');
    const buttons = preview.querySelectorAll('[data-homepage-slide]');
    const panels = preview.querySelectorAll('[data-homepage-panel]');

    preview.addEventListener('click', event => {
        const trigger = event.target.closest('[data-homepage-slide]');
        if (!trigger) return;
        buttons.forEach(button => button.setAttribute('aria-pressed', String(button === trigger)));
        panels.forEach(panel => { panel.hidden = panel.dataset.homepagePanel !== trigger.dataset.homepageSlide; });
    });
}
