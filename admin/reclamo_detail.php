<?php
$base_path = '../';
require_once '../includes/auth.php';
requireAdmin();

if (!isset($_GET['id'])) {
    header("Location: reclami.php");
    exit();
}

$lostId = $_GET['id'];
$msg = '';
$msgType = '';

// Fetch Lost Item Details
$stmt = $pdo->prepare("SELECT l.*, u.name as reporter_name, u.email as reporter_email 
                       FROM lost_items l 
                       JOIN users u ON l.user_id = u.id 
                       WHERE l.id = ?");
$stmt->execute([$lostId]);
$lostItem = $stmt->fetch();

if (!$lostItem) {
    echo "Reclamo non trovato.";
    exit();
}

// 2. Fetch Potential Matches (Approved found items of same category)
// Exclude items already rejected for this "Lost Item" by the user
$stmt = $pdo->prepare("SELECT * FROM found_items 
                       WHERE (status = 'approved') 
                       AND category = ? 
                       AND user_id != ? 
                       AND id NOT IN (SELECT found_item_id FROM rejected_matches WHERE lost_item_id = ?)
                       ORDER BY date_found DESC");
$stmt->execute([$lostItem['category'], $lostItem['user_id'], $lostId]);
$potentialMatches = $stmt->fetchAll();

require_once '../includes/matcher.php';

// Calculate scores for all matches
foreach ($potentialMatches as &$match) {
    $match['score'] = calculateMatchScore($lostItem, $match);
}
unset($match);

// Sort by Score DESC
usort($potentialMatches, function ($a, $b) {
    return $b['score'] <=> $a['score'];
});

$topMatch = count($potentialMatches) > 0 ? $potentialMatches[0] : null;

$pageTitle = "Dettaglio Reclamo #" . $lostId;
require '../includes/templates/header.php';
?>

<?php require '../includes/templates/navbar.php'; ?>

<div class="container pb-5">
    <?php if ($msg): ?>
        <div class="alert alert-<?php echo $msgType; ?> glass-card border-0 text-white mb-4 animate-fade-in"
            style="background: <?php echo $msgType == 'success' ? 'rgba(25, 135, 84, 0.2)' : 'rgba(220, 53, 69, 0.2)'; ?>;">
            <?php echo htmlspecialchars($msg); ?>
        </div>
    <?php endif; ?>

    <!-- AI Suggestion Card -->
    <?php if ($topMatch && $topMatch['score'] >= 50): ?>
        <div class="glass-card mb-5 animate-slide-in border-success"
            style="border: 2px solid rgba(25, 135, 84, 0.5) !important;">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="mb-0 text-white"><i class="fas fa-robot me-2 text-success" aria-hidden="true"></i>Smart
                    Suggestion</h4>
                <div class="badge <?php echo $topMatch['score'] >= 80 ? 'bg-success' : 'bg-warning text-dark'; ?> fs-6">
                    Match: <?php echo $topMatch['score']; ?>%
                </div>
            </div>
            <div class="row align-items-center">
                <div class="col-md-2">
                    <?php if ($topMatch['photo_path']): ?>
                        <img src="<?php echo htmlspecialchars($base_path . $topMatch['photo_path']); ?>"
                            class="img-fluid rounded border border-secondary" style="height: 100px; object-fit: cover;"
                            alt="Foto di <?php echo htmlspecialchars($topMatch['category']); ?> suggerita">
                    <?php else: ?>
                        <i class="fas fa-camera-slash fa-3x text-muted" aria-hidden="true"></i>
                    <?php endif; ?>
                </div>
                <div class="col-md-7">
                    <h3 class="h5 text-white"><?php echo htmlspecialchars($topMatch['category']); ?></h3>
                    <p class="mb-1 text-white-50 small">"<?php echo htmlspecialchars($topMatch['description']); ?>"</p>
                    <div class="small">
                        <span class="me-3"><i class="fas fa-map-marker-alt text-danger me-1" aria-hidden="true"></i>
                            <?php echo htmlspecialchars($topMatch['location_found']); ?></span>
                        <span><i class="far fa-calendar-alt text-info me-1" aria-hidden="true"></i>
                            <?php echo date('d/m/Y', strtotime($topMatch['date_found'])); ?></span>
                    </div>
                </div>
                <div class="col-md-3 text-end">
                    <button type="button" class="btn btn-success w-100 match-btn shadow-lg"
                        data-lost-id="<?php echo $lostId; ?>" data-found-id="<?php echo $topMatch['id']; ?>">
                        <i class="fas fa-check-double me-2" aria-hidden="true"></i> Conferma Match
                    </button>
                    <small class="d-block mt-2 text-muted fw-lighter">Consigliato dall'algoritmo</small>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Reclamo Details -->
    <div class="glass-card mb-5 animate-fade-in">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom border-light pb-3"
            style="border-color: var(--glass-border) !important;">
            <h4 class="mb-0"><i class="fas fa-search me-2 text-warning" aria-hidden="true"></i>Dettagli Reclamo
                #<?php echo $lostId; ?>
            </h4>
            <span class="badge bg-warning text-dark"><?php echo htmlspecialchars($lostItem['category']); ?></span>
        </div>

        <div class="row g-4">
            <div class="col-md-6">
                <h5 class="text-muted small text-uppercase">Utente Segnalante</h5>
                <p class="mb-3 lead"><?php echo htmlspecialchars($lostItem['reporter_name']); ?></p>
                <p class="text-muted"><i class="fas fa-envelope me-2"
                        aria-hidden="true"></i><?php echo htmlspecialchars($lostItem['reporter_email']); ?>
                </p>
            </div>
            <div class="col-md-6">
                <h5 class="text-muted small text-uppercase">Dettagli Smarrimento</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><i class="far fa-calendar-alt me-2 text-info" aria-hidden="true"></i>
                        <?php echo date('d/m/Y H:i', strtotime($lostItem['date_lost'])); ?></li>
                    <li class="mb-2"><i class="fas fa-map-marker-alt me-2 text-danger" aria-hidden="true"></i>
                        <?php echo htmlspecialchars($lostItem['location_lost']); ?></li>
                </ul>
            </div>
            <div class="col-12">
                <div class="p-3 rounded" style="background: rgba(0,0,0,0.2);">
                    <h5 class="text-muted small text-uppercase mb-2">Descrizione</h5>
                    <p class="mb-0 fst-italic">"<?php echo htmlspecialchars($lostItem['description']); ?>"</p>
                </div>
            </div>

            <?php if (!empty($lostItem['photo_path'])): ?>
                <div class="col-12">
                    <h5 class="text-muted small text-uppercase mb-2">Foto Allegata</h5>
                    <img src="<?php echo htmlspecialchars($base_path . $lostItem['photo_path']); ?>"
                        class="img-fluid rounded shadow-sm border border-secondary" style="max-height: 300px;"
                        alt="Foto oggetto smarrito">
                </div>
            <?php endif; ?>
        </div>
    </div>

    <h3 class="mb-4 animate-fade-in delay-1">Corrispondenze Trovate <span class="text-muted h5">(Categoria:
            <?php echo htmlspecialchars($lostItem['category']); ?>)</span></h3>

    <!-- Accordion matches -->
    <?php if (count($potentialMatches) > 0): ?>
        <div class="accordion glass-card p-0 overflow-hidden animate-fade-in delay-2" id="accordionMatches">
            <?php foreach ($potentialMatches as $index => $match): ?>
                <div class="accordion-item bg-transparent border-0 border-bottom"
                    style="border-color: var(--glass-border) !important;">
                    <h3 class="accordion-header" id="heading<?php echo $match['id']; ?>">
                        <button
                            class="accordion-button <?php echo $index === 0 ? '' : 'collapsed'; ?> bg-transparent text-white shadow-none"
                            type="button" data-bs-toggle="collapse" data-bs-target="#collapse<?php echo $match['id']; ?>"
                            aria-expanded="<?php echo $index === 0 ? 'true' : 'false'; ?>">
                            <span class="d-flex w-100 justify-content-between align-items-center me-3">
                                <span class="d-flex align-items-center">
                                    <span class="me-2"><strong>#<?php echo $match['id']; ?></strong></span>
                                    <!-- Compatibility Badge -->
                                    <span class="badge <?php
                                    if ($match['score'] >= 80)
                                        echo 'bg-success';
                                    elseif ($match['score'] >= 50)
                                        echo 'bg-warning text-dark';
                                    else
                                        echo 'bg-secondary';
                                    ?> me-3">Match: <?php echo $match['score']; ?>%</span>

                                    <span><?php echo htmlspecialchars($match['location_found']); ?></span>
                                </span>
                                <span
                                    class="badge bg-info text-dark"><?php echo date('d/m/Y', strtotime($match['date_found'])); ?></span>
                            </span>
                        </button>
                    </h3>
                    <div id="collapse<?php echo $match['id']; ?>"
                        class="accordion-collapse collapse <?php echo $index === 0 ? 'show' : ''; ?>"
                        data-bs-parent="#accordionMatches">
                        <div class="accordion-body text-white">
                            <div class="row">
                                <div class="col-md-4 mb-3 mb-md-0">
                                    <?php if ($match['photo_path']): ?>
                                        <img src="<?php echo htmlspecialchars($base_path . $match['photo_path']); ?>"
                                            class="img-fluid rounded shadow-sm border border-secondary"
                                            alt="Foto di <?php echo htmlspecialchars($match['category']); ?>">
                                    <?php else: ?>
                                        <div class="d-flex align-items-center justify-content-center bg-dark rounded text-muted h-100"
                                            style="min-height: 150px;">
                                            <i class="fas fa-camera-slash fa-2x" aria-hidden="true"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="col-md-8">
                                    <h4 class="card-title h5">Descrizione</h4>
                                    <p><?php echo htmlspecialchars($match['description']); ?></p>

                                    <div class="d-flex align-items-center mb-3 text-info">
                                        <i class="fas fa-map-pin me-2" aria-hidden="true"></i> Posizione Attuale:
                                        <strong><?php echo htmlspecialchars($match['current_location']); ?></strong>
                                    </div>

                                    <div class="alert alert-secondary py-1 px-2 mb-3 d-inline-block small">
                                        <i class="fas fa-calculator me-1" aria-hidden="true"></i> Compatibility:
                                        <strong><?php echo $match['score']; ?>%</strong>
                                    </div>

                                    <hr style="border-color: var(--glass-border);">

                                    <button type="button" class="btn btn-success w-100 py-3 match-btn"
                                        data-lost-id="<?php echo $lostId; ?>" data-found-id="<?php echo $match['id']; ?>">
                                        <i class="fas fa-link me-2" aria-hidden="true"></i> CONFERMA MATCH
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php else: ?>
        <div class="glass-card text-center p-5 animate-fade-in delay-2">
            <i class="fas fa-search-minus fa-3x text-muted mb-3" aria-hidden="true"></i>
            <h4>Nessuna corrispondenza trovata</h4>
            <p class="text-muted">Non ci sono oggetti "Approvati" nella categoria
                <strong><?php echo htmlspecialchars($lostItem['category']); ?></strong> al momento.
            </p>
            <a href="reclami.php" class="btn btn-secondary mt-3">Torna alla lista</a>
        </div>
    <?php endif; ?>

</div>

<script src="../assets/js/admin.js"></script>

<?php require '../includes/templates/footer.php'; ?>