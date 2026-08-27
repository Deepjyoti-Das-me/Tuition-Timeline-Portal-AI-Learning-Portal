<?php
require 'config.php';

$input = json_decode(file_get_contents('php://input'), true);
$interaction_id = (int)($input['interaction_id'] ?? 0);
$helpful = (int)($input['helpful'] ?? 1);

if ($interaction_id > 0) {
    $stmt = $conn->prepare("UPDATE ai_interactions SET is_helpful = ? WHERE id = ?");
    $stmt->bind_param("ii", $helpful, $interaction_id);
    $stmt->execute();
    $stmt->close();
    echo json_encode(['status' => 'success']);
} else {
    echo json_encode(['status' => 'error']);
}
?>
