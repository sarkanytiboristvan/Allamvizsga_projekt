<?php
include '../includes/header.php';
?>
<link rel="stylesheet" href="streetworkout.css">

<!-- Fő szakasz -->
<section class="hero">
    <img src="img/borito.jpg" alt="<?= $t['sw_hero_title'] ?>">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1><i class="fas fa-street-view"></i> <?= $t['sw_hero_title'] ?></h1>
        <p><?= $t['sw_hero_subtitle'] ?></p>
    </div>
</section>

<!-- Bemutató -->
<section class="intro-section">
    <div class="intro-content">
        <h2><?= $t['sw_intro_title'] ?></h2>
        <p><?= $t['sw_intro_p1'] ?></p>
        <p><?= $t['sw_intro_p2'] ?></p>
        <p><?= $t['sw_intro_p3'] ?></p>
    </div>
</section>

<!-- Előnyök -->
<section class="benefits-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['sw_ben_title'] ?></h2>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-dollar-sign"></i>
                </div>
                <h3><?= $t['sw_ben1_title'] ?></h3>
                <p><?= $t['sw_ben1_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-run"></i>
                </div>
                <h3><?= $t['sw_ben2_title'] ?></h3>
                <p><?= $t['sw_ben2_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <h3><?= $t['sw_ben3_title'] ?></h3>
                <p><?= $t['sw_ben3_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-users"></i>
                </div>
                <h3><?= $t['sw_ben4_title'] ?></h3>
                <p><?= $t['sw_ben4_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3><?= $t['sw_ben5_title'] ?></h3>
                <p><?= $t['sw_ben5_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <h3><?= $t['sw_ben6_title'] ?></h3>
                <p><?= $t['sw_ben6_desc'] ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Workout Parkok -->
<section class="parks-section" id="parks-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['sw_parks_title'] ?></h2>
        </div>
        <div class="parks-grid">
            <div class="park-card">
                <img src="img/borito.jpg" alt="<?= $t['sw_park1_name'] ?>" class="park-image">
                <div class="park-content">
                    <h3><?= $t['sw_park1_name'] ?></h3>
                    <div class="park-features">
                        <span class="feature-tag"><?= $t['sw_park1_feat1'] ?></span>
                        <span class="feature-tag"><?= $t['sw_park1_feat2'] ?></span>
                        <span class="feature-tag"><?= $t['sw_park1_feat3'] ?></span>
                    </div>
                    <ul class="park-details">
                        <li><i class="fas fa-map-marker-alt"></i> <?= $t['sw_park1_loc'] ?></li>
                        <li><i class="fas fa-clock"></i> <?= $t['sw_park1_open'] ?></li>
                        <li><i class="fas fa-users"></i> <?= $t['sw_park1_traffic'] ?></li>
                        <li><i class="fas fa-lightbulb"></i> <?= $t['sw_park1_light'] ?></li>
                        <li><i class="fas fa-running"></i> <?= $t['sw_park1_track'] ?></li>
                        <li><i class="fas fa-star"></i> <?= $t['sw_park1_cond'] ?></li>
                    </ul>
                    <a href="https://maps.google.com" target="_blank" class="map-button">
                        <i class="fas fa-map-marker-alt"></i> <?= $t['sw_map_btn'] ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Alapgyakorlatok -->
<section class="exercises-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['sw_ex_title'] ?></h2>
            <p style="max-width: 800px; margin: 0 auto; color: #666; font-size: 1.1rem;">
                <?= $t['sw_ex_subtitle'] ?>
            </p>
        </div>

        <div class="exercises-list">
            <div class="exercises-column">
                <h3><i class="fas fa-dumbbell"></i> <?= $t['sw_ex_beg_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l5'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l6'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l7'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex1_l8'] ?></li>
                </ul>
            </div>

            <div class="exercises-column">
                <h3><i class="fas fa-fire"></i> <?= $t['sw_ex_mid_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l5'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l6'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l7'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex2_l8'] ?></li>
                </ul>
            </div>

            <div class="exercises-column">
                <h3><i class="fas fa-trophy"></i> <?= $t['sw_ex_adv_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l5'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l6'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l7'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['sw_ex3_l8'] ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Videók szakasza -->
<section class="videos-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['sw_vid_title'] ?></h2>
            <p style="max-width: 800px; margin: 0 auto; color: #666; font-size: 1.1rem;">
                <?= $t['sw_vid_subtitle'] ?>
            </p>
        </div>

        <div class="videos-grid" >
            <!-- Videókártya 1 -->
            <div class="video-card">
                <div class="video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="video-content">
                    <h3><?= $t['sw_vid1_title'] ?></h3>
                    <p><?= $t['sw_vid1_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=pu8lkOKI1d0" target="_blank" class="video-button">
                        <i class="fab fa-youtube"></i> <?= $t['sw_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- Videókártya 2 -->
            <div class="video-card">
                <div class="video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="video-content">
                    <h3><?= $t['sw_vid2_title'] ?></h3>
                    <p><?= $t['sw_vid2_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=wNVr00bhSLo" target="_blank" class="video-button">
                        <i class="fab fa-youtube"></i> <?= $t['sw_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- Videókártya 3 -->
            <div class="video-card">
                <div class="video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="video-content">
                    <h3><?= $t['sw_vid3_title'] ?></h3>
                    <p><?= $t['sw_vid3_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=M-yajEg8MPA" target="_blank" class="video-button">
                        <i class="fab fa-youtube"></i> <?= $t['sw_vid_btn'] ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include '../includes/footer.php';
?>
