<script src="https://unpkg.com/filepond@^4/dist/filepond.js"></script>
<script src="https://unpkg.com/filepond-plugin-image-preview/dist/filepond-plugin-image-preview.js"></script>
<script>
    if (window.FilePond) {
        if (window.FilePondPluginImagePreview) FilePond.registerPlugin(FilePondPluginImagePreview);

        document.querySelectorAll('[data-admin-media-upload]').forEach(input => {
            FilePond.create(input, {
                server: {
                    process: input.dataset.processUrl,
                    revert: input.dataset.revertUrl,
                    headers: { 'X-CSRF-TOKEN': @json(csrf_token()) }
                },
                maxFiles: 1,
                labelIdle: 'Déposez un fichier ou <span class="filepond--label-action">parcourez vos images</span>'
            });
        });
    }
</script>
