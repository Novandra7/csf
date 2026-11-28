const STORAGE_KEY = 'csf_recent_searches';
const MAX_ITEMS = 5;
const UPDATED_EVENT = 'recent-searches:updated';

export const recentSearchStorage = {
    all(fallback = []) {
        try {
            const raw = window.localStorage.getItem(STORAGE_KEY);
            if (raw === null) {
                return [...fallback];
            }

            const parsed = JSON.parse(raw);

            return Array.isArray(parsed)
                ? parsed.filter((item) => typeof item === 'string' && item.trim() !== '').slice(0, MAX_ITEMS)
                : [...fallback];
        } catch {
            return [...fallback];
        }
    },

    add(keyword) {
        const cleaned = String(keyword ?? '').trim();
        if (cleaned.length < 2) {
            return this.all();
        }

        const next = [
            cleaned,
            ...this.all().filter((item) => item.toLowerCase() !== cleaned.toLowerCase()),
        ].slice(0, MAX_ITEMS);

        return this.persist(next);
    },

    remove(keyword) {
        const next = this.all().filter((item) => item !== keyword);

        return this.persist(next);
    },

    clear() {
        return this.persist([]);
    },

    persist(items) {
        try {
            window.localStorage.setItem(STORAGE_KEY, JSON.stringify(items));
        } catch {
            // Ignore storage write errors in restricted browsing modes
        }

        window.dispatchEvent(new CustomEvent(UPDATED_EVENT, { detail: { items } }));

        return items;
    },

    onChange(callback) {
        window.addEventListener(UPDATED_EVENT, (event) => {
            callback(event.detail.items);
        });
    },
};
