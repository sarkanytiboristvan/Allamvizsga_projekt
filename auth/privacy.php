<?php
session_start();

if (isset($_GET['lang'])) {
    $_SESSION['lang'] = strtoupper($_GET['lang']);
}
$current_lang = $_SESSION['lang'] ?? 'HU';
$lang_file = __DIR__ . "/../includes/lang/lang_{$current_lang}.php";
$t = file_exists($lang_file)
    ? include $lang_file
    : include __DIR__ . '/../includes/lang/lang_HU.php';
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adatvédelmi Szabályzat - OneMove Csíkszereda</title>
    <style>
        body { font-family: Arial, sans-serif; line-height: 1.6; margin: 0; background: #f5f7fb; color: #1f2937; }
        main { max-width: 860px; margin: 40px auto; background: #fff; padding: 32px; border-radius: 14px; box-shadow: 0 12px 30px rgba(15,23,42,.08); }
        h1 { color: #4c1d95; margin-top: 0; }
        a { color: #5b21b6; font-weight: 700; text-decoration: none; }
    </style>
</head>
<body>
<main>
    <h1>Adatvédelmi Szabályzat</h1>
    <p>A rendszer a regisztráció során a felhasználó nevét, e-mail címét, jelszavának hash-elt változatát, hírlevél-preferenciáját és a fiók létrehozási idejét tárolja.</p>
    <p>A jelszavak nem kerülnek nyers szövegként mentésre. A bejelentkezés munkamenet alapján működik, a felhasználói adatokhoz kötött funkciók csak azonosított felhasználóként érhetők el.</p>
    <p>A közösségi bejegyzések a felhasználói fiókhoz kapcsolódhatnak, és a közösségi falon megjelennek. Az adatok kezelése a OneMove Csíkszereda diplomaprojekt működésének bemutatását szolgálja.</p>
    <p><a href="/Allamvizsga_fo_projekt_php/auth/Register.php">Vissza a regisztrációhoz</a></p>
</main>
</body>
</html>
