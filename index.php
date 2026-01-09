<?php
require_once 'includes/auth.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'login') {
        if (loginUser($_POST['email'], $_POST['password'], $pdo)) {
            if (isAdmin()) {
                header("Location: admin/index.php");
            } else {
                header("Location: dashboard.php");
            }
            exit();
        } else {
            $error = "Credenziali non valide.";
        }
    }
} elseif (isLoggedIn()) {
    if (isAdmin()) {
        header("Location: admin/index.php");
    } else {
        header("Location: dashboard.php");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lost and Found</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body class="login-body">
    <div class="container py-5">
        <header class="text-center mb-5 animate-fade-in">
            <h1 class="display-3 fw-bold mb-3"
                style="background: linear-gradient(to right, #fff, #b8c1ec); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                Oggetti Smarriti <span
                    style="color: var(--secondary-color); -webkit-text-fill-color: initial;">UniBo</span>
            </h1>
            <p class="lead text-muted">La piattaforma per gestire gli oggetti smarriti e trovati all'Università di Bologna.</p>
        </header>

        <?php if ($error): ?>
            <div class="alert alert-danger glass-card border-0 text-white mb-4 animate-fade-in"
                style="background: rgba(220, 53, 69, 0.2);" role="alert">
                <i class="fas fa-exclamation-circle me-2" aria-hidden="true"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <?php if ($success): ?>
            <div class="alert alert-success glass-card border-0 text-white mb-4 animate-fade-in"
                style="background: rgba(25, 135, 84, 0.2);" role="alert">
                <i class="fas fa-check-circle me-2" aria-hidden="true"></i> <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <div class="row justify-content-center">
            <!-- Login Form -->
            <div class="col-lg-5 col-md-8">
                <div class="glass-card h-100 animate-fade-in delay-1">
                    <div class="text-center mb-4">
                        <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-3"
                            style="width: 60px; height: 60px; background: rgba(67, 97, 238, 0.2); color: var(--primary-color);">
                            <i class="fas fa-sign-in-alt fa-lg" aria-hidden="true"></i>
                        </div>
                        <h2 class="h3">Accedi</h2>
                        <p class="text-muted small">Bentornato! Inserisci le tue credenziali.</p>
                    </div>

                    <form method="POST" action="index.php">
                        <input type="hidden" name="action" value="login">
                        <div class="mb-4">
                            <label for="login_email" class="form-label">Email Istituzionale</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"
                                    style="border-color: var(--glass-border); background: var(--input-bg);"><i
                                        class="fas fa-envelope" aria-hidden="true"></i></span>
                                <input type="email" class="form-control border-start-0 ps-0" id="login_email"
                                    name="email" placeholder="nome@studio.unibo.it" required>
                            </div>
                        </div>
                        <div class="mb-4">
                            <label for="login_password" class="form-label">Password</label>
                            <div class="input-group">
                                <span class="input-group-text bg-transparent border-end-0 text-muted"
                                    style="border-color: var(--glass-border); background: var(--input-bg);"><i
                                        class="fas fa-lock" aria-hidden="true"></i></span>
                                <input type="password" class="form-control border-start-0 ps-0" id="login_password"
                                    name="password" placeholder="••••••••" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100 py-2 mb-3">
                            Login <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
                        </button>
                    </form>

                    <div class="text-center mt-3">
                        <p class="text-muted small">Non hai un account? <a href="register.php"
                                class="text-white text-decoration-none fw-bold"
                                aria-label="Registrati per un nuovo account">Registrati</a></p>
                    </div>
                </div>
            </div>
        </div>

        <footer class="text-center mt-5 text-muted small animate-fade-in delay-3">
            <p>&copy; <?php echo date('Y'); ?> Università di Bologna - Progetto Tecnologie Web</p>
        </footer>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>