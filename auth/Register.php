<?php
// Session beállítások - session_start() ELŐTT
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_secure', 0); // Változtasd 1-re ha HTTPS-t használsz

session_start();
require_once '../includes/config.php';

// Nyelv beállítása
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = strtoupper($_GET['lang']);
}
$current_lang = $_SESSION['lang'] ?? 'HU';
$lang_file = __DIR__ . "/../includes/lang/lang_{$current_lang}.php";
if (file_exists($lang_file)) {
    $t = include $lang_file;
} else {
    $t = include __DIR__ . "/../includes/lang/lang_HU.php";
}

$error = '';
$success = '';
$newsletter_prefill = isset($_GET['newsletter']) && $_GET['newsletter'] === '1';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    $newsletter = isset($_POST['newsletter']) ? 1 : 0;
    $terms = isset($_POST['terms']) ? 1 : 0;

    // Validáció
    if (empty($name) || empty($email) || empty($password) || empty($password_confirm)) {
        $error = $t['auth_reg_err_empty'];
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = $t['auth_reg_err_email'];
    } elseif (strlen($password) < 6) {
        $error = $t['auth_reg_err_pass_len'];
    } elseif ($password !== $password_confirm) {
        $error = $t['auth_reg_err_pass_match'];
    } elseif (!$terms) {
        $error = $t['auth_reg_err_terms'];
    } else {
        try {
            // Ellenőrizd, hogy létezik-e már az email
            try {
                $stmt = $pdo->prepare("SELECT user_id FROM users WHERE email = ?");
                $stmt->execute([$email]);
            } catch (PDOException $schemaError) {
                $stmt = $pdo->prepare("SELECT id AS user_id FROM users WHERE email = ?");
                $stmt->execute([$email]);
            }

            if ($stmt->fetch()) {
                $error = $t['auth_reg_err_exists'];
            } else {
                // Hash-eld a jelszót
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);

                // Szúrd be az új felhasználót
                try {
                    $stmt = $pdo->prepare("
                        INSERT INTO users (username, email, password, newsletter, created_at) 
                        VALUES (?, ?, ?, ?, NOW())
                    ");
                    $ok = $stmt->execute([$name, $email, $hashed_password, $newsletter]);
                } catch (PDOException $schemaError) {
                    $stmt = $pdo->prepare("
                        INSERT INTO users (name, email, password, newsletter, created_at) 
                        VALUES (?, ?, ?, ?, NOW())
                    ");
                    $ok = $stmt->execute([$name, $email, $hashed_password, $newsletter]);
                }

                if ($ok) {
                    $userId = $pdo->lastInsertId();

                    // Automatikus bejelentkezés
                    $_SESSION['user_id']    = $userId;
                    $_SESSION['user_name']  = $name;
                    $_SESSION['user_email'] = $email;

                    // Utolsó bejelentkezés frissítése
                    try {
                        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?")->execute([$userId]);
                    } catch (PDOException $schemaError) {
                        $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$userId]);
                    }

                    // Átirányítás a főoldalra
                    header('Location: /Allamvizsga_fo_projekt_php/index.php');
                    exit();
                } else {
                    $error = $t['auth_reg_err_fail'];
                }
            }
        } catch(PDOException $e) {
            error_log('Regisztrációs adatbázishiba: ' . $e->getMessage());
            $error = $t['auth_reg_err_db'];
        }
    }
}
?>

<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['auth_reg_title'] ?></title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #2563eb;
            --dark-blue: #1e40af;
            --primary-purple: #7c3aed;
            --dark-purple: #5b21b6;
            --light-purple: #a78bfa;
            --light-grey: #f3f4f6;
            --gradient-3: linear-gradient(135deg, #1800ad 0%, #5b21b6 100%);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: var(--gradient-3);
            position: relative;
            overflow-x: hidden;
            padding: 40px 0;
        }

        body::before {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--gradient-3);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        @keyframes rotate {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .register-container {
            position: relative;
            z-index: 10;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
            width: 100%;
            max-width: 600px;
            padding: 50px 40px;
            margin: 20px;
        }

        .logo-section {
            text-align: center;
            margin-bottom: 40px;
        }

        .logo-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            box-shadow: 0 10px 30px rgba(124, 58, 237, 0.4);
        }

        .logo-icon i {
            font-size: 2.5rem;
            color: white;
        }

        h1 {
            font-size: 2rem;
            color: var(--dark-purple);
            margin-bottom: 10px;
            font-weight: 700;
        }

        .subtitle {
            color: #666;
            font-size: 0.95rem;
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .alert-error {
            background: #fee;
            color: #c33;
            border: 1px solid #fcc;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-purple);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .required {
            color: #e74c3c;
        }

        .input-wrapper {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-purple);
            font-size: 1.1rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 15px 15px 15px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: 'Poppins', sans-serif;
            transition: all 0.3s ease;
        }

        input:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }

        .password-strength {
            margin-top: 8px;
        }

        .strength-bar {
            width: 100%;
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 5px;
        }

        .strength-fill {
            height: 100%;
            width: 0;
            transition: all 0.3s ease;
        }

        .strength-fill.strength-weak {
            width: 33%;
            background: #e74c3c;
        }

        .strength-fill.strength-medium {
            width: 66%;
            background: #f39c12;
        }

        .strength-fill.strength-strong {
            width: 100%;
            background: #27ae60;
        }

        .password-strength small {
            color: #666;
            font-size: 0.8rem;
        }

        .newsletter-box {
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.05) 0%, rgba(91, 33, 182, 0.05) 100%);
            border: 2px solid rgba(124, 58, 237, 0.2);
            border-radius: 12px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .checkbox-group {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 15px;
        }

        input[type="checkbox"] {
            width: 20px;
            height: 20px;
            cursor: pointer;
            margin-top: 2px;
            flex-shrink: 0;
        }

        .checkbox-label {
            font-weight: 400;
            font-size: 0.9rem;
            color: #555;
            line-height: 1.5;
            cursor: pointer;
        }

        .checkbox-label a {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 600;
        }

        .checkbox-label a:hover {
            text-decoration: underline;
        }

        .btn-register {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.05rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 25px;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.4);
        }

        .divider {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 30px 0;
            color: #999;
            font-size: 0.9rem;
        }

        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }

        .divider span {
            padding: 0 15px;
        }

        .login-link {
            text-align: center;
            color: #666;
            font-size: 0.95rem;
        }

        .login-link a {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.3s ease;
        }

        .login-link a:hover {
            color: var(--dark-purple);
            text-decoration: underline;
        }

        .back-home {
            text-align: center;
            margin-top: 25px;
        }

        .back-home a {
            color: var(--primary-purple);
            text-decoration: none;
            font-size: 0.9rem;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s ease;
        }

        .back-home a:hover {
            color: var(--dark-purple);
            transform: translateX(-5px);
        }

        @media (max-width: 500px) {
            .register-container {
                padding: 40px 25px;
            }

            h1 {
                font-size: 1.6rem;
            }
        }
    </style>
</head>
<body>
<div class="register-container">
    <div class="logo-section">
        <div class="logo-icon">
            <i class="fas fa-user-plus"></i>
        </div>
        <h1><?= $t['auth_reg_h1'] ?></h1>
        <p class="subtitle"><?= $t['auth_reg_subtitle'] ?></p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" id="registerForm">
        <div class="form-group">
            <label for="name">
                <?= $t['auth_reg_name'] ?> <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <i class="input-icon fas fa-user"></i>
                <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="<?= $t['auth_reg_name_ph'] ?>"
                        required
                        value="<?php echo isset($_POST['name']) ? htmlspecialchars($_POST['name']) : ''; ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="email">
                <?= $t['auth_login_email'] ?> <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <i class="input-icon fas fa-envelope"></i>
                <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="<?= $t['auth_login_email_ph'] ?>"
                        required
                        value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>"
                >
            </div>
        </div>

        <div class="form-group">
            <label for="password">
                <?= $t['auth_login_pass'] ?> <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <i class="input-icon fas fa-lock"></i>
                <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="<?= $t['auth_reg_pass_ph'] ?>"
                        required
                >
            </div>
            <div class="password-strength">
                <div class="strength-bar">
                    <div class="strength-fill" id="strengthBar"></div>
                </div>
                <small id="strengthText"></small>
            </div>
        </div>

        <div class="form-group">
            <label for="password_confirm">
                <?= $t['auth_reg_pass_conf'] ?> <span class="required">*</span>
            </label>
            <div class="input-wrapper">
                <i class="input-icon fas fa-lock"></i>
                <input
                        type="password"
                        id="password_confirm"
                        name="password_confirm"
                        placeholder="<?= $t['auth_reg_pass_conf_ph'] ?>"
                        required
                >
            </div>
        </div>

        <div class="newsletter-box">
            <div class="checkbox-group">
                <input
                        type="checkbox"
                        id="newsletter"
                        name="newsletter"
                        <?php echo (isset($_POST['newsletter']) || ($_SERVER['REQUEST_METHOD'] !== 'POST' && $newsletter_prefill)) ? 'checked' : ''; ?>
                >
                <label for="newsletter" class="checkbox-label">
                    <i class="fas fa-envelope-open-text"></i> <strong><?= $t['auth_reg_news'] ?></strong><br>
                    <small><?= $t['auth_reg_news_desc'] ?></small>
                </label>
            </div>
        </div>

        <div class="checkbox-group">
            <input
                    type="checkbox"
                    id="terms"
                    name="terms"
                    required
            >
            <label for="terms" class="checkbox-label">
                <?= $t['auth_reg_terms_desc'] ?> <span class="required">*</span>
            </label>
        </div>

        <button type="submit" class="btn-register">
            <i class="fas fa-user-plus"></i> <?= $t['auth_reg_btn'] ?>
        </button>
    </form>

    <div class="divider">
        <span><?= $t['auth_or'] ?></span>
    </div>

    <div class="login-link">
        <?= $t['auth_reg_has_acc'] ?> <a href="/Allamvizsga_fo_projekt_php/auth/Login.php"><?= $t['auth_reg_login_now'] ?></a>
    </div>

    <div class="back-home">
        <a href="/Allamvizsga_fo_projekt_php/index.php">
            <i class="fas fa-arrow-left"></i> <?= $t['auth_back_home'] ?>
        </a>
    </div>
</div>

<script>
    // Jelszóerősség ellenőrzése
    const passwordInput = document.getElementById('password');
    const strengthBar = document.getElementById('strengthBar');
    const strengthText = document.getElementById('strengthText');

    passwordInput.addEventListener('input', function() {
        const password = this.value;
        let strength = 0;

        if (password.length >= 6) strength++;
        if (password.length >= 10) strength++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) strength++;
        if (/\d/.test(password)) strength++;
        if (/[^a-zA-Z\d]/.test(password)) strength++;

        strengthBar.className = 'strength-fill';

        if (strength <= 2) {
            strengthBar.classList.add('strength-weak');
            strengthText.textContent = <?= json_encode($t['auth_reg_pass_weak']) ?>;
            strengthText.style.color = '#e74c3c';
        } else if (strength <= 3) {
            strengthBar.classList.add('strength-medium');
            strengthText.textContent = <?= json_encode($t['auth_reg_pass_med']) ?>;
            strengthText.style.color = '#f39c12';
        } else {
            strengthBar.classList.add('strength-strong');
            strengthText.textContent = <?= json_encode($t['auth_reg_pass_strong']) ?>;
            strengthText.style.color = '#27ae60';
        }
    });

    // Jelszó egyezésének ellenőrzése beküldéskor
    const form = document.getElementById('registerForm');
    const passwordConfirm = document.getElementById('password_confirm');

    form.addEventListener('submit', function(e) {
        if (passwordInput.value !== passwordConfirm.value) {
            e.preventDefault();
            alert(<?= json_encode($t['auth_reg_err_pass_match']) ?>);
            passwordConfirm.focus();
        }
    });
</script>
</body>
</html>
