<?php
include '../includes/header.php';
?>
<link rel="stylesheet" href="run.css">

<!-- Fő szakasz -->
<section class="run-hero">
    <img src="img/sportpark.png" alt="<?= $t['run_hero_title2'] ?>">
    <div class="run-hero-overlay">
        <div class="container">
            <h1><i class="fas fa-person-running"></i> <?= $t['run_hero_title2'] ?></h1>
            <p><?= $t['run_hero_subtitle'] ?></p>
        </div>
    </div>
</section>

<!-- Futópályák rácsa -->
<section class="tracks-section">
    <div class="container">
        <div class="tracks-grid" id="tracksGrid">

            <!-- Track Card 1 - Sportpark Críkrzereda -->
            <div class="track-card">
                <div class="track-image">
                    <img src="img/sportpark_fk.png" alt="<?= $t['run_track1_name'] ?>">
                </div>
                <div class="track-content">
                    <h3><?= $t['run_track1_name'] ?></h3>
                    <p class="track-description"><?= $t['run_track1_desc'] ?></p>
                    <div class="track-features">
                        <span class="feature-tag"><i class="fas fa-road"></i> <?= $t['run_tag_quality'] ?></span>
                        <span class="feature-tag"><i class="fas fa-lightbulb"></i> <?= $t['run_tag_light'] ?></span>
                        <span class="feature-tag"><i class="fas fa-stopwatch"></i> <?= $t['run_tag_training'] ?></span>
                    </div>
                    <div class="track-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Lunca Mare 15</span></div>
                        <div class="info-item"><i class="fas fa-money-bill-wave"></i><span class="price"><?= $t['run_free'] ?></span></div>
                    </div>
                    <div class="track-actions">
                        <a href="https://maps.app.goo.gl/mCXvCi52ik8z9rm18" target="_blank" class="btn-map">
                            <i class="fas fa-map-marker-alt"></i> <?= $t['run_map_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Track Card 2 - Sportpark (Zrögödfürdő) -->
            <div class="track-card">
                <div class="track-image">
                    <img src="img/sportpark.png" alt="<?= $t['run_track2_name'] ?>">
                </div>
                <div class="track-content">
                    <h3><?= $t['run_track2_name'] ?></h3>
                    <p class="track-description"><?= $t['run_track2_desc'] ?></p>
                    <div class="track-features">
                        <span class="feature-tag"><i class="fas fa-tree"></i> <?= $t['run_tag_nature'] ?></span>
                        <span class="feature-tag"><i class="fas fa-wind"></i> <?= $t['run_tag_air'] ?></span>
                        <span class="feature-tag"><i class="fas fa-route"></i> <?= $t['run_tag_long'] ?></span>
                    </div>
                    <div class="track-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Băile Miercurea Ciuc 77a</span></div>
                        <div class="info-item"><i class="fas fa-money-bill-wave"></i><span class="price"><?= $t['run_free'] ?></span></div>
                    </div>
                    <div class="track-actions">
                        <a href="https://maps.app.goo.gl/cdvpBygjownUcvBYA" target="_blank" class="btn-map">
                            <i class="fas fa-map-marker-alt"></i> <?= $t['run_map_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Track Card 3 - Gyermek Sétány -->
            <div class="track-card">
                <div class="track-image">
                    <img src="img/sportpark_fk.png" alt="<?= $t['run_track3_name'] ?>">
                </div>
                <div class="track-content">
                    <h3><?= $t['run_track3_name'] ?></h3>
                    <p class="track-description"><?= $t['run_track3_desc'] ?></p>
                    <div class="track-features">
                        <span class="feature-tag"><i class="fas fa-city"></i> <?= $t['run_tag_city'] ?></span>
                        <span class="feature-tag"><i class="fas fa-equals"></i> <?= $t['run_tag_flat'] ?></span>
                        <span class="feature-tag"><i class="fas fa-child"></i> <?= $t['run_tag_beginner'] ?></span>
                    </div>
                    <div class="track-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span><?= $t['run_track3_loc'] ?></span></div>
                        <div class="info-item"><i class="fas fa-money-bill-wave"></i><span class="price"><?= $t['run_free'] ?></span></div>
                    </div>
                    <div class="track-actions">
                        <a href="https://share.google/AOVWqxuTXM2C1cKv3" target="_blank" class="btn-map">
                            <i class="fas fa-map-marker-alt"></i> <?= $t['run_map_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- Információs szakasz -->
<section class="run-info-section">
    <div class="container">
        <h2><?= $t['run_info_title'] ?></h2>
        <div class="info-grid">
            <div class="info-card">
                <i class="fas fa-fire"></i>
                <h3><?= $t['run_info1_title'] ?></h3>
                <p><?= $t['run_info1_desc'] ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-brain"></i>
                <h3><?= $t['run_info2_title'] ?></h3>
                <p><?= $t['run_info2_desc'] ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-trophy"></i>
                <h3><?= $t['run_info3_title'] ?></h3>
                <p><?= $t['run_info3_desc'] ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-globe"></i>
                <h3><?= $t['run_info4_title'] ?></h3>
                <p><?= $t['run_info4_desc'] ?></p>
            </div>
        </div>
    </div>
</section>

<!-- Tanácsok Kezdőknek -->
<section class="run-tips-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['run_tips_title'] ?></h2>
            <p><?= $t['run_tips_desc'] ?></p>
        </div>

        <div class="tips-list">
            <div class="tips-column">
                <h3><i class="fas fa-star"></i> <?= $t['run_tips1_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips1_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips1_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips1_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips1_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips1_l5'] ?></li>
                </ul>
            </div>

            <div class="tips-column">
                <h3><i class="fas fa-fire"></i> <?= $t['run_tips2_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips2_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips2_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips2_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips2_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips2_l5'] ?></li>
                </ul>
            </div>

            <div class="tips-column">
                <h3><i class="fas fa-trophy"></i> <?= $t['run_tips3_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips3_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips3_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips3_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips3_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['run_tips3_l5'] ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Videók -->
<section class="run-videos-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['run_vid_title'] ?></h2>
            <p><?= $t['run_vid_desc'] ?></p>
        </div>

        <div class="run-videos-grid">
            <!-- 1. videó -->
            <div class="run-video-card">
                <div class="run-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="run-video-content">
                    <h3><?= $t['run_vid1_title'] ?></h3>
                    <p><?= $t['run_vid1_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=brFHyOtTwH4" target="_blank" class="run-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['run_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- 2. videó -->
            <div class="run-video-card">
                <div class="run-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="run-video-content">
                    <h3><?= $t['run_vid2_title'] ?></h3>
                    <p><?= $t['run_vid2_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=kVnyY17VS9Y" target="_blank" class="run-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['run_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- 3. videó -->
            <div class="run-video-card">
                <div class="run-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="run-video-content">
                    <h3><?= $t['run_vid3_title'] ?></h3>
                    <p><?= $t['run_vid3_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=I5pAqB3CNGE" target="_blank" class="run-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['run_vid_btn'] ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
include '../includes/footer.php';
?>
