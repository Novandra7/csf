import { initFlowbite } from 'flowbite';
import { recentSearchStorage } from '../services/recent-search-storage';

export default function catalogSearchPage() {
    return {
        mobileFilterOpen: false,
        isLoading: false,
        abortController: null,

        init() {
            const initialQuery = new URLSearchParams(window.location.search).get('q');
            if (initialQuery) {
                recentSearchStorage.add(initialQuery);
            }

            window.addEventListener('popstate', () => {
                this.navigate(window.location.href, false);
            });
        },

        buildFormUrl(form) {
            const url = new URL(form.action, window.location.origin);
            const formData = new FormData(form);

            for (const [key, rawValue] of formData.entries()) {
                const value = String(rawValue).trim();

                if (key === 'q' && value === '') {
                    continue;
                }

                if (key === 'min_price' && value === '0') {
                    continue;
                }

                if (key === 'max_price' && value === '50000') {
                    continue;
                }

                if (key === 'sort' && value === 'relevant') {
                    continue;
                }

                if (key === 'per_page' && value === '6') {
                    continue;
                }

                url.searchParams.append(key, value);
            }

            return url.toString();
        },

        submitForm(form) {
            if (!form) {
                return;
            }

            this.mobileFilterOpen = false;
            this.navigate(this.buildFormUrl(form));
        },

        handleLinkClick(event) {
            const link = event.target.closest('a[data-search-nav]');

            if (!link) {
                return;
            }

            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button !== 0) {
                return;
            }

            event.preventDefault();
            this.mobileFilterOpen = false;
            this.navigate(link.href);
        },

        async navigate(url, pushState = true) {
            if (this.abortController) {
                this.abortController.abort();
            }

            const controller = new AbortController();
            this.abortController = controller;
            this.isLoading = true;

            const preservedScrollY = window.scrollY;

            try {
                const response = await fetch(url, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        Accept: 'text/html',
                    },
                    signal: controller.signal,
                });

                if (!response.ok) {
                    window.location.assign(url);

                    return;
                }

                const html = await response.text();
                const doc = new DOMParser().parseFromString(html, 'text/html');

                const regionIds = [
                    'search-hero-summary',
                    'search-hero-hidden-filters',
                    'desktop-filter-sidebar',
                    'mobile-filter-sidebar',
                    'search-results-region',
                ];

                for (const id of regionIds) {
                    const currentEl = document.getElementById(id);
                    const nextEl = doc.getElementById(id);

                    if (currentEl && nextEl) {
                        currentEl.innerHTML = nextEl.innerHTML;
                    }
                }

                const currentQueryInput = document.getElementById('search-hero-query-input');
                const nextQueryInput = doc.getElementById('search-hero-query-input');

                if (currentQueryInput && nextQueryInput && currentQueryInput.value !== nextQueryInput.value) {
                    currentQueryInput.value = nextQueryInput.value;
                    currentQueryInput.dispatchEvent(new Event('input', { bubbles: true }));
                }

                if (pushState) {
                    window.history.pushState({}, '', url);
                }

                const queryFromUrl = new URL(url, window.location.origin).searchParams.get('q');
                if (queryFromUrl) {
                    recentSearchStorage.add(queryFromUrl);
                }

                initFlowbite();

                requestAnimationFrame(() => {
                    window.scrollTo({ top: preservedScrollY, behavior: 'instant' });
                });
            } catch (error) {
                if (error?.name !== 'AbortError') {
                    window.location.assign(url);
                }
            } finally {
                if (this.abortController === controller) {
                    this.isLoading = false;
                }
            }
        },
    };
}
