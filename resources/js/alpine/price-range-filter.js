export default function priceRangeFilter({
    minPrice = 0,
    maxPrice = 50000,
    minLimit = 0,
    maxLimit = 50000,
    step = 500,
} = {}) {
    return {
        minLimit,
        maxLimit,
        step,
        minPrice,
        maxPrice,

        clampMin() {
            if (this.minPrice > this.maxPrice - this.step) {
                this.minPrice = Math.max(this.minLimit, this.maxPrice - this.step);
            }
        },

        clampMax() {
            if (this.maxPrice < this.minPrice + this.step) {
                this.maxPrice = Math.min(this.maxLimit, this.minPrice + this.step);
            }
        },

        minPercent() {
            return ((this.minPrice - this.minLimit) / (this.maxLimit - this.minLimit)) * 100;
        },

        maxPercent() {
            return ((this.maxPrice - this.minLimit) / (this.maxLimit - this.minLimit)) * 100;
        },

        formatRupiah(value) {
            return 'Rp' + new Intl.NumberFormat('id-ID').format(value);
        },
    };
}
