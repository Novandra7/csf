import { recentSearchStorage } from '../services/recent-search-storage';

export default function searchForm(initialQuery = '') {
    return {
        query: initialQuery,

        openModal(initialQuery = null) {
            window.dispatchEvent(
                new CustomEvent('open-search-modal', {
                    detail: {
                        query: initialQuery ?? this.query,
                    },
                }),
            );
        },

        applyKeyword(keyword, form, ajaxSubmitter = null) {
            this.query = keyword;
            recentSearchStorage.add(keyword);

            this.$nextTick(() => {
                if (typeof ajaxSubmitter === 'function') {
                    ajaxSubmitter(form);

                    return;
                }

                form?.submit();
            });
        },
    };
}
