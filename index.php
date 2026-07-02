<?php
    include './includes/header.php';

    $siteSearchLang = strtoupper((string) ($current_lang ?? ($_SESSION['lang'] ?? 'HU')));
    $siteSearchLang = in_array($siteSearchLang, ['HU', 'RO', 'EN'], true) ? $siteSearchLang : 'HU';
    $siteSearchItems = require __DIR__ . '/includes/site_search_index_i18n.php';
    $siteSearchJson = [];

    foreach ($siteSearchItems as $row) {
        $translatedSearchRow = $row[$siteSearchLang] ?? $row['HU'];
        $url = !empty($row['external']) ? $row['path'] : $base_url . $row['path'];
        $siteSearchJson[] = [
            't' => $translatedSearchRow['title'],
            'd' => $translatedSearchRow['desc'] ?? '',
            'u' => $url,
            'k' => $translatedSearchRow['keywords'] ?? '',
        ];
    }
    ?>
    <section id="home" class="hero">
        <div class="hero-content">
            <h1><?= $t['hero_title'] ?></h1>
            <p><?= $t['hero_subtitle'] ?></p>

            <div class="hero-site-search" id="heroSiteSearch">
                <label class="hero-search-label" for="siteSearchInput"><?= $t['search_label'] ?></label>
                <div class="hero-search-row">
                    <i class="fas fa-search hero-search-icon" aria-hidden="true"></i>
                    <input type="search" id="siteSearchInput" name="q" placeholder="<?= $t['search_placeholder'] ?>" autocomplete="off" maxlength="120">
                    <button type="button" class="hero-search-btn" id="heroSearchBtn" aria-label="<?= $t['search_button'] ?>">
                        <i class="fas fa-search" aria-hidden="true"></i>
                        <span><?= $t['search_button'] ?></span>
                    </button>
                </div>
                <div class="hero-search-results" id="siteSearchResults" role="listbox" aria-label="<?= $t['search_results_label'] ?>" hidden></div>
            </div>

            <a href="<?= isset($_SESSION['user_id']) ? 'Edzesnaplo/Edzesnaplo.php' : 'auth/Login.php' ?>" class="cta-button">
                <?= $t['hero_cta'] ?>
            </a>
        </div>
    </section>

    <script>
    (function() {
        var INDEX = <?= json_encode($siteSearchJson, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;

        //Kisbetusit es eltavolitja az ekezeteket
        function fold(s) {
            if (!s) return '';
            try {
                return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '');
            } catch (e) {
                return String(s).toLowerCase();
            }
        }

        // Vizsgálja meg, hogy a beírt szöveg szerepel-e a találat címében/leírásában
        function score(item, q) {
            var hay = fold(item.t + ' ' + item.d + ' ' + item.k);
            if (hay.indexOf(q) !== -1) return 1;
            var words = q.split(/\s+/).filter(Boolean);
            if (!words.length) return 0;
            var ok = true;
            for (var i = 0; i < words.length; i++) {
                if (hay.indexOf(words[i]) === -1) { ok = false; break; }
            }
            return ok ? 0.5 : 0;
        }

        var input = document.getElementById('siteSearchInput');
        var box = document.getElementById('siteSearchResults');
        var wrap = document.getElementById('heroSiteSearch');
        var searchBtn = document.getElementById('heroSearchBtn');
        if (!input || !box || !INDEX.length) return;

        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                input.focus();
                render(input.value);
            });
        }

        // MEGJELENÍTÉS ÉS KERESÉS
        function render(q) {
            q = fold(q.trim());
            if (q.length < 2) {
                box.innerHTML = '';
                box.hidden = true;
                return;
            }
            var hits = [];
            for (var i = 0; i < INDEX.length; i++) {
                var sc = score(INDEX[i], q);
                if (sc > 0) hits.push({ item: INDEX[i], sc: sc });
            }
            hits.sort(function(a, b) { return b.sc - a.sc || a.item.t.localeCompare(b.item.t); });
            hits = hits.slice(0, 8);

            // Ha nincs találat
            if (!hits.length) {
                box.innerHTML = '<div class="hero-search-empty">' + <?= json_encode($t['search_no_results']) ?> + '</div>';
                box.hidden = false;
                return;
            }

            // HTML linkek generálása a találatokból
            var html = '';
            for (var j = 0; j < hits.length; j++) {
                var it = hits[j].item;
                var ext = it.u.indexOf('http') === 0;
                html += '<a role="option" class="hero-search-hit" href="' + it.u.replace(/"/g, '&quot;') + '"' + (ext ? ' target="_blank" rel="noopener noreferrer"' : '') + '>';
                html += '<span class="hero-search-hit-title">' + it.t.replace(/</g, '&lt;') + '</span>';
                if (it.d) html += '<span class="hero-search-hit-desc">' + it.d.replace(/</g, '&lt;') + '</span>';
                html += '</a>';
            }
            box.innerHTML = html;
            box.hidden = false;
        }

        var t = null;
        //Gepeles
        input.addEventListener('input', function() {
            clearTimeout(t);
            t = setTimeout(function() { render(input.value); }, 120); //120 ms kesleltetes
        });
        input.addEventListener('focus', function() { render(input.value); });

        // Ha félrekattintasz, eltűnik a lista
        document.addEventListener('click', function(e) {
            if (wrap && !wrap.contains(e.target)) {
                box.innerHTML = '';
                box.hidden = true;
            }
        });

        // Esc gombra szintén eltűnik a lista
        input.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                box.innerHTML = '';
                box.hidden = true;
                input.blur();
            }
        });
    })();
    </script>

    <section class="projekt">
        <div class="projekt-bemutatas">
            <h1><?= $t['proj_title'] ?></h1>
            <h2><?= $t['proj_welcome'] ?></h2>
            <p><?= $t['proj_p1'] ?></p>

            <p><?= $t['proj_p2'] ?></p>

            <p><?= $t['proj_p3'] ?></p>

            <p><?= $t['proj_p4'] ?></p>
        </div>
    </section>

    <section id="sports">
        <div class="container">
            <h2><?= $t['sports_title'] ?></h2>
            <div class="sports-grid">
                <div class="sport-card" onclick="window.location.href='Konditermek/konditermek.php'"
                    style="cursor: pointer;">
                    <img src="public/img/kondi_borito.png" alt="<?= $t['sport_gym'] ?>">
                    <div class="sport-card-content">
<!--                        <div class="icon"><i class="fas fa-dumbbell"></i></div>-->
                        <h3><?= $t['sport_gym'] ?></h3>
                        <p><?= $t['sport_gym_desc'] ?></p>
                    </div>
                </div>

                <div class="sport-card"
                    onclick="window.location.href='https://visitharghita.com/hu/places/csiki-csobbano';"
                    style="cursor: pointer;">
                    <img src="public/img/uszoda_borito.png" alt="<?= $t['sport_pool'] ?>">
                    <div class="sport-card-content">
<!--                        <div class="icon"><i class="fas fa-swimming-pool"></i></div>-->
                        <h3><?= $t['sport_pool'] ?></h3>
                        <p><?= $t['sport_pool_desc'] ?></p>
                        <!--                    <p><i class="fas fa-map-marker-alt"></i> <a href="https://maps.google.com" target="_blank" style="color: var(--primary-blue);">Helyszínek megtekintése</a></p>-->
                    </div>
                </div>

                <div class="sport-card" onclick="window.location.href='run/run.php'">
                    <img src="public/img/futopalya_borito.png" alt="<?= $t['sport_run'] ?>">
                    <div class="sport-card-content">
<!--                        <div class="icon"><i class="fas fa-running"></i></div>-->
                        <h3><?= $t['sport_run'] ?></h3>
                        <p><?= $t['sport_run_desc'] ?></p>
                        <!--                    <p><i class="fas fa-map-marker-alt"></i> <a href="https://maps.google.com" target="_blank" style="color: var(--primary-blue);">Helyszínek megtekintése</a></p>-->
                    </div>
                </div>

                <div class="sport-card" onclick="window.location.href='streetworkout/streetworkout.php'">
                    <img src="public/img/streetworkout_borito.png" alt="<?= $t['sport_street'] ?>">
                    <div class="sport-card-content">
<!--                        <div class="icon"><i class="fas fa-street-view"></i></div>-->
                        <h3><?= $t['sport_street'] ?></h3>
                        <p><?= $t['sport_street_desc'] ?></p>
                        <!--                    <p><i class="fas fa-map-marker-alt"></i> <a href="https://maps.google.com" target="_blank" style="color: var(--primary-blue);">Helyszínek megtekintése</a></p>-->
                    </div>
                </div>

                <div class="sport-card" onclick="window.location.href='kuzdosportok/kuzdosportok.php';">
                    <img src="public/img/kuzdosport_borito.png" alt="<?= $t['sport_fight'] ?>">
                    <div class="sport-card-content">
<!--                        <div class="icon"><i class="fas fa-fist-raised"></i></div>-->
                        <h3><?= $t['sport_fight'] ?></h3>
                        <p><?= $t['sport_fight_desc'] ?></p>
                        <!--                    <p><i class="fas fa-map-marker-alt"></i> <a href="https://maps.google.com" target="_blank" style="color: var(--primary-blue);">Helyszínek megtekintése</a></p>-->
                    </div>
                </div>

                <div class="sport-card" onclick="window.location.href='pilates/pilates.php';" style="cursor: pointer;">
                    <img src="public/img/joga_borito.png" alt="<?= $t['sport_yoga'] ?>">
                    <div class="sport-card-content">
<!--                        <div class="icon"><i class="fas fa-spa"></i></div>-->
                        <h3><?= $t['sport_yoga'] ?></h3>
                        <p><?= $t['sport_yoga_desc'] ?></p>
                        <!--                    <p><i class="fas fa-map-marker-alt"></i> <a href="https://maps.google.com" target="_blank" style="color: var(--primary-blue);">Helyszínek megtekintése</a></p>-->
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Regisztrálj szekció -->
    <section class="miert-regisztralj">
        <div class="miert-tartalom">
            <div class="miert-bal">
                <h2><?= $t['reg_title'] ?></h2>
                <p><?= $t['reg_desc'] ?></p>

                <ul class="miert-lista">
                    <li><i class="fas fa-plus"></i> <?= $t['reg_li1'] ?></li>
                    <li><i class="fas fa-plus"></i> <?= $t['reg_li2'] ?></li>
                    <li><i class="fas fa-plus"></i> <?= $t['reg_li3'] ?></li>
                    <li><i class="fas fa-plus"></i> <?= $t['reg_li4'] ?></li>
                    <li><i class="fas fa-plus"></i> <?= $t['reg_li5'] ?></li>
                </ul>

            </div>
            <div class="miert-jobb">
                <img src="public/img/regisztracio_resz.jpg" alt="<?= $t['reg_title'] ?>" class="miert-kep">
            </div>
        </div>
    </section>

    <!-- Egyedi funkciók -->
    <section class="section carousel-features-section" id="features">
        <div class="container">
            <div class="section-title">
                <h2><?= $t['feat_title'] ?></h2>
                <h3><?= $t['feat_subtitle'] ?></h3>
            </div>

            <div class="carousel-wrapper">
                <div class="carousel-track">
                    <!-- 1. Személyes Edzéskövető -->
                    <a href="<?= isset($_SESSION['user_id']) ? 'Edzesnaplo/Edzesnaplo.php' : 'auth/Login.php' ?>" class="carousel-card">
                        <div class="carousel-image">
                            <!-- Kérlek ide az edzéskövetős borítóképet illeszd! -->
                            <img src="public/img/kondi_borito.png" alt="<?= $t['feat_card1_title'] ?>">
                        </div>
                        <div class="carousel-content">
                            <h4><?= $t['feat_card1_title'] ?></h4>
                            <p><?= $t['feat_card1_desc'] ?></p>
                        </div>
                    </a>

                    <!-- 2. Sportesemények -->
                    <a href="Esemenyek.php" class="carousel-card">
                        <div class="carousel-image">
                            <!-- Kérlek ide az események borítóképet illeszd! -->
                            <img src="public/img/running_festival.png" alt="<?= $t['feat_card2_title'] ?>">
                        </div>
                        <div class="carousel-content">
                            <h4><?= $t['feat_card2_title'] ?></h4>
                            <p><?= $t['feat_card2_desc'] ?></p>
                        </div>
                    </a>

                    <!-- 3. Edzéstervek -->
                    <a href="Edzestervek.php" class="carousel-card">
                        <div class="carousel-image">
                            <!-- Kérlek ide az edzéstervek borítóképet illeszd! -->
                            <img src="public/img/cardio.png" alt="<?= $t['feat_card3_title'] ?>">
                        </div>
                        <div class="carousel-content">
                            <h4><?= $t['feat_card3_title'] ?></h4>
                            <p><?= $t['feat_card3_desc'] ?></p>
                        </div>
                    </a>

                    <!-- 4. Sportkihívások -->
                    <a href="Kozossegi_hub.php" class="carousel-card">
                        <div class="carousel-image">
                            <!-- Kérlek ide a kihívások borítóképet illeszd! -->
                            <img src="public/img/kuzdosport_borito.png" alt="<?= $t['feat_card4_title'] ?>">
                        </div>
                        <div class="carousel-content">
                            <h4><?= $t['feat_card4_title'] ?></h4>
                            <p><?= $t['feat_card4_desc'] ?></p>
                        </div>
                    </a>

                    <!-- 5. GPS Rögzítő -->
                    <a href="FitMap.php" class="carousel-card">
                        <div class="carousel-image">
                            <!-- Kérlek ide a térkép borítóképet illeszd! -->
                            <img src="public/img/futopalya_borito.png" alt="<?= $t['feat_card5_title'] ?>">
                        </div>
                        <div class="carousel-content">
                            <h4><?= $t['feat_card5_title'] ?></h4>
                            <p><?= $t['feat_card5_desc'] ?></p>
                        </div>
                    </a>

                </div>
            </div>
        </div>
    </section>

    <!-- Felhívás szakasz -->
    <section class="cta">
        <div class="container">
            <h2><?= $t['cta_title'] ?></h2>
            <p><?= $t['cta_desc'] ?></p>
            <a href="<?= isset($_SESSION['user_id']) ? 'Edzesnaplo/Edzesnaplo.php' : 'auth/Register.php' ?>"
                class="btn-register">
                <?= isset($_SESSION['user_id']) ? $t['cta_btn_dash'] : $t['cta_btn_reg'] ?>
            </a>
        </div>
    </section>

    <?php
    include 'includes/footer.php';
    ?>
