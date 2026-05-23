document.addEventListener('DOMContentLoaded', () => {
    console.log("SIMO Dashboard loaded");

    // Initialize nice select if available, etc.
    // We will add specific AJAX bindings here later for Drag & Drop / Select

    // Setup generic delete confirmation
    const deleteButtons = document.querySelectorAll('.btn-delete');
    deleteButtons.forEach(btn => {
        btn.addEventListener('click', (e) => {
            if(!confirm('Apakah Anda yakin ingin menghapus data ini?')) {
                e.preventDefault();
            }
        });
    });
});
