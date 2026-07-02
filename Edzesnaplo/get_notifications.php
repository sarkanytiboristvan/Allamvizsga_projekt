<?php
session_start();

// Csak bejelentkezett felhasználónak
if (!isset($_SESSION['user_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['messages' => []]);
    exit;
}

include '../includes/config.php';
header('Content-Type: application/json');

$user_id = (int) $_SESSION['user_id'];

try {
    // Lekérdezzük a még nem megmutatott, és már esedékes értesítéseket.
    $stmt = $pdo->prepare("
        SELECT id, message, icon
        FROM notifications
        WHERE user_id = ?
          AND is_notified = 0
          AND (show_after IS NULL OR show_after <= NOW())
        ORDER BY created_at ASC
        LIMIT 10
    ");
    $stmt->execute([$user_id]);
    $messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Megmutatottnak jelöljük, hogy ne ugorjon fel újra.
    if (count($messages) > 0) {
        $ids = array_column($messages, 'id');
        $inQuery = implode(',', array_fill(0, count($ids), '?'));
        $updateStmt = $pdo->prepare("UPDATE notifications SET is_notified = 1 WHERE id IN ($inQuery)");
        $updateStmt->execute($ids);
    }

    echo json_encode(['messages' => $messages]);

} catch (PDOException $e) {
    echo json_encode(['messages' => [], 'error' => 'DB hiba']);
}
