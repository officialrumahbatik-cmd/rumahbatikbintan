(() => {
    'use strict';
    const editor = document.querySelector('[data-translation-editor]');
    if (!editor) return;

    const selectors = editor.querySelector('[data-translation-selectors]');
    const form = editor.querySelector('[data-translation-form]');
    const search = editor.querySelector('[data-translation-search]');
    const filters = [...editor.querySelectorAll('[data-translation-filter]')];
    const saveButton = editor.querySelector('[data-translation-save]');
    const saveStatus = editor.querySelector('[data-translation-save-status]');
    const results = editor.querySelector('[data-translation-results]');
    const empty = editor.querySelector('[data-translation-empty]');
    const sections = [...editor.querySelectorAll('[data-translation-section]')];
    const rows = [...editor.querySelectorAll('[data-translation-field]')].map((element) => ({
        element,
        input: element.querySelector('textarea'),
        reviewed: element.querySelector('input[type="checkbox"]'),
        marker: element.querySelector('[data-translation-dirty]'),
    }));
    let submitting = false;
    const dirty = (row) => row.input.value !== row.input.dataset.originalValue || Boolean(row.reviewed?.checked);
    const changedCount = () => rows.filter(dirty).length;

    function filterRows() {
        const query = search.value.trim().toLocaleLowerCase();
        const reviewOnly = filters.find((filter) => filter.checked)?.value === 'review';
        let visible = 0;
        for (const row of rows) {
            const matches = `${row.element.dataset.search} ${row.input.value}`.toLocaleLowerCase().includes(query);
            row.element.hidden = row.element.dataset.invalid !== 'true'
                && (!matches || (reviewOnly && row.element.dataset.status === 'current'));
            if (!row.element.hidden) visible++;
        }
        for (const section of sections) {
            section.hidden = [...section.querySelectorAll('[data-translation-field]')].every((field) => field.hidden);
        }
        const message = `${visible} dari ${rows.length} teks ditampilkan`;
        if (results.textContent !== message) results.textContent = message;
        empty.hidden = visible > 0;
    }

    function update() {
        for (const row of rows) {
            row.marker.hidden = !dirty(row);
        }
        const count = changedCount();
        saveButton.disabled = count === 0;
        const message = count ? `${count} perubahan belum disimpan` : 'Tidak ada perubahan yang belum disimpan';
        if (saveStatus.textContent !== message) saveStatus.textContent = message;
    }

    const choices = [...selectors.querySelectorAll('input[type="radio"], select')];
    function restoreContext() {
        for (const input of choices) {
            if (input.type === 'radio') input.checked = input.value === editor.dataset.locale;
            else input.value = editor.dataset.group;
        }
    }
    restoreContext();
    choices.forEach((input) => input.addEventListener('change', () => selectors.requestSubmit()));
    selectors.addEventListener('submit', (event) => {
        if (changedCount() && !window.confirm('Perubahan terjemahan belum disimpan. Pindah dan abaikan perubahan?')) {
            event.preventDefault();
            restoreContext();
            return;
        }
        submitting = true;
    });

    form.addEventListener('input', update);
    form.addEventListener('change', update);
    search.addEventListener('input', filterRows);
    filters.forEach((filter) => filter.addEventListener('change', filterRows));
    form.addEventListener('submit', (event) => {
        if (!changedCount()) event.preventDefault();
        else submitting = true;
    });
    // Keep the full form usable without JS; submit only changed/reviewed rows when enhanced.
    // Do not disable controls: browsers may restore this page from their back/forward cache.
    form.addEventListener('formdata', (event) => {
        for (const row of rows) {
            if (!dirty(row)) {
                row.element.querySelectorAll('[name]').forEach((input) => event.formData.delete(input.name));
            }
        }
    });
    window.addEventListener('beforeunload', (event) => {
        if (!submitting && changedCount()) {
            event.preventDefault();
            event.returnValue = '';
        }
    });
    window.addEventListener('pageshow', () => { submitting = false; restoreContext(); update(); filterRows(); });

    editor.querySelector('[data-translation-tools]').hidden = false;
    editor.querySelector('[data-translation-load]').hidden = true;
    update();
    filterRows();
    if (editor.dataset.open === 'true' && typeof window.switchTab === 'function') {
        window.switchTab('sec-translations');
        const invalid = rows.find((row) => row.element.dataset.invalid === 'true');
        if (invalid) {
            invalid.input.focus({ preventScroll: true });
            invalid.input.scrollIntoView({ block: 'center', behavior: 'instant' });
        }
    }
})();
