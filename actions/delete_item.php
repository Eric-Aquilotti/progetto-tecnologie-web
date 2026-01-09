<?php
$base_path = '../';
require_once '../includes/auth.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Read JSON input if sent via fetch body
    $input = json_decode(file_get_contents('php://input'), true);
    
    $id = $input['id'] ?? $_POST['id'] ?? null;
    $type = $input['type'] ?? $_POST['type'] ?? null;
    $userId = $_SESSION['user_id'];

    if ($id && $type) {
        $success = false;
        $message = "Errore sconosciuto";

        if ($type === 'lost') {
            // Verify ownership, status='open' and delete lost item
            $stmt = $pdo->prepare("DELETE FROM lost_items WHERE id = ? AND user_id = ? AND status = 'open'");
            if ($stmt->execute([$id, $userId])) {
                if ($stmt->rowCount() > 0) {
                     $success = true;
                } else {
                     $message = "Impossibile eliminare: reclamo non trovato o non modificabile.";
                }
            } else {
                $message = "Errore database.";
            }
        } elseif ($type === 'found') {
            // Verify ownership, status!='claimed' and delete found item
            $stmt = $pdo->prepare("DELETE FROM found_items WHERE id = ? AND user_id = ? AND status != 'claimed'");
            if ($stmt->execute([$id, $userId])) {
                 if ($stmt->rowCount() > 0) {
                     $success = true;
                } else {
                     $message = "Impossibile eliminare: oggetto non trovato o già reclamato.";
                }
            } else {
                $message = "Errore database.";
            }
        }

        echo json_encode(['success' => $success, 'message' => $success ? 'Eliminato con successo' : $message]);
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Richiesta non valida']);
exit();
?>
