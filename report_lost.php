<?php
require_once 'includes/auth.php';
requireLogin();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if POST is empty but Content-Length is set (indicates POST max size violation)
    if (empty($_POST) && isset($_SERVER['CONTENT_LENGTH']) && $_SERVER['CONTENT_LENGTH'] > 0) {
        $error = "Il file è troppo grande e supera il limite del server. Riprova con un'immagine più piccola.";
        $category = $location = $date = $description = null;
    } else {
        $category = $_POST['category'];
        $location = $_POST['location'];
        $date = $_POST['date'];
        $description = $_POST['description'];
        $user_id = $_SESSION['user_id'];
    }

    if (!$error && $category && $location && $date && $description) {
        if (strtotime($date) > time()) {
            $error = "La data non può essere nel futuro.";
        }
    }

    if (!$error && $category && $location && $date && $description) {
        require_once 'includes/upload_helper.php';
        $uploadResult = handleImageUpload($_FILES['photo'] ?? null, 'lost_', false);
        
        if (!$uploadResult['success']) {
            $error = $uploadResult['error'];
        } else {
            $photoPath = $uploadResult['path'];
        }

        if (!$error) {
            $stmt = $pdo->prepare("INSERT INTO lost_items (user_id, category, location_lost, date_lost, description, photo_path, status) VALUES (?, ?, ?, ?, ?, ?, 'open')");
            if ($stmt->execute([$user_id, $category, $location, $date, $description, $photoPath])) {
                $success = "Reclamo inviato con successo! Monitora la tua dashboard per aggiornamenti.";
            } else {
                $error = "Errore durante l'invio del reclamo.";
            }
        }
    } else {
        $error = "Tutti i campi sono obbligatori.";
    }
}

$pageTitle = "Segnala Smarrimento - Lost and Found";
require 'includes/templates/header.php';
?>

<?php require 'includes/templates/navbar.php'; ?>

<main class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="glass-card">
                <div class="card-body p-4">
                    <h2 class="card-title mb-4"><i class="fas fa-search me-2" style="color: var(--secondary-color);"
                            aria-hidden="true"></i>Segnala Oggetto Smarrito
                    </h2>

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
                        <form method="POST" action="report_lost.php" enctype="multipart/form-data">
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
                                    <label for="date" class="form-label">Data dello Smarrimento</label>
                                    <input type="datetime-local" class="form-control" id="date" name="date" required>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="location" class="form-label">Luogo (approssimativo)</label>
                                    <input type="text" class="form-control" id="location" name="location"
                                        placeholder="Es. Aula Magna, Mensa..." required>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="description" class="form-label">Descrizione Dettagliata</label>
                                <textarea class="form-control" id="description" name="description" rows="4"
                                    placeholder="Colore, marca, segni particolari..." required></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="photo" class="form-label">Foto (Opzionale)</label>
                                <input class="form-control" type="file" id="photo" name="photo" accept="image/*" capture="environment">
                                <div class="form-text">Formati accettati: JPG, PNG, GIF, WEBP.</div>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary btn-lg">Invia Reclamo</button>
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