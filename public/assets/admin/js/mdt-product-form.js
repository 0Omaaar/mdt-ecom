const productForm = document.querySelector('.product-form');
const csrfToken = productForm.elements._token.value;
const statusMessage = productForm.querySelector('[data-product-status]');
const errorMessage = productForm.querySelector('[data-product-error]');
const submit = productForm.querySelector('.js-submit-btn');
const description = productForm.elements.description;
const descriptionError = document.getElementById('description-error');
const descriptionEditor = new Map();

if (window.ClassicEditor) {
    productForm.querySelectorAll('.js-editor-brief, .js-editor-full').forEach(field => {
        ClassicEditor.create(field).then(editor => {
            const state = { editor, dirty: false };
            editor.model.document.on('change:data', () => { state.dirty = true; });
            descriptionEditor.set(field, state);
            field.required = false;
        }).catch(() => {
            field.hidden = false;
        });
    });
}

const category = productForm.elements.category_id;
const subcategory = productForm.elements.subcategory_id;

function filterSubcategories() {
    for (const option of subcategory.options) {
        option.disabled = option.value !== '' && option.dataset.category !== category.value;
        option.hidden = option.disabled;
    }
    if (subcategory.selectedOptions[0]?.disabled) subcategory.value = '';
}

category.addEventListener('change', filterSubcategories);
filterSubcategories();

productForm.querySelectorAll('input[type="file"][data-preview-target]').forEach(input => {
    const preview = document.getElementById(input.dataset.previewTarget);
    const oldPhoto = document.getElementById(input.dataset.oldTarget);

    input.addEventListener('change', () => {
        preview.replaceChildren();
        if (oldPhoto) oldPhoto.hidden = input.files.length > 0;

        for (const file of input.files) {
            const image = new Image();
            const url = URL.createObjectURL(file);
            image.alt = file.name;
            image.addEventListener('load', () => URL.revokeObjectURL(url), { once: true });
            image.addEventListener('error', () => URL.revokeObjectURL(url), { once: true });
            image.src = url;
            preview.append(image);
        }
    });
});

const photoDialog = document.getElementById('gallery-photo-delete');
if (photoDialog) {
    const modal = $(photoDialog);
    const confirm = photoDialog.querySelector('[data-confirm-photo-delete]');
    const error = photoDialog.querySelector('[data-photo-delete-error]');
    let pendingPhoto;

    productForm.addEventListener('click', event => {
        const button = event.target.closest('[data-delete-url]');
        if (!button) return;
        pendingPhoto = button;
        error.hidden = true;
        photoDialog.querySelector('[data-photo-to-delete]').src = button.closest('li').querySelector('img').src;
        modal.modal('show', button);
    });

    modal.on('show.bs.modal', () => { confirm.disabled = true; })
        .on('shown.bs.modal', () => { confirm.disabled = false; })
        .on('hidden.bs.modal', () => {
            if (pendingPhoto?.isConnected) pendingPhoto.focus();
            pendingPhoto = null;
        });

    confirm.addEventListener('click', async () => {
        if (!pendingPhoto || confirm.disabled) return;
        const button = pendingPhoto;
        confirm.disabled = true;
        error.hidden = true;

        try {
            const response = await fetch(button.dataset.deleteUrl, {
                method: 'DELETE',
                headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' }
            });
            const result = await response.json();
            if (!response.ok || result.success !== true) throw new Error(result.message);
            button.closest('li').remove();
            const gallery = productForm.querySelector('[data-gallery-items]');
            if (gallery.childElementCount === 0) gallery.remove();
            modal.one('hidden.bs.modal', () => {
                productForm.elements['images[]'].focus();
                statusMessage.textContent = 'Photo supprimée.';
            }).modal('hide');
        } catch {
            error.textContent = 'La photo n’a pas pu être supprimée. Réessayez.';
            error.hidden = false;
        } finally {
            confirm.disabled = false;
        }
    });
}
function reportProductError(message) {
    errorMessage.textContent = message;
    errorMessage.hidden = false;
    errorMessage.focus();
}

async function uploadProductPhoto(field, file) {
    const data = new FormData();
    data.append(field, file);
    const response = await fetch(productForm.dataset.uploadUrl, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': csrfToken, 'Accept': 'application/json' },
        body: data
    });
    if (!response.ok) throw new Error('Échec du transfert de la photo.');
    const folder = (await response.text()).trim();
    if (!folder.startsWith('image-')) throw new Error('Le transfert a échoué.');
    return folder;
}

async function prepareProductPhotos() {
    const mainPhoto = productForm.elements.image.files[0];
    const secondaryPhotos = [...productForm.elements['images[]'].files];
    const transferred = [];
    try {
        for (const [field, file] of [['image', mainPhoto], ...secondaryPhotos.map(file => ['images[]', file])]) {
            transferred.push(await uploadProductPhoto(field, file));
        }
    } catch (error) {
        await Promise.allSettled(transferred.map(folder => fetch(productForm.dataset.revertUrl, {
            method: 'DELETE',
            headers: { 'X-CSRF-TOKEN': csrfToken },
            body: folder
        })));
        throw error;
    }
}

productForm.addEventListener('submit', async event => {
    errorMessage.hidden = true;
    for (const [field, state] of descriptionEditor) {
        if (state.dirty) field.value = state.editor.getData();
    }

    descriptionError.hidden = description.value.trim() !== '';
    if (!descriptionError.hidden) {
        event.preventDefault();
        const editor = descriptionEditor.get(description)?.editor;
        if (editor) editor.editing.view.focus();
        else description.focus();
        return;
    }

    submit.disabled = true;
    submit.textContent = 'Enregistrement…';
    statusMessage.textContent = submit.textContent;

    if (!productForm.dataset.uploadUrl) return;

    event.preventDefault();
    try {
        await prepareProductPhotos();
        productForm.elements.image.disabled = true;
        productForm.elements['images[]'].disabled = true;
        productForm.submit();
    } catch {
        reportProductError('Les photos n’ont pas pu être envoyées. Réessayez.');
        submit.disabled = false;
        submit.textContent = 'Ajouter le produit';
    }
});
