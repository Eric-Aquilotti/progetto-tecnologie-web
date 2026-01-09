<?php
require_once 'includes/auth.php';
requireLogin();

// Fetch User's Lost Items with Match Details
$stmt = $pdo->prepare("
    SELECT l.*, 
           f.current_location AS found_current_location, 
           f.date_found AS found_date, 
           f.photo_path AS found_photo,
           u_finder.name AS finder_name, 
           u_finder.email AS finder_email 
    FROM lost_items l
    LEFT JOIN found_items f ON l.found_item_id = f.id
    LEFT JOIN users u_finder ON f.user_id = u_finder.id
    WHERE l.user_id = ? 
    ORDER BY l.created_at DESC
");
$stmt->execute([$_SESSION['user_id']]);
$myLostItems = $stmt->fetchAll();

// Fetch User's Found Items
$stmt = $pdo->prepare("SELECT * FROM found_items WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$myFoundItems = $stmt->fetchAll();

// Fetch User's Claimed Items from Unclaimed List
$stmt = $pdo->prepare("
    SELECT pc.*, 
           fi.category, fi.description, fi.photo_path, fi.current_location, fi.date_found,
           u_finder.name AS finder_name, u_finder.email AS finder_email
    FROM public_claims pc
    LEFT JOIN found_items fi ON pc.found_item_id = fi.id
    LEFT JOIN users u_finder ON fi.user_id = u_finder.id
    WHERE pc.user_id = ?
    ORDER BY pc.request_date DESC
");
$stmt->execute([$_SESSION['user_id']]);
$myClaimedItems = $stmt->fetchAll();

$pageTitle = "Dashboard - Lost and Found";
require 'includes/templates/header.php';
?>

<?php require 'includes/templates/navbar.php'; ?>

<main class="container pb-5">

    <!-- Welcome & Actions -->
    <div class="row g-3 mb-4 text-center align-items-stretch">
        <div class="col-12 mb-4 animate-fade-in">
            <h1 class="display-5 fw-bold text-white">Benvenuto, <span
                    style="color: var(--secondary-color);"><?php echo htmlspecialchars($_SESSION['name']); ?></span>
            </h1>
        </div>
        <div class="col-md-4 animate-fade-in delay-1">
            <a href="report_lost.php" class="text-decoration-none">
                <div class="glass-card h-100 p-4 hover-effect text-center text-white">
                    <div class="mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px; background: rgba(255, 193, 7, 0.2);">
                        <i class="fas fa-search fa-2x text-warning" aria-hidden="true"></i>
                    </div>
                    <h2 class="card-title fw-bold">Ho Perso Qualcosa</h2>
                    <p class="text-muted small">Fai un reclamo per un oggetto smarrito.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 animate-fade-in delay-2">
            <a href="report_found.php" class="text-decoration-none">
                <div class="glass-card h-100 p-4 hover-effect text-center text-white">
                    <div class="mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px; background: rgba(25, 135, 84, 0.2);">
                        <i class="fas fa-hand-holding-heart fa-2x text-success" aria-hidden="true"></i>
                    </div>
                    <h2 class="card-title fw-bold">Ho Trovato Qualcosa</h2>
                    <p class="text-muted small">Segnala un oggetto ritrovato.</p>
                </div>
            </a>
        </div>
        <div class="col-md-4 animate-fade-in delay-3">
            <a href="unclaimed.php" class="text-decoration-none">
                <div class="glass-card h-100 p-4 hover-effect text-center text-white">
                    <div class="mb-3 rounded-circle d-inline-flex align-items-center justify-content-center"
                        style="width: 80px; height: 80px; background: rgba(13, 202, 240, 0.2);">
                        <i class="fas fa-box-open fa-2x text-info" aria-hidden="true"></i>
                    </div>
                    <h2 class="card-title fw-bold">Oggetti non Reclamati</h2>
                    <p class="text-muted small">Sfoglia oggetti vecchi di 6 mesi.</p>
                </div>
            </a>
        </div>
    </div>

    <!-- My Reports Section -->
    <div class="row">
        <div class="col-12 animate-fade-in delay-1">
            <!-- Tabs Navigation -->
            <ul class="nav nav-pills nav-fill mb-4 p-1 glass-card border-0" id="dashboardTabs" role="tablist"
                style="position: sticky; top: 20px; z-index: 1000;">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active rounded-pill fw-bold" id="lost-tab" data-bs-toggle="pill"
                        data-bs-target="#lost-pane" type="button" role="tab" aria-controls="lost-pane"
                        aria-selected="true">
                        <i class="fas fa-history me-2"></i>I Miei Reclami
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold" id="found-tab" data-bs-toggle="pill"
                        data-bs-target="#found-pane" type="button" role="tab" aria-controls="found-pane"
                        aria-selected="false">
                        <i class="fas fa-check-circle me-2"></i>Le Mie Segnalazioni
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill fw-bold" id="claimed-tab" data-bs-toggle="pill"
                        data-bs-target="#claimed-pane" type="button" role="tab" aria-controls="claimed-pane"
                        aria-selected="false">
                        <i class="fas fa-box-open me-2"></i>Oggetti Assegnati
                    </button>
                </li>
            </ul>

            <!-- Tabs Content -->
            <div class="tab-content" id="dashboardTabsContent">
                
                <!-- Tab: My Lost Items -->
                <div class="tab-pane fade show active" id="lost-pane" role="tabpanel" aria-labelledby="lost-tab" tabindex="0">
                    <div class="glass-card h-100">
                        <div class="d-flex align-items-center mb-4 border-bottom pb-3"
                            style="border-color: var(--glass-border) !important;">
                            <h2 class="card-title mb-0">I Miei Reclami</h2>
                        </div>

                        <?php if (count($myLostItems) > 0): ?>
                            <div class="list-group list-group-flush bg-transparent">
                                <?php foreach ($myLostItems as $item): ?>
                                    <div id="item-lost-<?php echo $item['id']; ?>"
                                        class="list-group-item bg-transparent border-bottom px-0 py-3"
                                        style="border-color: var(--glass-border) !important;">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="mb-1 text-white"><?php echo htmlspecialchars($item['category']); ?></h5>
                                            <div class="d-flex align-items-center gap-2">
                                                <span
                                                    class="badge rounded-pill status-badge <?php echo ($item['status'] == 'resolved' || $item['status'] == 'matched') ? 'bg-success' : 'bg-warning text-dark'; ?>">
                                                    <?php echo ucfirst($item['status']); ?>
                                                </span>
                                                <?php if ($item['status'] === 'open'): ?>
                                                    <button class="btn btn-sm btn-outline-danger border-0 rounded-circle p-2 delete-btn"
                                                        data-id="<?php echo $item['id']; ?>" data-type="lost" title="Elimina Reclamo"
                                                        aria-label="Elimina Reclamo">
                                                        <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="text-muted small mb-2">
                                            <i class="far fa-calendar-alt me-1" aria-hidden="true"></i>
                                            <?php echo htmlspecialchars($item['date_lost']); ?> &bull;
                                            <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>
                                            <?php echo htmlspecialchars($item['location_lost']); ?>
                                        </div>
                                        <p class="mb-2 text-white-50 small text-truncate">
                                            "<?php echo htmlspecialchars($item['description']); ?>"</p>
                                            
                                        <?php if (!empty($item['photo_path'])): ?>
                                            <div class="mb-3">
                                                <img src="<?php echo htmlspecialchars($item['photo_path']); ?>" 
                                                     alt="Foto oggetto smarrito" 
                                                     class="img-fluid rounded border" 
                                                     style="max-height: 150px; object-fit: cover;">
                                            </div>
                                        <?php endif; ?>

                                        <?php if (($item['status'] === 'matched' || $item['status'] === 'resolved') && !empty($item['found_item_id'])): ?>
                                            <div id="match-details-<?php echo $item['id']; ?>" class="mt-3 p-3 rounded"
                                                style="background: rgba(25, 135, 84, 0.15); border: 1px solid rgba(25, 135, 84, 0.3);">
                                                <h6 class="text-success small fw-bold text-uppercase mb-2"><i
                                                        class="fas fa-check-circle me-1" aria-hidden="true"></i> Oggetto Trovato!</h6>

                                                <?php if (!empty($item['found_photo'])): ?>
                                                    <div class="mb-3 text-center">
                                                        <img src="<?php echo htmlspecialchars($item['found_photo']); ?>"
                                                            alt="Foto di <?php echo htmlspecialchars($item['category']); ?> trovato"
                                                            class="img-fluid rounded border border-success"
                                                            style="max-height: 300px; width: 100%; object-fit: contain;">
                                                    </div>
                                                <?php endif; ?>

                                                <?php if ($item['status'] === 'resolved'): ?>
                                                <div class="d-flex flex-column gap-1 small text-white">
                                                    <span><strong>Posizione Attuale:</strong>
                                                        <?php echo htmlspecialchars($item['found_current_location']); ?></span>
                                                    <span><strong>Trovato da:</strong>
                                                        <?php echo htmlspecialchars($item['finder_name']); ?></span>
                                                    <span><strong>Contatto:</strong> <a
                                                            href="mailto:<?php echo htmlspecialchars($item['finder_email']); ?>"
                                                            class="text-info"><?php echo htmlspecialchars($item['finder_email']); ?></a></span>
                                                    <span class="text-muted fst-italic mt-1">Contatta chi l'ha trovato o recati sul posto
                                                        per il ritiro.</span>
                                                </div>
                                                <?php endif; ?>

                                                <?php if ($item['status'] === 'matched'): ?>
                                                    <div id="verify-actions-<?php echo $item['id']; ?>" class="mt-3 d-flex gap-2">
                                                        <button class="btn btn-sm btn-success flex-grow-1 verify-btn"
                                                            data-lost-id="<?php echo $item['id']; ?>" data-action="confirm">
                                                            <i class="fas fa-check me-1" aria-hidden="true"></i> È il mio!
                                                        </button>
                                                        <button class="btn btn-sm btn-outline-danger flex-grow-1 verify-btn"
                                                            data-lost-id="<?php echo $item['id']; ?>" data-action="reject">
                                                            <i class="fas fa-times me-1" aria-hidden="true"></i> Non è il mio
                                                        </button>
                                                    </div>
                                                <?php endif; ?>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="far fa-folder-open fa-2x mb-3 opacity-50"></i>
                                <p>Nessun reclamo attivo.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tab: My Found Items -->
                <div class="tab-pane fade" id="found-pane" role="tabpanel" aria-labelledby="found-tab" tabindex="0">
                    <div class="glass-card h-100">
                        <div class="d-flex align-items-center mb-4 border-bottom pb-3"
                            style="border-color: var(--glass-border) !important;">
                            <h2 class="card-title mb-0">Le Mie Segnalazioni</h2>
                        </div>

                        <?php if (count($myFoundItems) > 0): ?>
                            <div class="list-group list-group-flush bg-transparent">
                                <?php foreach ($myFoundItems as $item): ?>
                                    <div id="item-found-<?php echo $item['id']; ?>"
                                        class="list-group-item bg-transparent border-bottom px-0 py-3"
                                        style="border-color: var(--glass-border) !important;">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="mb-1 text-white"><?php echo htmlspecialchars($item['category']); ?></h5>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="badge rounded-pill <?php
                                                echo match ($item['status']) {
                                                    'approved' => 'bg-success',
                                                    'rejected' => 'bg-danger',
                                                    'matched' => 'bg-primary',
                                                    'claimed' => 'bg-info',
                                                    default => 'bg-secondary'
                                                };
                                                ?>">
                                                    <?php echo ucfirst($item['status']); ?>
                                                </span>
                                                <?php if ($item['status'] !== 'claimed' && $item['status'] !== 'matched'): ?>
                                                    <button class="btn btn-sm btn-outline-danger border-0 rounded-circle p-2 delete-btn"
                                                        data-id="<?php echo $item['id']; ?>" data-type="found" title="Elimina Segnalazione"
                                                        aria-label="Elimina Segnalazione">
                                                        <i class="fas fa-trash-alt" aria-hidden="true"></i>
                                                    </button>
                                                <?php endif; ?>
                                            </div>
                                        </div>
                                        <div class="text-muted small mb-2">
                                            <i class="far fa-calendar-alt me-1" aria-hidden="true"></i>
                                            <?php echo htmlspecialchars($item['date_found']); ?> &bull;
                                            <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>
                                            <?php echo htmlspecialchars($item['location_found']); ?>
                                        </div>
                                        <p class="mb-2 text-white-50 small">"<?php echo htmlspecialchars($item['description']); ?>"</p>
                                        
                                        <?php if (!empty($item['photo_path'])): ?>
                                            <div class="mb-3">
                                                <img src="<?php echo htmlspecialchars($item['photo_path']); ?>" 
                                                     alt="Foto oggetto trovato" 
                                                     class="img-fluid rounded border" 
                                                     style="max-height: 150px; object-fit: cover;">
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="far fa-folder-open fa-2x mb-3 opacity-50" aria-hidden="true"></i>
                                <p>Nessuna segnalazione inviata.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Tab: My Claimed Items -->
                <div class="tab-pane fade" id="claimed-pane" role="tabpanel" aria-labelledby="claimed-tab" tabindex="0">
                    <div class="glass-card h-100">
                        <div class="d-flex align-items-center mb-4 border-bottom pb-3"
                            style="border-color: var(--glass-border) !important;">
                            <h2 class="card-title mb-0">Oggetti Reclamati</h2>
                        </div>

                        <?php if (count($myClaimedItems) > 0): ?>
                            <div id="list-claimed" class="list-group list-group-flush bg-transparent">
                                <?php foreach ($myClaimedItems as $item): ?>
                                    <div id="claimed-item-<?php echo $item['id']; ?>"
                                        class="list-group-item bg-transparent border-bottom px-0 py-3"
                                        style="border-color: var(--glass-border) !important;">
                                        <div class="d-flex justify-content-between align-items-start mb-2">
                                            <h5 class="mb-1 text-white"><?php echo htmlspecialchars($item['category']); ?></h5>
                                                <span class="badge rounded-pill <?php
                                                echo match ($item['status']) {
                                                    'approved' => 'bg-success',
                                                    'rejected' => 'bg-danger',
                                                    default => 'bg-secondary'
                                                };
                                                ?>">
                                                <?php echo htmlspecialchars($item['status']); ?>
                                            </span>
                                        </div>
                                        <div class="text-muted small mb-2">
                                            <i class="far fa-calendar-alt me-1" aria-hidden="true"></i>
                                            <?php echo date('d/m/Y', strtotime($item['date_found'])); ?> &bull;
                                            <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>
                                            <?php echo htmlspecialchars($item['current_location']); ?>
                                        </div>
                                        <p class="mb-2 text-white-50 small">
                                            "<?php echo htmlspecialchars($item['description']); ?>"
                                        </p>

                                        <?php if (!empty($item['photo_path'])): ?>
                                            <div class="mb-3">
                                                <img src="<?php echo htmlspecialchars($item['photo_path']); ?>" 
                                                     alt="Foto oggetto" 
                                                     class="img-fluid rounded border" 
                                                     style="max-height: 150px; object-fit: cover;">
                                            </div>
                                        <?php endif; ?>

                                        <?php if ($item['status'] === 'approved'): ?>
                                        <div class="mb-3 p-3 rounded" style="background: rgba(25, 135, 84, 0.15); border: 1px solid rgba(25, 135, 84, 0.3);">
                                            <h6 class="text-success small fw-bold text-uppercase mb-2">
                                                <i class="fas fa-user me-1" aria-hidden="true"></i> Contatti del Ritrovatore
                                            </h6>
                                            <div class="d-flex flex-column gap-1 small text-white">
                                                <span><strong>Nome:</strong> <?php echo htmlspecialchars($item['finder_name']); ?></span>
                                                <span><strong>Email:</strong> 
                                                    <a href="mailto:<?php echo htmlspecialchars($item['finder_email']); ?>" class="text-info">
                                                        <?php echo htmlspecialchars($item['finder_email']); ?>
                                                    </a>
                                                </span>
                                                <span class="text-muted fst-italic mt-1">Contatta per organizzare il ritiro presso: <?php echo htmlspecialchars($item['current_location']); ?></span>
                                            </div>
                                        </div>
                                        <?php endif; ?>

                                        <?php if ($item['status'] === 'approved'): ?>
                                            <button class="btn btn-sm btn-success delete-claim-btn"
                                                data-claim-id="<?php echo $item['id']; ?>">
                                                <i class="fas fa-check me-1" aria-hidden="true"></i>
                                                Ritirato
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        <?php else: ?>
                            <div class="text-center py-5 text-muted">
                                <i class="far fa-folder-open fa-2x mb-3 opacity-50" aria-hidden="true"></i>
                                <p>Nessun oggetto assegnato.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>

<script src="assets/js/dashboard.js"></script>

<?php require 'includes/templates/footer.php'; ?>