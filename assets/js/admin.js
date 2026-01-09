document.addEventListener('DOMContentLoaded', () => {
    // Handler for Admin Report Actions (Approve/Reject/Delete)
    const reportButtons = document.querySelectorAll('.admin-action-btn');

    reportButtons.forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();

            const id = button.dataset.id;
            const action = button.dataset.action;
            const cardId = `report-card-${id}`;
            const actionName =
                action === 'approve_found' || action === 'approve_claim' ? 'approvare' :
                    (action === 'reject_found' || action === 'reject_claim' ? 'rifiutare' : 'eliminare');

            if (!confirm(`Sei sicuro di voler ${actionName} questa segnalazione?`)) {
                return;
            }

            try {
                const response = await fetch('../actions/admin_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, action: action })
                });

                const data = await response.json();

                if (data.success) {
                    // Remove card from DOM
                    const card = document.getElementById(cardId);
                    if (card) {
                        card.style.transition = 'all 0.5s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'scale(0.9)';
                        setTimeout(() => {
                            card.remove();
                            // Standard check for empty list if implemented
                            const container = document.querySelector('.row-cols-1');
                            if (container && container.children.length === 0) {
                                location.reload(); // Simple fallback to show "Empty" message
                            }
                        }, 500);
                    } else {
                        // Fallback if card ID missing
                        location.reload();
                    }
                } else {
                    alert('Errore: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Errore di comunicazione col server.');
            }
        });
    });

    // Handler for Matching Logic
    const matchButtons = document.querySelectorAll('.match-btn');
    matchButtons.forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();

            const lostId = button.dataset.lostId;
            const foundId = button.dataset.foundId;
            const action = 'match_items';

            if (!confirm('Sei sicuro che questo oggetto corrisponda al reclamo?')) {
                return;
            }

            try {
                const response = await fetch('../actions/admin_actions.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ lost_id: lostId, found_id: foundId, action: action })
                });

                const data = await response.json();

                if (data.success) {
                    alert(data.message);
                    // For Match, we usually want to redirect back to the list as the item is "Resolved"
                    window.location.href = 'reclami.php';
                } else {
                    alert('Errore: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Errore nel matching.');
            }
        });
    });
});
