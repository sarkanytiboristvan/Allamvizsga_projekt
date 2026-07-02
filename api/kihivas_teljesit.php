<?php
header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'method_not_allowed']);
    exit;
}

//Ha nincs bejelentkezett felhasznalo, az API nem ment semmit
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'not_logged_in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);
$kihivas_id = trim($data['kihivas_id'] ?? '');
$user_id = (int) $_SESSION['user_id'];

$allowed = ['c1', 'c2', 'c3', 'c4', 'c5', 'c6'];
if (!in_array($kihivas_id, $allowed, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'invalid_challenge']);
    exit;
}

try {
    $check = $pdo->prepare("SELECT id FROM kihivas_teljesitesek WHERE user_id = ? AND kihivas_id = ?");
    $check->execute([$user_id, $kihivas_id]);

    if ($check->fetch()) {
        $count = $pdo->prepare("SELECT COUNT(*) AS cnt FROM kihivas_teljesitesek WHERE kihivas_id = ?");
        $count->execute([$kihivas_id]);
        $cnt = (int) $count->fetch()['cnt'];
        echo json_encode(['success' => true, 'already' => true, 'count' => $cnt]);
        exit;
    }

    $ins = $pdo->prepare("INSERT INTO kihivas_teljesitesek (user_id, kihivas_id) VALUES (?, ?)");
    $ins->execute([$user_id, $kihivas_id]);

    $count = $pdo->prepare("SELECT COUNT(*) AS cnt FROM kihivas_teljesitesek WHERE kihivas_id = ?");
    $count->execute([$kihivas_id]);
    $cnt = (int) $count->fetch()['cnt'];

    echo json_encode(['success' => true, 'already' => false, 'count' => $cnt]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'db_error']);
}
