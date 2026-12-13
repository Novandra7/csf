const MAX_OUTPUT_SIZE = 1200;
const MAX_UPLOAD_BYTES = 2 * 1024 * 1024;

/**
 * Crop, zoom and rotate a product photo before upload. The edited image replaces the
 * file in the form's file input, so the server receives it like a normal upload.
 */
export default function productImageEditor() {
    return {
        cropper: null,
        sourceUrl: null,
        sourceFile: null,
        editedPreviewUrl: null,
        isEditorOpen: false,
        isApplying: false,

        async selectImage(event) {
            const file = event.target.files[0];

            if (!file) {
                return;
            }

            this.discardSource();
            this.sourceFile = file;
            this.sourceUrl = URL.createObjectURL(file);
            this.isEditorOpen = true;

            const [{ default: Cropper }] = await Promise.all([
                import('cropperjs'),
                import('cropperjs/dist/cropper.css'),
            ]);

            await this.$nextTick();
            this.cropper = new Cropper(this.$refs.editorImage, {
                viewMode: 1,
                autoCropArea: 1,
                background: false,
                responsive: true,
            });
        },

        rotate(degrees) {
            this.cropper?.rotate(degrees);
        },

        zoom(ratio) {
            this.cropper?.zoom(ratio);
        },

        resetEdits() {
            this.cropper?.reset();
        },

        async applyEdits() {
            if (!this.cropper || this.isApplying) {
                return;
            }

            this.isApplying = true;
            const type = this.sourceFile.type === 'image/png' ? 'image/png' : 'image/jpeg';
            const canvas = this.cropper.getCroppedCanvas({
                maxWidth: MAX_OUTPUT_SIZE,
                maxHeight: MAX_OUTPUT_SIZE,
                fillColor: type === 'image/jpeg' ? '#fff' : 'transparent',
                imageSmoothingQuality: 'high',
            });
            let blob = await new Promise((resolve) => canvas.toBlob(resolve, type, 0.9));
            let name = this.sourceFile.name;

            // A photo saved as PNG can pass the server's 2 MB limit, so fall back to JPEG.
            if (blob.size > MAX_UPLOAD_BYTES && type === 'image/png') {
                const jpegCanvas = this.cropper.getCroppedCanvas({
                    maxWidth: MAX_OUTPUT_SIZE,
                    maxHeight: MAX_OUTPUT_SIZE,
                    fillColor: '#fff',
                    imageSmoothingQuality: 'high',
                });

                blob = await new Promise((resolve) => jpegCanvas.toBlob(resolve, 'image/jpeg', 0.9));
                name = name.replace(/\.png$/i, '') + '.jpg';
            }

            const editedFile = new File([blob], name, { type: blob.type });
            this.imageName = name;
            const transfer = new DataTransfer();

            transfer.items.add(editedFile);
            this.$refs.fileInput.files = transfer.files;

            if (this.editedPreviewUrl) {
                URL.revokeObjectURL(this.editedPreviewUrl);
            }

            this.editedPreviewUrl = URL.createObjectURL(blob);
            this.isApplying = false;
            this.closeEditor();
        },

        /**
         * Leave the editor. Without applied edits the original file stays in the input.
         */
        closeEditor() {
            this.cropper?.destroy();
            this.cropper = null;
            this.isEditorOpen = false;
        },

        reopenEditor() {
            if (this.sourceFile) {
                this.selectImage({ target: { files: [this.sourceFile] } });
            }
        },

        discardSource() {
            this.closeEditor();

            if (this.sourceUrl) {
                URL.revokeObjectURL(this.sourceUrl);
            }

            this.sourceUrl = null;
        },

        /**
         * Clear everything, used when the product form closes.
         */
        resetImage() {
            this.discardSource();
            this.sourceFile = null;

            if (this.editedPreviewUrl) {
                URL.revokeObjectURL(this.editedPreviewUrl);
            }

            this.editedPreviewUrl = null;
            this.$refs.fileInput.value = '';
        },
    };
}
