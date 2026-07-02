<?php include 'includes/header.php'; ?>

<style>
    :root {
        --primary-blue: #2563eb;
        --dark-blue: #173aaf;
        --light-blue: #60a5fa;
        --primary-purple: #7c3aed;
        --dark-purple: #5b21b6;
        --light-purple: #a78bfa;
        --gradient-2: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
        --gradient-3: linear-gradient(135deg, #1800ad 0%, #5b21b6 100%);
        --text-dark: #1f2937;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: 'Roboto', sans-serif;
        background: #fff;
        color: var(--text-dark);
        line-height: 1.8;
        font-size: 1rem;
    }

    /* Fő szakasz */
    .hero-section {
        margin: 100px auto 0;
        width: 100%;
        min-height: 30vh;
        padding: 60px 20px;
        text-align: center;
        background: var(--gradient-3);
        box-shadow: 0 10px 30px rgba(91,33,182,0.3);
        display: flex; flex-direction: column;
        align-items: center; justify-content: center;
    }
    .hero-section h1 { font-size: 3rem; color: #fff; font-weight: 700; text-shadow: 2px 2px 4px rgba(0,0,0,.2); margin-bottom: 14px; }
    .hero-section p  { font-size: 1.2rem; color: #fff; max-width: 700px; opacity: .95; }

    /* Fő tartalomkeret */
    .container { max-width: 1100px; margin: 0 auto; padding: 50px 40px 80px; }

    /* Szakaszcímek */
    h2.sec {
        font-size: 1.85rem;
        color: var(--dark-purple);
        font-weight: 700;
        margin: 3rem 0 1.2rem;
        padding-bottom: .5rem;
        border-bottom: 3px solid var(--light-purple);
    }

    /* Szöveges tartalom */
    p.prose { font-size: 1.05rem; line-height: 1.85; color: var(--text-dark); margin-bottom: 1.4rem; }
    p.prose strong { color: var(--dark-purple); }

    /* Képek */
    .img-block {
        width: 100%;
        max-width: 700px;
        margin: 2.5rem auto;
        border-radius: 16px;
        overflow: hidden;
        box-shadow: 0 8px 30px rgba(91,33,182,.18);
    }
    .img-block img { width: 100%; display: block; }
    .img-block figcaption {
        text-align: center;
        font-size: .85rem;
        color: #666;
        font-style: italic;
        padding: .7rem 1rem;
        background: #fafafa;
    }

    /* Izomcsoport kártyák */
    .muscle-section-title {
        text-align: center;
        margin: 3.5rem 0 2rem;
    }
    .muscle-section-title h2 {
        font-size: 2rem;
        color: var(--dark-purple);
        font-weight: 700;
        margin-bottom: .5rem;
    }
    .muscle-section-title p {
        color: var(--dark-blue);
        font-size: 1.05rem;
    }
    .muscle-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.8rem;
        margin-bottom: 3.5rem;
    }
    .muscle-card {
        border: 2px solid var(--light-purple);
        border-radius: 16px;
        overflow: hidden;
        background: #fff;
        box-shadow: 0 3px 16px rgba(124,58,237,.1);
        transition: transform .3s, box-shadow .3s;
        display: flex;
        flex-direction: column;
    }
    .muscle-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 32px rgba(124,58,237,.22);
        cursor: pointer;
    }

    .muscle-card-img {
        width: 100%;
        aspect-ratio: 4/3;
        background: linear-gradient(135deg, rgba(124,58,237,.08) 0%, rgba(37,99,235,.08) 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        border-bottom: 2px solid var(--light-purple);
        position: relative;
        overflow: hidden;
    }
    .muscle-card-img img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .muscle-card-img .img-placeholder {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: .6rem;
        color: var(--light-purple);
        opacity: .6;
    }
    .muscle-card-img .img-placeholder i { font-size: 2.8rem; }
    .muscle-card-img .img-placeholder span { font-size: .8rem; letter-spacing: .05em; }
    /* szöveges rész */
    .muscle-card-body {
        padding: 1.4rem 1.6rem 1.6rem;
        flex-grow: 1;
        display: flex;
        flex-direction: column;
    }
    .muscle-card-header {
        display: flex;
        align-items: center;
        gap: .8rem;
        margin-bottom: .9rem;
    }
    .muscle-card-header i { font-size: 1.8rem; color: var(--primary-purple); }
    .muscle-card-header h3 { font-size: 1.2rem; color: var(--dark-blue); margin: 0; line-height: 1.3; }
    .muscle-card > .muscle-card-body > p {
        font-size: .93rem;
        color: var(--text-dark);
        line-height: 1.6;
        flex-grow: 1;
        margin-bottom: 1rem;
    }
    .muscle-details { border-top: 2px solid #f0f0f0; padding-top: 1rem; }
    .muscle-details h4 { color: var(--primary-purple); font-size: .9rem; margin-bottom: .5rem; }
    .muscle-details ul { list-style: none; padding: 0; }
    .muscle-details li {
        padding: .28rem 0;
        font-size: .88rem;
        color: var(--text-dark);
        display: flex;
        align-items: flex-start;
        gap: .55rem;
    }
    .muscle-details li::before {
        content: "\f0da";
        font-family: "Font Awesome 6 Free";
        font-weight: 900;
        color: var(--primary-purple);
        font-size: .85rem;
        flex-shrink: 0;
        margin-top: 2px;
    }

    /* Három pillér dobozai */
    .pillars {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 1.5rem;
        margin: 2rem 0 2.5rem;
    }
    .pillar {
        background: linear-gradient(135deg, rgba(37,99,235,.06) 0%, rgba(124,58,237,.06) 100%);
        border-left: 4px solid var(--primary-purple);
        border-radius: 0 12px 12px 0;
        padding: 1.5rem 1.4rem;
    }
    .pillar h4 { color: var(--dark-purple); font-size: 1rem; margin-bottom: .5rem; display: flex; align-items: center; gap: .5rem; }
    .pillar p  { font-size: .92rem; line-height: 1.6; margin: 0; }

    /* Tippek */
    .tips-section {
        background: linear-gradient(135deg, rgba(37,99,235,.05) 0%, rgba(124,58,237,.05) 100%);
        border: 2px solid var(--light-purple);
        border-radius: 18px;
        padding: 2.5rem 2.5rem 2rem;
        margin: 3rem 0;
    }
    .tips-section h2 { font-size: 1.6rem; color: var(--dark-purple); margin-bottom: 1.8rem; border: none; }
    .tip-item { display: flex; gap: 1.2rem; margin-bottom: 1.6rem; align-items: flex-start; }
    .tip-item:last-child { margin-bottom: 0; }
    .tip-icon { font-size: 1.6rem; color: var(--primary-purple); flex-shrink: 0; margin-top: .15rem; }
    .tip-item h4 { font-size: 1rem; color: var(--dark-blue); margin-bottom: .3rem; }
    .tip-item p  { font-size: .93rem; line-height: 1.6; margin: 0; }

    /* MuscleWiki külső forrás doboz */
    .external-resource-box {
        background: linear-gradient(135deg, rgba(37,99,235,.06) 0%, rgba(124,58,237,.08) 100%);
        border: 2px solid var(--light-purple);
        border-radius: 18px;
        padding: 2rem 2.2rem 2rem;
        margin: 2.5rem 0;
    }
    .ext-box-header {
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-bottom: 1.1rem;
    }
    .ext-box-header > i {
        font-size: 2.2rem;
        color: var(--primary-purple);
        flex-shrink: 0;
    }
    .ext-box-header h3 {
        font-size: 1.3rem;
        color: var(--dark-purple);
        margin: 0 0 .3rem;
    }
    .ext-box-badge {
        background: var(--primary-purple);
        color: #fff;
        font-size: .75rem;
        font-weight: 600;
        padding: .2rem .7rem;
        border-radius: 20px;
        letter-spacing: .04em;
    }
    .ext-box-desc {
        font-size: 1rem;
        line-height: 1.7;
        color: var(--text-dark);
        margin-bottom: 1.5rem;
    }
    .ext-box-features {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 1rem;
        margin-bottom: 1.8rem;
    }
    .ext-feature {
        display: flex;
        align-items: flex-start;
        gap: .8rem;
        background: #fff;
        border-radius: 12px;
        padding: .9rem 1rem;
        border: 1px solid rgba(124,58,237,.15);
    }
    .ext-feature > i {
        font-size: 1.3rem;
        color: var(--primary-purple);
        flex-shrink: 0;
        margin-top: .1rem;
    }
    .ext-feature strong {
        display: block;
        font-size: .93rem;
        color: var(--dark-blue);
        margin-bottom: .2rem;
    }
    .ext-feature span {
        font-size: .84rem;
        color: #6b7280;
        line-height: 1.5;
    }
    .ext-box-btn {
        display: inline-flex;
        align-items: center;
        gap: .6rem;
        background: var(--gradient-2);
        color: #fff;
        font-size: 1rem;
        font-weight: 600;
        padding: .75rem 1.8rem;
        border-radius: 10px;
        text-decoration: none;
        transition: opacity .25s, transform .2s;
    }
    .ext-box-btn:hover {
        opacity: .88;
        transform: translateY(-2px);
    }
    @media (max-width: 600px) {
        .ext-box-features { grid-template-columns: 1fr; }
    }

    /* Forrásanyagok */
    .resources-section {
        margin-top: 3rem;
    }
    .resources-section > h2.sec { margin-top: 0; }
    .resources-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
        gap: 2rem;
        margin-top: 2rem;
    }
    .resource-category {
        background: #fff;
        border-radius: 14px;
        border: 2px solid #e5e7eb;
        padding: 2rem 2.2rem;
        box-shadow: 0 2px 12px rgba(0,0,0,.06);
    }
    .resource-category h4 {
        color: var(--dark-purple);
        font-size: 1.1rem;
        font-weight: 700;
        margin-bottom: 1.4rem;
        display: flex;
        align-items: center;
        gap: .7rem;
        padding-bottom: .8rem;
        border-bottom: 2px solid var(--light-purple);
    }
    .resource-category h4 i { color: var(--primary-purple); }
    .resource-links { list-style: none; padding: 0; }
    .resource-links li {
        padding: .85rem 0;
        border-bottom: 1px solid #f0f0f0;
    }
    .resource-links li:last-child { border-bottom: none; padding-bottom: 0; }
    .resource-links a {
        color: var(--primary-blue);
        text-decoration: none;
        font-weight: 500;
        font-size: .97rem;
        display: flex;
        align-items: center;
        gap: .6rem;
        transition: all .25s;
    }
    .resource-links a:hover { color: var(--primary-purple); transform: translateX(4px); }
    .resource-links a i { font-size: .8rem; opacity: .7; flex-shrink: 0; }
    .resource-description { color: #6b7280; font-size: .86rem; margin-top: .35rem; line-height: 1.5; padding-left: 1.3rem; }

    @media (max-width: 768px) {
        .hero-section { margin-top: 120px; }
        .hero-section h1 { font-size: 2rem; }
        .pillars { grid-template-columns: 1fr; }
        .resources-grid { grid-template-columns: 1fr; }
        .container { padding: 30px 18px 60px; }
        .muscle-grid { grid-template-columns: 1fr; }
    }
    @media (min-width: 769px) and (max-width: 1024px) {
        .muscle-grid { grid-template-columns: repeat(2, 1fr); }
    }
</style>

<div class="hero-section">
    <h1><?= $t['ea_hero_title'] ?></h1>
    <p><?= $t['ea_hero_desc'] ?></p>
</div>

<div class="container">

    <!-- 1. ANATÓMIAI TUDATOSSÁG -->
    <h2 class="sec"><?= $t['ea_sec1_title'] ?></h2>

    <p class="prose"><?= $t['ea_sec1_p1'] ?></p>

    <p class="prose"><?= $t['ea_sec1_p2'] ?></p>

    <!-- FŐBB IZOMCSOPORTOK -->
    <div class="muscle-section-title">
        <h2><?= $t['ea_muscles_title'] ?></h2>
        <p><?= $t['ea_muscles_desc'] ?></p>
    </div>

    <div class="muscle-grid">

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Mell/Mell.php'">
            <div class="muscle-card-img">
                <img src="public/img/chest.png" alt="Mellizom">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_chest_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_chest_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_chest_ex1'] ?></li>
                        <li><?= $t['ea_m_chest_ex2'] ?></li>
                        <li><?= $t['ea_m_chest_ex3'] ?></li>
                        <li><?= $t['ea_m_chest_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Hát/Hát.php'">
            <div class="muscle-card-img">
                <img src="public/img/back.png" alt="Hatizom">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_back_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_back_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_back_ex1'] ?></li>
                        <li><?= $t['ea_m_back_ex2'] ?></li>
                        <li><?= $t['ea_m_back_ex3'] ?></li>
                        <li><?= $t['ea_m_back_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Váll/Váll.php'">
            <div class="muscle-card-img">
                <img src="public/img/shoulder.png" alt="Vallizom">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_shoulder_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_shoulder_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_shoulder_ex1'] ?></li>
                        <li><?= $t['ea_m_shoulder_ex2'] ?></li>
                        <li><?= $t['ea_m_shoulder_ex3'] ?></li>
                        <li><?= $t['ea_m_shoulder_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Bicepsz/Bicepsz.php'">
            <div class="muscle-card-img">
                <img src="public/img/biceps.png" alt="Bicepsz">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_biceps_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_biceps_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_biceps_ex1'] ?></li>
                        <li><?= $t['ea_m_biceps_ex2'] ?></li>
                        <li><?= $t['ea_m_biceps_ex3'] ?></li>
                        <li><?= $t['ea_m_biceps_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Tricepsz/Tricepsz.php'">
            <div class="muscle-card-img">
                <img src="public/img/triceps.png" alt="Tricepsz">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_triceps_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_triceps_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_triceps_ex1'] ?></li>
                        <li><?= $t['ea_m_triceps_ex2'] ?></li>
                        <li><?= $t['ea_m_triceps_ex3'] ?></li>
                        <li><?= $t['ea_m_triceps_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Hasizom/Hasizom.php'">
            <div class="muscle-card-img">
                <img src="public/img/abs.png" alt="Hasizom">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_abs_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_abs_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_abs_ex1'] ?></li>
                        <li><?= $t['ea_m_abs_ex2'] ?></li>
                        <li><?= $t['ea_m_abs_ex3'] ?></li>
                        <li><?= $t['ea_m_abs_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Combizom/Combizom.php'">
            <div class="muscle-card-img">
                <img src="public/img/leg.png" alt="Combizom">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_quads_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_quads_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_quads_ex1'] ?></li>
                        <li><?= $t['ea_m_quads_ex2'] ?></li>
                        <li><?= $t['ea_m_quads_ex3'] ?></li>
                        <li><?= $t['ea_m_quads_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Hátsócombizom/Hátsócombizom.php'">
            <div class="muscle-card-img">
                <img src="public/img/hatso_com.png" alt="Hatso_comb">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_hamstrings_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_hamstrings_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_hamstrings_ex1'] ?></li>
                        <li><?= $t['ea_m_hamstrings_ex2'] ?></li>
                        <li><?= $t['ea_m_hamstrings_ex3'] ?></li>
                        <li><?= $t['ea_m_hamstrings_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Farizmok/Farizmok.php'">
            <div class="muscle-card-img">
                <img src="public/img/ass.png" alt="Fenek">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_glutes_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_glutes_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_glutes_ex1'] ?></li>
                        <li><?= $t['ea_m_glutes_ex2'] ?></li>
                        <li><?= $t['ea_m_glutes_ex3'] ?></li>
                        <li><?= $t['ea_m_glutes_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="muscle-card" onclick="window.location.href='izomcsoportok/Vádli/Vádli.php'">
            <div class="muscle-card-img">
                <img src="public/img/vadli.png" alt="Vadli">
            </div>
            <div class="muscle-card-body">
                <div class="muscle-card-header">
                    <h3><?= $t['ea_m_calves_title'] ?></h3>
                </div>
                <p><?= $t['ea_m_calves_desc'] ?></p>
                <div class="muscle-details">
                    <h4><?= $t['ea_m_exercises'] ?></h4>
                    <ul>
                        <li><?= $t['ea_m_calves_ex1'] ?></li>
                        <li><?= $t['ea_m_calves_ex2'] ?></li>
                        <li><?= $t['ea_m_calves_ex3'] ?></li>
                        <li><?= $t['ea_m_calves_ex4'] ?></li>
                    </ul>
                </div>
            </div>
        </div>

    </div>

    <!-- MUSCLEWIKI KÜLSŐ FORRÁS DOBOZ -->
    <div class="external-resource-box">
        <div class="ext-box-header">
            <div>
                <h3><?= $t['ea_mw_title'] ?></h3>
                <span class="ext-box-badge"><?= $t['ea_mw_badge'] ?></span>
            </div>
        </div>

        <p class="ext-box-desc"><?= $t['ea_mw_desc'] ?></p>

        <div class="ext-box-features">
            <div class="ext-feature">
                <i class="fas fa-map-location-dot"></i>
                <div>
                    <strong><?= $t['ea_mw_f1_title'] ?></strong>
                    <span><?= $t['ea_mw_f1_desc'] ?></span>
                </div>
            </div>
            <div class="ext-feature">
                <i class="fas fa-video"></i>
                <div>
                    <strong><?= $t['ea_mw_f2_title'] ?></strong>
                    <span><?= $t['ea_mw_f2_desc'] ?></span>
                </div>
            </div>
            <div class="ext-feature">
                <i class="fas fa-layer-group"></i>
                <div>
                    <strong><?= $t['ea_mw_f3_title'] ?></strong>
                    <span><?= $t['ea_mw_f3_desc'] ?></span>
                </div>
            </div>
            <div class="ext-feature">
                <i class="fas fa-sliders"></i>
                <div>
                    <strong><?= $t['ea_mw_f4_title'] ?></strong>
                    <span><?= $t['ea_mw_f4_desc'] ?></span>
                </div>
            </div>
        </div>

        <a href="https://musclewiki.com/" target="_blank" rel="noopener" class="ext-box-btn">
            <i class="fas fa-arrow-up-right-from-square"></i> <?= $t['ea_mw_btn'] ?>
        </a>
    </div>

    <!-- KÉP 1 -->
    <figure class="img-block">
        <img src="public/img/muscle-anatomy-chart.jpg" alt="<?= $t['ea_img1_alt'] ?>">
        <figcaption><?= $t['ea_img1_fig'] ?></figcaption>
    </figure>

    <!-- 2. HIPERTRÓFIA -->
    <h2 class="sec"><?= $t['ea_sec2_title'] ?></h2>

    <p class="prose"><?= $t['ea_sec2_p1'] ?></p>

    <div class="pillars">
        <div class="pillar">
            <h4> <?= $t['ea_pillar1_title'] ?></h4>
            <p><?= $t['ea_pillar1_desc'] ?></p>
        </div>
        <div class="pillar">
            <h4> <?= $t['ea_pillar2_title'] ?></h4>
            <p><?= $t['ea_pillar2_desc'] ?></p>
        </div>
        <div class="pillar">
            <h4> <?= $t['ea_pillar3_title'] ?></h4>
            <p><?= $t['ea_pillar3_desc'] ?></p>
        </div>
    </div>

    <p class="prose"><?= $t['ea_sec2_p2'] ?></p>

    <!-- KÉP 2 -->
    <figure class="img-block">
        <img src="public/img/licensed-image.jpg" alt="<?= $t['ea_img2_alt'] ?>">
        <figcaption><?= $t['ea_img2_fig'] ?></figcaption>
    </figure>

    <!-- 3. BIZTONSÁG -->
    <h2 class="sec"><?= $t['ea_sec3_title'] ?></h2>

    <p class="prose"><?= $t['ea_sec3_p1'] ?></p>

    <p class="prose"><?= $t['ea_sec3_p2'] ?></p>

    <!-- TIPPEK -->
    <div class="tips-section">
        <h2><i class="fa-regular fa-lightbulb"></i> <?= $t['ea_tips_title'] ?></h2>

        <div class="tip-item">
            <i class="tip-icon fas fa-brain"></i>
            <div>
                <h4><?= $t['ea_tip1_title'] ?></h4>
                <p><?= $t['ea_tip1_desc'] ?></p>
            </div>
        </div>

        <div class="tip-item">
            <i class="tip-icon fas fa-arrow-down-short-wide"></i>
            <div>
                <h4><?= $t['ea_tip2_title'] ?></h4>
                <p><?= $t['ea_tip2_desc'] ?></p>
            </div>
        </div>

        <div class="tip-item">
            <i class="tip-icon fas fa-memory"></i>
            <div>
                <h4><?= $t['ea_tip3_title'] ?></h4>
                <p><?= $t['ea_tip3_desc'] ?></p>
            </div>
        </div>

        <div class="tip-item">
            <i class="tip-icon fas fa-trophy"></i>
            <div>
                <h4><?= $t['ea_tip4_title'] ?></h4>
                <p><?= $t['ea_tip4_desc'] ?></p>
            </div>
        </div>

        <div class="tip-item">
            <i class="tip-icon fas fa-bone"></i>
            <div>
                <h4><?= $t['ea_tip5_title'] ?></h4>
                <p><?= $t['ea_tip5_desc'] ?></p>
            </div>
        </div>
    </div>

    <!-- FORRÁSANYAGOK -->
    <div class="resources-section">
        <h2 class="sec"><?= $t['ea_res_title'] ?></h2>

        <div class="resources-grid">
            <div class="resource-category">
                <h4><i class="fas fa-graduation-cap"></i> <?= $t['ea_res_cat1'] ?></h4>
                <ul class="resource-links">
                    <li>
                        <a href="https://www.strongerbyscience.com/" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Stronger by Science – Greg Nuckols
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat1_1_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/@RenaissancePeriodization" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Renaissance Periodization – Dr. Mike Israetel
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat1_2_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://journals.lww.com/nsca-jscr/pages/default.aspx" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Journal of Strength &amp; Conditioning Research
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat1_3_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://www.bradschoenfeld.com/" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Brad Schoenfeld's Blog
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat1_4_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://exrx.net/" target="_blank">
                            <i class="fas fa-external-link-alt"></i> ExRx.net – Exercise Prescription
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat1_5_desc'] ?></div>
                    </li>
                </ul>
            </div>

            <div class="resource-category">
                <h4><i class="fas fa-mobile-screen"></i> <?= $t['ea_res_cat2'] ?></h4>
                <ul class="resource-links">
                    <li>
                        <a href="https://www.myfitnesspal.com/" target="_blank">
                            <i class="fas fa-external-link-alt"></i> MyFitnessPal
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat2_1_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://www.calculator.net/macro-calculator.html" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Makró Kalkulátor
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat2_2_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://symmetricstrength.com/" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Symmetric Strength
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat2_3_desc'] ?></div>
                    </li>
                </ul>
            </div>

            <div class="resource-category">
                <h4><i class="fas fa-book"></i> <?= $t['ea_res_cat3'] ?></h4>
                <ul class="resource-links">
                    <li>
                        <a href="https://www.amazon.com/Starting-Strength-Basic-Barbell-Training/dp/0982522738" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Starting Strength – Mark Rippetoe
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat3_1_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://mennohenselmans.com/book-the-muscle-and-strength-pyramid-training/" target="_blank">
                            <i class="fas fa-external-link-alt"></i> The Muscle &amp; Strength Pyramids – Eric Helms
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat3_2_desc'] ?></div>
                    </li>
                    <li>
                        <a href="https://www.youtube.com/@JeffNippard" target="_blank">
                            <i class="fas fa-external-link-alt"></i> Jeff Nippard YouTube
                        </a>
                        <div class="resource-description"><?= $t['ea_res_cat3_3_desc'] ?></div>
                    </li>
                </ul>
            </div>
        </div>
    </div>

</div>

<?php include 'includes/footer.php'; ?>

<script>
    // Görgetésre beúszó animáció
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll('.pillars, .img-block, .tips-section, .resource-category, .pillar').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(22px)';
        el.style.transition = 'opacity 0.55s ease, transform 0.55s ease';
        observer.observe(el);
    });
</script>