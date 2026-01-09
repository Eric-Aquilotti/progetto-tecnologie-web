<?php
$base_path = '../';
require_once '../includes/auth.php';
requireAdmin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    $action = $input['action'] ?? null;
    $id = $input['id'] ?? null; // For single item actions like approve/reject/delete
    
    // For matching
    $lostId = $input['lost_id'] ?? null;
    $foundId = $input['found_id'] ?? null;

    if ($action) {
        try {
            if ($action === 'approve_found' && $id) {
                $stmt = $pdo->prepare("UPDATE found_items SET status = 'approved' WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => "Segnalazione #$id approvata."]);

            } elseif ($action === 'reject_found' && $id) {
                $stmt = $pdo->prepare("UPDATE found_items SET status = 'rejected' WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => "Segnalazione #$id rifiutata."]);

            } elseif ($action === 'delete_found' && $id) {
                $stmt = $pdo->prepare("DELETE FROM found_items WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => "Segnalazione #$id eliminata."]);

            } elseif ($action === 'match_items' && $lostId && $foundId) {
                $pdo->beginTransaction();
                
                // Update Lost Item -> Matched & Link found_item_id
                $stmt = $pdo->prepare("UPDATE lost_items SET status = 'matched', found_item_id = ? WHERE id = ?");
                $stmt->execute([$foundId, $lostId]);
                
                // Update Found Item -> Matched
                $stmt = $pdo->prepare("UPDATE found_items SET status = 'matched' WHERE id = ?");
                $stmt->execute([$foundId]);
                
                $pdo->commit();
                echo json_encode(['success' => true, 'message' => "Match creato con successo!", 'match_created' => true]);

            } elseif ($action === 'approve_claim' && $id) {
                $pdo->beginTransaction();
                
                // Get claim details to find found_item_id
                $stmt = $pdo->prepare("SELECT found_item_id FROM public_claims WHERE id = ?");
                $stmt->execute([$id]);
                $claim = $stmt->fetch();
                
                if ($claim) {
                    $found_item_id = $claim['found_item_id'];
                    
                    // Approve this claim
                    $stmt = $pdo->prepare("UPDATE public_claims SET status = 'approved' WHERE id = ?");
                    $stmt->execute([$id]);
                    
                    // Mark the item as CLAIMED
                    $stmt = $pdo->prepare("UPDATE found_items SET status = 'claimed' WHERE id = ?");
                    $stmt->execute([$found_item_id]);
                    
                    // Reject all other pending claims for this item
                    $stmt = $pdo->prepare("UPDATE public_claims SET status = 'rejected' WHERE found_item_id = ? AND id != ? AND status = 'pending'");
                    $stmt->execute([$found_item_id, $id]);
                    
                    $pdo->commit();
                    echo json_encode(['success' => true, 'message' => "Richiesta approvata con successo!"]);
                } else {
                    $pdo->rollBack();
                    echo json_encode(['success' => false, 'message' => "Richiesta non trovata."]);
                }

            } elseif ($action === 'reject_claim' && $id) {
                $stmt = $pdo->prepare("UPDATE public_claims SET status = 'rejected' WHERE id = ?");
                $stmt->execute([$id]);
                echo json_encode(['success' => true, 'message' => "Richiesta rifiutata."]);
            } else {
                echo json_encode(['success' => false, 'message' => "Azione o parametri non validi."]);
            }

        } catch (Exception $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            echo json_encode(['success' => false, 'message' => "Errore: " . $e->getMessage()]);
        }
        exit();
    }
}

echo json_encode(['success' => false, 'message' => 'Richiesta non valida']);
exit();
?>
