<?php
$base_path = '../';
require_once '../includes/auth.php';
requireAdmin();

$msg = '';

// Fetch Pending Claims
$sql = "SELECT pc.*, 
               u.name as user_name, u.email as user_email, 
               fi.category, fi.description, fi.photo_path, fi.date_found 
        FROM public_claims pc 
        JOIN users u ON pc.user_id = u.id 
        JOIN found_items fi ON pc.found_item_id = fi.id 
        WHERE pc.status = 'pending' 
        ORDER BY pc.request_date ASC";
$claims = $pdo->query($sql)->fetchAll();

$pageTitle = "Gestione Richieste - Admin";
require '../includes/templates/header.php';
?>

<?php require '../includes/templates/navbar.php'; ?>

<main class="container">
    <div class="row mb-5 text-center">
        <div class="col-12 animate-fade-in">
            <h1 class="display-5 fw-bold text-white">Gestione <span style="color: var(--secondary-color);">Richieste</span></h1>
            <p class="text-muted lead">Approva o rifiuta le richieste per gli oggetti in giacenza.</p>
        </div>
    </div>

    <?php echo $msg; ?>

    <?php if (count($claims) > 0): ?>
        <div class="row row-cols-1 g-4">
            <?php foreach ($claims as $index => $claim): ?>
                <div class="col animate-fade-in" id="report-card-<?php echo $claim['id']; ?>" style="animation-delay: <?php echo ($index * 0.1); ?>s">
                    <div class="glass-card h-100 p-0 overflow-hidden">
                        <div class="row g-0 h-100">
                            <div class="col-md-3 d-flex align-items-center justify-content-center bg-info bg-opacity-10 border-end border-white border-opacity-10"
                                style="min-height: 200px;">
                                <?php if ($claim['photo_path']): ?>
                                    <img src="<?php echo htmlspecialchars($base_path . $claim['photo_path']); ?>" class="img-fluid h-100 w-100"
                                        alt="Foto oggetto" style="object-fit: cover;">
                                <?php else: ?>
                                    <i class="fas fa-box-open fa-3x text-info opacity-50" aria-hidden="true"></i>
                                <?php endif; ?>
                            </div>

                            <!-- Content Section -->
                            <div class="col-md-9">
                                <div class="p-4 h-100 d-flex flex-column">
                                    <div class="d-flex justify-content-between align-items-start mb-3">
                                        <h2 class="h4 mb-0 text-white">
                                            <?php echo htmlspecialchars($claim['category']); ?>
                                        </h2>
                                        <span class="badge rounded-pill bg-light text-dark px-3 py-2">
                                            <i class="far fa-calendar-alt me-1"></i>
                                            <?php echo date('d/m/Y', strtotime($claim['request_date'])); ?>
                                        </span>
                                    </div>

                                    <div class="mb-3">
                                        <p class="text-muted small mb-1"><i class="fas fa-user me-1"></i> Richiedente</p>
                                        <p class="text-white mb-0">
                                            <strong><?php echo htmlspecialchars($claim['user_name']); ?></strong> 
                                            <span class="text-muted small ms-1">(<a href="mailto:<?php echo htmlspecialchars($claim['user_email']); ?>" class="text-info text-decoration-none"><?php echo htmlspecialchars($claim['user_email']); ?></a>)</span>
                                        </p>
                                    </div>

                                    <p class="text-white-50 small mb-2 font-italic">
                                        "<?php echo htmlspecialchars($claim['description']); ?>"
                                    </p>

                                    <!-- Action Buttons -->
                                    <div class="mt-auto d-flex gap-2 mb-2">
                                        <button type="button" class="btn btn-success flex-grow-1 admin-action-btn"
                                            data-id="<?php echo $claim['id']; ?>" data-action="approve_claim">
                                            <i class="fas fa-check me-1" aria-hidden="true"></i> Approva
                                        </button>
                                        <button type="button" class="btn btn-outline-danger flex-grow-1 admin-action-btn"
                                            data-id="<?php echo $claim['id']; ?>" data-action="reject_claim">
                                            <i class="fas fa-times me-1" aria-hidden="true"></i> Rifiuta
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
            <i class="fas fa-inbox fa-3x text-info mb-3 opacity-50" aria-hidden="true"></i>
            <h2 class="text-white">In attesa</h2>
            <p class="text-muted mb-0">Nessuna richiesta in sospeso al momento.</p>
        </div>
    <?php endif; ?>
</main>

<script src="../assets/js/admin.js"></script>
<?php require '../includes/templates/footer.php'; ?>