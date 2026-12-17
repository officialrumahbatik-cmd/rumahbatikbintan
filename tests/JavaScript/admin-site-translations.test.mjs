import test from 'node:test';
import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import vm from 'node:vm';

const source = readFileSync(new URL('../../public/js/admin-site-translations.js', import.meta.url), 'utf8');

function setup({ open = true, editorPresent = true, confirm = false, restored = false, invalid = false } = {}) {
    class Element {
        constructor(properties = {}) { Object.assign(this, { dataset: {}, value: '', checked: false, hidden: false, events: {} }, properties); }
        addEventListener(type, callback) { (this.events[type] ||= []).push(callback); }
        fire(type, properties = {}) {
            const event = { target: this, defaultPrevented: false, preventDefault() { this.defaultPrevented = true; }, ...properties };
            for (const callback of this.events[type] || []) callback(event);
            return event;
        }
        focus() { this.focused = true; }
        scrollIntoView() { this.scrolled = true; }
    }
    const selections = [], navigation = [], confirmations = [];
    const locale = new Element({ type: 'radio', value: 'en', checked: true });
    const chinese = new Element({ type: 'radio', value: 'zh' });
    const group = new Element({ value: 'Beranda' });
    const selectors = new Element();
    selectors.querySelectorAll = () => [locale, chinese, group];
    selectors.requestSubmit = () => {
        if (!selectors.fire('submit').defaultPrevented) selections.push({ locale: chinese.checked ? 'zh' : 'en', group: group.value });
    };
    const form = new Element(), search = new Element(), save = new Element(), status = new Element();
    const results = new Element(), empty = new Element(), tools = new Element({ hidden: true }), load = new Element();
    const reviewFilter = new Element({ value: 'review', checked: true });
    const allFilter = new Element({ value: 'all' });
    function field(key, state, value, searchText) {
        const element = new Element({ dataset: { status: state, invalid: invalid && state === 'current' ? 'true' : 'false', search: searchText } });
        const input = new Element({ name: `translations[${key}]`, value, dataset: { originalValue: value } });
        const reviewed = state === 'outdated' ? new Element({ type: 'checkbox', name: `reviewed[${key}]` }) : null;
        const hash = new Element({ name: `source_hashes[${key}]`, value: `hash-${key}` });
        const marker = new Element({ hidden: true });
        element.querySelector = (selector) => ({ textarea: input, 'input[type="checkbox"]': reviewed, '[data-translation-dirty]': marker })[selector];
        element.querySelectorAll = () => [hash, input, ...(reviewed ? [reviewed] : [])];
        return { element, input, reviewed, hash, marker };
    }
    const rows = [field('hero_title', 'current', 'A current title', 'Pembuka halaman Judul Judul Indonesia'), field('hero_lead_text', 'outdated', 'An old description', 'Pembuka halaman Deskripsi utama Cerita sanggar'), field('hero_tagline', 'missing', '', 'Kalimat penutup Jelajahi Bintan')];
    if (restored) rows[1].input.value = 'Restored unsaved draft';
    const sections = [new Element(), new Element()];
    sections[0].querySelectorAll = () => rows.slice(0, 2).map((row) => row.element);
    sections[1].querySelectorAll = () => [rows[2].element];
    const singles = {
        '[data-translation-selectors]': selectors, '[data-translation-form]': form,
        '[data-translation-search]': search, '[data-translation-save]': save,
        '[data-translation-save-status]': status, '[data-translation-results]': results,
        '[data-translation-empty]': empty, '[data-translation-tools]': tools,
        '[data-translation-load]': load,
    };
    const editor = new Element({ dataset: { open: String(open), locale: 'en', group: 'Beranda' } });
    editor.querySelector = (selector) => singles[selector];
    editor.querySelectorAll = (selector) => ({ '[data-translation-filter]': [reviewFilter, allFilter], '[data-translation-section]': sections, '[data-translation-field]': rows.map((row) => row.element) })[selector] || [];
    const window = new Element();
    window.confirm = (message) => { confirmations.push(message); return confirm; };
    window.switchTab = (tab) => navigation.push(tab);
    vm.runInNewContext(source, { document: { querySelector: () => editorPresent ? editor : null }, window });
    return {
        locale, chinese, group, selections, navigation, confirmations, rows, form, search, save, status, results, empty, tools, load, sections, window,
        filter(value) { reviewFilter.checked = value === 'review'; allFilter.checked = value === 'all'; allFilter.fire('change'); },
        edit(index, value) { rows[index].input.value = value; form.fire('input'); },
    };
}

test('language tabs and section selection load the selected context without a redundant load button', () => {
    const ui = setup();
    ui.group.value = 'Tahap workshop';
    ui.locale.checked = false; ui.chinese.checked = true; ui.chinese.fire('change');
    assert.deepEqual(ui.selections, [{ locale: 'zh', group: 'Tahap workshop' }]);
    assert.deepEqual(ui.navigation, ['sec-translations']);
    assert.equal(ui.load.hidden, true);
    assert.equal(ui.tools.hidden, false);
});

test('section selection retains the selected language and pages without an editor are left alone', () => {
    const ui = setup({ open: false });
    ui.locale.checked = false; ui.chinese.checked = true;
    ui.group.value = 'Tanya jawab'; ui.group.fire('change');
    assert.deepEqual(ui.selections, [{ locale: 'zh', group: 'Tanya jawab' }]);
    assert.deepEqual(ui.navigation, []);
    assert.deepEqual(setup({ editorPresent: false }).navigation, []);
});

test('review filters and search match Indonesian and translations while preserving drafts', () => {
    const ui = setup();
    assert.equal(ui.rows[0].element.hidden, true);
    assert.equal(ui.results.textContent, '2 dari 3 teks ditampilkan');
    ui.search.value = 'CERITA'; ui.search.fire('input');
    assert.equal(ui.rows[1].element.hidden, false);
    assert.equal(ui.sections[1].hidden, true);
    ui.edit(1, 'A translated studio story');
    ui.search.value = 'translated'; ui.search.fire('input');
    assert.equal(ui.rows[1].element.hidden, false);
    ui.edit(1, 'Another draft');
    assert.equal(ui.rows[1].element.hidden, false, 'editing a search result must not hide the focused field');
    ui.search.value = 'no match'; ui.search.fire('input');
    assert.equal(ui.empty.hidden, false);
    assert.equal(ui.rows[1].input.value, 'Another draft');
    ui.search.value = ''; ui.filter('all');
    assert.ok(ui.rows.every((row) => !row.element.hidden));
});

test('dirty counts include edits and explicit reviews, and reverting an edit clears it', () => {
    const ui = setup();
    assert.equal(ui.save.disabled, true);
    ui.edit(1, 'A revised description');
    assert.equal(ui.save.disabled, false);
    assert.equal(ui.status.textContent, '1 perubahan belum disimpan');
    assert.equal(ui.rows[1].marker.hidden, false);
    ui.edit(1, 'An old description');
    assert.equal(ui.save.disabled, true);
    ui.rows[1].reviewed.checked = true; ui.form.fire('change');
    assert.equal(ui.save.disabled, false);
    assert.equal(ui.status.textContent, '1 perubahan belum disimpan');
    assert.equal(setup({ restored: true }).save.disabled, false, 'server-restored drafts stay marked as unsaved');
});

test('cancelling language or section changes restores the selected context and retains the draft', () => {
    const ui = setup();
    ui.edit(1, 'Unsaved translation');
    ui.locale.checked = false; ui.chinese.checked = true; ui.chinese.fire('change');
    assert.equal(ui.locale.checked, true);
    assert.equal(ui.chinese.checked, false);
    ui.group.value = 'Tanya jawab'; ui.group.fire('change');
    assert.equal(ui.group.value, 'Beranda');
    assert.equal(ui.selections.length, 0);
    assert.equal(ui.confirmations.length, 2);
    assert.equal(ui.rows[1].input.value, 'Unsaved translation');
    assert.equal(ui.window.fire('beforeunload').defaultPrevented, true);
});

test('confirmed navigation and saving avoid a second leave-page warning; back navigation restores protection', () => {
    const ui = setup({ confirm: true });
    ui.edit(1, 'Unsaved translation');
    ui.group.value = 'Tanya jawab'; ui.group.fire('change');
    assert.equal(ui.selections.length, 1);
    assert.equal(ui.window.fire('beforeunload').defaultPrevented, false);
    ui.window.fire('pageshow');
    assert.equal(ui.group.value, 'Beranda', 'back navigation restores the displayed editor context');
    assert.equal(ui.window.fire('beforeunload').defaultPrevented, true);
    assert.equal(ui.form.fire('submit').defaultPrevented, false);
    assert.equal(ui.window.fire('beforeunload').defaultPrevented, false);
    assert.equal(setup().form.fire('submit').defaultPrevented, true);
});

test('saving sends only edited or reviewed rows, including edits hidden by a filter', () => {
    const ui = setup();
    ui.edit(0, 'An edited current title');
    ui.rows[1].reviewed.checked = true; ui.form.fire('change');
    const payload = new FormData();
    for (const row of ui.rows) for (const input of row.element.querySelectorAll('[name]')) {
        if (input.type !== 'checkbox' || input.checked) payload.set(input.name, input.value || '1');
    }
    payload.set('_translation_locale', 'en');
    ui.form.fire('formdata', { formData: payload });
    assert.equal(ui.rows[0].element.hidden, true, 'the current row is hidden by the review filter');
    assert.equal(payload.get('translations[hero_title]'), 'An edited current title');
    assert.equal(payload.get('source_hashes[hero_title]'), 'hash-hero_title');
    assert.equal(payload.get('reviewed[hero_lead_text]'), '1');
    assert.equal(payload.has('translations[hero_tagline]'), false);
    assert.equal(payload.has('source_hashes[hero_tagline]'), false);
    assert.equal(payload.get('_translation_locale'), 'en');
    assert.equal(ui.rows[2].input.disabled, undefined, 'filtering and saving never disable editing controls');
});

test('validation errors stay visible regardless of the filter and focus the invalid translation', () => {
    const ui = setup({ invalid: true });
    ui.search.value = 'no match'; ui.search.fire('input');
    assert.equal(ui.rows[0].element.hidden, false);
    assert.equal(ui.rows[0].input.focused, true);
    assert.equal(ui.rows[0].input.scrolled, true);
    assert.equal(ui.empty.hidden, true);
});

const dashboard = readFileSync(new URL('../../resources/views/admin/dashboard.blade.php', import.meta.url), 'utf8');
const switchTabSource = dashboard.match(/        function switchTab\(tabId\) \{[\s\S]*?\n        \}/)?.[0];

function setupTabs(href) {
    assert.ok(switchTabSource, 'the dashboard tab switcher must be available');
    const replacements = [];
    const historyState = { retained: 'history state' };
    const panels = new Map(['sec-translations', 'sec-hero', 'sec-workshop'].map((id) => {
        const classes = new Set(id === 'sec-translations' ? ['active'] : []);
        return [id, { classList: { add: (name) => classes.add(name), remove: (name) => classes.delete(name), contains: (name) => classes.has(name) } }];
    }));
    const draft = { value: 'Unsaved translation draft' };
    const alert = { hidden: false };
    const location = { href };
    const window = {
        location, scrollTo() {},
        history: {
            state: historyState,
            replaceState(state, _title, url) { replacements.push({ state, url }); location.href = url; },
        },
    };
    const context = {
        window, URL, titles: {},
        document: {
            querySelector: () => alert,
            querySelectorAll: (selector) => selector === '.dashboard-tab-content' ? [...panels.values()] : [],
            getElementById: (id) => id === 'translation-hero_title' ? draft : panels.get(id.replace(/^tab-/, '')),
        },
    };
    vm.runInNewContext(switchTabSource, context);
    return { navigate: context.switchTab, location, replacements, historyState, panels, draft, alert };
}

test('leaving translations cleans only its parameters without reloading or losing a draft', () => {
    const ui = setupTabs('https://example.test/portal/admin?translations=1&translation_locale=zh&translation_group=Belajar%20Batik&filter=recent&tag=a&tag=b#details');
    ui.navigate('sec-hero');
    const url = new URL(ui.location.href);
    assert.equal(url.pathname, '/portal/admin');
    for (const key of ['translations', 'translation_locale', 'translation_group']) assert.equal(url.searchParams.has(key), false);
    assert.equal(url.searchParams.get('filter'), 'recent');
    assert.deepEqual(url.searchParams.getAll('tag'), ['a', 'b']);
    assert.equal(url.hash, '#details');
    assert.equal(ui.replacements.length, 1);
    assert.equal(ui.replacements[0].state, ui.historyState);
    assert.equal(ui.draft.value, 'Unsaved translation draft');
    assert.equal(ui.panels.get('sec-hero').classList.contains('active'), true);
    assert.equal(ui.panels.get('sec-translations').classList.contains('active'), false);
    ui.navigate('sec-translations');
    assert.equal(ui.draft.value, 'Unsaved translation draft');
    assert.equal(ui.replacements.length, 1);
});

test('opening the translation editor preserves its selected language and content group in the URL', () => {
    const href = 'https://example.test/admin?translations=1&translation_locale=zh&translation_group=Beranda';
    const ui = setupTabs(href);
    ui.navigate('sec-translations');
    assert.equal(ui.location.href, href);
    assert.equal(ui.replacements.length, 0);
    assert.equal(ui.alert.hidden, true);
});

test('tabs do not rewrite an already clean admin URL', () => {
    const href = 'https://example.test/admin?filter=recent';
    const ui = setupTabs(href);
    ui.navigate('sec-workshop');
    ui.navigate('sec-hero');
    assert.equal(ui.location.href, href);
    assert.equal(ui.replacements.length, 0);
});
