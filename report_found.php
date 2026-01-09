<?php
require_once 'includes/auth.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if POST is empty but Content-Length is set (indicates POST max size violation)
    if (empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
        $error = "Il file è troppo grande e supera il limite del server. Riprova con un'immagine più piccola.";
        $category = $location_found = $current_location = $date = $description = null;
    } else {
        $category = $_POST['category'];
        $location_found = $_POST['location_found'];
        $current_location = $_POST['current_location'];
        $date = $_POST['date'];
        $description = $_POST['description'];
        $user_id = $_SESSION['user_id'];
    }

    require_once 'includes/upload_helper.php';
    $uploadResult = handleImageUpload($_FILES['photo'] ?? null, 'found_', true);
    
    if (!$uploadResult['success']) {
        $error = $uploadResult['error'];
    } else {
        $photo_path = $uploadResult['path'];
    }

    if (!$error && $category && $location_found && $date && $description && $current_location && $photo_path) {
        if (strtotime($date) > time()) {
            $error = "La data non può essere nel futuro.";
        }
    }

    if (!$error && $category && $location_found && $date && $description && $current_location && $photo_path) {
        $stmt = $pdo->prepare("INSERT INTO found_items (user_id, category, location_found, current_location, date_found, description, photo_path, status) VALUES (?, ?, ?, ?, ?, ?, ?, 'pending')");
        if ($stmt->execute([$user_id, $category, $location_found, $current_location, $date, $description, $photo_path])) {
            $success = "Segnalazione inviata con successo! Grazie per la tua onestà.";
        } else {
            $error = "Errore durante il salvataggio della segnalazione.";
        }
    } elseif (!$error) {
        $error = "Tutti i campi (inclusa la foto) sono obbligatori.";
    }
}

$pageTitle = "Segnala Ritrovamento - Lost and Found";
require 'includes/templates/header.php';
?>

<?php require 'includes/templates/navbar.php'; ?>

<main class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card">
                <div class="card-body p-4">
                    <h1 class="card-title mb-4"><i class="fas fa-hand-holding-heart me-2"
                            style="color: var(--secondary-color);" aria-hidden="true"></i>Segnala
                        Oggetto Ritrovato</h1>

                    <?php if ($error): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php echo htmlspecialchars($error); ?>
                        </div>
                    <?php endif; ?>

                    <?php if ($success): ?>
                        <div class="alert alert-success" role="alert">
                            <?php echo htmlspecialchars($success); ?>
                            <a href="dashboard.php" class="alert-link">Torna alla home</a>.
                        </div>
                    <?php else: ?>

                        <form method="POST" action="report_found.php" enctype="multipart/form-data">
                            <div class="mb-3">
                                <label for="category" class="form-label">Categoria Oggetto</label>
                                <select class="form-select" id="category" name="category" required>
                                    <option value="">Seleziona...</option>
                                    <option value="Elettronica">Elettronica (Telefono, Laptop, Caricabatterie...)</option>
                                    <option value="Abbigliamento">Abbigliamento (Giacca, Sciarpa, Cappello...)</option>
                                    <option value="Cancelleria">Cancelleria (Libri, Quaderni, Astucci...)</option>
                                    <option value="Chiavi">Chiavi</option>
                                    <option value="Portafoglio">Portafoglio / Documenti</option>
                                    <option value="Altro">Altro</option>
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="date" class="form-label">Data del Ritrovamento</label>
                                    <input type="datetime-local" class="form-control" id="date" name="date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="location_found" class="form-label">Luogo di Ritrovamento</label>
                                    <input type="text" class="form-control" id="location_found" name="location_found"
                                        placeholder="Dove l'hai trovato?" required>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="current_location" class="form-label">Dove si trova l'oggetto ORA?</label>
                                <input type="text" class="form-control" id="current_location" name="current_location"
                                    placeholder="Es. Consegnato in portineria, Lasciato al bar..." required>
                                <div class="form-text">Importante per permettere all'utente o all'admin di recuperarlo.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="photo" class="form-label">Foto (Obbligatoria)</label>
                                <input type="file" class="form-control" id="photo" name="photo" accept="image/*" capture="environment" required>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Descrizione Dettagliata</label>
                                <textarea class="form-control" id="description" name="description" rows="3"
                                    placeholder="Descrivi l'oggetto..." required></textarea>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Invia Segnalazione</button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</main>

<script>
    const now = new Date();
    now.setMinutes(now.getMinutes() - now.getTimezoneOffset());
    document.getElementById('date').max = now.toISOString().slice(0, 16);
</script>

<script src="js/image-compressor.js"></script>
<?php require 'includes/templates/footer.php'; ?>