<?php
// Session beallitasok a session_start() elott.
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
    session_start();
}

require_once __DIR__ . '/../includes/config.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Csak POST keres engedelyezett.']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['success' => false, 'message' => 'not_logged_in']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(['success' => false, 'message' => 'Ervenytelen adatformatum.']);
    exit;
}

$author_name = trim($_SESSION['user_name'] ?? ($data['author_name'] ?? ''));
$category = trim($data['category'] ?? '');
$title = trim($data['title'] ?? '');
$content = trim($data['content'] ?? '');
$allowed_categories = ['training', 'nutrition', 'motivation', 'question', 'success', 'partner'];

// Alapveto validacio.
if (empty($author_name) || empty($category) || empty($title) || empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Kerlek tolts ki minden mezot!']);
    exit;
}

if (!in_array($category, $allowed_categories, true)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Ervenytelen kategoria.']);
    exit;
}

if (mb_strlen($title, 'UTF-8') > 255) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'A cim tul hosszu.']);
    exit;
}

$user_id = (int) $_SESSION['user_id'];

try {
    $stmt = $pdo->prepare("
        INSERT INTO kozossegi_bejegyzesek (user_id, author_name, category, title, content, created_at)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");

    if ($stmt->execute([$user_id, $author_name, $category, $title, $content])) {
        echo json_encode([
            'success' => true,
            'message' => 'A bejegyzes sikeresen mentve!'
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Hiba tortent a mentes soran.']);
    }
} catch (PDOException $e) {
    error_log('Database error in save_post.php: ' . $e->getMessage());
    echo json_encode(['success' => false, 'message' => 'Adatbazis hiba tortent.']);
}
