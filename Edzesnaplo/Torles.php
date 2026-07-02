<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /Allamvizsga_fo_projekt_php/auth/Login.php');
    exit;
}

include '../includes/config.php';

$user_id = $_SESSION['user_id'];
$edzes_id = (int)($_GET['id'] ?? 0);

// BIZTONSÁGI ELLENŐRZÉS
if ($edzes_id < 1) {
    header('Location: /Allamvizsga_fo_projekt_php/Edzesnaplo/Edzesnaplo.php?hiba=ervenytelen');
    exit;
}

$stmt = $pdo->prepare("SELECT id FROM edzesek WHERE id = ? AND user_id = ?");
$stmt->execute([$edzes_id, $user_id]);
$edzes = $stmt->fetch();

if (!$edzes) {
    // Nem létezik vagy nem a tiéd → vissza
    header('Location: /Allamvizsga_fo_projekt_php/Edzesnaplo/Edzesnaplo.php?hiba=nincs');
    exit;
}
// TÖRLÉS
$del = $pdo->prepare("DELETE FROM edzesek WHERE id = ? AND user_id = ?");
$del->execute([$edzes_id, $user_id]);

// Sikeres törlés → vissza a naplóhoz
header('Location: /Allamvizsga_fo_projekt_php/Edzesnaplo/Edzesnaplo.php?torolt=1');
exit;