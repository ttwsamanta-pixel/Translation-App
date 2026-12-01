(() => {
    const states = new WeakMap();
    function cancel(picker) {
        if (!states.has(picker)) states.set(picker, { generation: 0 });
        const state = states.get(picker);
        clearTimeout(state.timer);
        if (state.controller) state.controller.abort();
        state.generation++;
        const results = picker.querySelector('.ttw-hub-results');
        results.replaceChildren();
        results.hidden = true;
        return state;
    }
    function choose(picker, id, label) {
        id = Number(id);
        if (!Number.isInteger(id) || id < 0) return;
        cancel(picker);
        const field = picker.querySelector('[name="ttw_hub_category"]');
        field.value = String(id);
        picker.querySelector('#ttw-hub-selected').textContent = id ? label : ttwHubPicker.empty;
        picker.querySelector('#ttw-hub-clear').hidden = !id;
        picker.querySelector('#ttw-hub-search').value = '';
        const status = picker.querySelector('#ttw-hub-status');
        status.textContent = '';
        // Keep the classic form and Gutenberg REST metadata synchronized.
        try {
            if (window.wp && wp.data) {
                const editor = wp.data.select('core/editor');
                if (editor && editor.getCurrentPostType() === 'page') {
                    wp.data.dispatch('core/editor').editPost({ meta: { _ttw_hub_category: id } });
                }
            }
        } catch (error) { status.textContent = ttwHubPicker.error; }
        field.dispatchEvent(new Event('input', { bubbles: true }));
        field.dispatchEvent(new Event('change', { bubbles: true }));
        picker.querySelector('#ttw-hub-search').focus();
    }
    // Editor meta boxes may be mounted or replaced after script initialization.
    document.addEventListener('input', event => {
        if (!event.target.matches('.ttw-hub-picker #ttw-hub-search')) return;
        const picker = event.target.closest('.ttw-hub-picker');
        const state = cancel(picker);
        const generation = state.generation;
        const term = event.target.value.trim();
        const status = picker.querySelector('#ttw-hub-status');
        status.textContent = '';
        if (term.length < 2) return;
        state.timer = setTimeout(async () => {
            state.controller = new AbortController();
            const results = picker.querySelector('.ttw-hub-results');
            try {
                const url = new URL(ttwHubPicker.url, location.href);
                url.search = new URLSearchParams({ action: 'ttw_hub_category_search', nonce: ttwHubPicker.nonce, q: term });
                const response = await fetch(url, { credentials: 'same-origin', signal: state.controller.signal });
                const payload = await response.json();
                if (state.generation !== generation || !picker.isConnected) return;
                if (!response.ok || !payload.success || !Array.isArray(payload.data)) throw new Error('Search failed');
                payload.data.forEach(item => {
                    const id = Number(item.id);
                    if (!Number.isInteger(id) || id <= 0) return;
                    const button = document.createElement('button');
                    button.type = 'button';
                    button.className = 'ttw-hub-result';
                    button.dataset.categoryId = id;
                    button.textContent = item.label;
                    results.append(button);
                });
                results.hidden = !results.children.length;
                status.textContent = results.children.length ? '' : ttwHubPicker.noResults;
            } catch (error) {
                if (error.name !== 'AbortError' && state.generation === generation) status.textContent = ttwHubPicker.error;
            }
        }, 250);
    });
    document.addEventListener('click', event => {
        const button = event.target.closest('.ttw-hub-result, .ttw-hub-picker #ttw-hub-clear');
        if (!button) return;
        event.preventDefault();
        event.stopPropagation();
        choose(button.closest('.ttw-hub-picker'), button.dataset.categoryId || 0, button.textContent);
    }, true);
    document.addEventListener('keydown', event => {
        const picker = event.target.closest('.ttw-hub-picker');
        if (!picker) return;
        const buttons = [...picker.querySelectorAll('.ttw-hub-result')];
        if (event.key === 'Escape') {
            cancel(picker);
            picker.querySelector('#ttw-hub-search').focus();
        } else if (buttons.length && ['ArrowDown', 'ArrowUp'].includes(event.key)) {
            event.preventDefault();
            const index = buttons.indexOf(event.target);
            buttons[(index + (event.key === 'ArrowDown' ? 1 : buttons.length - 1) + buttons.length) % buttons.length].focus();
        } else if (event.key === 'Enter' && event.target.id === 'ttw-hub-search') {
            event.preventDefault();
            if (buttons.length === 1) buttons[0].click();
        }
    });
})();
