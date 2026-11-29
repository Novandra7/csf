import { recentSearchStorage } from '../services/recent-search-storage';

const DEBOUNCE_MS = 250;

export default function searchModal({
    defaultRecent = [],
    relatedKeywords = [],
    searchUrl = '/pencarian',
    suggestionsUrl = '/pencarian/saran',
    initialOpen = false,
    initialQuery = '',
} = {}) {
    return {
        isOpen: Boolean(initialOpen),
        query: String(initialQuery || ''),
        recentSearches: [],
        displayedProducts: [],
        totalResults: 0,
        isLoading: false,
        abortController: null,
        debounceTimer: null,
        relatedKeywords,
        searchUrl,
        suggestionsUrl,
        selectedIndex: 0,

        init() {
            this.recentSearches = recentSearchStorage.all(defaultRecent);
            recentSearchStorage.onChange((items) => {
                this.recentSearches = items;
            });

            const params = new URLSearchParams(window.location.search);
            if (params.get('modal') === '1') {
                this.isOpen = true;
                const modalQuery = params.get('modal_q') ?? params.get('q');
                if (modalQuery !== null) {
                    this.query = modalQuery;
                }
            }

            if (this.isTyping) {
                this.fetchSuggestions();
            }

            this.$watch('query', () => {
                this.selectedIndex = 0;

                if (this.isTyping) {
                    this.scheduleFetch();
                } else {
                    this.cancelPendingFetch();
                    this.displayedProducts = [];
                    this.totalResults = 0;
                    this.isLoading = false;
                }
            });

            window.addEventListener('open-search-modal', (event) => {
                this.open(event.detail?.query ?? null);
            });

            window.addEventListener('keydown', (event) => {
                if ((event.metaKey || event.ctrlKey) && event.key.toLowerCase() === 'k') {
                    event.preventDefault();
                    if (this.isOpen) {
                        this.close();
                    } else {
                        this.open();
                    }
                }
            });
        },

        open(initialQuery = null) {
            if (typeof initialQuery === 'string') {
                this.query = initialQuery;
            }

            this.isOpen = true;

            if (this.isTyping && this.displayedProducts.length === 0) {
                this.fetchSuggestions();
            }

            this.$nextTick(() => {
                this.$refs.modalSearchInput?.focus();
            });
        },

        close() {
            this.cancelPendingFetch();
            this.isOpen = false;
        },

        cancelPendingFetch() {
            if (this.debounceTimer !== null) {
                window.clearTimeout(this.debounceTimer);
                this.debounceTimer = null;
            }

            if (this.abortController) {
                this.abortController.abort();
                this.abortController = null;
            }
        },

        scheduleFetch() {
            this.cancelPendingFetch();
            this.isLoading = true;

            this.debounceTimer = window.setTimeout(() => {
                this.debounceTimer = null;
                this.fetchSuggestions();
            }, DEBOUNCE_MS);
        },

        clearQuery() {
            this.query = '';
            this.$nextTick(() => {
                this.$refs.modalSearchInput?.focus();
            });
        },

        clearOrClose() {
            if (this.query.length > 0) {
                this.clearQuery();

                return;
            }

            this.close();
        },

        get isTyping() {
            return this.query.trim().length >= 2;
        },

        async fetchSuggestions() {
            if (this.abortController) {
                this.abortController.abort();
            }

            const controller = new AbortController();
            this.abortController = controller;
            this.isLoading = true;

            try {
                const url = new URL(this.suggestionsUrl, window.location.origin);
                url.searchParams.set('q', this.query.trim());

                const response = await fetch(url.toString(), {
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    return;
                }

                const data = await response.json();
                this.displayedProducts = data.products || [];
                this.totalResults = Number(data.total ?? this.displayedProducts.length);
            } catch (error) {
                if (error?.name !== 'AbortError') {
                    this.displayedProducts = [];
                    this.totalResults = 0;
                }
            } finally {
                if (this.abortController === controller) {
                    this.isLoading = false;
                }
            }
        },

        highlightParts(text) {
            const source = String(text || '');
            const needle = this.query.trim();

            if (needle === '') {
                return { before: source, match: '', after: '' };
            }

            const matchIndex = source.toLowerCase().indexOf(needle.toLowerCase());
            if (matchIndex === -1) {
                return { before: source, match: '', after: '' };
            }

            return {
                before: source.slice(0, matchIndex),
                match: source.slice(matchIndex, matchIndex + needle.length),
                after: source.slice(matchIndex + needle.length),
            };
        },

        removeRecent(keyword) {
            recentSearchStorage.remove(keyword);
        },

        clearRecent() {
            recentSearchStorage.clear();
        },

        moveSelection(delta) {
            const total = this.displayedProducts.length;
            if (total === 0) {
                return;
            }

            this.selectedIndex = (this.selectedIndex + delta + total) % total;
        },

        goToSearch(keyword = null) {
            const targetQuery = String(keyword ?? this.query).trim();
            const url = new URL(this.searchUrl, window.location.origin);

            if (targetQuery !== '') {
                recentSearchStorage.add(targetQuery);
                url.searchParams.set('q', targetQuery);
            }

            this.close();
            window.location.assign(url.toString());
        },

        goToProduct(product) {
            if (!product) {
                return;
            }

            if (product.name) {
                recentSearchStorage.add(product.name);
            }

            if (product.url) {
                this.close();
                window.location.assign(product.url);

                return;
            }

            this.goToSearch(product.name);
        },

        submitModal() {
            if (!this.isTyping) {
                return;
            }

            const activeProduct = this.displayedProducts[this.selectedIndex];
            if (activeProduct && this.selectedIndex > 0) {
                this.goToProduct(activeProduct);

                return;
            }

            this.goToSearch(this.query);
        },
    };
}
