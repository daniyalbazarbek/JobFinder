import assert from 'node:assert/strict';
import { readFileSync } from 'node:fs';
import test from 'node:test';
import vm from 'node:vm';

const source = readFileSync(new URL('../../resources/js/theme.js', import.meta.url), 'utf8');
const bootstrap = readFileSync(new URL('../../resources/views/partials/theme-script.blade.php', import.meta.url), 'utf8')
    .replace(/<\/?script>/g, '');

function browser({ saved = null, systemDark = false, blocked = false } = {}) {
    let dark = false;
    const storage = new Map(saved === null ? [] : [['jobfinder-theme', saved]]);
    const listeners = {};
    const system = {
        matches: systemDark,
        addEventListener: (event, callback) => { listeners.system = callback; },
    };
    const buttons = Array.from({ length: 2 }, () => ({
        attributes: {},
        setAttribute(name, value) { this.attributes[name] = value; },
        addEventListener(event, callback) { this[event] = callback; },
    }));
    const context = vm.createContext({
        window: {
            matchMedia: () => system,
            addEventListener: (event, callback) => { listeners[event] = callback; },
        },
        document: {
            documentElement: {
                classList: {
                    toggle: (name, value) => { dark = value; },
                    contains: () => dark,
                },
            },
            querySelectorAll: () => buttons,
        },
        localStorage: {
            getItem(key) {
                if (blocked) throw new Error('Storage blocked');
                return storage.get(key) ?? null;
            },
            setItem(key, value) {
                if (blocked) throw new Error('Storage blocked');
                storage.set(key, value);
            },
        },
    });

    vm.runInContext(bootstrap, context);
    const initialDark = dark;
    vm.runInContext(source, context);

    return { isDark: () => dark, initialDark, storage, listeners, system, buttons };
}

test('bootstrap and controls respect saved themes before rendering', () => {
    for (const saved of ['light', 'dark']) {
        const page = browser({ saved, systemDark: saved === 'light' });
        assert.equal(page.initialDark, saved === 'dark');
        assert.equal(page.isDark(), saved === 'dark');
        page.buttons.forEach((button) => assert.equal(button.attributes['aria-pressed'], String(saved === 'dark')));
    }
});

test('system preference is used until a theme is explicitly chosen', () => {
    const page = browser({ systemDark: true });
    assert.equal(page.initialDark, true);
    page.listeners.system({ matches: false });
    assert.equal(page.isDark(), false);
    page.buttons[0].click();
    page.listeners.system({ matches: false });
    assert.equal(page.isDark(), true);
});

test('desktop and mobile buttons stay synchronized and persist across reloads', () => {
    const page = browser();
    page.buttons[0].click();
    assert.equal(page.isDark(), true);
    assert.equal(page.storage.get('jobfinder-theme'), 'dark');
    page.buttons.forEach((button) => assert.equal(button.attributes['aria-pressed'], 'true'));
    assert.equal(browser({ saved: page.storage.get('jobfinder-theme') }).initialDark, true);
    page.buttons[1].click();
    assert.equal(page.isDark(), false);
    assert.equal(page.storage.get('jobfinder-theme'), 'light');
    page.buttons.forEach((button) => assert.equal(button.attributes['aria-pressed'], 'false'));
});

test('theme changes in other tabs are synchronized and clearing storage restores system preference', () => {
    const page = browser({ saved: 'light', systemDark: true });
    page.storage.set('jobfinder-theme', 'dark');
    page.listeners.storage({ key: 'jobfinder-theme' });
    assert.equal(page.isDark(), true);
    page.storage.set('jobfinder-theme', 'light');
    page.listeners.storage({ key: 'unrelated' });
    assert.equal(page.isDark(), true);
    page.listeners.storage({ key: 'jobfinder-theme' });
    assert.equal(page.isDark(), false);
    page.storage.clear();
    page.listeners.storage({ key: null });
    assert.equal(page.isDark(), true);
});

test('unavailable storage does not break initialization or switching', () => {
    const page = browser({ blocked: true, systemDark: true });
    assert.equal(page.initialDark, true);
    page.buttons[0].click();
    assert.equal(page.isDark(), false);
    page.buttons[1].click();
    assert.equal(page.isDark(), true);
});

test('invalid saved values fall back to system preference', () => {
    const page = browser({ saved: 'invalid', systemDark: true });
    assert.equal(page.initialDark, true);
    assert.equal(page.isDark(), true);
});
