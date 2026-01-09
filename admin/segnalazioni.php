<?php
$base_path = '../';
require_once '../includes/auth.php';
requireAdmin();

$msg = '';

// Fetch Pending
$sql = "SELECT f.*, u.name as reporter_name 
        FROM found_items f 
        JOIN users u ON f.user_id = u.id 
        WHERE f.status = 'pending' 
        ORDER BY f.date_found DESC";
$pendingItems = $pdo->query($sql)->fetchAll();

$pageTitle = "Gestione Segnalazioni - Admin";
require '../includes/templates/header.php';
?>

<?php require '../includes/templates/navbar.php'; ?>

<main class="container">
    <div class="row mb-5 text-center">
        <div class="col-12 animate-fade-in">
            <h1 class="display-5 fw-bold text-white">Gestione <span style="color: var(--secondary-color);">Segnalazioni</span></h1>
            <p class="text-muted lead">Approva o rifiuta le segnalazioni di oggetti ritrovati.</p>
        </div>
    </div>

    <?php if ($msg): ?>
        <div class="alert alert-info alert-dismissible fade show" role="alert">
            <?php echo htmlspecialchars($msg); ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if (count($pendingItems) > 0): ?>
        <div class="row row-cols-1 g-4">
            <?php foreach ($pendingItems as $index => $item): ?>
                <div class="col animate-fade-in" style="animation-delay: <?php echo ($index * 0.1); ?>s">
                    <div id="report-card-<?php echo $item['id']; ?>" class="glass-card h-100 p-0 overflow-hidden">
                        <div class="row g-0 h-100">
                            <div class="col-md-4">
                                <?php if ($item['photo_path']): ?>
                                    <img src="<?php echo htmlspecialchars($base_path . str_replace(' ', '%20', $item['photo_path'])); ?>"
                                        class="img-fluid h-100" style="object-fit: cover; min-height: 250px; width: 100%;"
                                        alt="Foto di <?php echo htmlspecialchars($item['category']); ?>">
                                <?php else: ?>
                                    <div class="bg-secondary text-white d-flex align-items-center justify-content-center h-100"
                                        style="min-height: 250px;">
                                        <i class="fas fa-image fa-3x opacity-25" aria-hidden="true"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="col-md-8">
                                <div class="p-4 h-100 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h2 class="h4 mb-0 text-white"><?php echo htmlspecialchars($item['category']); ?></h2>
                                        <span class="badge rounded-pill bg-warning text-dark px-3 py-2">In Attesa</span>
                                    </div>
                                    
                                    <div class="row g-3 mb-4">
                                        <div class="col-sm-6">
                                            <p class="text-muted small mb-1"><i class="fas fa-user-edit me-1"></i> Segnalato da</p>
                                            <p class="text-white mb-0"><?php echo htmlspecialchars($item['reporter_name']); ?></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="text-muted small mb-1"><i class="far fa-calendar-alt me-1"></i> Data</p>
                                            <p class="text-white mb-0"><?php echo htmlspecialchars($item['date_found']); ?></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="text-muted small mb-1"><i class="fas fa-map-marker-alt me-1"></i> Luogo Ritrovamento</p>
                                            <p class="text-white mb-0"><?php echo htmlspecialchars($item['location_found']); ?></p>
                                        </div>
                                        <div class="col-sm-6">
                                            <p class="text-muted small mb-1"><i class="fas fa-search-location me-1"></i> Posizione Attuale</p>
                                            <p class="text-white mb-0"><?php echo htmlspecialchars($item['current_location']); ?></p>
                                        </div>
                                    </div>
                                    
                                    <p class="text-white-50 mb-4 flex-grow-1"><em>"<?php echo htmlspecialchars($item['description']); ?>"</em></p>

                                    <div class="d-flex gap-2 mt-auto">
                                        <button type="button" class="btn btn-success flex-grow-1 admin-action-btn"
                                            data-id="<?php echo $item['id']; ?>" data-action="approve_found">
                                            <i class="fas fa-check me-1" aria-hidden="true"></i> Approva
                                        </button>
                                        <button type="button" class="btn btn-outline-warning flex-grow-1 admin-action-btn"
                                            data-id="<?php echo $item['id']; ?>" data-action="reject_found">
                                            <i class="fas fa-times me-1" aria-hidden="true"></i> Rifiuta
                                        </button>
                                        <button type="button" class="btn btn-outline-danger admin-action-btn"
                                            data-id="<?php echo $item['id']; ?>" data-action="delete_found" title="Elimina Permanentemente" aria-label="Elimina Permanentemente">
                                            <i class="fas fa-trash" aria-hidden="true"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="glass-card text-center py-5 animate-fade-in">
            <i class="fas fa-check-circle fa-3x text-success mb-3" aria-hidden="true"></i>
            <h3 class="text-white">Ottimo lavoro!</h3>
            <p class="text-muted mb-0">Nessuna segnalazione in attesa. Tutto pulito!</p>
        </div>
    <?php endif; ?>
</main>

<script src="../assets/js/admin.js"></script>

<?php require '../includes/templates/footer.php'; ?>