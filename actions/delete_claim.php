<?php
$base_path = '../';
require_once '../includes/auth.php';
requireLogin();

header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    
    $claim_id = $input['claim_id'] ?? $_POST['claim_id'] ?? null;
    $user_id = $_SESSION['user_id'];
    
    if (!$claim_id) {
        echo json_encode(['success' => false, 'error' => 'Invalid request']);
        exit;
    }
    
    // Verify ownership and delete
    $stmt = $pdo->prepare("DELETE FROM public_claims WHERE id = ? AND user_id = ? AND status = 'approved'");
    if ($stmt->execute([$claim_id, $user_id]) && $stmt->rowCount() > 0) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => 'Claim not found or unauthorized']);
    }
} else {
    echo json_encode(['success' => false, 'error' => 'Invalid request']);
}
?>
