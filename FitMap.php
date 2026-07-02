<?php
include 'includes/header.php';
?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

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
            --text-dark: #e5e7eb;
            --nav-bg-light: #ffffff;
            --nav-bg-dark: #374151;
            --shadow-light: rgba(0,0,0,0.1);
            --shadow-dark: rgba(0,0,0,0.3);
        }

        .fitmap-container {
            max-width: 1400px;
            margin: 100px auto 0 auto;
            padding: 20px;
            padding-top: 100px;
        }

        .fitmap-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .fitmap-header h1 {
            font-size: 2.5rem;
            color: var(--bg-dark);
            margin-bottom: 10px;
        }

        .fitmap-header p {
            font-size: 1.5rem;
            color: var(--bg-dark);
        }

        .map-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            justify-content: center;
            margin-bottom: 30px;
        }

        .filter-btn {
            padding: 10px 20px;
            border: 2px solid var(--dark-purple);
            background-color: white;
            color: var(--dark-purple);
            border-radius: 25px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .filter-btn:hover {
            background-color: var(--dark-blue);
            color: white;
        }

        .filter-btn.active {
            background-color: var(--dark-blue);
            color: white;
        }

        /*Ez törte a Leaflet tile-jait és popup-jait.*/

        .map-wrapper {
            position: relative;
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }

        .interactive-map {
            position: relative;
            width: 100%;
            height: 600px;
            background: #f8f9fa;
            border-radius: 15px 15px 0 0;
            overflow: hidden;
        }

        #map {
            width: 100%;
            height: 100%;
            z-index: 1;
        }

        .legend {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            justify-content: center;
            padding: 20px;
            background: #f8f9fa;
            border-radius: 0 0 15px 15px;
        }

        .legend-item {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .legend-icon {
            width: 20px;
            height: 20px;
            border-radius: 50%;
        }

        .marker-gym { background: #e74c3c; }
        .marker-pool { background: #3498db; }
        .marker-outdoor { background: #27ae60; }
        .marker-martial { background: #9b59b6; }
        .marker-pilates { background: #e91e90; }
        .marker-running { background: #14b8a6; }
        .marker-other { background: #f39c12; }

        .facilities-list {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .facilities-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 20px;
            margin-top: 20px;
        }

        .facility-card {
            background: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            transition: transform 0.3s ease;
        }

        .facility-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }

        .facility-type {
            display: inline-block;
            padding: 5px 10px;
            border-radius: 5px;
            font-size: 12px;
            font-weight: bold;
            color: white;
            margin-bottom: 10px;
        }

        .facility-name {
            font-size: 1.2rem;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 10px;
        }

        .facility-address {
            color: #7f8c8d;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .facility-address i {
            color: #e74c3c;
            margin-right: 5px;
        }

        .facility-link {
            display: inline-block;
            padding: 8px 15px;
            background: var(--dark-purple);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background 0.3s ease;
        }

        .facility-link:hover {
            background: #2980b9;
        }

        .facility-link i {
            margin-left: 8px;
            transition: transform 0.3s ease;
        }

        .facility-link:hover i {
            transform: translateX(5px);
        }

        @media (max-width: 768px) {
            .fitmap-header h1 {
                font-size: 2rem;
            }

            .facilities-grid {
                grid-template-columns: 1fr;
            }

            .interactive-map {
                height: 400px;
            }
        }
    </style>

    <div class="fitmap-container">
        <div class="fitmap-header">
            <h1><?= $t['fitmap_hero_title'] ?></h1>
            <p><?= $t['fitmap_hero_desc'] ?></p>
        </div>

        <div class="map-filters" id="mapFilters"></div>

        <div class="map-wrapper">
            <div class="interactive-map">
                <div id="map"></div>
            </div>

            <div class="legend" id="mapLegend"></div>
        </div>

        <!-- Sport létesítmények listája -->
        <div class="facilities-list">
            <h2 style="text-align: center; color: #2c3e50; margin-bottom: 30px;"><?= $t['fitmap_list_title'] ?></h2>
            <div class="facilities-grid" id="facilitiesGrid">
                <!-- Konditerem kártyák -->
                <div class="facility-card" data-type="gym" data-lat="46.362620" data-lng="25.791283">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Fun Fit - Fitness Studio</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Brașovului 4, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/hsVZ7ziBbwb24jxr5" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.362209" data-lng="25.798417">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Atlas Gym</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Aleea Pictor Nagy István 14, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/kVbPnbXfX9wXgMX86" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="pilates" data-lat="46.361259" data-lng="25.797715">
                    <span class="facility-type marker-pilates"><?= $t['fitmap_type_pilates'] ?></span>
                    <div class="facility-name">Body Reformer pilates stúdió</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Kossuth Lajos 23, 530130 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/JZZA82cx7QmaMDDB8" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Uszoda kártya -->
                <div class="facility-card" data-type="pool" data-lat="46.357041" data-lng="25.798043">
                    <span class="facility-type marker-pool"><?= $t['fitmap_type_pool'] ?></span>
                    <div class="facility-name">Csíki Csobbanó</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Patinoarului 15, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/pbtAjinWCfUoCRcF9" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Csobbanó Gym kártya -->
                <div class="facility-card" data-type="gym" data-lat="46.360819" data-lng="25.804218">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Power Huni Gym</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Piața Libertății nr.16, 530100 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/Eb1bNVaFHWCZ9CJ29" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- További konditerem és pilates kártyák -->
                <div class="facility-card" data-type="gym" data-lat="46.361806" data-lng="25.804121">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">RenaFitness The Private Gym</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Gál Sándor 16, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/DxGXCLBYsLaeYnmS8" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="pilates" data-lat="46.361655" data-lng="25.804374">
                    <span class="facility-type marker-pilates"><?= $t['fitmap_type_pilates'] ?></span>
                    <div class="facility-name">Graceline Pilates Method Studio</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Gál Sándor, Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/YAkCyibcc52jHkiZ8" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.360021" data-lng="25.804406">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Perfect Body Stúdió</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Majláth Gusztáv Károly tér 4, Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/F1XAQSza7nvSfSmh9" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <!-- Küzdősport kártyák -->
                <div class="facility-card" data-type="martial" data-lat="46.357463" data-lng="25.804674">
                    <span class="facility-type marker-martial"><?= $t['fitmap_type_martial'] ?></span>
                    <div class="facility-name">Márkos Béla Fight Club</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Petőfi Sándor 53, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/xRcctxdJEETeNjqT7" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.364933" data-lng="25.810272">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Arena de fitness</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Culmei 12/a, 530193 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/kjXpvr8nwKLNBUW17" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.361568" data-lng="25.810930">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Fitness & Body Gym</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Venczel József 33, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/1RhP2N67hLjJUoQ56" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.360706" data-lng="25.811958">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">FemmeFit</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Iancu de Hunedoara 22, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/8Yp7oJK2cVV4cC6T9" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.354966" data-lng="25.809278">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">The Athlete Centre Csíkszereda</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Bulevardul Frăției 30, Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/sNxLxrzgaDxZTCVs5" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.358654" data-lng="25.812306">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Ride More Center</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Iancu de Hunedoara 18D, Miercurea-Ciuc</div>
                    <a href="https://share.google/qB0k0VlgSGt2oJZMV" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="running" data-lat="46.366154" data-lng="25.796784">
                    <span class="facility-type marker-running"><?= $t['fitmap_type_running'] ?></span>
                    <div class="facility-name">Sportpark Csíkszereda</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Lunca Mare 15, 530232 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/mCXvCi52ik8z9rm18" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="running" data-lat="46.34685701150634" data-lng="25.78626537301314">
                    <span class="facility-type marker-running"><?= $t['fitmap_type_running'] ?></span>
                    <div class="facility-name">Sportpark</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Băile Miercurea Ciuc 77a, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/cdvpBygjownUcvBYA" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.357728" data-lng="25.800287">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_other_sp'] ?></span>
                    <div class="facility-name">Vákár Lajos Sportcsarnok</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Nicolae Balcescu 9, Csikszereda, Romania, 530132</div>
                    <a href="https://maps.app.goo.gl/kQmpPKgge6ESwi1TA" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.381086" data-lng="25.800811">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_hockey'] ?></span>
                    <div class="facility-name">ISK Csíkszereda</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Toplița, Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/5xYqdeGafCcYwgeq5" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="running" data-lat="46.355794" data-lng="25.808922">
                    <span class="facility-type marker-running"><?= $t['fitmap_type_running'] ?></span>
                    <div class="facility-name">Gyermek Sétány</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Miercurea Ciuc</div>
                    <a href="https://share.google/AOVWqxuTXM2C1cKv3" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.359125" data-lng="25.801665">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_other_sp'] ?></span>
                    <div class="facility-name">Parcul Central</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Nicolae Bălcescu 9, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/9LsVwGemf2SA9joS7" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.346720" data-lng="25.786201">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_other_sp'] ?></span>
                    <div class="facility-name">Sportpark</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Băile Miercurea Ciuc 77a, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/oL41njs8WqyjC5feA" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.364255" data-lng="25.798006">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_other_sp'] ?></span>
                    <div class="facility-name">Molnár Lajos Műjégpálya</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/fP29aN483syZDuPH8" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.365589" data-lng="25.803124">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_other_sp'] ?></span>
                    <div class="facility-name">Erőss Zsolt Arena</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Stadion, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/bdmd1soUabhJNxzU6" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.357728" data-lng="25.800287">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_other_sp'] ?></span>
                    <div class="facility-name">Csíkszeredai Sportklub</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Nicolae Balcescu 9, Csikszereda, Romania, 530132</div>
                    <a href="https://maps.app.goo.gl/kQmpPKgge6ESwi1TA" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="other" data-lat="46.366859" data-lng="25.802965">
                    <span class="facility-type marker-other"><?= $t['fitmap_type_other_sp'] ?></span>
                    <div class="facility-name">FK Csíkszereda</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Lunca Mare 32, 530003 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/6UxAwcxENqwFNtrZ6" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                
                <!-- Újonnan hozzáadott helyszínek -->
                <div class="facility-card" data-type="pilates" data-lat="46.358500" data-lng="25.803500">
                    <span class="facility-type marker-pilates"><?= $t['fitmap_type_pilates'] ?></span>
                    <div class="facility-name">Mónika Pilates Studió</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Petőfi utca 26, Csíkszereda</div>
                    <a href="https://www.google.com/maps/search/Petőfi+utca+26+Miercurea+Ciuc" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.378593" data-lng="25.814847">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">FitRoom63</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Șumuleu 63, 530202 Miercurea Ciuc</div>
                    <a href="https://maps.app.goo.gl/UgmHYGvFQ4X6S3qE7" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="martial" data-lat="46.359000" data-lng="25.804000">
                    <span class="facility-type marker-martial"><?= $t['fitmap_type_martial'] ?></span>
                    <div class="facility-name">Bushi Tokukai Karate / Kendo / Iaido Sportklub</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Petőfi utca, Csíkszereda</div>
                    <a href="https://www.google.com/maps/search/Petőfi+utca+Miercurea+Ciuc" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="martial" data-lat="46.368000" data-lng="25.795000">
                    <span class="facility-type marker-martial"><?= $t['fitmap_type_martial'] ?></span>
                    <div class="facility-name">Nomad Spirit BJJ</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Hollók 20, 530241 Miercurea Ciuc</div>
                    <a href="https://www.google.com/maps/search/Strada+Hollók+20+Miercurea+Ciuc" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="martial" data-lat="46.352000" data-lng="25.790000">
                    <span class="facility-type marker-martial"><?= $t['fitmap_type_martial'] ?></span>
                    <div class="facility-name">Fit Fight Center</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Str. Harghita nr. 86, Miercurea Ciuc</div>
                    <a href="https://www.google.com/maps/search/Str.+Harghita+nr.+86+Miercurea+Ciuc" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>

                <div class="facility-card" data-type="gym" data-lat="46.350000" data-lng="25.780000">
                    <span class="facility-type marker-gym"><?= $t['fitmap_type_gym'] ?></span>
                    <div class="facility-name">Falco</div>
                    <div class="facility-address"><i class="fa-solid fa-location-dot"></i> Strada Harghita 112, 530154 Miercurea Ciuc</div>
                    <a href="https://www.google.com/maps/search/Strada+Harghita+112+Miercurea+Ciuc" target="_blank" rel="noopener noreferrer" class="facility-link">
                        <?= $t['fitmap_open_gmaps'] ?><i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Térkép létrehozása Csíkszereda központtal
            const map = L.map('map', { zoomControl: false }).setView([46.3584, 25.8024], 14);

            // OpenStreetMap tile layer hozzáadása (terkep hozzaadasa)
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '© OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);

            setTimeout(function() {
                map.invalidateSize();
            }, 200);

            // Helyszíntípusok beallitasai (név, szín)
            const typeMeta = {
                gym: { label: '<?= $t['fitmap_type_gym'] ?>', color: '#e74c3c' },
                pool: { label: '<?= $t['fitmap_type_pool'] ?>', color: '#3498db' },
                outdoor: { label: '<?= $t['fitmap_type_outdoor'] ?>', color: '#27ae60' },
                martial: { label: '<?= $t['fitmap_type_martial'] ?>', color: '#9b59b6' },
                pilates: { label: '<?= $t['fitmap_type_pilates'] ?>', color: '#e91e90' },
                running: { label: '<?= $t['fitmap_type_running'] ?>', color: '#14b8a6' },
                other: { label: '<?= $t['fitmap_type_other'] ?>', color: '#f39c12' }
            };
            const fallbackPalette = ['#ef4444', '#3b82f6', '#22c55e', '#a855f7', '#f97316', '#14b8a6', '#ec4899'];
            const mapFilters = document.getElementById('mapFilters');
            const mapLegend = document.getElementById('mapLegend');
            const facilityCards = Array.from(document.querySelectorAll('.facility-card'));
            const markers = {};
            const coordinateUsage = {};
            const typesSeen = [];
            let fallbackIndex = 0;

            // Segédfüggvények típushoz és színhez
            function toTitleCase(value) {
                return value.charAt(0).toUpperCase() + value.slice(1).toLowerCase();
            }

            function getTypeLabel(card, type) {
                const badgeText = card.querySelector('.facility-type')?.textContent?.trim();
                return badgeText || typeMeta[type]?.label || toTitleCase(type);
            }

            function getTypeColor(type) {
                if (typeMeta[type]?.color) {
                    return typeMeta[type].color;
                }
                if (!typeMeta[type]) {
                    typeMeta[type] = {
                        label: toTitleCase(type),
                        color: fallbackPalette[fallbackIndex % fallbackPalette.length]
                    };
                    fallbackIndex += 1;
                }
                return typeMeta[type].color;
            }

            // Helyszíntípus meghatározása badge szövegből
            function resolveFacilityType(rawType, badgeText) {
                const normalizedBadge = (badgeText || '').toLowerCase();

                if (normalizedBadge.includes('konditerem') || normalizedBadge.includes('gym')) return 'gym';
                if (normalizedBadge.includes('uszoda') || normalizedBadge.includes('pool')) return 'pool';
                if (normalizedBadge.includes('pilates')) return 'pilates';
                if (normalizedBadge.includes('szabadtéri') || normalizedBadge.includes('outdoor')) return 'outdoor';
                if (normalizedBadge.includes('küzdősport') || normalizedBadge.includes('martial')) return 'martial';
                if (normalizedBadge.includes('futópálya') || normalizedBadge.includes('futopalya') || normalizedBadge.includes('running')) return 'running';
                if (normalizedBadge.includes('egyéb') || normalizedBadge.includes('other')) return 'other';

                return rawType || 'other';
            }

            // Szűrőgombok és jelmagyarázat generálása
            function createFilterButtons() {
                mapFilters.innerHTML = '<button class="filter-btn active" data-filter="all"><?= $t['fitmap_filter_all'] ?></button>';

                typesSeen.forEach(function(type) {
                    const button = document.createElement('button');
                    button.className = 'filter-btn';
                    button.setAttribute('data-filter', type);
                    button.textContent = typeMeta[type].label;
                    mapFilters.appendChild(button);
                });
            }

            //Melyik szin mit jelent
            function createLegend() {
                mapLegend.innerHTML = '';
                typesSeen.forEach(function(type) {
                    const item = document.createElement('div');
                    item.className = 'legend-item';
                    item.innerHTML = `
                        <div class="legend-icon" style="background: ${typeMeta[type].color};"></div>
                        <span>${typeMeta[type].label}</span>
                    `;
                    mapLegend.appendChild(item);
                });
            }

            // Azonos koordinátájú markerek szétterítése
            function getSpreadCoordinates(lat, lng) {
                const key = `${lat.toFixed(6)},${lng.toFixed(6)}`;
                const currentCount = coordinateUsage[key] || 0;
                coordinateUsage[key] = currentCount + 1;

                if (currentCount === 0) {
                    return [lat, lng];
                }

                const distance = 0.00018;
                const angle = (currentCount - 1) * (Math.PI / 3);
                const adjustedLat = lat + (Math.sin(angle) * distance);
                const adjustedLng = lng + (Math.cos(angle) * distance);
                return [adjustedLat, adjustedLng];
            }

            // Markerek elhelyezése a térképen
            facilityCards.forEach(function(card) {
                const rawType = card.getAttribute('data-type');
                const badgeText = card.querySelector('.facility-type')?.textContent?.trim() || '';
                const type = resolveFacilityType(rawType, badgeText);
                if (!type) {
                    return;
                }
                card.setAttribute('data-resolved-type', type);

                const label = getTypeLabel(card, type);
                const color = getTypeColor(type);
                typeMeta[type].label = label;

                if (!typesSeen.includes(type)) {
                    typesSeen.push(type);
                }

                // Kiolvassa a koordinatakat
                const lat = parseFloat(card.getAttribute('data-lat'));
                const lng = parseFloat(card.getAttribute('data-lng'));
                if (Number.isNaN(lat) || Number.isNaN(lng)) {
                    return;
                }
                const [markerLat, markerLng] = getSpreadCoordinates(lat, lng);

                //Kiolvassa a popup tartalmat
                const facilityName = card.querySelector('.facility-name')?.textContent?.trim() || '<?= $t['fitmap_facility_def'] ?>';
                const facilityAddress = card.querySelector('.facility-address')?.textContent?.trim() || '';
                const mapsUrl = card.querySelector('.facility-link')?.getAttribute('href') || `https://www.google.com/maps?q=${lat},${lng}`;

                //Sajat HTML alapu ikon
                const customIcon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="
                        background-color: ${color};
                        width: 30px;
                        height: 30px;
                        border-radius: 50% 50% 50% 0;
                        transform: rotate(-45deg);
                        border: 3px solid white;
                        box-shadow: 0 3px 10px rgba(0,0,0,0.3);
                    "></div>`,
                    iconSize: [30, 30],
                    iconAnchor: [15, 30]
                });

                //Marker es popup hozzaadasa
                const marker = L.marker([markerLat, markerLng], { icon: customIcon })
                    .bindPopup(`<b>${facilityName}</b>${facilityAddress ? `<br>${facilityAddress}` : ''}<br><a href="${mapsUrl}" target="_blank" rel="noopener noreferrer"><?= $t['fitmap_open_gmaps_arr'] ?></a>`)
                    .addTo(map);

                //Marker tipus szerinti eltarolas
                if (!markers[type]) {
                    markers[type] = [];
                }
                markers[type].push(marker);
            });

            //Szűrőgombok és jelmagyarázat létrehozása
            createFilterButtons();
            createLegend();

            // Szűrés típus szerint (térkép + kártyák)
            mapFilters.addEventListener('click', function(event) {
                const button = event.target.closest('.filter-btn');
                if (!button) {
                    return;
                }

                const filterType = button.getAttribute('data-filter');
                document.querySelectorAll('.filter-btn').forEach(function(btn) { btn.classList.remove('active'); });
                button.classList.add('active');

                //Szűrés markerek szerint
                Object.keys(markers).forEach(function(type) {
                    markers[type].forEach(function(marker) {
                        if (filterType === 'all' || type === filterType) {
                            map.addLayer(marker);
                        } else {
                            map.removeLayer(marker);
                        }
                    });
                });

                //Szűrés kartyak szerint
                facilityCards.forEach(function(card) {
                    const cardType = card.getAttribute('data-resolved-type') || card.getAttribute('data-type');
                    card.style.display = (filterType === 'all' || cardType === filterType) ? 'block' : 'none';
                });
            });
        });
    </script>

<?php
include 'includes/footer.php';
?>
