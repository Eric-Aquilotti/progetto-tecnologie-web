<?php
$base_path = '../';
require_once '../includes/auth.php';
requireAdmin();

$pageTitle = "Dashboard Admin - Lost and Found";
require '../includes/templates/header.php';
?>

<?php require '../includes/templates/navbar.php'; ?>

<main class="container">
    <div class="row mb-5 text-center">
        <div class="col-12 animate-fade-in">
            <h1 class="display-5 fw-bold text-white">Pannello di <span style="color: var(--secondary-color);">Controllo</span></h1>
            <p class="text-muted lead">Benvenuto amministratore. Da qui puoi gestire tutto il sistema.</p>
        </div>
    </div>

    <div class="row g-4 justify-content-center">
        <!-- Manage Found Items -->
        <div class="col-md-4 animate-fade-in delay-1">
            <a href="segnalazioni.php" class="text-decoration-none">
                <div class="glass-card h-100 p-4 hover-effect text-center text-white">
                    <div class="mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px; background: rgba(255, 193, 7, 0.2);">
                        <i class="fas fa-tasks fa-2x text-warning" aria-hidden="true"></i>
                    </div>
                    <h2 class="card-title fw-bold">Gestione Segnalazioni</h2>
                    <p class="text-muted small">Approva, Rifiuta o Elimina le segnalazioni di oggetti trovati.</p>
                </div>
            </a>
        </div>

        <!-- Manage Lost Items (Reclami) -->
        <div class="col-md-4 animate-fade-in delay-2">
            <a href="reclami.php" class="text-decoration-none">
                <div class="glass-card h-100 p-4 hover-effect text-center text-white">
                    <div class="mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px; background: rgba(67, 97, 238, 0.2);">
                        <i class="fas fa-clipboard-list fa-2x text-primary" aria-hidden="true"></i>
                    </div>
                    <h2 class="card-title fw-bold">Gestione Reclami</h2>
                    <p class="text-muted small">Visualizza i reclami aperti e cerca corrispondenze (Match).</p>
                </div>
            </a>
        </div>

        <!-- Manage Unclaimed Requests -->
        <div class="col-md-4 animate-fade-in delay-3">
            <a href="requests.php" class="text-decoration-none">
                <div class="glass-card h-100 p-4 hover-effect text-center text-white">
                    <div class="mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px; background: rgba(25, 135, 84, 0.2);">
                        <i class="fas fa-hand-holding fa-2x text-success" aria-hidden="true"></i>
                    </div>
                    <h2 class="card-title fw-bold">Gestione Richieste</h2>
                    <p class="text-muted small">Approva le richieste per gli oggetti non reclamati dai proprietari.</p>
                </div>
            </a>
        </div>
    </div>
</main>

<?php require '../includes/templates/footer.php'; ?>