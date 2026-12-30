export function initSonicZkInteractions() {
    // 5-Layer Mechanism Tab Switcher
    const layerTabs = document.querySelectorAll('.layer-tab-btn');
    const layerPanels = document.querySelectorAll('.layer-panel');

    if (layerTabs.length > 0 && layerPanels.length > 0) {
        layerTabs.forEach((tab) => {
            tab.addEventListener('click', () => {
                const targetStep = tab.getAttribute('data-layer-tab');
                layerTabs.forEach((btn) => {
                    const active = btn.getAttribute('data-layer-tab') === targetStep;
                    btn.setAttribute('aria-selected', active ? 'true' : 'false');
                    btn.classList.toggle('border-plum', active);
                    btn.classList.toggle('ring-1', active);
                    btn.classList.toggle('ring-plum', active);
                    btn.classList.toggle('border-hairline', !active);
                });

                layerPanels.forEach((panel) => {
                    const match = panel.getAttribute('data-layer-panel') === targetStep;
                    panel.classList.toggle('hidden', !match);
                    panel.classList.toggle('block', match);
                });
            });
        });
    }

    // Threat Matrix Category Filter
    const threatButtons = document.querySelectorAll('.threat-filter-btn');
    const threatCards = document.querySelectorAll('[data-threat-card]');

    if (threatButtons.length > 0 && threatCards.length > 0) {
        threatButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-threat-filter') || 'all';
                threatButtons.forEach((b) => {
                    const active = b.getAttribute('data-threat-filter') === filter;
                    b.classList.toggle('bg-plum', active);
                    b.classList.toggle('text-paper', active);
                    b.classList.toggle('border-plum', active);
                    b.classList.toggle('bg-alabaster', !active);
                    b.classList.toggle('text-ink-muted', !active);
                    b.classList.toggle('border-hairline', !active);
                });

                threatCards.forEach((card) => {
                    const category = card.getAttribute('data-threat-category');
                    const visible = filter === 'all' || category === filter;
                    card.classList.toggle('hidden', !visible);
                });
            });
        });
    }

    // Bibliography Search & Category Filter
    const refInput = document.getElementById('ref-search-input');
    const refButtons = document.querySelectorAll('.ref-filter-btn');
    const refItems = document.querySelectorAll('[data-ref-item]');
    const refEmpty = document.getElementById('ref-empty-state');

    if (refItems.length > 0) {
        let activeCategory = 'all';

        const applyRefFilters = () => {
            const query = (refInput?.value || '').trim().toLowerCase();
            let visibleCount = 0;

            refItems.forEach((item) => {
                const category = item.getAttribute('data-ref-category') || '';
                const text = item.getAttribute('data-ref-text') || '';
                const matchesCategory = activeCategory === 'all' || category === activeCategory;
                const matchesQuery = query === '' || text.includes(query);
                const visible = matchesCategory && matchesQuery;

                item.classList.toggle('hidden', !visible);
                if (visible) {
                    visibleCount += 1;
                }
            });

            if (refEmpty) {
                refEmpty.classList.toggle('hidden', visibleCount > 0);
            }
        };

        refInput?.addEventListener('input', applyRefFilters);

        refButtons.forEach((btn) => {
            btn.addEventListener('click', () => {
                activeCategory = btn.getAttribute('data-ref-filter') || 'all';
                refButtons.forEach((b) => {
                    const active = b.getAttribute('data-ref-filter') === activeCategory;
                    b.classList.toggle('bg-plum', active);
                    b.classList.toggle('text-paper', active);
                    b.classList.toggle('border-plum', active);
                    b.classList.toggle('bg-paper', !active);
                    b.classList.toggle('text-ink-muted', !active);
                    b.classList.toggle('border-hairline', !active);
                });
                applyRefFilters();
            });
        });
    }
}
