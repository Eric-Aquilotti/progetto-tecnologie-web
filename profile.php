<?php
require_once 'includes/auth.php';
requireLogin();

$error = '';
$success = '';
$user_id = $_SESSION['user_id'];

// Fetch current user data
$stmt = $pdo->prepare("SELECT name, email FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

if (!$user) {
    // Should not happen if logged in
    header("Location: actions/logout.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'update_info') {
            $name = trim($_POST['name']);
            $email = trim($_POST['email']);

            if (empty($name) || empty($email)) {
                $error = "Nome ed email sono obbligatori.";
            } else {
                $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
                $stmt->execute([$email, $user_id]);
                if ($stmt->fetch()) {
                    $error = "Questa email è già utilizzata da un altro utente.";
                } else {
                    $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ? WHERE id = ?");
                    if ($stmt->execute([$name, $email, $user_id])) {
                        $success = "Informazioni aggiornate con successo.";
                        // Update session info if needed
                        $_SESSION['name'] = $name;
                        // Refresh user data
                        $user['name'] = $name;
                        $user['email'] = $email;
                    } else {
                        $error = "Errore durante l'aggiornamento.";
                    }
                }
            }
        } else if ($_POST['action'] === 'update_password') {
            $new_pass = $_POST['new_password'];
            $confirm_pass = $_POST['confirm_password'];

            $pwdValidation = validatePassword($new_pass);
            if ($pwdValidation !== true) {
                $error = $pwdValidation;
            } else if ($new_pass !== $confirm_pass) {
                $error = "Le password non coincidono.";
            } else {
                $hash = password_hash($new_pass, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE id = ?");
                if ($stmt->execute([$hash, $user_id])) {
                    $success = "Password aggiornata con successo.";
                } else {
                    $error = "Errore durante l'aggiornamento della password.";
                }
            }
        }
    }
}

$pageTitle = "Profilo Utente - Lost and Found";
include 'includes/templates/header.php';
?>

<?php include 'includes/templates/navbar.php'; ?>

<div class="container py-5">
    <header class="mb-5 animate-fade-in">
        <h1 class="display-5 fw-bold text-white">Il tuo Profilo</h1>
        <p class="lead text-white-50">Gestisci le tue informazioni personali e la sicurezza.</p>
    </header>

    <?php if ($error): ?>
        <div class="alert alert-danger glass-card border-0 text-white mb-4 animate-fade-in"
            style="background: rgba(220, 53, 69, 0.2);" role="alert">
            <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <?php if ($success): ?>
        <div class="alert alert-success glass-card border-0 text-white mb-4 animate-fade-in"
            style="background: rgba(25, 135, 84, 0.2);" role="alert">
            <i class="fas fa-check-circle me-2" aria-hidden="true"></i>
            <?php echo htmlspecialchars($success); ?>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Info Utente -->
        <div class="col-md-6">
            <div class="glass-card p-4 h-100 animate-fade-in delay-1">
                <h2 class="h4 mb-4 text-white"><i class="fas fa-user-edit me-2" aria-hidden="true"></i>Dati Personali
                </h2>
                <form method="POST" action="profile.php">
                    <input type="hidden" name="action" value="update_info">

                    <div class="mb-3">
                        <label for="name" class="form-label text-white-50">Nome Completo</label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?php echo htmlspecialchars($user['name']); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="email" class="form-label text-white-50">Email</label>
                        <input type="email" class="form-control" id="email" name="email"
                            value="<?php echo htmlspecialchars($user['email']); ?>" required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Salva Modifiche
                    </button>
                </form>
            </div>
        </div>

        <!-- Cambio Password -->
        <div class="col-md-6">
            <div class="glass-card p-4 h-100 animate-fade-in delay-2">
                <h2 class="h4 mb-4 text-white"><i class="fas fa-shield-alt me-2" aria-hidden="true"></i>Sicurezza</h2>
                <form method="POST" action="profile.php">
                    <input type="hidden" name="action" value="update_password">

                    <div class="mb-3">
                        <label for="new_password" class="form-label text-white-50">Nuova Password</label>
                        <input type="password" class="form-control" id="new_password" name="new_password"
                            placeholder="Minimo 6 caratteri" required minlength="6">
                    </div>

                    <div class="mb-4">
                        <label for="confirm_password" class="form-label text-white-50">Conferma Password</label>
                        <input type="password" class="form-control" id="confirm_password" name="confirm_password"
                            placeholder="Ripeti la password" required minlength="6">
                    </div>

                    <button type="submit" class="btn btn-outline-light">
                        Aggiorna Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/templates/footer.php'; ?>