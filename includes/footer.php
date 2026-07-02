<?php
if (!isset($t)) {
    $current_lang = $_SESSION['lang'] ?? 'HU';
    $lang_file = __DIR__ . "/lang/lang_{$current_lang}.php";
    $t = file_exists($lang_file) ? include $lang_file : include __DIR__ . "/lang/lang_HU.php";
}
if (!isset($base_url)) {
    $base_url = '/Allamvizsga_fo_projekt_php';
}
?>
<style>
        :root {
            --primary-blue: #2563eb;
            --dark-blue: #173aaf;
            --light-blue: #60a5fa;
            --primary-purple: #7c3aed;
            --dark-purple: #5b21b6;
            --light-purple: #a78bfa;
            --gradient-1: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --gradient-2: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            --gradient-3: linear-gradient(135deg, #1800ad 0%, #5b21b6 100%);
            --bg-light: #ffffff;
            --bg-dark: #1f2937;
            --text-light: #ffffff;
            --text-dark: #1f2937;
            --nav-bg-light: #ffffff;
            --nav-bg-dark: #374151;
            --shadow-light: rgba(0,0,0,0.1);
            --shadow-dark: rgba(0,0,0,0.3);
        }

        /* LÁBLÉC */
        footer {
            background: var(--gradient-3);
            color: white;
            text-align: center;
            padding: 3rem 0 1.5rem;
            margin: 0;
            width: 100vw;
            position: relative;
            left: 50%;
            right: 50%;
            margin-left: -50vw;
            margin-right: -50vw;
        }

        .footer-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 2rem;
            max-width: 1200px;
            margin: 0 auto 2rem;
            padding: 0 2rem;
            text-align: left;
        }

        .footer-section h3 {
            font-size: 1.1rem;
            font-weight: 700;
            margin-bottom: 1.2rem;
            letter-spacing: 0.5px;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid rgba(255,255,255,0.2);
        }

        .footer-section p {
            color: rgba(255,255,255,0.85);
            line-height: 1.7;
            font-size: 0.93rem;
            margin: 0;
        }

        /* Gyors linkek */
        .footer-section .footer-link {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            margin: 0.45rem 0;
            font-size: 0.93rem;
            transition: color 0.25s, transform 0.2s;
        }

        .footer-section .footer-link i {
            font-size: 0.75rem;
            opacity: 0.7;
            flex-shrink: 0;
        }

        .footer-section .footer-link:hover {
            color: var(--light-purple);
            transform: translateX(4px);
        }

        /* Kapcsolat sorok */
        .footer-contact-row {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 0.55rem 0;
            font-size: 0.93rem;
            color: rgba(255,255,255,0.85);
        }

        .footer-contact-row i {
            font-size: 1rem;
            width: 20px;
            text-align: center;
            flex-shrink: 0;
            color: rgba(255,255,255,0.9);
        }

        .footer-contact-row a {
            color: rgba(255,255,255,0.85);
            text-decoration: none;
            transition: color 0.25s;
        }

        .footer-contact-row a:hover {
            color: var(--light-purple);
        }

        /* Social ikonok */
        .social-icons {
            display: flex;
            gap: 0.8rem;
            margin-top: 1rem;
        }

        .social-icons a {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.12);
            color: white;
            font-size: 1rem;
            text-decoration: none;
            transition: background 0.25s, transform 0.2s;
            border: 1px solid rgba(255,255,255,0.2);
        }

        .social-icons a:hover {
            background: rgba(255,255,255,0.9);
            color: var(--dark-purple);
            transform: translateY(-3px);
        }

        /* Copyright sáv */
        .footer-bottom {
            border-top: 1px solid rgba(255,255,255,0.15);
            margin-top: 1.5rem;
            padding-top: 1.2rem;
            font-size: 0.85rem;
            color: rgba(255,255,255,0.65);
        }
    </style>

<footer id="contact">
    <div class="footer-content">

        <!-- Márka leírás -->
        <div class="footer-section">
            <h3>OneMove Csíkszereda</h3>
            <p><?= htmlspecialchars($t['footer_brand_desc']) ?></p>
        </div>

        <!-- Gyors linkek – fejléc navigáció -->
        <div class="footer-section">
            <h3><?= htmlspecialchars($t['footer_quick_links']) ?></h3>
            <a class="footer-link" href="<?= $base_url ?>/index.php#sports">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_sports']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/index.php#features">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_services']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/Edzes_anatomia.php">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_training_anatomy']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/Edzestervek.php">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_training_plans']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/Kal.php">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_calorie_counter']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/Esemenyek.php">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_events']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/FitMap.php">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_fitmap']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/Szakemberek.php">
                <i class="fas fa-chevron-right"></i> <?= $t['nav_experts'] ?? 'Szakemberek' ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/Kozossegi_hub.php">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_community']) ?>
            </a>
            <a class="footer-link" href="<?= $base_url ?>/Kapcsolatok.php">
                <i class="fas fa-chevron-right"></i> <?= htmlspecialchars($t['nav_contact']) ?>
            </a>
        </div>

        <!-- Kapcsolat -->
        <div class="footer-section">
            <h3><?= htmlspecialchars($t['footer_contact']) ?></h3>
            <div class="footer-contact-row">
                <i class="fas fa-envelope"></i>
                <a href="mailto:onemove.csikszereda@gmail.com">onemove.csikszereda@gmail.com</a>
            </div>
            <div class="footer-contact-row">
                <i class="fas fa-phone"></i>
                <span>+40 747 217 424</span>
            </div>
            <div class="footer-contact-row">
                <i class="fas fa-map-marker-alt"></i>
                <span>Csíkszereda, Hargita megye</span>
            </div>
            <div class="social-icons">
                <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
            </div>
        </div>

    </div>

    <div class="footer-bottom">
        <?= $t['footer_copyright'] ?>
    </div>
</footer>

