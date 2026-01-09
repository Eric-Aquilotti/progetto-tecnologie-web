document.addEventListener('DOMContentLoaded', () => {
    // Select all delete buttons
    const deleteButtons = document.querySelectorAll('.delete-btn');

    deleteButtons.forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();

            const itemId = button.dataset.id;
            const itemType = button.dataset.type;
            const cardId = `item-${itemType}-${itemId}`;

            if (!confirm('Sei sicuro di voler eliminare questo elemento?')) {
                return;
            }

            try {
                // Determine API endpoint
                const response = await fetch('actions/delete_item.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ id: itemId, type: itemType })
                });

                const data = await response.json();

                if (data.success) {
                    // Remove the element from DOM with animation
                    const card = document.getElementById(cardId);
                    if (card) {
                        card.style.transition = 'all 0.5s ease';
                        card.style.opacity = '0';
                        card.style.transform = 'translateX(100px)';

                        setTimeout(() => {
                            card.remove();
                            checkEmptyList(itemType);
                        }, 500);
                    }
                } else {
                    alert('Errore: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Si è verificato un errore durante l\'eliminazione.');
            }
        });
    });
    // Select all verify buttons (Confirm/Reject)
    const verifyButtons = document.querySelectorAll('.verify-btn');

    verifyButtons.forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();

            const lostId = button.dataset.lostId;
            const action = button.dataset.action;
            const cardId = `item-lost-${lostId}`;

            let confirmMsg = action === 'confirm'
                ? 'Confermi che questo è il tuo oggetto? Il reclamo verrà chiuso.'
                : 'Sei sicuro di voler rifiutare questo match? Il reclamo tornerà "Aperto".';

            if (!confirm(confirmMsg)) {
                return;
            }

            try {
                const response = await fetch('actions/verify_match.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ lost_id: lostId, action: action })
                });

                const data = await response.json();

                if (data.success) {
                    // Update DOM without reload
                    const card = document.getElementById(cardId);
                    if (!card) return;

                    const statusBadge = card.querySelector('.status-badge');
                    const matchDetails = document.getElementById(`match-details-${lostId}`);
                    const actionButtons = document.getElementById(`verify-actions-${lostId}`);

                    if (action === 'confirm') {
                        if (statusBadge) {
                            statusBadge.className = 'badge rounded-pill status-badge bg-success';
                            statusBadge.textContent = 'Resolved';
                        }

                        // Remove action buttons
                        if (actionButtons) actionButtons.remove();

                        // Add contact details dynamically
                        if (data.contact_info) {
                            const detailsHtml = `
                                <div class="d-flex flex-column gap-1 small text-white mt-3 animate-fade-in">
                                    <span><strong>Posizione Attuale:</strong> ${data.contact_info.current_location}</span>
                                    <span><strong>Trovato da:</strong> ${data.contact_info.name}</span>
                                    <span><strong>Contatto:</strong> <a href="mailto:${data.contact_info.email}" class="text-info">${data.contact_info.email}</a></span>
                                    <span class="text-muted fst-italic mt-1">Contatta chi l'ha trovato o recati sul posto per il ritiro.</span>
                                </div>
                            `;
                            // Append to matchDetails if it exists
                            if (matchDetails) {
                                matchDetails.insertAdjacentHTML('beforeend', detailsHtml);
                            }
                        }

                    } else if (action === 'reject') {
                        // Update status to Open
                        if (statusBadge) {
                            statusBadge.className = 'badge rounded-pill status-badge bg-warning text-dark';
                            statusBadge.textContent = 'Open';
                        }
                        // Remove the whole match details box (which includes buttons)
                        if (matchDetails) {
                            // Animate removal
                            matchDetails.style.transition = 'all 0.5s ease';
                            matchDetails.style.opacity = '0';
                            setTimeout(() => matchDetails.remove(), 500);
                        }
                    }
                } else {
                    alert('Errore: ' + data.message);
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Si è verificato un errore.');
            }
        });
    });

    // Select all delete claim buttons
    const deleteClaimButtons = document.querySelectorAll('.delete-claim-btn');

    deleteClaimButtons.forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();

            const claimId = button.dataset.claimId;
            const itemId = `claimed-item-${claimId}`;

            if (!confirm('Confermi di aver ritirato questo oggetto? La richiesta verrà eliminata.')) {
                return;
            }

            try {
                const response = await fetch('actions/delete_claim.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({ claim_id: claimId })
                });

                const data = await response.json();

                if (data.success) {
                    // Remove the element from DOM with animation
                    const item = document.getElementById(itemId);
                    if (item) {
                        item.style.transition = 'all 0.5s ease';
                        item.style.opacity = '0';
                        item.style.transform = 'translateX(100px)';

                        setTimeout(() => {
                            item.remove();
                            // Check if list is empty
                            const listGroup = document.querySelector('#claimed-pane .list-group');
                            if (listGroup && listGroup.children.length === 0) {
                                listGroup.innerHTML = `
                                    <div class="text-center py-5 text-muted">
                                        <i class="far fa-folder-open fa-2x mb-3 opacity-50" aria-hidden="true"></i>
                                        <p>Nessun oggetto reclamato.</p>
                                    </div>`;
                            }
                        }, 500);
                    }
                } else {
                    alert('Errore: ' + (data.error || 'Impossibile eliminare la richiesta'));
                }
            } catch (error) {
                console.error('Error:', error);
                alert('Si è verificato un errore durante l\'eliminazione.');
            }
        });
    });
});

function checkEmptyList(type) {
    const listGroup = document.querySelector(`#list-${type}`);
    if (listGroup && listGroup.children.length === 0) {
        listGroup.innerHTML = `
            <div class="text-center py-5 text-muted">
                <i class="far fa-folder-open fa-2x mb-3 opacity-50" aria-hidden="true"></i>
                <p>Nessun elemento presente.</p>
            </div>`;
    }
}
