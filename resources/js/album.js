document.addEventListener('DOMContentLoaded', () => {
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
    document.querySelectorAll('.btn-supprimer').forEach((button) => {
        button.addEventListener('click', async () => {
            const id = button.dataset.id;
            const row = button.closest('tr');

            if (!id) {
                console.error('ID manquant sur le bouton.');
                return;
            }

            const response = await fetch(`/albums/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            if (response.ok) {
                row?.remove();
            } else {
                console.error('Erreur suppression, statut :', response.status);
            }
        });
    });
    const searchInput = document.getElementById('search-auteur');

    searchInput?.addEventListener('input', () => {
        const query = searchInput.value.trim().toLowerCase();

        document.querySelectorAll('tbody tr').forEach((row) => {
            const auteurText = row.children[2]?.textContent.toLowerCase() ?? '';
            row.style.display = auteurText.includes(query) ? '' : 'none';
        });
    });
});
