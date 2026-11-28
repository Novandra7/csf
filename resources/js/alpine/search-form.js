export default function searchForm(initialQuery = '') {
    return {
        query: initialQuery,

        applyKeyword(keyword, form, ajaxSubmitter = null) {
            this.query = keyword;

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
