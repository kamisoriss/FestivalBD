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

            const response = await fetch(`/auteurs/${id}`, {
                method: 'DELETE',
                headers: {
                    'X-CSRF-TOKEN': csrfToken,
                    'Accept': 'application/json',
                },
            });

            if (response.ok) {
                row?.remove();
            } else {
                const data = await response.json().catch(() => ({}));
                console.error('Erreur suppression, statut :', response.status, data.message ?? '');
            }
        });
    });
});
