<?php
include './includes/header.php';
?>
    <style>
        :root {
            --blue: #2563eb;
            --blue-dark: #1e40af;
            --blue-light: #93c5fd;
            --purple: #7c3aed;
            --purple-dark: #5b21b6;
            --purple-light: #c4b5fd;
            --white: #ffffff;
            --off-white: #f8f7ff;
            --text: #0f172a;
            --text-muted: #64748b;
            --border: #e2e8f0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            background: var(--white);
            color: var(--text);
            line-height: 1.6;
        }

        /* Fő szakasz */
        .supplements-hero {
            background: linear-gradient(135deg, #1800ad 0%, #5b21b6 100%);
            margin-top: 100px;
            width: 100%;
            height: auto;
            min-height: 22vh;
            border-radius: 0;
            padding: 36px 1.5rem;
            text-align: center;
            position: relative;
            overflow: hidden;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .supplements-hero::before {
            content: '';
            position: absolute;
            inset: 0;
            background:
                    radial-gradient(circle at 20% 50%, rgba(99,102,241,0.3) 0%, transparent 50%),
                    radial-gradient(circle at 80% 20%, rgba(37,99,235,0.25) 0%, transparent 50%);
        }

        .hero-inner { position: relative; max-width: 800px; margin: 0 auto; }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(255,255,255,0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255,255,255,0.25);
            color: #e0e7ff;
            padding: 0.3rem 1rem;
            border-radius: 100px;
            font-size: 0.8rem;
            font-weight: 500;
            margin-bottom: 0.8rem;
            letter-spacing: 0.05em;
        }

        .supplements-hero h1 {
            font-family: 'Roboto', sans-serif;
            font-size: clamp(1.6rem, 4vw, 2.4rem);
            font-weight: 700;
            color: #fff;
            margin-bottom: 0.6rem;
            line-height: 1.2;
            letter-spacing: -0.01em;
        }

        .supplements-hero h1 span {
            background: linear-gradient(90deg, #a5b4fc, #93c5fd);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .supplements-hero p {
            color: rgba(255,255,255,0.8);
            font-size: 1rem;
            max-width: 580px;
            margin: 0 auto 1.2rem;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 2.5rem;
            flex-wrap: wrap;
        }

        .hero-stats { display: none; }
        .hero-badge { display: none; }

        .hero-stat {
            text-align: center;
        }

        .hero-stat strong {
            display: block;
            font-family: 'Roboto', sans-serif;
            font-size: 1.5rem;
            font-weight: 800;
            color: #fff;
        }

        .hero-stat span {
            font-size: 0.8rem;
            color: rgba(255,255,255,0.65);
        }

        /* Elrendezés */
        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 2rem;
        }

        section { padding: 5rem 0; }

        /* Figyelmeztető sáv */
        .warning-banner {
            background: linear-gradient(135deg, rgba(37,99,235,0.06) 0%, rgba(124,58,237,0.06) 100%);
            border: 1px solid rgba(124,58,237,0.2);
            border-left: 4px solid var(--purple);
            border-radius: 12px;
            padding: 1.5rem 2rem;
            display: flex;
            gap: 1.2rem;
            align-items: flex-start;
            margin: 3rem 0 2rem;
        }

        .warning-banner i {
            color: var(--purple);
            font-size: 1.3rem;
            margin-top: 0.2rem;
            flex-shrink: 0;
        }

        .warning-banner p {
            color: var(--text-muted);
            font-size: 0.95rem;
            line-height: 1.7;
        }

        .warning-banner strong { color: var(--purple-dark); }

        /* Gyors tények */
        .quick-facts {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 1.2rem;
            margin-bottom: 1rem;
        }

        .fact-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 14px;
            padding: 1.4rem 1.6rem;
            display: flex;
            align-items: center;
            gap: 1rem;
            transition: box-shadow 0.2s, border-color 0.2s;
        }

        .fact-card:hover {
            border-color: var(--purple-light);
            box-shadow: 0 4px 20px rgba(124,58,237,0.08);
        }

        .fact-icon {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            background: linear-gradient(135deg, rgba(37,99,235,0.1), rgba(124,58,237,0.1));
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--purple);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .fact-text strong {
            display: block;
            font-weight: 600;
            font-size: 0.9rem;
            color: var(--text);
        }

        .fact-text span {
            font-size: 0.8rem;
            color: var(--text-muted);
        }

        /* Szakaszfejléc */
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header .label {
            display: inline-block;
            background: linear-gradient(135deg, rgba(37,99,235,0.1), rgba(124,58,237,0.1));
            color: var(--purple);
            font-size: 0.78rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            padding: 0.35rem 1rem;
            border-radius: 100px;
            margin-bottom: 1rem;
        }

        .section-header h2 {
            font-family: 'Roboto', sans-serif;
            font-size: clamp(1.8rem, 4vw, 2.6rem);
            font-weight: 800;
            color: var(--text);
            margin-bottom: 0.6rem;
            letter-spacing: -0.02em;
        }

        .section-header p {
            color: var(--text-muted);
            font-size: 1.05rem;
        }

        /* Kiegészítő kártyák */
        .supplements-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(360px, 1fr));
            gap: 1.8rem;
        }

        .card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .card:hover {
            transform: translateY(-6px);
            box-shadow: 0 16px 48px rgba(37,99,235,0.12);
            border-color: rgba(124,58,237,0.25);
        }

        .card-image {
            height: 220px;
            background: var(--off-white);
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .card-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.4s ease;
        }

        .card:hover .card-image img {
            transform: scale(1.04);
        }

        .card-image .img-placeholder {
            font-size: 4rem;
            opacity: 0.3;
        }

        .card-body { padding: 1.8rem; }

        .card-top {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
        }

        .card-icon {
            width: 42px;
            height: 42px;
            border-radius: 10px;
            background: linear-gradient(135deg, var(--blue), var(--purple));
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
        }

        .card-title {
            font-family: 'Roboto', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            color: var(--text);
        }

        .card-tag {
            display: inline-block;
            background: linear-gradient(135deg, rgba(37,99,235,0.08), rgba(124,58,237,0.08));
            color: var(--blue-dark);
            font-size: 0.75rem;
            font-weight: 600;
            padding: 0.25rem 0.8rem;
            border-radius: 100px;
            margin-bottom: 1rem;
            letter-spacing: 0.04em;
        }

        .card-desc {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 1.4rem;
        }

        .benefit-list {
            list-style: none;
            margin-bottom: 1.4rem;
        }

        .benefit-list li {
            display: flex;
            align-items: center;
            gap: 0.6rem;
            padding: 0.35rem 0;
            font-size: 0.88rem;
            color: var(--text);
            border-bottom: 1px solid #f1f5f9;
        }

        .benefit-list li:last-child { border-bottom: none; }

        .benefit-list li i {
            color: var(--purple);
            font-size: 0.7rem;
            flex-shrink: 0;
        }

        .dosage-box {
            background: linear-gradient(135deg, rgba(37,99,235,0.05), rgba(124,58,237,0.05));
            border-radius: 10px;
            padding: 1rem 1.2rem;
            margin-bottom: 0.8rem;
        }

        .dosage-box .box-label {
            font-size: 0.75rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: var(--purple);
            margin-bottom: 0.3rem;
            display: flex;
            align-items: center;
            gap: 0.4rem;
        }

        .dosage-box p {
            font-size: 0.87rem;
            color: var(--text);
            line-height: 1.6;
        }

        .dosage-box p strong { color: var(--blue-dark); }

        .tip-box {
            background: #fffbeb;
            border-left: 3px solid #f59e0b;
            border-radius: 0 8px 8px 0;
            padding: 0.8rem 1rem;
            font-size: 0.85rem;
            color: #92400e;
            line-height: 1.6;
        }

        /* Bizonyíték táblázat */
        .evidence-section {
            background: var(--off-white);
            border-radius: 24px;
            padding: 3rem;
        }

        .evidence-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 2rem;
            font-size: 0.9rem;
        }

        .evidence-table th {
            text-align: left;
            padding: 0.8rem 1.2rem;
            background: linear-gradient(135deg, rgba(37,99,235,0.08), rgba(124,58,237,0.08));
            color: var(--purple-dark);
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            letter-spacing: 0.07em;
        }

        .evidence-table th:first-child { border-radius: 10px 0 0 10px; }
        .evidence-table th:last-child { border-radius: 0 10px 10px 0; }

        .evidence-table td {
            padding: 0.9rem 1.2rem;
            border-bottom: 1px solid var(--border);
            color: var(--text);
            vertical-align: middle;
        }

        .evidence-table tr:last-child td { border-bottom: none; }

        .evidence-table tr:hover td { background: rgba(124,58,237,0.03); }

        .stars { color: #f59e0b; font-size: 0.85rem; letter-spacing: 1px; }

        .pill {
            display: inline-block;
            padding: 0.2rem 0.7rem;
            border-radius: 100px;
            font-size: 0.75rem;
            font-weight: 600;
        }

        .pill-green { background: #dcfce7; color: #166534; }
        .pill-yellow { background: #fef9c3; color: #92400e; }
        .pill-blue { background: #dbeafe; color: #1e40af; }

        /* Időzítési útmutató */
        .timing-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.2rem;
            margin-top: 2rem;
        }

        .timing-card {
            background: var(--white);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 1.5rem;
            text-align: center;
        }

        .timing-card .time-label {
            font-family: 'Roboto', sans-serif;
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--blue);
            text-transform: uppercase;
            letter-spacing: 0.08em;
            margin-bottom: 0.8rem;
        }

        .timing-card ul {
            list-style: none;
            font-size: 0.85rem;
            color: var(--text-muted);
            text-align: left;
        }

        .timing-card ul li::before {
            content: '→ ';
            color: var(--purple);
            font-weight: 600;
        }

        .timing-card ul li { padding: 0.2rem 0; }

        /* GYIK */
        .faq-list { max-width: 820px; margin: 0 auto; }

        .faq-item {
            border-bottom: 1px solid var(--border);
        }

        .faq-question {
            width: 100%;
            background: none;
            border: none;
            cursor: pointer;
            padding: 1.4rem 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            text-align: left;
            font-family: 'Roboto', sans-serif;
            font-size: 1rem;
            font-weight: 600;
            color: var(--text);
            gap: 1rem;
        }

        .faq-question i {
            color: var(--purple);
            font-size: 0.8rem;
            transition: transform 0.3s;
            flex-shrink: 0;
        }

        .faq-question.open i { transform: rotate(90deg); }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.35s ease;
        }

        .faq-answer.open { max-height: 300px; }

        .faq-answer p {
            padding: 0 0 1.4rem;
            color: var(--text-muted);
            line-height: 1.75;
            font-size: 0.93rem;
        }

        /* Alsó felhívás */
        .cta-strip {
            background: linear-gradient(135deg, var(--blue-dark) 0%, var(--purple-dark) 100%);
            border-radius: 24px;
            padding: 3.5rem 3rem;
            text-align: center;
            margin: 0 0 5rem;
        }

        .cta-strip h2 {
            font-family: 'Roboto', sans-serif;
            font-size: 1.9rem;
            font-weight: 800;
            color: #fff;
            margin-bottom: 0.8rem;
        }

        .cta-strip p { color: rgba(255,255,255,0.75); margin-bottom: 1.8rem; }

        .btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: #fff;
            color: var(--purple-dark);
            font-weight: 700;
            font-size: 0.95rem;
            padding: 0.8rem 2rem;
            border-radius: 100px;
            text-decoration: none;
            transition: transform 0.2s, box-shadow 0.2s;
        }

        .btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 24px rgba(0,0,0,0.2);
        }

        /* Reszponzív */
        @media (max-width: 640px) {
            .supplements-hero {
                min-height: 18vh;
                padding: 28px 1rem;
            }
            .supplements-grid { grid-template-columns: 1fr; }
            .hero-stats { gap: 1.5rem; }
            .evidence-section { padding: 2rem 1.5rem; }
            .cta-strip { padding: 2.5rem 1.5rem; }
        }

        /* Beúszó animáció */
        .fade-in {
            opacity: 0;
            transform: translateY(24px);
            animation: fadeUp 0.6s ease forwards;
        }

        @keyframes fadeUp {
            to { opacity: 1; transform: translateY(0); }
        }

        .fade-in:nth-child(1) { animation-delay: 0.05s; }
        .fade-in:nth-child(2) { animation-delay: 0.15s; }
        .fade-in:nth-child(3) { animation-delay: 0.25s; }
        .fade-in:nth-child(4) { animation-delay: 0.35s; }
        .fade-in:nth-child(5) { animation-delay: 0.45s; }
        .fade-in:nth-child(6) { animation-delay: 0.55s; }
    </style>
    <body>

    <!-- Fő szakasz -->
    <section class="supplements-hero">
        <div class="hero-inner">
            <div class="hero-badge"><i class="fas fa-flask"></i> <?= $t['supp_hero_badge'] ?></div>
            <h1><?= $t['supp_hero_title'] ?><br><span><?= $t['supp_hero_subtitle'] ?></span></h1>
            <p><?= $t['supp_hero_desc'] ?></p>
            <div class="hero-stats">
                <div class="hero-stat"><strong>6+</strong><span><?= $t['supp_cards_label'] ?></span></div>
                <div class="hero-stat"><strong>100%</strong><span><?= $t['supp_ev_title'] ?></span></div>
                <div class="hero-stat"><strong>FAQ</strong><span><?= $t['supp_faq_title'] ?></span></div>
            </div>
        </div>
    </section>

    <!-- Bevezető és gyors tények -->
    <section>
        <div class="container">
            <div class="warning-banner">
                <i class="fas fa-shield-alt"></i>
                <p><?= $t['supp_warning'] ?></p>
            </div>

            <div class="quick-facts">
                <div class="fact-card">
                    <div class="fact-icon"><i class="fas fa-store"></i></div>
                    <div class="fact-text">
                        <strong><?= $t['supp_fact1_title'] ?></strong>
                        <span><?= $t['supp_fact1_desc'] ?></span>
                    </div>
                </div>
                <div class="fact-card">
                    <div class="fact-icon"><i class="fas fa-ruler"></i></div>
                    <div class="fact-text">
                        <strong><?= $t['supp_fact2_title'] ?></strong>
                        <span><?= $t['supp_fact2_desc'] ?></span>
                    </div>
                </div>
                <div class="fact-card">
                    <div class="fact-icon"><i class="fas fa-certificate"></i></div>
                    <div class="fact-text">
                        <strong><?= $t['supp_fact3_title'] ?></strong>
                        <span><?= $t['supp_fact3_desc'] ?></span>
                    </div>
                </div>
                <div class="fact-card">
                    <div class="fact-icon"><i class="fas fa-utensils"></i></div>
                    <div class="fact-text">
                        <strong><?= $t['supp_fact4_title'] ?></strong>
                        <span><?= $t['supp_fact4_desc'] ?></span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Kiegészítő kártyák -->
    <section style="padding-top: 1rem;">
        <div class="container">
            <div class="section-header">
                <span class="label"><?= $t['supp_cards_label'] ?></span>
                <h2><?= $t['supp_cards_title'] ?></h2>
                <p><?= $t['supp_cards_desc'] ?></p>
            </div>

            <div class="supplements-grid">

                <!-- FEHÉRJE -->
                <div class="card fade-in">
                    <div class="card-image">
                        <img src="public/img/whey.png" alt="Fehérjepor" onerror="this.style.display='none';this.parentElement.querySelector('.img-placeholder').style.display='block'">
                        <div class="img-placeholder" style="display:none">🥤</div>
                    </div>
                    <div class="card-body">
                        <div class="card-top">
                            <div class="card-icon"><i class="fas fa-dumbbell"></i></div>
                            <div class="card-title"><?= $t['supp_p_title'] ?></div>
                        </div>
                        <span class="card-tag"><?= $t['supp_p_tag'] ?></span>
                        <p class="card-desc"><?= $t['supp_p_desc'] ?></p>
                        <ul class="benefit-list">
                            <li><i class="fas fa-circle"></i> <?= $t['supp_p_b1'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_p_b2'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_p_b3'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_p_b4'] ?></li>
                        </ul>
                        <div class="dosage-box">
                            <div class="box-label"><i class="fas fa-prescription-bottle-alt"></i> <?= $t['supp_dosage_label'] ?></div>
                            <p><?= $t['supp_p_dosage'] ?></p>
                        </div>
                        <div class="tip-box"><?= $t['supp_p_tip'] ?></div>
                    </div>
                </div>

                <!-- KREATIN -->
                <div class="card fade-in">
                    <div class="card-image">
                        <img src="public/img/creatin.png" alt="Kreatin" onerror="this.style.display='none';this.parentElement.querySelector('.img-placeholder').style.display='block'">
                        <div class="img-placeholder" style="display:none">⚡</div>
                    </div>
                    <div class="card-body">
                        <div class="card-top">
                            <div class="card-icon"><i class="fas fa-fire"></i></div>
                            <div class="card-title"><?= $t['supp_k_title'] ?></div>
                        </div>
                        <span class="card-tag"><?= $t['supp_k_tag'] ?></span>
                        <p class="card-desc"><?= $t['supp_k_desc'] ?></p>
                        <ul class="benefit-list">
                            <li><i class="fas fa-circle"></i> <?= $t['supp_k_b1'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_k_b2'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_k_b3'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_k_b4'] ?></li>
                        </ul>
                        <div class="dosage-box">
                            <div class="box-label"><i class="fas fa-prescription-bottle-alt"></i> <?= $t['supp_dosage_label'] ?></div>
                            <p><?= $t['supp_k_dosage'] ?></p>
                        </div>
                        <div class="tip-box"><?= $t['supp_k_tip'] ?></div>
                    </div>
                </div>

                <!-- OMEGA-3 -->
                <div class="card fade-in">
                    <div class="card-image">
                        <img src="public/img/omega3.png" alt="Omega-3" onerror="this.style.display='none';this.parentElement.querySelector('.img-placeholder').style.display='block'">
                        <div class="img-placeholder" style="display:none">🐟</div>
                    </div>
                    <div class="card-body">
                        <div class="card-top">
                            <div class="card-icon"><i class="fas fa-heart"></i></div>
                            <div class="card-title"><?= $t['supp_o_title'] ?></div>
                        </div>
                        <span class="card-tag"><?= $t['supp_o_tag'] ?></span>
                        <p class="card-desc"><?= $t['supp_o_desc'] ?></p>
                        <ul class="benefit-list">
                            <li><i class="fas fa-circle"></i> <?= $t['supp_o_b1'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_o_b2'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_o_b3'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_o_b4'] ?></li>
                        </ul>
                        <div class="dosage-box">
                            <div class="box-label"><i class="fas fa-prescription-bottle-alt"></i> <?= $t['supp_dosage_label'] ?></div>
                            <p><?= $t['supp_o_dosage'] ?></p>
                        </div>
                        <div class="tip-box"><?= $t['supp_o_tip'] ?></div>
                    </div>
                </div>

                <!-- D-VITAMIN -->
                <div class="card fade-in">
                    <div class="card-image">
                        <img src="public/img/dvit.png" alt="D-vitamin" onerror="this.style.display='none';this.parentElement.querySelector('.img-placeholder').style.display='block'">
                        <div class="img-placeholder" style="display:none">☀️</div>
                    </div>
                    <div class="card-body">
                        <div class="card-top">
                            <div class="card-icon"><i class="fas fa-sun"></i></div>
                            <div class="card-title"><?= $t['supp_d_title'] ?></div>
                        </div>
                        <span class="card-tag"><?= $t['supp_d_tag'] ?></span>
                        <p class="card-desc"><?= $t['supp_d_desc'] ?></p>
                        <ul class="benefit-list">
                            <li><i class="fas fa-circle"></i> <?= $t['supp_d_b1'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_d_b2'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_d_b3'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_d_b4'] ?></li>
                        </ul>
                        <div class="dosage-box">
                            <div class="box-label"><i class="fas fa-prescription-bottle-alt"></i> <?= $t['supp_dosage_label'] ?></div>
                            <p><?= $t['supp_d_dosage'] ?></p>
                        </div>
                        <div class="tip-box"><?= $t['supp_d_tip'] ?></div>
                    </div>
                </div>

                <!-- MAGNÉZIUM -->
                <div class="card fade-in">
                    <div class="card-image">
                        <img src="public/img/magnezium.png" alt="Magnézium" onerror="this.style.display='none';this.parentElement.querySelector('.img-placeholder').style.display='block'">
                        <div class="img-placeholder" style="display:none">🔋</div>
                    </div>
                    <div class="card-body">
                        <div class="card-top">
                            <div class="card-icon"><i class="fas fa-bolt"></i></div>
                            <div class="card-title"><?= $t['supp_m_title'] ?></div>
                        </div>
                        <span class="card-tag"><?= $t['supp_m_tag'] ?></span>
                        <p class="card-desc"><?= $t['supp_m_desc'] ?></p>
                        <ul class="benefit-list">
                            <li><i class="fas fa-circle"></i> <?= $t['supp_m_b1'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_m_b2'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_m_b3'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_m_b4'] ?></li>
                        </ul>
                        <div class="dosage-box">
                            <div class="box-label"><i class="fas fa-prescription-bottle-alt"></i> <?= $t['supp_dosage_label'] ?></div>
                            <p><?= $t['supp_m_dosage'] ?></p>
                        </div>
                        <div class="tip-box"><?= $t['supp_m_tip'] ?></div>
                    </div>
                </div>

                <!-- BCAA -->
                <div class="card fade-in">
                    <div class="card-image">
                        <img src="public/img/bcaa.png" alt="BCAA" onerror="this.style.display='none';this.parentElement.querySelector('.img-placeholder').style.display='block'">
                        <div class="img-placeholder" style="display:none">💊</div>
                    </div>
                    <div class="card-body">
                        <div class="card-top">
                            <div class="card-icon"><i class="fas fa-running"></i></div>
                            <div class="card-title"><?= $t['supp_b_title'] ?></div>
                        </div>
                        <span class="card-tag"><?= $t['supp_b_tag'] ?></span>
                        <p class="card-desc"><?= $t['supp_b_desc'] ?></p>
                        <ul class="benefit-list">
                            <li><i class="fas fa-circle"></i> <?= $t['supp_b_b1'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_b_b2'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_b_b3'] ?></li>
                            <li><i class="fas fa-circle"></i> <?= $t['supp_b_b4'] ?></li>
                        </ul>
                        <div class="dosage-box">
                            <div class="box-label"><i class="fas fa-prescription-bottle-alt"></i> <?= $t['supp_dosage_label'] ?></div>
                            <p><?= $t['supp_b_dosage'] ?></p>
                        </div>
                        <div class="tip-box"><?= $t['supp_b_tip'] ?></div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Bizonyíték táblázat -->
    <section>
        <div class="container">
            <div class="evidence-section">
                <div class="section-header">
                    <span class="label"><?= $t['supp_ev_label'] ?></span>
                    <h2><?= $t['supp_ev_title'] ?></h2>
                    <p><?= $t['supp_ev_desc'] ?></p>
                </div>
                <table class="evidence-table">
                    <thead>
                    <tr>
                        <th><?= $t['supp_ev_col1'] ?></th>
                        <th><?= $t['supp_ev_col2'] ?></th>
                        <th><?= $t['supp_ev_col3'] ?></th>
                        <th><?= $t['supp_ev_col4'] ?></th>
                        <th><?= $t['supp_ev_col5'] ?></th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td><strong><?= $t['supp_k_title'] ?></strong></td>
                        <td><span class="stars">★★★★★</span></td>
                        <td><span class="pill pill-green"><?= $t['supp_ev_exc'] ?></span></td>
                        <td><?= $t['supp_ev_vstrong'] ?></td>
                        <td><span class="pill pill-blue"><?= $t['supp_ev_cat1'] ?></span></td>
                    </tr>
                    <tr>
                        <td><strong><?= $t['supp_p_title'] ?></strong></td>
                        <td><span class="stars">★★★★★</span></td>
                        <td><span class="pill pill-green"><?= $t['supp_ev_exc'] ?></span></td>
                        <td><?= $t['supp_ev_vstrong'] ?></td>
                        <td><span class="pill pill-blue"><?= $t['supp_ev_cat2'] ?></span></td>
                    </tr>
                    <tr>
                        <td><strong><?= $t['supp_d_title'] ?></strong></td>
                        <td><span class="stars">★★★★☆</span></td>
                        <td><span class="pill pill-green"><?= $t['supp_ev_exc'] ?></span></td>
                        <td><?= $t['supp_ev_strong'] ?></td>
                        <td><span class="pill pill-blue"><?= $t['supp_ev_cat3'] ?></span></td>
                    </tr>
                    <tr>
                        <td><strong><?= $t['supp_o_title'] ?></strong></td>
                        <td><span class="stars">★★★★☆</span></td>
                        <td><span class="pill pill-green"><?= $t['supp_ev_exc'] ?></span></td>
                        <td><?= $t['supp_ev_strong'] ?></td>
                        <td><span class="pill pill-blue"><?= $t['supp_ev_cat3'] ?></span></td>
                    </tr>
                    <tr>
                        <td><strong><?= $t['supp_m_title'] ?></strong></td>
                        <td><span class="stars">★★★★☆</span></td>
                        <td><span class="pill pill-green"><?= $t['supp_ev_exc'] ?></span></td>
                        <td><?= $t['supp_ev_medium'] ?></td>
                        <td><span class="pill pill-blue"><?= $t['supp_ev_cat4'] ?></span></td>
                    </tr>
                    <tr>
                        <td><strong><?= $t['supp_b_title'] ?></strong></td>
                        <td><span class="stars">★★★☆☆</span></td>
                        <td><span class="pill pill-green"><?= $t['supp_ev_exc'] ?></span></td>
                        <td><?= $t['supp_ev_med2'] ?></td>
                        <td><span class="pill pill-yellow"><?= $t['supp_ev_cond'] ?></span></td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Időzítési útmutató -->
    <section>
        <div class="container">
            <div class="section-header">
                <span class="label"><?= $t['supp_t_label'] ?></span>
                <h2><?= $t['supp_t_title'] ?></h2>
                <p><?= $t['supp_t_desc'] ?></p>
            </div>
            <div class="timing-grid">
                <div class="timing-card">
                    <div class="time-label"><?= $t['supp_t_morning'] ?></div>
                    <ul>
                        <li><?= $t['supp_d_title'] ?></li>
                        <li><?= $t['supp_o_title'] ?></li>
                        <li><?= $t['supp_k_title'] ?></li>
                    </ul>
                </div>
                <div class="timing-card">
                    <div class="time-label"><?= $t['supp_t_prework'] ?></div>
                    <ul>
                        <li><?= $t['supp_b_title'] ?></li>
                        <li><?= $t['supp_t_creatine_opt'] ?></li>
                    </ul>
                </div>
                <div class="timing-card">
                    <div class="time-label"><?= $t['supp_t_postwork'] ?></div>
                    <ul>
                        <li><?= $t['supp_t_casein'] ?></li>
                        <li><?= $t['supp_b_title'] ?></li>
                        <li><?= $t['supp_t_creatine_opt'] ?></li>
                    </ul>
                </div>
                <div class="timing-card">
                    <div class="time-label"><?= $t['supp_t_evening'] ?></div>
                    <ul>
                        <li><?= $t['supp_m_title'] ?></li>
                        <li><?= $t['supp_t_casein'] ?></li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- GYIK -->
    <section>
        <div class="container">
            <div class="section-header">
                <span class="label"><?= $t['supp_faq_label'] ?></span>
                <h2><?= $t['supp_faq_title'] ?></h2>
            </div>

            <div class="faq-list">
                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <?= $t['supp_faq1_q'] ?>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?= $t['supp_faq1_a'] ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <?= $t['supp_faq2_q'] ?>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?= $t['supp_faq2_a'] ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <?= $t['supp_faq3_q'] ?>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?= $t['supp_faq3_a'] ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <?= $t['supp_faq4_q'] ?>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?= $t['supp_faq4_a'] ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <?= $t['supp_faq5_q'] ?>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?= $t['supp_faq5_a'] ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <?= $t['supp_faq6_q'] ?>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?= $t['supp_faq6_a'] ?></p>
                    </div>
                </div>

                <div class="faq-item">
                    <button class="faq-question" onclick="toggleFaq(this)">
                        <?= $t['supp_faq7_q'] ?>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="faq-answer">
                        <p><?= $t['supp_faq7_a'] ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script>
        // Nyitó/záró logika
        function toggleFaq(btn) {
            const answer = btn.nextElementSibling;
            const isOpen = answer.classList.contains('open');
            // összes bezárása
            document.querySelectorAll('.faq-answer').forEach(a => a.classList.remove('open'));
            document.querySelectorAll('.faq-question').forEach(b => b.classList.remove('open'));
            if (!isOpen) {
                answer.classList.add('open');
                btn.classList.add('open');
            }
        }

        // Kereszteződés-megfigyelő beolvadó kártyákhoz
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.style.animationPlayState = 'running';
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.fade-in').forEach(el => {
            el.style.animationPlayState = 'paused';
            observer.observe(el);
        });
    </script>

<?php
include 'includes/footer.php';
?>
