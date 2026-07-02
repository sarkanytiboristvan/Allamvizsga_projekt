<?php
include '../includes/header.php';
?>
<link rel="stylesheet" href="konditermek.css">

<!-- Fő szakasz -->
<section class="gym-hero">
    <img src="img/konditerem_logo.png">
    <div class="gym-hero-overlay">
        <div class="container">
            <h1><i class="fas fa-dumbbell"></i> <?= $t['gym_hero_title'] ?></h1>
            <p><?= $t['gym_hero_desc'] ?></p>
        </div>
    </div>
</section>

<!-- Edzőtermek rácsa -->
<section class="gyms-section">
    <div class="container">
        <div class="gyms-grid" id="gymsGrid">

            <!-- Gym Card 1 - Fun Fit -->
            <div class="gym-card" data-location="nord" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/fun_fit.png" alt="Fun Fit - <?= $t['gym_feat_fitness'] ?> Studio">
                </div>
                <div class="gym-content">
                    <h3>Fun Fit - <?= $t['gym_feat_fitness'] ?> Studio</h3>
                    <p class="gym-description"><?= $t['gym_fun_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_free_weights'] ?></span>
                        <span class="feature-tag"><i class="fas fa-running"></i> <?= $t['gym_feat_cardio'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_group_class'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Brașovului 4, 530003 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 07:00-21:00 | <?= $t['gym_day_saturday'] ?>: 09:00-14:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/funfitcsikszereda/" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/hsVZ7ziBbwb24jxr5" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 2 - Atlas Gym -->
            <div class="gym-card" data-location="nord" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/atlas.png" alt="Atlas Gym">
                </div>
                <div class="gym-content">
                    <h3>Atlas Gym</h3>
                    <p class="gym-description"><?= $t['gym_atlas_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-weight-hanging"></i> <?= $t['gym_feat_powerlifting'] ?></span>
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_free_weights'] ?></span>
                        <span class="feature-tag"><i class="fas fa-user-tie"></i> <?= $t['gym_feat_pt'] ?></span>
                    </div>
                    <div class="gym-info">

                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Aleea Pictor Nagy István 14, 530003 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 06:00-22:00 | <?= $t['gym_day_saturday'] ?>: 08:00-14:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/p/Atlas-Gym-100063722460808/" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://marbansolutions.wixsite.com/my-site-3" class="btn-map btn-web"><i class="fas fa-globe"></i> <?= $t['gym_btn_web'] ?></a>
                        <a href="https://maps.app.goo.gl/kVbPnbXfX9wXgMX86" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 3 - Power Huni Gym -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/power_gym.png" alt="Power Huni Gym">
                </div>
                <div class="gym-content">
                    <h3>Power Huni Gym</h3>
                    <p class="gym-description"><?= $t['gym_power_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_free_weights'] ?></span>
                        <span class="feature-tag"><i class="fas fa-running"></i> <?= $t['gym_feat_cardio'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_group_class'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Piața Libertății nr.16, 530100 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 06:00-22:00 | <?= $t['gym_day_saturday'] ?>: 08:00-20:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/powerhunigym/?locale=ro_RO" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/Eb1bNVaFHWCZ9CJ29" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 4 - Rena<?= $t['gym_feat_fitness'] ?> -->
            <div class="gym-card" data-location="centrum" data-price="premium" data-open="open">
                <div class="gym-image">
                    <img src="img/rena_fitness.png" alt="Rena<?= $t['gym_feat_fitness'] ?> The Private Gym">
                </div>
                <div class="gym-content">
                    <h3>Rena<?= $t['gym_feat_fitness'] ?> The Private Gym</h3>
                    <p class="gym-description"><?= $t['gym_rena_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-star"></i> <?= $t['gym_feat_private'] ?></span>
                        <span class="feature-tag"><i class="fas fa-user-tie"></i> <?= $t['gym_feat_pt'] ?></span>
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_free_weights'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Gál Sándor 16, 530003 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 07:00-21:00 | <?= $t['gym_day_saturday'] ?>: 09:00-17:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/renaa.fitness/" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/DxGXCLBYsLaeYnmS8" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 5 - Perfect Body Stúdió -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/infra_trainer.png" alt="Perfect Body Stúdió">
                </div>
                <div class="gym-content">
                    <h3>Perfect Body Stúdió</h3>
                    <p class="gym-description"><?= $t['gym_perfect_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_machines'] ?></span>
                        <span class="feature-tag"><i class="fas fa-running"></i> <?= $t['gym_feat_cardio'] ?></span>
                        <span class="feature-tag"><i class="fas fa-user-tie"></i> <?= $t['gym_feat_pt'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Majláth Gusztáv Károly tér 4, Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 07:00-21:00 | <?= $t['gym_day_saturday'] ?>: 09:00-15:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/infratrainercsik/" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/F1XAQSza7nvSfSmh9" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 6 - Arena de fitness -->
            <div class="gym-card" data-location="nord" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/fit_arena.png" alt="Arena de fitness">
                </div>
                <div class="gym-content">
                    <h3>Arena de fitness</h3>
                    <p class="gym-description"><?= $t['gym_arena_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_free_weights'] ?></span>
                        <span class="feature-tag"><i class="fas fa-running"></i> <?= $t['gym_feat_cardio'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_group_class'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Culmei 12/a, 530193 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 06:00-22:00 | <?= $t['gym_day_saturday'] ?>: 08:00-18:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/powerhunigym/?locale=ro_RO" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/kjXpvr8nwKLNBUW17" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 7 - <?= $t['gym_feat_fitness'] ?> & Body Gym -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/fitness_and_body_gym.png" alt="<?= $t['gym_feat_fitness'] ?> & Body Gym">
                </div>
                <div class="gym-content">
                    <h3><?= $t['gym_feat_fitness'] ?> & Body Gym</h3>
                    <p class="gym-description"><?= $t['gym_fitness_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_bodybuilding'] ?></span>
                        <span class="feature-tag"><i class="fas fa-weight-hanging"></i> <?= $t['gym_feat_free_weights'] ?></span>
                        <span class="feature-tag"><i class="fas fa-running"></i> <?= $t['gym_feat_cardio'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Venczel József 33, 530003 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 06:00-22:00 | <?= $t['gym_day_saturday'] ?>: 08:00-16:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/fitnessandbodygym/?locale=ro_RO" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://fitnessbodygym.ro/" class="btn-map btn-web"><i class="fas fa-globe"></i> <?= $t['gym_btn_web'] ?></a>
                        <a href="https://maps.app.goo.gl/1RhP2N67hLjJUoQ56" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 8 - FemmeFit -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/femmefit.png" alt="FemmeFit">
                </div>
                <div class="gym-content">
                    <h3>FemmeFit</h3>
                    <p class="gym-description"><?= $t['gym_femme_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-venus"></i> <?= $t['gym_feat_women'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_group_class'] ?></span>
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['gym_feat_fitness'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Iancu de Hunedoara 22, 530003 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 07:00-21:00 | <?= $t['gym_day_saturday'] ?>: 09:00-15:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/profile.php?id=61575815784578" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/8Yp7oJK2cVV4cC6T9" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 9 - The Athlete Centre -->
            <div class="gym-card" data-location="sud" data-price="premium" data-open="open">
                <div class="gym-image">
                    <img src="img/athlete_center.png" alt="The Athlete Centre Csíkszereda">
                </div>
                <div class="gym-content">
                    <h3>The Athlete Centre Csíkszereda</h3>
                    <p class="gym-description"><?= $t['gym_athlete_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-star"></i> <?= $t['gym_feat_premium'] ?></span>
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['gym_feat_tests'] ?></span>
                        <span class="feature-tag"><i class="fas fa-user-tie"></i> <?= $t['gym_feat_pt'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Bulevardul Frăției 30, Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 06:00-22:00 | <?= $t['gym_day_weekend'] ?>: 08:00-20:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/TheAthleteCentreCsikszereda/" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/sNxLxrzgaDxZTCVs5" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Gym Card 10 - Ride More Center -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/ride_more.png" alt="Ride More Center">
                </div>
                <div class="gym-content">
                    <h3>Ride More Center</h3>
                    <p class="gym-description"><?= $t['gym_ride_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-dumbbell"></i> <?= $t['gym_feat_gym'] ?></span>
                        <span class="feature-tag"><i class="fas fa-child"></i> <?= $t['gym_feat_trampoline'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_family'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Iancu de Hunedoara 18D, Miercurea-Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 10:00-21:00 | <?= $t['gym_day_weekend'] ?>: 10:00-20:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/ridemorecenter/?locale=ro_RO" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://www.ridemore.ro/" class="btn-map btn-web"><i class="fas fa-globe"></i> <?= $t['gym_btn_web'] ?></a>
                        <a href="https://maps.app.goo.gl/M3d2L8KeQN6hNrvb9" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!--             Gym Card 11 - Falco -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/falco.png" alt="Body Reformer pilates stúdió">
                </div>
                <div class="gym-content">
                    <h3>Body Reformer pilates stúdió</h3>
                    <p class="gym-description"><?= $t['gym_falco_desc'] ?></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['gym_feat_gym'] ?></span>
                        <span class="feature-tag"><i class="fas fa-spa"></i> <?= $t['gym_feat_cardio'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_free_weights'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Harghita 112, 530154, Miercurea Ciuc, Harghita</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 08:00-20:00 | <?= $t['gym_day_saturday'] ?>: 09:00-14:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/Echipamente<?= $t['gym_feat_fitness'] ?>FunctionalCross.www.falco.ro/" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                    </div>
                </div>
            </div>

            <!--             Gym Card 12 - <?= $t['gym_feat_fitness'] ?> studio -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/fitness_studio.png" alt="Graceline Pilates Method Studio">
                </div>
                <div class="gym-content">
                    <h3>Graceline Pilates Method Studio</h3>
                    <p class="gym-description"></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['gym_feat_gym'] ?></span>
                        <span class="feature-tag"><i class="fas fa-user-tie"></i> <?= $t['gym_feat_cardio'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_pt'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Bulevardul Timișoarei 24, 530212 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 06:00-22:00 | <?= $t['gym_day_saturday'] ?>: 08:00-15:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/csobbanofitness/?locale=ro_RO" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/j944WU5g7D4urybm9" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

            <!--            Gym Card 12 - FitRoom63 -->
            <div class="gym-card" data-location="centrum" data-price="mid" data-open="open">
                <div class="gym-image">
                    <img src="img/fit_room.png" alt="Graceline Pilates Method Studio">
                </div>
                <div class="gym-content">
                    <h3>FitRoom63</h3>
                    <p class="gym-description"></p>
                    <div class="gym-features">
                        <span class="feature-tag"><i class="fas fa-heartbeat"></i> <?= $t['gym_feat_gym'] ?></span>
                        <span class="feature-tag"><i class="fas fa-user-tie"></i> <?= $t['gym_feat_cardio'] ?></span>
                        <span class="feature-tag"><i class="fas fa-users"></i> <?= $t['gym_feat_pt'] ?></span>
                    </div>
                    <div class="gym-info">
                        <div class="info-item"><i class="fas fa-map-marker-alt"></i><span>Strada Șumuleu 63, 530202 Miercurea Ciuc</span></div>
                        <div class="info-item"><i class="fas fa-clock"></i><span><?= $t['gym_day_weekdays'] ?>: 06:00-22:00 | <?= $t['gym_day_saturday'] ?>: 08:00-15:00</span></div>
                    </div>
                    <div class="gym-actions">
                        <a href="https://www.facebook.com/Fitroom63/" class="btn-map btn-facebook"><i class="fab fa-facebook-f"></i> Facebook</a>
                        <a href="https://maps.app.goo.gl/UgmHYGvFQ4X6S3qE7" target="_blank" class="btn-map"><i class="fas fa-map-marker-alt"></i> <?= $t['gym_btn_map'] ?></a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


<!-- <?= $t['gym_tips_title'] ?> -->
<section class="gym-tips-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['gym_tips_title'] ?></h2>
            <p><?= $t['gym_tips_desc'] ?></p>
        </div>

        <div class="tips-list">
            <div class="tips-column">
                <h3><i class="fas fa-star"></i> <?= $t['gym_tips_1_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_1_1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_1_2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_1_3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_1_4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_1_5'] ?></li>
                </ul>
            </div>

            <div class="tips-column">
                <h3><i class="fas fa-fire"></i> <?= $t['gym_tips_2_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_2_1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_2_2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_2_3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_2_4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_2_5'] ?></li>
                </ul>
            </div>

            <div class="tips-column">
                <h3><i class="fas fa-trophy"></i> <?= $t['gym_tips_3_title'] ?></h3>
                <ul>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_3_1'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_3_2'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_3_3'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_3_4'] ?></li>
                    <li><i class="fas fa-check-circle"></i> <?= $t['gym_tips_3_5'] ?></li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- Videók -->
<section class="gym-videos-section">
    <div class="container">
        <div class="section-title">
            <h2><?= $t['gym_vid_title'] ?></h2>
            <p><?= $t['gym_vid_desc'] ?></p>
        </div>

        <div class="gym-videos-grid">
            <!-- 1. videó -->
            <div class="gym-video-card">
                <div class="gym-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="gym-video-content">
                    <h3><?= $t['gym_vid_1_title'] ?></h3>
                    <p><?= $t['gym_vid_1_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=ixkQr1QBVl4" target="_blank" class="gym-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['gym_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- 2. videó -->
            <div class="gym-video-card">
                <div class="gym-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="gym-video-content">
                    <h3><?= $t['gym_vid_2_title'] ?></h3>
                    <p><?= $t['gym_vid_2_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=ultWZbUMPL8" target="_blank" class="gym-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['gym_vid_btn'] ?>
                    </a>
                </div>
            </div>

            <!-- 3. videó -->
            <div class="gym-video-card">
                <div class="gym-video-thumbnail">
                    <i class="fab fa-youtube"></i>
                    <div class="play-button">
                        <i class="fas fa-play"></i>
                    </div>
                </div>
                <div class="gym-video-content">
                    <h3><?= $t['gym_vid_3_title'] ?></h3>
                    <p><?= $t['gym_vid_3_desc'] ?></p>
                    <a href="https://www.youtube.com/watch?v=qULTwquOuT4" target="_blank" class="gym-video-button">
                        <i class="fab fa-youtube"></i> <?= $t['gym_vid_btn'] ?>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Információs szakasz -->
<section class="gym-info-section">
    <div class="container">
        <h2><?= $t['gym_why_title'] ?></h2>
        <div class="info-grid">
            <div class="info-card">
                <i class="fas fa-heart"></i>
                <h3><?= $t['gym_why_1_title'] ?></h3>
                <p><?= $t['gym_why_1_desc'] ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-brain"></i>
                <h3><?= $t['gym_why_2_title'] ?></h3>
                <p><?= $t['gym_why_2_desc'] ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-dumbbell"></i>
                <h3><?= $t['gym_why_3_title'] ?></h3>
                <p><?= $t['gym_why_3_desc'] ?></p>
            </div>
            <div class="info-card">
                <i class="fas fa-users"></i>
                <h3><?= $t['gym_why_4_title'] ?></h3>
                <p><?= $t['gym_why_4_desc'] ?></p>
            </div>
        </div>
    </div>
</section>

<?php
include '../includes/footer.php';
?>

<script src="konditermek.js"></script>
