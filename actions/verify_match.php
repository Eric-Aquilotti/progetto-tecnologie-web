<?php
$base_path = '../';
require_once '../includes/auth.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $lostId = $input['lost_id'] ?? null;
    $action = $input['action'] ?? null;
    $userId = $_SESSION['user_id'];

    if ($lostId && $action && in_array($action, ['confirm', 'reject'])) {
        try {
            $pdo->beginTransaction();

            // Fetch the lost item to verify ownership and get found_item_id
            $stmt = $pdo->prepare("SELECT found_item_id FROM lost_items WHERE id = ? AND user_id = ? AND status = 'matched'");
            $stmt->execute([$lostId, $userId]);
            $item = $stmt->fetch();

            if (!$item) {
                throw new Exception("Reclamo non trovato o non in stato 'matched'.");
            }

            $foundId = $item['found_item_id'];

            if ($action === 'confirm') {
                // Confirm Match: Lost Item -> Resolved
                $updateLost = $pdo->prepare("UPDATE lost_items SET status = 'resolved' WHERE id = ?");
                $updateLost->execute([$lostId]);

                // Update Found Item -> Claimed
                if ($foundId) {
                    $updateFound = $pdo->prepare("UPDATE found_items SET status = 'claimed' WHERE id = ?");
                    $updateFound->execute([$foundId]);
                }
                
                // Fetch Finder Details
                $stmt = $pdo->prepare("SELECT u.name, u.email, f.current_location 
                                       FROM found_items f 
                                       JOIN users u ON f.user_id = u.id 
                                       WHERE f.id = ?");
                $stmt->execute([$foundId]);
                $finderDetails = $stmt->fetch(PDO::FETCH_ASSOC);

                $message = "Match confermato! La procedura è chiusa.";
                
                $pdo->commit();
                // Return details
                echo json_encode(['success' => true, 'message' => $message, 'contact_info' => $finderDetails]);
                exit();

            } elseif ($action === 'reject') {
                // Reject Match: 
                // 1. Log rejection to prevent future suggestions
                if ($foundId) {
                    $insertReject = $pdo->prepare("INSERT INTO rejected_matches (lost_item_id, found_item_id) VALUES (?, ?)");
                    $insertReject->execute([$lostId, $foundId]);
                }

                // 2. Unlink Lost Item and set to 'open'
                $updateLost = $pdo->prepare("UPDATE lost_items SET status = 'open', found_item_id = NULL WHERE id = ?");
                $updateLost->execute([$lostId]);

                // 3. Set Found Item back to 'approved' (available pool)
                if ($foundId) {
                    $updateFound = $pdo->prepare("UPDATE found_items SET status = 'approved' WHERE id = ?");
                    $updateFound->execute([$foundId]);
                }

                $message = "Match rifiutato. Il reclamo è di nuovo aperto.";
            }

            $pdo->commit();
            echo json_encode(['success' => true, 'message' => $message]);

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            echo json_encode(['success' => false, 'message' => $e->getMessage()]);
        }
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Richiesta non valida']);
exit();
?>
