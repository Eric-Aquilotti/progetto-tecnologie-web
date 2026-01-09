<?php
require_once 'includes/auth.php';
requireLogin();

$msg = '';

// Handle Claim Request
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['item_id'])) {
    $item_id = $_POST['item_id'];
    $user_id = $_SESSION['user_id'];

    // Check duplication
    $stmt = $pdo->prepare("SELECT id FROM public_claims WHERE user_id = ? AND found_item_id = ?");
    $stmt->execute([$user_id, $item_id]);

    if (!$stmt->fetch()) {
        $stmt = $pdo->prepare("INSERT INTO public_claims (user_id, found_item_id, status) VALUES (?, ?, 'pending')");
        if ($stmt->execute([$user_id, $item_id])) {
            $msg = "<div class='alert alert-success'>Richiesta inviata! Attendi l'approvazione dell'admin.</div>";
        } else {
            $msg = "<div class='alert alert-danger'>Errore durante la richiesta.</div>";
        }
    } else {
        $msg = "<div class='alert alert-warning'>Hai già richiesto questo oggetto.</div>";
    }
}

// Fetch Unclaimed Items (> 6 months old)
$sql = "SELECT * FROM found_items 
        WHERE created_at < DATE_SUB(NOW(), INTERVAL 6 MONTH) 
        AND status NOT IN ('assigned', 'claimed', 'rejected') 
        ORDER BY created_at DESC";
$items = $pdo->query($sql)->fetchAll();

$pageTitle = "Oggetti Non Reclamati - Lost and Found";
require 'includes/templates/header.php';
?>

<?php require 'includes/templates/navbar.php'; ?>

<main class="container pb-5">
    <header class="mb-5 animate-fade-in">
        <h1 class="display-5 fw-bold text-white">Oggetti Disponibili</h1>
        <p class="lead text-white-50">Oggetti ritrovati da più di 6 mesi e non reclamati dai proprietari.</p>
    </header>

    <?php if ($msg): ?>
        <?php echo $msg; ?>
    <?php endif; ?>

    <div class="glass-card animate-fade-in delay-1">
        <div class="d-flex align-items-center mb-4 border-bottom pb-3"
            style="border-color: var(--glass-border) !important;">
            <h2 class="card-title mb-0">Oggetti Non Reclamati</h2>
        </div>

        <?php if (count($items) > 0): ?>
            <div class="list-group list-group-flush bg-transparent">
                <?php foreach ($items as $item): ?>
                    <div class="list-group-item bg-transparent border-bottom px-0 py-3"
                        style="border-color: var(--glass-border) !important;">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h3 class="h5 mb-1 text-white"><?php echo htmlspecialchars($item['category']); ?></h3>
                            <span class="badge rounded-pill bg-secondary">
                                <?php echo ucfirst($item['status']); ?>
                            </span>
                        </div>
                        <div class="text-muted small mb-2">
                            <i class="far fa-calendar-alt me-1" aria-hidden="true"></i>
                            <?php echo date('d/m/Y', strtotime($item['date_found'])); ?> &bull;
                            <i class="fas fa-map-marker-alt me-1" aria-hidden="true"></i>
                            <?php echo htmlspecialchars($item['location_found']); ?>
                        </div>
                        <p class="mb-2 text-white-50 small">
                            "<?php echo htmlspecialchars($item['description']); ?>"
                        </p>
                        <p class="mb-2 text-muted small">
                            <strong>Posizione attuale:</strong> <?php echo htmlspecialchars($item['current_location']); ?>
                        </p>

                        <?php if (!empty($item['photo_path'])): ?>
                            <div class="mb-3">
                                <img src="<?php echo htmlspecialchars($item['photo_path']); ?>" 
                                     alt="Foto di <?php echo htmlspecialchars($item['category']); ?>"
                                     class="img-fluid rounded border" 
                                     style="max-height: 150px; object-fit: cover;">
                            </div>
                        <?php endif; ?>

                        <form method="POST" action="unclaimed.php" class="mt-3">
                            <input type="hidden" name="item_id" value="<?php echo $item['id']; ?>">
                            <button type="submit" class="btn btn-sm btn-outline-light"
                                onclick="return confirm('Vuoi richiedere questo oggetto?')">
                                <i class="fas fa-hand-holding me-1" aria-hidden="true"></i>
                                Richiedi Oggetto
                            </button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="far fa-folder-open fa-2x mb-3 opacity-50" aria-hidden="true"></i>
                <p>Al momento non ci sono oggetti disponibili (vecchi di 6 mesi).</p>
            </div>
        <?php endif; ?>
    </div>
</main>

<?php require 'includes/templates/footer.php'; ?>