<?php
include '../includes/header.php';
?>
<link rel="stylesheet" href="pilates.css">

<!-- Fő szakasz -->
<section class="hero">
    <div class="hero-content">
        <h1><i class="fas fa-spa"></i> <?= $t['pilates_hero_title'] ?></h1>
        <p><?= $t['pilates_hero_subtitle'] ?></p>
    </div>
</section>

<!-- Bemutató -->
<section class="intro-section">
    <div class="intro-content">
        <h2><?= $t['pilates_intro_title'] ?></h2>
        <p><?= $t['pilates_intro_p1'] ?></p>
        <p><?= $t['pilates_intro_p2'] ?></p>
    </div>
</section>



<!-- Stúdiók és Termek -->
<section class="studios-section">
    <div class="container">
        <h2><?= $t['pilates_studios_title'] ?></h2>
        <div class="studios-grid">
            <!-- 1. stúdiókártya - Body Reformer pilates stúdió -->
            <div class="studio-card">
                <div class="studio-image">
                    <img src="img/body_reformer.png" alt="<?= $t['pilates_club1_name'] ?>">
                </div>
                <div class="studio-content">
                    <h3><?= $t['pilates_club1_name'] ?></h3>
                    <p class="studio-description"><?= $t['pilates_club1_desc'] ?></p>

                    <div class="studio-features">
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['pilates_tag_pilates'] ?></span>
                        <span class="feature-tag"><i class="fas fa-spa"></i> <?= $t['pilates_tag_reformer'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['pilates_tag_group'] ?></span>
                    </div>

                    <div class="studio-info">
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Strada Kossuth Lajos 23, 530130 Miercurea Ciuc</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['pilates_club1_time'] ?></span>
                        </div>
                    </div>

                    <div class="studio-actions">
                        <a href="https://maps.app.goo.gl/JZZA82cx7QmaMDDB8" target="_blank" class="btn-map">
                            <i class="fas fa-map-marker-alt"></i> <?= $t['pilates_map_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 2. stúdiókártya - Graceline Pilates -->
            <div class="studio-card">
                <div class="studio-image">
                    <img src="img/body_reformer.png" alt="<?= $t['pilates_club2_name'] ?>">
                </div>
                <div class="studio-content">
                    <h3><?= $t['pilates_club2_name'] ?></h3>
                    <p class="studio-description"><?= $t['pilates_club2_desc'] ?></p>

                    <div class="studio-features">
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['pilates_tag_pilates'] ?></span>
                        <span class="feature-tag"><i class="fas fa-user-tie"></i> <?= $t['pilates_tag_individual'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['pilates_tag_group'] ?></span>
                    </div>

                    <div class="studio-info">
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span>Strada Gál Sándor, Miercurea Ciuc</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['pilates_club2_time'] ?></span>
                        </div>
                    </div>

                    <div class="studio-actions">
                        <a href="https://maps.app.goo.gl/YAkCyibcc52jHkiZ8" target="_blank" class="btn-map">
                            <i class="fas fa-map-marker-alt"></i> <?= $t['pilates_map_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>

            <!-- 3. stúdiókártya - Mónika Pilates Stúdió -->
            <div class="studio-card">
                <div class="studio-image">
                    <img src="img/monika.png" alt="<?= $t['pilates_club3_name'] ?>">
                </div>
                <div class="studio-content">
                    <h3><?= $t['pilates_club3_name'] ?></h3>
                    <p class="studio-description"><?= $t['pilates_club3_desc'] ?></p>

                    <div class="studio-features">
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['pilates_tag_pilates'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['pilates_tag_group'] ?></span>
                        <span class="feature-tag"><i class="fas fa-spine"></i> <?= $t['pilates_tag_spine'] ?></span>
                    </div>

                    <div class="studio-info">
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $t['pilates_club3_loc'] ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['pilates_club3_time'] ?></span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <span>0742-868.699</span>
                        </div>
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <span>info@monikapilates.ro</span>
                        </div>
                    </div>

                    <div class="studio-actions">
                        <a href="https://www.facebook.com/monikapilates/" target="_blank" class="btn-map btn-facebook">
                            <i class="fab fa-facebook-f"></i> <?= $t['pilates_fb_btn'] ?>
                        </a>
                        <a href="https://www.google.com/maps/search/Petőfi+utca+26+Miercurea+Ciuc" target="_blank" class="btn-map">
                            <i class="fas fa-map-marker-alt"></i> <?= $t['pilates_map_btn'] ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


<!-- Tanácsok Pilates és Jóga Gyakorlóknak -->
<section class="yoga-tips-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['pilates_tips_title'] ?></h2>
            <p><?= $t['pilates_tips_desc'] ?></p>
        </div>

        <div class="tips-list">
            <div class="tips-column">
                <h3><i class="fas fa-star"></i> <?= $t['pilates_tips1_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips1_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips1_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips1_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips1_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips1_l5'] ?></li>
                </ul>
            </div>

            <div class="tips-column">
                <h3><i class="fas fa-spa"></i> <?= $t['pilates_tips2_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips2_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips2_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips2_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips2_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips2_l5'] ?></li>
                </ul>
            </div>

            <div class="tips-column">
                <h3><i class="fas fa-trophy"></i> <?= $t['pilates_tips3_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips3_l1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips3_l2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips3_l3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips3_l4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['pilates_tips3_l5'] ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Videók -->
<section class="yoga-videos-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['pilates_vid_title'] ?></h2>
            <p><?= $t['pilates_vid_desc'] ?></p>
        </div>

        <div class="yoga-videos-grid">
            <!-- 1. videó -->
            <div class="yoga-video-card">
                <div class="yoga-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="yoga-video-content">
                    <h3><?= $t['pilates_vid1_title'] ?></h3>
                    <p><?= $t['pilates_vid1_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=g-XABAMt6LA" target="_blank" class="yoga-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['pilates_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- 2. videó -->
            <div class="yoga-video-card">
                <div class="yoga-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="yoga-video-content">
                    <h3><?= $t['pilates_vid2_title'] ?></h3>
                    <p><?= $t['pilates_vid2_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=v7AYKMP6rOE" target="_blank" class="yoga-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['pilates_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- 3. videó -->
            <div class="yoga-video-card">
                <div class="yoga-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="yoga-video-content">
                    <h3><?= $t['pilates_vid3_title'] ?></h3>
                    <p><?= $t['pilates_vid3_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=4BOTvaRaDms" target="_blank" class="yoga-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['pilates_vid_btn'] ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Előnyök -->
<section class="benefits-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['pilates_ben_title'] ?></h2>
        </div>
        <div class="benefits-grid">
            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-heart"></i>
                </div>
                <h3><?= $t['pilates_ben1_title'] ?></h3>
                <p><?= $t['pilates_ben1_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-running"></i>
                </div>
                <h3><?= $t['pilates_ben2_title'] ?></h3>
                <p><?= $t['pilates_ben2_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-dumbbell"></i>
                </div>
                <h3><?= $t['pilates_ben3_title'] ?></h3>
                <p><?= $t['pilates_ben3_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-brain"></i>
                </div>
                <h3><?= $t['pilates_ben4_title'] ?></h3>
                <p><?= $t['pilates_ben4_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-bone"></i>
                </div>
                <h3><?= $t['pilates_ben5_title'] ?></h3>
                <p><?= $t['pilates_ben5_desc'] ?></p>
            </div>

            <div class="benefit-card">
                <div class="benefit-icon">
                    <i class="fas fa-balance-rcale"></i>
                </div>
                <h3><?= $t['pilates_ben6_title'] ?></h3>
                <p><?= $t['pilates_ben6_desc'] ?></p>
            </div>
        </div>
    </div>
</section>

<?php
include '../includes/footer.php';
?>
