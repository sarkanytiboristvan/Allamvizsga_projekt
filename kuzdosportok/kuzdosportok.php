<?php include '../includes/header.php'; ?>
<link rel="stylesheet" href="kuzdosportok.css">
<!-- Fő szakasz -->
<section class="hero">
    <div class="hero-content">
        <h1><i class="fas fa-fist-raised"></i> <?= $t['fight_hero_title'] ?></h1>
        <p><?= $t['fight_hero_subtitle'] ?></p>
    </div>
</section>

<!-- Bemutató -->
<section class="intro-section">
    <div class="intro-content">
        <h2><?= $t['fight_intro_title'] ?></h2>
        <p><?= $t['fight_intro_p1'] ?></p>
        <p><?= $t['fight_intro_p2'] ?></p>
        <p><?= $t['fight_intro_p3'] ?></p>
    </div>
</section>

<!-- Klubok és Termek -->
<section class="clubs-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['fight_clubs_title'] ?></h2>
        </div>
        <div class="clubs-grid">

            <!-- Club Card 1 - Márkos Béla Fight Club -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/markos.png" alt="<?= $t['fight_club1_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club1_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club1_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-fist-raised"></i> <?= $t['fight_tag_box'] ?></span>
                        <span class="feature-tag"><i class="fas fa-shoe-prints"></i> <?= $t['fight_tag_kickbox'] ?></span>
                        <span class="feature-tag"><i class="fas fa-trophy"></i> <?= $t['fight_tag_comp'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Petőfi Sándor 53, 530003 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['fight_club1_time'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://maps.app.goo.gl/xRcctxdJEETeNjqT7" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['fight_map_btn'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Club Card 2 - Bushi Tokukai Karate/Kendo/Iaido -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/bushi.png" alt="<?= $t['fight_club2_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club2_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club2_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-user-ninja"></i> <?= $t['fight_tag_karate'] ?></span>
                        <span class="feature-tag"><i class="fas fa-sword"></i> <?= $t['fight_tag_kendo'] ?></span>
                        <span class="feature-tag"><i class="fas fa-spa"></i> <?= $t['fight_tag_chikung'] ?></span>
                        <span class="feature-tag"><i class="fas fa-child"></i> <?= $t['fight_tag_kids'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['fight_club2_loc'] ?></span></div>
                        <div class="info-item"><i class="fas fa-clock"></i>
                            <span>
                                <?= $t['fight_club2_time'] ?>
                            </span>
                        </div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.facebook.com/BushiTokukaiKarateKendo/videos/" target="_blank" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> <?= $t['fight_fb_btn'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Club Card 4 - Nomad Spirit BJJ -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/spirit.png" alt="<?= $t['fight_club4_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club4_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club4_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-hand-rock"></i> <?= $t['fight_tag_bjj'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['fight_tag_grap'] ?></span>
                        <span class="feature-tag"><i class="fas fa-shield-alt"></i> <?= $t['fight_tag_def'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Hollók 20, 530241 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['fight_club4_time'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.facebook.com/p/Nomad-Spirit-BJJ-Cs%C3%ADkszereda-61560834976038/" target="_blank" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> <?= $t['fight_fb_btn'] ?></a>
                        <a href="https://maps.google.com" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['fight_map_btn'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Club Card 5 - Csíki Titánok Taekwondo -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/titanok.png" alt="<?= $t['fight_club5_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club5_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club5_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-shoe-prints"></i> <?= $t['fight_tag_taekwondo'] ?></span>
                        <span class="feature-tag"><i class="fas fa-child"></i> <?= $t['fight_tag_kids'] ?></span>
                        <span class="feature-tag"><i class="fas fa-trophy"></i> <?= $t['fight_tag_comp'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['fight_csik'] ?></span></div>
                        <div class="info-item"><i class="fas fa-globe"></i><span><?= $t['fight_club5_time'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.facebook.com/p/Cs%C3%ADki-Tit%C3%A1nok-Taekwondo-Klub-Cs%C3%ADkszereda-100064163704355/" target="_blank" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> <?= $t['fight_fb_btn'] ?></a>
                        <a href="https://csikititanok.ro/" target="_blank" class="btn-map btn-web"><i class="fas fa-globe"></i> <?= $t['fight_web_btn'] ?></a>
                        <a href="https://maps.google.com" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['fight_map_btn'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Club Card 6 - Fit Fight Center -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/fight.png" alt="<?= $t['fight_club6_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club6_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club6_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-fist-raised"></i> <?= $t['fight_hero_title'] ?></span>
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['fight_tag_func'] ?></span>
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['fight_tag_cond'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Str. Harghita nr. 86, Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['fight_club6_time'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.instagram.com/fit.fight.center/" target="_blank" class="btn-map btn-instagram"><i class="fab fa-instagram"></i> <?= $t['fight_ig_btn'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Club Card 7 - Phoenix Sportklub -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/phoenix.png" alt="<?= $t['fight_club7_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club7_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club7_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-shoe-prints"></i> <?= $t['fight_tag_taekwondo'] ?></span>
                        <span class="feature-tag"><i class="fas fa-child"></i> <?= $t['fight_tag_kids'] ?></span>
                        <span class="feature-tag"><i class="fas fa-trophy"></i> <?= $t['fight_tag_comp'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['fight_tag_begadv'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['fight_csik'] ?></span></div>
                        <div class="info-item"><i class="fas fa-users"></i><span><?= $t['fight_club7_users'] ?></span></div>
                        <div class="info-item"><i class="fas fa-info-circle"></i><span><?= $t['fight_club7_time'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.facebook.com/p/Phoenix-Sportklub-100063365851359/" target="_blank" class="btn-map btn-facebook">
                            <i class="fab fa-facebook-f"></i> <?= $t['fight_fb_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Club Card 8 - Blackwidow Sportklub -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/karate.jpg" alt="<?= $t['fight_club8_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club8_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club8_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-shoe-prints"></i> <?= $t['fight_tag_taekwondo'] ?></span>
                        <span class="feature-tag"><i class="fas fa-trophy"></i> <?= $t['fight_tag_comp'] ?></span>
                        <span class="feature-tag"><i class="fas fa-map-marked-alt"></i> <?= $t['fight_tag_rural'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['fight_club8_loc'] ?></span></div>
                        <div class="info-item"><i class="fas fa-users"></i><span><?= $t['fight_club8_users'] ?></span></div>
                    </div>
                    <div class="club-actions">
                    </div>
                </div>
            </div>

            <!-- Club Card 9 - Bene Regaz SK -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/bene.png" alt="<?= $t['fight_club9_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club9_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club9_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-fist-raised"></i> <?= $t['fight_tag_box'] ?></span>
                        <span class="feature-tag"><i class="fas fa-child"></i> <?= $t['fight_tag_kids'] ?></span>
                        <span class="feature-tag"><i class="fas fa-heart"></i> <?= $t['fight_tag_hobby'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['fight_csik'] ?></span></div>
                        <div class="info-item"><i class="fas fa-users"></i><span><?= $t['fight_club9_users'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.facebook.com/beneregazboxing/?locale=ro_RO" target="_blank" class="btn-map btn-facebook">
                            <i class="fab fa-facebook-f"></i> <?= $t['fight_fb_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Club Card 10 - Spartan Box Club -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/spartan.png" alt="<?= $t['fight_club10_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club10_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club10_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-fist-raised"></i> <?= $t['fight_tag_box'] ?></span>
                        <span class="feature-tag"><i class="fas fa-trophy"></i> <?= $t['fight_tag_comp'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['fight_tag_allages'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['fight_csik'] ?></span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['fight_club10_time'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.facebook.com/p/Spartan-Box-Club-100032295202550/" target="_blank" class="btn-map btn-facebook">
                            <i class="fab fa-facebook-f"></i> <?= $t['fight_fb_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Club Card 11 - Aikido Shinrai Dojo -->
            <div class="club-card">
                <div class="club-image">
                    <img src="img/aikido.png" alt="<?= $t['fight_club11_name'] ?>">
                </div>
                <div class="club-content">
                    <h3><?= $t['fight_club11_name'] ?></h3>
                    <p class="club-description"><?= $t['fight_club11_desc'] ?></p>
                    <div class="club-features">
                        <span class="feature-tag"><i class="fas fa-spa"></i> <?= $t['fight_tag_aikido'] ?></span>
                        <span class="feature-tag"><i class="fas fa-balance-scale"></i> <?= $t['fight_tag_phil'] ?></span>
                    </div>
                    <div class="club-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['fight_club11_loc'] ?></span></div>
                        <div class="info-item"><i class="fas fa-info-circle"></i><span><?= $t['fight_club11_time'] ?></span></div>
                    </div>
                    <div class="club-actions">
                        <a href="https://www.facebook.com/aikidoshinrai.csikszereda/" target="_blank" class="btn-map btn-facebook">
                            <i class="fab fa-facebook-f"></i> <?= $t['fight_fb_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Előnyök -->
<section class="benefits-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['fight_ben_title'] ?></h2>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-shield-alt"></i>
                </div>
                <h3><?= $t['fight_ben1_title'] ?></h3>
                <p><?= $t['fight_ben1_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-heartbeat"></i>
                </div>
                <h3><?= $t['fight_ben2_title'] ?></h3>
                <p><?= $t['fight_ben2_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <h3><?= $t['fight_ben3_title'] ?></h3>
                <p><?= $t['fight_ben3_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-weight"></i>
                </div>
                <h3><?= $t['fight_ben4_title'] ?></h3>
                <p><?= $t['fight_ben4_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3><?= $t['fight_ben5_title'] ?></h3>
                <p><?= $t['fight_ben5_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-medal"></i>
                </div>
                <h3><?= $t['fight_ben6_title'] ?></h3>
                <p><?= $t['fight_ben6_desc'] ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Kezdőknek szóló tanácsok -->
<section class="exercises-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['fight_adv_title'] ?></h2>
            <p style="max-width: 800px; margin: 0 auto; color: #666; font-size: 1.1rem;">
                <?= $t['fight_adv_desc'] ?>
            </p>
        </div>

        <div class="exercises-list">
            <div class="exercises-column">
                <h3><i class="fas fa-star"></i> <?= $t['fight_adv1_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv1_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv1_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv1_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv1_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv1_l5'] ?></li>
                </ul>
            </div>

            <div class="exercises-column">
                <h3><i class="fas fa-fire"></i> <?= $t['fight_adv2_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv2_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv2_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv2_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv2_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv2_l5'] ?></li>
                </ul>
            </div>

            <div class="exercises-column">
                <h3><i class="fas fa-trophy"></i> <?= $t['fight_adv3_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv3_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv3_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv3_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv3_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['fight_adv3_l5'] ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Videók -->
<section class="videos-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['fight_vid_title'] ?></h2>
            <p style="max-width: 800px; margin: 0 auto; color: #666; font-size: 1.1rem;">
                <?= $t['fight_vid_desc'] ?>
            </p>
        </div>

        <div class="videos-grid">
            <!-- Video 1 - Boksz alapok -->
            <div class="video-card">
                <div class="video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="video-content">
                    <h3><?= $t['fight_vid1_title'] ?></h3>
                    <p><?= $t['fight_vid1_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=jzB9P4UYSRY" target="_blank" class="video-button">
                        <i class="fab fa-youtube"></i> <?= $t['fight_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- Video 2 - BJJ alapok -->
            <div class="video-card">
                <div class="video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="video-content">
                    <h3><?= $t['fight_vid2_title'] ?></h3>
                    <p><?= $t['fight_vid2_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=6-KSBE9GNVY" target="_blank" class="video-button">
                        <i class="fab fa-youtube"></i> <?= $t['fight_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- Video 3 - Tékvandó -->
            <div class="video-card">
                <div class="video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="video-content">
                    <h3><?= $t['fight_vid3_title'] ?></h3>
                    <p><?= $t['fight_vid3_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=pBfBFKgGPsY" target="_blank" class="video-button">
                        <i class="fab fa-youtube"></i> <?= $t['fight_vid_btn'] ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Lábléc -->
<?php include '../includes/footer.php'; ?>
