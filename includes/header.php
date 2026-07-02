<?php
if (session_status() === PHP_SESSION_NONE) {
    ini_set('session.cookie_httponly', 1);
    ini_set('session.use_only_cookies', 1);
    ini_set('session.cookie_secure', 0);
    session_start();
}

// Adatbázis kapcsolat betöltése
if (!isset($pdo)) {
    include_once __DIR__ . '/config.php';
}

// Nyelv beállítása
if (isset($_GET['lang'])) {
    $_SESSION['lang'] = strtoupper($_GET['lang']);
}
$current_lang = $_SESSION['lang'] ?? 'HU';
$lang_file = __DIR__ . "/lang/lang_{$current_lang}.php";

if (file_exists($lang_file)) {
    $t = include $lang_file;
} else {
    $t = include __DIR__ . "/lang/lang_HU.php";
}

// Helper a nyelv váltáshoz
function getLangUrl($lang) {
    $params = $_GET;
    $params['lang'] = $lang;
    // Az aktuális oldal teljes útvonala
    $path = strtok($_SERVER['REQUEST_URI'], '?');
    return $path . '?' . http_build_query($params);
}

// Ellenőrizd, hogy be van-e jelentkezve a felhasználó
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? $_SESSION['user_name'] : '';
$base_url = '/Allamvizsga_fo_projekt_php';
?>
<!DOCTYPE html>
<html lang="<?= strtolower($current_lang) ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OneMove Csíkszereda</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?= $base_url ?>/public/css/style.css">
    <?php if (basename($_SERVER['PHP_SELF']) === 'index.php'): ?>
    <link rel="stylesheet" href="<?= $base_url ?>/public/css/mobile.css" media="(max-width: 1200px)">
    <?php endif; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .main-nav {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background: var(--gradient-3);
            z-index: 9999;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
            margin: 0;
            padding: 0;
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0.5rem 2rem;
            gap: 1rem;
            margin: 0 auto;
            max-width: 100%;
            flex-wrap: wrap;
        }

        .logo-section {
            display: flex;
            align-items: center;
            z-index: 10001;
        }

        .logo {
            height: 100px;
            width: auto;
            border-radius: 12px;
            cursor: pointer;
        }

        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 10px;
            z-index: 10001;
        }

        .hamburger span {
            width: 25px;
            height: 3px;
            background: white;
            border-radius: 3px;
            transition: all 0.3s ease;
        }

        .hamburger.active span:nth-child(1) { transform: rotate(45deg) translate(8px, 8px); }
        .hamburger.active span:nth-child(2) { opacity: 0; }
        .hamburger.active span:nth-child(3) { transform: rotate(-45deg) translate(7px, -7px); }

        .nav-menu {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 1.5rem;
            list-style: none;
            flex: 1;
            flex-wrap: wrap;
        }

        .nav-menu > li { position: relative; display: flex; align-items: center; }

        .nav-menu a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            font-size: 16px;
            transition: color 0.3s ease, transform 0.2s ease;
            position: relative;
            padding-bottom: 5px;
            white-space: nowrap;
        }

        .nav-menu a:hover { color: var(--light-purple); transform: translateY(-2px); }

        .nav-menu a::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 2px;
            background-color: var(--light-purple);
            transition: width 0.3s ease;
        }

        .nav-menu a:hover::after { width: 100%; }
/* DROPDOWN */
        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 5px;
            cursor: pointer;
            color: white;
            font-weight: 500;
            font-size: 16px;
            white-space: nowrap;
            padding: 0;
            padding-bottom: 5px;
            margin: 0;
            background: none;
            border: none;
            font-family: inherit;
            line-height: normal;
            vertical-align: middle;
            transition: color 0.3s ease, transform 0.2s ease;
            position: relative;
        }

        .dropdown-toggle::after {
            content: '';
            position: absolute;
            bottom: 0; left: 0;
            width: 0; height: 2px;
            background-color: var(--light-purple);
            transition: width 0.3s ease;
        }

        .dropdown-toggle:hover { color: var(--light-purple); transform: translateY(-2px); }
        .dropdown-toggle:hover::after { width: 100%; }

        .dropdown-toggle .chevron {
            font-size: 11px;
            transition: transform 0.3s ease;
        }

        .nav-menu > li.open .dropdown-toggle .chevron { transform: rotate(180deg); }

        .dropdown-menu {
            position: absolute;
            top: calc(100% + 12px);
            left: 50%;
            transform: translateX(-50%) translateY(-8px);
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.18);
            min-width: 200px;
            opacity: 0;
            visibility: hidden;
            transition: all 0.25s ease;
            z-index: 10000;
            overflow: hidden;
        }

        .nav-menu > li.open .dropdown-menu {
            opacity: 1;
            visibility: visible;
            transform: translateX(-50%) translateY(0);
        }

        .dropdown-menu a {
            display: flex;
            align-items: center;
            padding: 11px 18px;
            color: #333 !important;
            font-size: 14px;
            font-weight: 500;
            text-decoration: none;
            transition: background 0.2s, color 0.2s;
            white-space: nowrap;
        }

        .dropdown-menu a::after { display: none; }

        .dropdown-menu a:hover {
            background: var(--light-purple);
            color: white !important;
            transform: none;
        }
/* NAV ACTIONS */
        .nav-actions {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            flex-shrink: 0;
        }

        .lang-dropdown { position: relative; }

        .lang-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            color: white;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            padding: 0 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            white-space: nowrap;
            height: 38px;
            font-size: 14px;
        }

        .lang-btn:hover { background: rgba(255,255,255,0.3); transform: scale(1.05); }

        .lang-menu {
            position: absolute;
            right: 0;
            top: 50px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: all 0.3s ease;
            overflow: hidden;
            z-index: 10000;
            min-width: 150px;
        }

        .lang-dropdown.active .lang-menu {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        .lang-menu button {
            width: 100%;
            background: none;
            border: none;
            padding: 10px 14px;
            text-align: left;
            cursor: pointer;
            font-size: 14px;
            color: #333;
            transition: background 0.2s;
        }

        .lang-menu button:hover { background: var(--light-purple); color: white; }

        .Login {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            color: white;
            padding: 0 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            white-space: nowrap;
            text-decoration: none;
            height: 38px;
            font-size: 14px;
        }

        .Login:hover { background: rgba(255,255,255,0.3); transform: scale(1.05); }

        .user-menu { display: flex; align-items: center; gap: 10px; }

        .user-name {
            color: white;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            white-space: nowrap;
        }

        .btn-logout {
            display: flex;
            align-items: center;
            gap: 6px;
            background: rgba(255,255,255,0.2);
            border: 2px solid rgba(255,255,255,0.3);
            border-radius: 8px;
            color: white;
            padding: 8px 12px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            white-space: nowrap;
        }

        .btn-logout:hover { background: rgba(255,0,0,0.3); border-color: rgba(255,0,0,0.5); }
/* Reszponzív */
        @media (max-width: 1400px) {
            .nav-menu { gap: 0.8rem; }
            .nav-menu a, .dropdown-toggle { font-size: 14px; }
            .logo { height: 70px; }
        }

        @media (max-width: 1200px) {
            .nav-menu { gap: 0.6rem; }
            .nav-menu a, .dropdown-toggle { font-size: 13px; }
        }

        @media (max-width: 1024px) {
            .hamburger { display: flex; }
            .nav-container { padding: 0.5rem 1rem; }
            .logo { height: 60px; }

            .nav-menu {
                position: fixed;
                top: 0; left: -100%;
                width: 280px;
                height: 100vh;
                background: var(--gradient-3);
                flex-direction: column;
                justify-content: flex-start;
                align-items: flex-start;
                padding: 100px 2rem 2rem;
                gap: 0.5rem;
                transition: left 0.3s ease;
                overflow-y: auto;
                box-shadow: 2px 0 10px rgba(0,0,0,0.3);
            }

            .nav-menu.active { left: 0; }
            .nav-menu > li { width: 100%; }

            .nav-menu > li > a, .dropdown-toggle {
                font-size: 16px;
                padding: 10px 0;
                display: flex;
                width: 100%;
                justify-content: space-between;
            }

            .dropdown-menu {
                position: static;
                transform: none;
                opacity: 1;
                visibility: visible;
                box-shadow: none;
                background: rgba(255,255,255,0.1);
                border-radius: 8px;
                max-height: 0;
                overflow: hidden;
                transition: max-height 0.3s ease;
            }

            .nav-menu > li.open .dropdown-menu { max-height: 400px; transform: none; }

            .dropdown-menu a { color: rgba(255,255,255,0.9) !important; font-size: 14px; padding: 9px 14px; }
            .dropdown-menu a:hover { background: rgba(255,255,255,0.15); color: white !important; }

            .nav-actions { gap: 0.5rem; }
            .lang-btn, .Login, .btn-logout { padding: 6px 10px; font-size: 14px; }
            .user-name { font-size: 12px; }

            .nav-overlay {
                position: fixed;
                top: 0; left: 0;
                width: 100%; height: 100%;
                background: rgba(0,0,0,0.5);
                z-index: 9998;
                display: none;
            }

            .nav-overlay.active { display: block; }
        }

        @media (max-width: 480px) {
            .nav-actions { gap: 0.3rem; }
            .lang-btn span:not(#currentLang), .Login span, .btn-logout span { display: none; }
            .user-name { max-width: 80px; overflow: hidden; text-overflow: ellipsis; }
        }

    </style>
</head>
<body>
<header>
    <nav class="main-nav">
        <div class="nav-container">
            <div class="logo-section">
                <a href="<?= $base_url ?>/index.php">
                    <img src="<?= $base_url ?>/public/img/logo.png" alt="OneMove Csíkszereda" class="logo">
                </a>
            </div>

            <button class="hamburger" id="hamburgerBtn">
                <span></span><span></span><span></span>
            </button>

            <ul class="nav-menu" id="navMenu">
                <li><a href="<?= $base_url ?>/index.php#sports"><?= $t['nav_sports'] ?></a></li>
                <li><a href="<?= $base_url ?>/index.php#features"><?= $t['nav_services'] ?></a></li>

                <li class="has-dropdown">
                    <button class="dropdown-toggle" data-dropdown>
                        <?= $t['nav_training'] ?> <i class="fas fa-chevron-down chevron"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= $base_url ?>/Edzes_anatomia.php"><?= $t['nav_training_anatomy'] ?></a>
                        <a href="<?= $base_url ?>/Edzestervek.php"><?= $t['nav_training_plans'] ?></a>
                        <a href="<?= $base_url ?>/Edzesnaplo/Edzesnaplo.php"><?= $t['nav_training_diary'] ?></a>
                    </div>
                </li>

                <li class="has-dropdown">
                    <button class="dropdown-toggle" data-dropdown>
                        <?= $t['nav_nutrition'] ?> <i class="fas fa-chevron-down chevron"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= $base_url ?>/Kal.php"><?= $t['nav_calorie_counter'] ?></a>
                        <a href="<?= $base_url ?>/Taplalek_kiegeszitok.php"><?= $t['nav_supplements'] ?></a>
                    </div>
                </li>

                <li class="has-dropdown">
                    <button class="dropdown-toggle" data-dropdown>
                        <?= $t['nav_explore'] ?> <i class="fas fa-chevron-down chevron"></i>
                    </button>
                    <div class="dropdown-menu">
                        <a href="<?= $base_url ?>/FitMap.php"><?= $t['nav_fitmap'] ?></a>
                        <a href="<?= $base_url ?>/Esemenyek.php"><?= $t['nav_events'] ?></a>
                        <a href="<?= $base_url ?>/Szakemberek.php"><?= $t['nav_experts'] ?></a>
                    </div>
                </li>

                <li><a href="<?= $base_url ?>/Kozossegi_hub.php"><?= $t['nav_community'] ?></a></li>

                <li><a href="<?= $base_url ?>/Kapcsolatok.php"><?= $t['nav_contact'] ?></a></li>
            </ul>

            <div class="nav-actions">
                <div class="lang-dropdown" id="langDropdown">
                    <button class="lang-btn" id="langBtn">
                        <i class="fas fa-globe"></i>
                        <span id="currentLang"><?= $current_lang ?></span>
                        <i class="fas fa-chevron-down"></i>
                    </button>
                    <div class="lang-menu">
                        <button onclick="window.location.href='<?= getLangUrl('HU') ?>'">🇭🇺 Magyar</button>
                        <button onclick="window.location.href='<?= getLangUrl('RO') ?>'">🇷🇴 Română</button>
                        <button onclick="window.location.href='<?= getLangUrl('EN') ?>'">🇬🇧 English</button>
                    </div>
                </div>

                //Belépés vagy kijelentkezés gomb megjelenítése
                <?php if ($is_logged_in): ?>
                    <div class="user-menu">
                        <span class="user-name">
                            <span><?php echo htmlspecialchars($user_name); ?></span>
                        </span>
                        <a href="<?= $base_url ?>/auth/Logout.php" class="btn-logout">
                            <i class="fa-solid fa-sign-out-alt"></i>
                            <span><?= $t['nav_logout'] ?></span>
                        </a>
                    </div>
                <?php else: ?>
                    <a href="<?= $base_url ?>/auth/Login.php" class="Login">
                        <i class="fa-solid fa-user"></i>
                        <span><?= $t['nav_login'] ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>
    <div class="nav-overlay" id="navOverlay"></div>
</header>



<script>
    // HAMBURGER MENÜ
    const hamburgerBtn = document.getElementById('hamburgerBtn');
    const navMenu = document.getElementById('navMenu');
    const navOverlay = document.getElementById('navOverlay');

    if (hamburgerBtn) {
        hamburgerBtn.addEventListener('click', function() {
            hamburgerBtn.classList.toggle('active');
            navMenu.classList.toggle('active');
            navOverlay.classList.toggle('active');
        });

        navOverlay.addEventListener('click', function() {
            hamburgerBtn.classList.remove('active');
            navMenu.classList.remove('active');
            navOverlay.classList.remove('active');
        });

        navMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 1024) {
                    hamburgerBtn.classList.remove('active');
                    navMenu.classList.remove('active');
                    navOverlay.classList.remove('active');
                }
            });
        });
    }

    // DROPDOWN MENÜK
    document.querySelectorAll('[data-dropdown]').forEach(toggle => {
        toggle.addEventListener('click', function(e) {
            e.stopPropagation();
            const parentLi = this.closest('li');
            const isOpen = parentLi.classList.contains('open');

            document.querySelectorAll('.nav-menu > li.open').forEach(li => li.classList.remove('open'));

            if (!isOpen) parentLi.classList.add('open');
        });
    });

    document.addEventListener('click', function(e) {
        if (!e.target.closest('.has-dropdown')) {
            document.querySelectorAll('.nav-menu > li.open').forEach(li => li.classList.remove('open'));
        }
    });

    // NYELV DROPDOWN
    const langDropdown = document.getElementById('langDropdown');
    const langBtn = document.getElementById('langBtn');

    if (langBtn) {
        langBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            langDropdown.classList.toggle('active');
        });
    }

    document.addEventListener('click', function(e) {
        if (langDropdown && !langDropdown.contains(e.target)) {
            langDropdown.classList.remove('active');
        }
    });

    function changeLang(lang) {
        document.getElementById('currentLang').textContent = lang;
        langDropdown.classList.remove('active');
    }

</script>

