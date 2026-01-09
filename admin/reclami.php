<?php
$base_path = '../';
require_once '../includes/auth.php';
requireAdmin();

// Fetch Open Lost Items
$sql = "SELECT l.*, u.name as reporter_name 
        FROM lost_items l 
        JOIN users u ON l.user_id = u.id 
        WHERE l.status = 'open' 
        ORDER BY l.date_lost DESC";
$lostItems = $pdo->query($sql)->fetchAll();

$pageTitle = "Gestione Reclami - Admin";
require '../includes/templates/header.php';
?>

<?php require '../includes/templates/navbar.php'; ?>

<main class="container">
    <div class="row mb-5 text-center">
        <div class="col-12 animate-fade-in">
            <h1 class="display-5 fw-bold text-white">Gestione <span style="color: var(--secondary-color);">Reclami</span></h1>
            <p class="text-muted lead">Visualizza i reclami aperti e cerca corrispondenze.</p>
        </div>
    </div>

    <?php if (count($lostItems) > 0): ?>
        <div class="row row-cols-1 g-4">
            <?php foreach ($lostItems as $index => $item): ?>
                <div class="col animate-fade-in" style="animation-delay: <?php echo ($index * 0.1); ?>s">
                    <a href="reclamo_detail.php?id=<?php echo $item['id']; ?>" class="text-decoration-none">
                        <div class="glass-card hover-effect p-0 overflow-hidden">
                            <div class="row g-0">
                                <div class="col-md-3 d-none d-md-flex align-items-center justify-content-center bg-primary bg-opacity-10 border-end border-white border-opacity-10">
                                    <?php if (!empty($item['photo_path'])): ?>
                                        <img src="<?php echo htmlspecialchars($base_path . str_replace(' ', '%20', $item['photo_path'])); ?>"
                                            class="img-fluid h-100 w-100" style="object-fit: cover;"
                                            alt="Foto di <?php echo htmlspecialchars($item['category']); ?>">
                                    <?php else: ?>
                                        <i class="fas fa-clipboard-list fa-3x text-primary opacity-50"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-9 p-4">
                                    <div class="d-flex justify-content-between align-items-start mb-2">
                                        <h2 class="h4 mb-0 text-white">
                                            <?php echo htmlspecialchars($item['category']); ?>
                                        </h2>
                                        <i class="fas fa-chevron-right text-muted mt-1"></i>
                                    </div>
                                    
                                    <p class="text-white mb-3">
                                        <span class="text-muted small">Segnalato da:</span> 
                                        <strong><?php echo htmlspecialchars($item['reporter_name']); ?></strong>
                                    </p>
                                    
                                    <div class="row g-2 mb-3">
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">
                                                <i class="fas fa-map-marker-alt me-1"></i>
                                                <?php echo htmlspecialchars($item['location_lost']); ?>
                                            </small>
                                        </div>
                                        <div class="col-sm-6">
                                            <small class="text-muted d-block">
                                                <i class="far fa-calendar-alt me-1"></i>
                                                <?php echo date('d/m/Y H:i', strtotime($item['date_lost'])); ?>
                                            </small>
                                        </div>
                                    </div>
                                    
                                    <p class="text-white-50 small mb-0 font-italic">
                                        "<?php echo htmlspecialchars($item['description']); ?>"
                                    </p>
                                </div>
                            </div>
                        </div>
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="glass-card text-center py-5 animate-fade-in">
            <i class="fas fa-check-circle fa-3x text-success mb-3" aria-hidden="true"></i>
            <h3 class="text-white">Nessun Reclamo</h3>
            <p class="text-muted mb-0">Tutti i reclami sono stati gestiti correttamente.</p>
        </div>
    <?php endif; ?>
</main>

<?php require '../includes/templates/footer.php'; ?>