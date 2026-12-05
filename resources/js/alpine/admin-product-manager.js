const emptyProductForm = () => ({
    code: '',
    unit: '',
    name: '',
    manufacturer_id: '',
    stock: '',
});

export default function adminProductManager({ storeUrl, oldInput = null, openCreateForm = false, openImportForm = false }) {
    return {
        isFormOpen: false,
        formAction: storeUrl,
        isEditing: false,
        form: emptyProductForm(),
        imageName: '',
        deleteTarget: null,
        isImportOpen: openImportForm,
        spreadsheetName: '',

        init() {
            if (oldInput !== null) {
                this.isEditing = oldInput._form_action !== storeUrl;
                this.formAction = oldInput._form_action;
                this.form = { ...emptyProductForm(), ...oldInput };
                this.isFormOpen = true;

                return;
            }

            if (openCreateForm) {
                this.openCreateForm();
            }
        },

        openCreateForm() {
            this.isEditing = false;
            this.formAction = storeUrl;
            this.form = emptyProductForm();
            this.imageName = '';
            this.isFormOpen = true;
        },

        openEditForm(product, updateUrl) {
            this.isEditing = true;
            this.formAction = updateUrl;
            this.form = { ...emptyProductForm(), ...product };
            this.imageName = '';
            this.isFormOpen = true;
        },

        closeForm() {
            this.isFormOpen = false;
        },

        selectImage(event) {
            this.imageName = event.target.files[0]?.name ?? '';
        },

        openImportForm() {
            this.spreadsheetName = '';
            this.isImportOpen = true;
        },

        closeImportForm() {
            this.isImportOpen = false;
        },

        selectSpreadsheet(event) {
            this.spreadsheetName = event.target.files[0]?.name ?? '';
        },

        confirmDelete(product, deleteUrl) {
            this.deleteTarget = { ...product, url: deleteUrl };
        },

        closeDelete() {
            this.deleteTarget = null;
        },
    };
}
