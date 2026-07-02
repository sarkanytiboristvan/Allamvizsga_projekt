<?php
    include './includes/header.php';
?>

<style>
    /* Oldalelrendezés */
    .page-body {
        padding-top: 100px;
    }

    /* Fő szakasz */
    .szakemberek-hero {
        background: var(--gradient-3);
        min-height: 420px;
        display: flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        color: white;
        position: relative;
        overflow: hidden;
    }

    .szakemberek-hero::before {
        content: '';
        position: absolute;
        inset: 0;
        background: url('/Allamvizsga_fo_projekt_php/public/img/szakemberek_hero.png') center/cover no-repeat;
        opacity: 0.25;
        z-index: 0;
    }

    .szakemberek-hero::after {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at center, transparent 30%, rgba(24, 0, 173, 0.5) 100%);
        z-index: 0;
    }

    .szakemberek-hero-content {
        position: relative;
        z-index: 1;
        max-width: 760px;
        padding: 3rem 2rem;
        animation: fadeInUp 0.9s ease-out;
    }

    .szakemberek-hero-content h1 {
        font-size: 3.2rem;
        font-weight: 700;
        margin-bottom: 1rem;
        text-shadow: 2px 2px 8px rgba(0,0,0,0.4);
        line-height: 1.2;
    }

    .szakemberek-hero-content p {
        font-size: 1.25rem;
        opacity: 0.92;
        line-height: 1.7;
        margin-bottom: 0;
    }

    .hero-badge {
        display: none;
        gap: 0.5rem;
    }

    /* Szűrő / kategória fülek */
    .filter-section {
        background: #fff;
        border-bottom: 1px solid #e5e7eb;
        position: sticky;
        top: 100px;
        z-index: 100;
        box-shadow: 0 2px 12px rgba(0,0,0,0.06);
    }

    .filter-inner {
        max-width: 1300px;
        margin: 0 auto;
        padding: 0 2rem;
        display: flex;
        gap: 0.5rem;
        overflow-x: auto;
        scrollbar-width: none;
        align-items: center;
        min-height: 62px;
    }

    .filter-inner::-webkit-scrollbar { display: none; }

    .filter-btn {
        background: none;
        border: 2px solid transparent;
        border-radius: 50px;
        padding: 0.45rem 1.2rem;
        font-size: 0.92rem;
        font-weight: 500;
        cursor: pointer;
        color: #555;
        white-space: nowrap;
        transition: all 0.25s ease;
        display: flex;
        align-items: center;
        gap: 0.4rem;
        font-family: inherit;
    }

    .filter-btn:hover {
        border-color: var(--primary-purple);
        color: var(--primary-purple);
        background: rgba(124, 58, 237, 0.05);
    }

    .filter-btn.active {
        background: var(--gradient-2);
        color: white;
        border-color: transparent;
        box-shadow: 0 4px 14px rgba(124,58,237,0.35);
    }

    /* Rács */
    .szakemberek-section {
        background: #f9f8ff;
        padding: 1.5rem 2rem 4rem;
    }

    .szakemberek-grid {
        max-width: 1300px;
        margin: 0 auto;
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
        gap: 1.75rem;
    }

    /* Kártyák */
    .szakember-card {
        background: white;
        border-radius: 20px;
        overflow: hidden;
        box-shadow: 0 4px 20px rgba(0,0,0,0.07);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        display: flex;
        flex-direction: column;
        animation: fadeInUp 0.5s ease-out both;
        cursor: pointer;
        text-decoration: none;
        color: inherit;
    }

    .szakember-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 40px rgba(124,58,237,0.18);
    }

    .szakember-card.hidden {
        display: none !important;
    }

    .card-top {
        position: relative;
        height: 180px;
        background: var(--gradient-2);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .card-top::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(ellipse at top, rgba(255,255,255,0.08) 0%, transparent 70%);
    }

    .card-avatar {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.85);
        object-fit: cover;
        position: relative;
        z-index: 1;
        box-shadow: 0 4px 16px rgba(0,0,0,0.25);
    }

    .card-avatar-placeholder {
        width: 96px;
        height: 96px;
        border-radius: 50%;
        border: 4px solid rgba(255,255,255,0.85);
        background: rgba(255,255,255,0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2.5rem;
        color: white;
        position: relative;
        z-index: 1;
        box-shadow: 0 4px 16px rgba(0,0,0,0.25);
    }

    .card-category-badge {
        position: absolute;
        top: 14px;
        right: 14px;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255,255,255,0.35);
        border-radius: 50px;
        color: white;
        font-size: 0.77rem;
        font-weight: 600;
        padding: 0.25rem 0.75rem;
        letter-spacing: 0.5px;
        z-index: 2;
    }

    .card-body {
        padding: 1.4rem 1.5rem 1.5rem;
        flex: 1;
        display: flex;
        flex-direction: column;
        gap: 0.65rem;
    }

    .card-name {
        font-size: 1.2rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .card-title {
        font-size: 0.9rem;
        color: var(--primary-purple);
        font-weight: 600;
        margin: 0;
    }

    .card-desc {
        font-size: 0.9rem;
        color: #6b7280;
        line-height: 1.6;
        margin: 0;
        flex: 1;
    }

    .card-tags {
        display: flex;
        flex-wrap: wrap;
        gap: 0.4rem;
        margin-top: 0.25rem;
    }

    .card-tag {
        background: rgba(124,58,237,0.08);
        color: var(--primary-purple);
        border-radius: 50px;
        padding: 0.2rem 0.7rem;
        font-size: 0.78rem;
        font-weight: 500;
    }

    .card-footer {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 1rem 1.5rem;
        border-top: 1px solid #f3f4f6;
        gap: 0.5rem;
    }

    .card-contact {
        display: flex;
        flex-direction: column;
        gap: 0.25rem;
        text-align: right;
    }

    .card-contact-info {
        font-size: 0.78rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.4rem;
    }

    .card-contact-info i {
        color: var(--primary-purple);
        font-size: 0.72rem;
        flex-shrink: 0;
    }

    .card-avail {
        font-size: 0.78rem;
        color: #6b7280;
        display: flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Szakaszcímek */
    .section-category-title {
        max-width: 1300px;
        margin: 2.5rem auto 1rem;
        font-size: 1.35rem;
        font-weight: 700;
        color: #1f2937;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-category-title i {
        background: var(--gradient-2);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    /* Üres állapot */
    .empty-state {
        text-align: center;
        padding: 5rem 2rem;
        color: #6b7280;
        display: none;
        max-width: 400px;
        margin: 0 auto;
    }

    .empty-state i {
        font-size: 3.5rem;
        color: var(--light-purple);
        margin-bottom: 1.2rem;
        opacity: 0.6;
    }

    .empty-state h3 {
        font-size: 1.3rem;
        font-weight: 600;
        color: #374151;
        margin-bottom: 0.5rem;
    }

    .empty-state p {
        font-size: 0.95rem;
        line-height: 1.6;
    }

    /* Kártya színátmenet változatok */
    .grad-trainer  { background: linear-gradient(135deg, #1800ad 0%, #5b21b6 100%); }
    .grad-massage  { background: linear-gradient(135deg, #0f4c81 0%, #1e6c9f 100%); }
    .grad-chiro    { background: linear-gradient(135deg, #065f46 0%, #059669 100%); }
    .grad-physio   { background: linear-gradient(135deg, #92400e 0%, #d97706 100%); }
    .grad-yoga     { background: linear-gradient(135deg, #7c3aed 0%, #a855f7 100%); }
    .grad-diet     { background: linear-gradient(135deg, #be123c 0%, #e11d48 100%); }
    .grad-sport    { background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%); }

    /* Animációk */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(24px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* Reszponzív */
    @media (max-width: 768px) {
        .szakemberek-hero-content h1 { font-size: 2.2rem; }
        .szakemberek-hero-content p  { font-size: 1rem; }
        .szakemberek-grid { grid-template-columns: 1fr; gap: 1.2rem; }
        .filter-inner { padding: 0 1rem; }
    }
</style>

<div class="page-body">

    <!-- Fő szakasz -->
    <section class="szakemberek-hero">
        <div class="szakemberek-hero-content">
            <h1><?= htmlspecialchars($t['szak_hero_title']) ?></h1>
            <p><?= htmlspecialchars($t['szak_hero_desc']) ?></p>
        </div>
    </section>

    <!-- Szűrőfülek -->
    <div class="filter-section">
        <div class="filter-inner">
            <button class="filter-btn active" data-filter="all" id="filter-all">
                <i class="fas fa-th"></i> <?= htmlspecialchars($t['szak_filter_all']) ?>
            </button>
            <button class="filter-btn" data-filter="edzo">
                <i class="fas fa-dumbbell"></i> <?= htmlspecialchars($t['szak_filter_edzo']) ?>
            </button>
            <button class="filter-btn" data-filter="masszor">
                <i class="fas fa-spa"></i> <?= htmlspecialchars($t['szak_filter_masszor']) ?>
            </button>
            <button class="filter-btn" data-filter="csontkovacs">
                <i class="fas fa-bone"></i> <?= htmlspecialchars($t['szak_filter_csontkovacs']) ?>
            </button>
            <button class="filter-btn" data-filter="gyogytornas">
                <i class="fas fa-heartbeat"></i> <?= htmlspecialchars($t['szak_filter_gyogytornas']) ?>
            </button>
            <button class="filter-btn" data-filter="joga">
                <i class="fas fa-yin-yang"></i> <?= htmlspecialchars($t['szak_filter_joga']) ?>
            </button>
            <button class="filter-btn" data-filter="dietetikus">
                <i class="fas fa-apple-alt"></i> <?= htmlspecialchars($t['szak_filter_diet']) ?>
            </button>
            <button class="filter-btn" data-filter="sportorvos">
                <i class="fas fa-stethoscope"></i> <?= htmlspecialchars($t['szak_filter_sportorvos']) ?>
            </button>
        </div>
    </div>



    <!-- Kártyaszekció -->
    <section class="szakemberek-section">

        <!-- SZEMÉLYI EDZŐK -->
        <h2 class="section-category-title" id="cat-edzo">
            <i class="fas fa-dumbbell"></i> <?= htmlspecialchars($t['szak_filter_edzo']) ?>
        </h2>
        <div class="szakemberek-grid" id="grid-edzo">

            <div class="szakember-card" data-category="edzo" data-search="kovács péter személyi edző erőedzés konditerem csíkszereda">
                <div class="card-top grad-trainer">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_edzo']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Kovács Péter</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_kovacs_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_kovacs_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_eroedzes']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_hiit']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_fogyas']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 741 283 914</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> kovacs.peter@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="szakember-card" data-category="edzo" data-search="nagy andrea személyi edző funkcionális edzés csíkszereda nők">
                <div class="card-top grad-trainer">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_edzo']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Nagy Andrea</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_nagy_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_nagy_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_func']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_nok']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_cardio']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 756 419 073</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> nagy.andrea@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="szakember-card" data-category="edzo" data-search="szabo daniel személyi edző crossfit csíkszereda atléta">
                <div class="card-top grad-trainer">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_edzo']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Szabó Dániel</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_szabo_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_szabo_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_crossfit']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_atletika']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_olimpiai']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_wait']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 723 864 501</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> szabo.daniel@gmail.com</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- MASSZŐRÖK -->
        <h2 class="section-category-title" id="cat-masszor">
            <i class="fas fa-spa"></i> <?= htmlspecialchars($t['szak_filter_masszor']) ?>
        </h2>
        <div class="szakemberek-grid" id="grid-masszor">

            <div class="szakember-card" data-category="masszor" data-search="kiss katalin masszőr svéd masszázs relaxáló csíkszereda">
                <div class="card-top grad-massage">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_masszor']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Kiss Katalin</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_kiss_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_kiss_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_sved']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_mely']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_thai']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 748 531 207</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> kiss.katalin@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="szakember-card" data-category="masszor" data-search="molnar balazs sportmasszázs regeneráció csíkszereda sportoló">
                <div class="card-top grad-massage">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_sportmasszor']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Molnár Balázs</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_molnar_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_molnar_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_sportmasszazs']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_regen']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_kinesio']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 762 094 381</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> molnar.balazs@gmail.com</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- CSONTKOVÁCSOK -->
        <h2 class="section-category-title" id="cat-csontkovacs">
            <i class="fas fa-bone"></i> <?= htmlspecialchars($t['szak_cat_csont_title']) ?>
        </h2>
        <div class="szakemberek-grid" id="grid-csontkovacs">

            <div class="szakember-card" data-category="csontkovacs" data-search="toth istvan csontkovacs kiropraktika gerinc csíkszereda">
                <div class="card-top grad-chiro">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_chiro']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Tóth István</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_toth_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_toth_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_gerinc']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_hatfajas']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_nyakfajas']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 751 648 920</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> toth.istvan@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="szakember-card" data-category="csontkovacs" data-search="biro maria osteopatia manuális terápia csíkszereda ízület">
                <div class="card-top grad-chiro">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_osteo']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Bíró Mária</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_biro_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_biro_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_osteo']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_manual']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_holisz']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_call']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 736 812 459</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> biro.maria@gmail.com</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- GYÓGYTORNÁSZOK -->
        <h2 class="section-category-title" id="cat-gyogytornas">
            <i class="fas fa-heartbeat"></i> <?= htmlspecialchars($t['szak_cat_gyogy_title']) ?>
        </h2>
        <div class="szakemberek-grid" id="grid-gyogytornas">

            <div class="szakember-card" data-category="gyogytornas" data-search="farkas eva gyógytornász fizioterapeuta rehabilitáció csíkszereda sérülés">
                <div class="card-top grad-physio">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_gyogy']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Farkas Éva</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_farkas_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_farkas_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_rehab']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_sportserules']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_ultrahang']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 744 372 615</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> farkas.eva@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="szakember-card" data-category="gyogytornas" data-search="horvath adam fizioterapeuta elektromos kezelés csíkszereda">
                <div class="card-top grad-physio">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_fizio']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Horváth Ádám</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_horvath_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_horvath_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_elektro']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_manual']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_taping']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 729 587 034</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> horvath.adam@gmail.com</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- JÓGA & PILATES -->
        <h2 class="section-category-title" id="cat-joga">
            <i class="fas fa-yin-yang"></i> <?= htmlspecialchars($t['szak_cat_joga_title']) ?>
        </h2>
        <div class="szakemberek-grid" id="grid-joga">

            <div class="szakember-card" data-category="joga" data-search="simon reka joga pilates meditáció csíkszereda hatha">
                <div class="card-top grad-yoga">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_joga']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Simon Réka</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_simon_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_simon_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_hatha']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_yin']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_meditacio']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 757 203 846</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> simon.reka@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="szakember-card" data-category="joga" data-search="varga zsofia pilates mat reformer csíkszereda gerinc">
                <div class="card-top grad-yoga">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_pilates']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Varga Zsófia</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_varga_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_varga_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_reformer']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_core']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_gerinckor']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 743 916 728</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> varga.zsofia@gmail.com</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- DIETETIKUSOK -->
        <h2 class="section-category-title" id="cat-dietetikus">
            <i class="fas fa-apple-alt"></i> <?= htmlspecialchars($t['szak_cat_diet_title']) ?>
        </h2>
        <div class="szakemberek-grid" id="grid-dietetikus">

            <div class="szakember-card" data-category="dietetikus" data-search="lakatos anna dietetikus táplálkozás sport fogyás csíkszereda">
                <div class="card-top grad-diet">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_diet']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Lakatos Anna</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_lakatos_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_lakatos_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_sporttap']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_fogyas']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_etrend']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 768 435 192</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> lakatos.anna@gmail.com</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- SPORTORVOSOK -->
        <h2 class="section-category-title" id="cat-sportorvos">
            <i class="fas fa-stethoscope"></i> <?= htmlspecialchars($t['szak_filter_sportorvos']) ?>
        </h2>
        <div class="szakemberek-grid" id="grid-sportorvos">

            <div class="szakember-card" data-category="sportorvos" data-search="nemeth gabor sportorvos vizsgálat terhelés sportkarrier csíkszereda">
                <div class="card-top grad-sport">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_sportorvos']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Németh Gábor</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_nemeth_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_nemeth_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_sportvizsg']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_terheles']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_serules']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 755 274 803</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> nemeth.gabor@gmail.com</span>
                    </div>
                </div>
            </div>

            <div class="szakember-card" data-category="sportorvos" data-search="papp nora sportorvos mentális coaching pszichológia csíkszereda">
                <div class="card-top grad-sport">
                    <div class="card-avatar-placeholder"><i class="fas fa-user"></i></div>
                    <span class="card-category-badge"><?= htmlspecialchars($t['szak_badge_sportpszicho']) ?></span>
                </div>
                <div class="card-body">
                    <p class="card-name">Papp Nóra</p>
                    <p class="card-title"><?= htmlspecialchars($t['szak_papp_title']) ?></p>
                    <p class="card-desc"><?= htmlspecialchars($t['szak_papp_desc']) ?></p>
                    <div class="card-tags">
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_mentaledzes']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_motivalas']) ?></span>
                        <span class="card-tag"><?= htmlspecialchars($t['szak_tag_versenyfelk']) ?></span>
                    </div>
                </div>
                <div class="card-footer">
                    <div class="card-avail"><?= htmlspecialchars($t['szak_avail_free']) ?></div>
                    <div class="card-contact">
                        <span class="card-contact-info"><i class="fas fa-phone"></i> +40 731 059 647</span>
                        <span class="card-contact-info"><i class="fas fa-envelope"></i> papp.nora@gmail.com</span>
                    </div>
                </div>
            </div>

        </div>

        <!-- Üres állapot -->
        <div class="empty-state" id="emptyState">
            <i class="fas fa-user-slash"></i>
            <h3><?= htmlspecialchars($t['szak_empty_title']) ?></h3>
            <p><?= htmlspecialchars($t['szak_empty_desc']) ?></p>
        </div>

    </section>



</div>

<script>
(function () {
    'use strict';

    const cards = document.querySelectorAll('.szakember-card');
    const filterBtns = document.querySelectorAll('.filter-btn');
    const searchInput = document.getElementById('szakemberSearch');
    const visibleCount = document.getElementById('visibleCount');
    const emptyState = document.getElementById('emptyState');

    const catTitles = {
        edzo:        document.getElementById('cat-edzo'),
        masszor:     document.getElementById('cat-masszor'),
        csontkovacs: document.getElementById('cat-csontkovacs'),
        gyogytornas: document.getElementById('cat-gyogytornas'),
        joga:        document.getElementById('cat-joga'),
        dietetikus:  document.getElementById('cat-dietetikus'),
        sportorvos:  document.getElementById('cat-sportorvos'),
    };

    let activeFilter = 'all';
    let searchQuery  = '';

    function fold(s) {
        return (s || '').toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
    }

    function applyFilters() {
        let count = 0;
        const fq = fold(searchQuery.trim());

        cards.forEach(function (card) {
            const cat  = card.dataset.category || '';
            const srch = fold(card.dataset.search || '') + fold(card.querySelector('.card-name')?.textContent || '');

            const catOk  = activeFilter === 'all' || cat === activeFilter;
            const srchOk = fq.length < 2 || srch.includes(fq);

            if (catOk && srchOk) {
                card.classList.remove('hidden');
                count++;
            } else {
                card.classList.add('hidden');
            }
        });

        // Kategóriacímek elrejtése vagy megjelenítése
        Object.entries(catTitles).forEach(function ([key, el]) {
            if (!el) return;
            const sectionVisible = activeFilter === 'all' || activeFilter === key;
            const hasVisible = sectionVisible && Array.from(
                document.querySelectorAll('.szakember-card[data-category="' + key + '"]')
            ).some(function (c) { return !c.classList.contains('hidden'); });
            el.style.display = hasVisible ? '' : 'none';
        });

        if (visibleCount) {
            visibleCount.textContent = count;
        }
        emptyState.style.display = count === 0 ? 'block' : 'none';
    }

    // Szűrőgombok
    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            filterBtns.forEach(function (b) { b.classList.remove('active'); });
            btn.classList.add('active');
            activeFilter = btn.dataset.filter;
            applyFilters();
        });
    });

    // Keresés
    let debounce = null;
    if (searchInput) {
        searchInput.addEventListener('input', function () {
            clearTimeout(debounce);
            debounce = setTimeout(function () {
                searchQuery = searchInput.value;
                applyFilters();
            }, 160);
        });
    }

    // Késleltetett kártya belépő animációk
    cards.forEach(function (card, i) {
        card.style.animationDelay = (i * 0.06) + 's';
    });

    applyFilters();
})();
</script>

<?php include 'includes/footer.php'; ?>
