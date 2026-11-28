export default function wishlistToggle(initialSaved = false) {
    return {
        saved: Boolean(initialSaved),

        toggle() {
            this.saved = !this.saved;
        },
    };
}
