<?php
session_start();

if (isset($_SESSION['user_id'])) {
    header('Location: /Allamvizsga_fo_projekt_php/index.php');
    exit();
}

require_once __DIR__ . '/../includes/config.php';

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

$hiba = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($email) || empty($password)) {
        $hiba = $t['auth_login_err_empty'];
    } else {
        try {
            try {
                $stmt = $pdo->prepare("SELECT user_id, username, email, password FROM users WHERE email = ?");
                $stmt->execute([$email]);
            } catch (PDOException $schemaError) {
                $stmt = $pdo->prepare("SELECT id AS user_id, name AS username, email, password FROM users WHERE email = ?");
                $stmt->execute([$email]);
            }
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id']    = $user['user_id'];
                $_SESSION['user_name']  = $user['username'];
                $_SESSION['user_email'] = $user['email'];

                try {
                    $pdo->prepare("UPDATE users SET last_login = NOW() WHERE user_id = ?")->execute([$user['user_id']]);
                } catch (PDOException $schemaError) {
                    $pdo->prepare("UPDATE users SET last_login = NOW() WHERE id = ?")->execute([$user['user_id']]);
                }

                header('Location: /Allamvizsga_fo_projekt_php/index.php');
                exit();
            } else {
                $hiba = $t['auth_login_err_invalid'];
            }
        } catch (PDOException $e) {
            error_log('Bejelentkezési adatbázishiba: ' . $e->getMessage());
            $hiba = $t['auth_login_err_db'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['auth_login_title'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-purple: #7c3aed;
            --dark-purple: #5b21b6;
            --light-purple: #a78bfa;
            --gradient-3: linear-gradient(135deg, #1800ad 0%, #5b21b6 100%);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: var(--gradient-3);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-box {
            background: white;
            border-radius: 20px;
            padding: 50px 40px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            animation: slideUp 0.4s ease;
        }

        @keyframes slideUp {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .login-header {
            text-align: center;
            margin-bottom: 35px;
        }

        .login-logo {
            width: 75px;
            height: 75px;
            background: var(--gradient-3);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 18px;
        }

        .login-logo i { font-size: 2rem; color: white; }

        .login-header h1 {
            font-size: 1.9rem;
            color: var(--dark-purple);
            margin-bottom: 6px;
        }

        .login-header p { color: #666; font-size: 0.95rem; }

        .alert-error {
            background: #fff1f2;
            border: 2px solid #fca5a5;
            border-radius: 10px;
            padding: 12px 16px;
            color: #dc2626;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 0.92rem;
        }

        .form-group { margin-bottom: 22px; }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-purple);
            font-weight: 600;
            font-size: 0.9rem;
        }

        .input-wrapper { position: relative; }

        .input-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-purple);
            font-size: 1rem;
        }

        .form-group input {
            width: 100%;
            padding: 13px 15px 13px 45px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            font-family: inherit;
            transition: all 0.3s ease;
        }

        .form-group input:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(124,58,237,0.1);
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: var(--gradient-3);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124,58,237,0.4);
        }

        .divider {
            display: flex;
            align-items: center;
            margin: 28px 0;
            color: #999;
            font-size: 0.85rem;
        }

        .divider::before, .divider::after {
            content: '';
            flex: 1;
            border-bottom: 1px solid #ddd;
        }

        .divider span { padding: 0 12px; }

        .register-link {
            text-align: center;
            color: #666;
            font-size: 0.92rem;
        }

        .register-link a {
            color: var(--primary-purple);
            text-decoration: none;
            font-weight: 600;
        }

        .register-link a:hover { text-decoration: underline; }

        .back-home {
            text-align: center;
            margin-top: 20px;
        }

        .back-home a {
            color: #999;
            text-decoration: none;
            font-size: 0.85rem;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: color 0.2s;
        }

        .back-home a:hover { color: var(--primary-purple); }
    </style>
</head>
<body>

<div class="login-box">

    <div class="login-header">
        <div class="login-logo">
            <i class="fas fa-user"></i>
        </div>
        <h1><?= $t['auth_login_h1'] ?></h1>
        <p><?= $t['auth_login_subtitle'] ?></p>
    </div>

    <?php if ($hiba): ?>
        <div class="alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($hiba) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <div class="form-group">
            <label for="email"><i class="fas fa-envelope"></i> <?= $t['auth_login_email'] ?></label>
            <div class="input-wrapper">
                <i class="input-icon fas fa-envelope"></i>
                <input type="email" id="email" name="email"
                       placeholder="<?= $t['auth_login_email_ph'] ?>"
                       value="<?= htmlspecialchars($_POST['email'] ?? '') ?>"
                       required>
            </div>
        </div>

        <div class="form-group">
            <label for="password"><i class="fas fa-lock"></i> <?= $t['auth_login_pass'] ?></label>
            <div class="input-wrapper">
                <i class="input-icon fas fa-lock"></i>
                <input type="password" id="password" name="password"
                       placeholder="••••••••" required>
            </div>
        </div>

        <button type="submit" class="btn-submit">
            <i class="fas fa-sign-in-alt"></i> <?= $t['auth_login_btn'] ?>
        </button>

    </form>

    <div class="divider"><span><?= $t['auth_or'] ?></span></div>

    <div class="register-link">
        <?= $t['auth_login_no_acc'] ?> <a href="/Allamvizsga_fo_projekt_php/auth/Register.php"><?= $t['auth_login_register_now'] ?></a>
    </div>

    <div class="back-home">
        <a href="/Allamvizsga_fo_projekt_php/index.php"><i class="fas fa-arrow-left"></i> <?= $t['auth_back_home'] ?></a>
    </div>

</div>

</body>
</html>
