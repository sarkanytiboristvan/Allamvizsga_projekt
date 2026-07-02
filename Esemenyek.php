<?php
include 'includes/header.php';

$eventLinks = [
    'running_festival' => 'https://runningfestival.ro/',
    'fuss_neki_csik' => 'https://fussneki.ro/',
    'spartan_race' => 'https://ro.spartan.com/',
    'fk_csikszereda' => 'https://fkcsikszereda.ro/',
    'hsc_csikszereda' => 'https://www.sportclub.ro/hoki/',
];
?>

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
        }

        /* Események konténere */
        .events-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 120px;
        }

        /* Fő szakasz */
        .events-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 50px 20px;
            background: var(--gradient-3);
            color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
        }

        .events-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .events-header p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Szakaszfejléc */
        .section-header {
            text-align: center;
            margin-bottom: 3rem;
        }

        .section-header h2 {
            font-size: 2.5rem;
            color: var(--dark-blue);
            margin-bottom: 1rem;
        }

        .section-header p {
            font-size: 1.2rem;
            color: #666;
        }

        /* Szűrőgombok */
        .filter-buttons {
            display: flex;
            justify-content: center;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            background: white;
            border: 2px solid var(--primary-purple);
            color: var(--primary-purple);
            padding: 0.75rem 1.5rem;
            border-radius: 25px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s ease;
            font-size: 1rem;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--gradient-2);
            color: white;
            border-color: var(--primary-purple);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }

        /* Eseményrács */
        .events-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .event-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid rgba(124, 58, 237, 0.1);
            position: relative;
            display: flex;
            flex-direction: column;
            color: inherit;
            text-decoration: none;
        }

        .event-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: var(--gradient-2);
            opacity: 1;
        }

        .event-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(124, 58, 237, 0.25);
        }

        .event-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .event-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .event-date {
            display: inline-block;
            padding: 6px 16px;
            background: var(--gradient-2);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .event-date i {
            margin-right: 5px;
        }

        .event-title {
            font-size: 1.5rem;
            color: var(--dark-blue);
            margin-bottom: 12px;
            line-height: 1.4;
            min-height: 2.8em;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-description {
            color: #555;
            margin-bottom: 15px;
            line-height: 1.7;
            font-size: 0.95rem;
            flex: 1;
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .event-details {
            display: flex;
            flex-direction: column;
            gap: 10px;
            margin-bottom: 15px;
        }

        .event-detail {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #666;
            font-size: 0.9rem;
        }

        .event-detail i {
            color: var(--primary-purple);
            width: 20px;
            font-size: 1rem;
        }

        .event-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 15px;
            border-top: 2px solid #f0f0f0;
            margin-top: auto;
        }

        .event-price {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-purple);
        }

        /* Szervezői szakasz */
        .organizer-section {
            background: var(--gradient-3);
            border-radius: 15px;
            padding: 50px 40px;
            margin: 50px 0;
            text-align: center;
            color: white;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
        }

        .organizer-content h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .organizer-content p {
            font-size: 1.1rem;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto 30px;
            line-height: 1.8;
        }

        .organizer-btn {
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            color: white;
            border: 2px solid rgba(255, 255, 255, 0.3);
            padding: 14px 35px;
            border-radius: 30px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 600;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .organizer-btn:hover {
            background: white;
            color: var(--dark-purple);
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255,255,255,0.3);
        }

        @media (max-width: 768px) {
            .events-header h1 {
                font-size: 2rem;
            }

            .events-header p {
                font-size: 1rem;
            }

            .events-grid {
                grid-template-columns: 1fr;
            }

            .organizer-section {
                padding: 30px 20px;
            }

            .organizer-content h2 {
                font-size: 1.8rem;
                flex-direction: column;
            }
        }
    </style>

    <div class="events-container">
        <!-- Fejléc -->
        <div class="events-header">
            <h1><i class="fas fa-calendar-alt"></i> <?= $t['event_hero_title'] ?></h1>
            <p><?= $t['event_hero_desc'] ?></p>
        </div>

        <div class="section-header">
            <h2><?= $t['event_section_title'] ?></h2>
            <p><?= $t['event_section_desc'] ?></p>
        </div>

        //Szuro gombok
        <div class="filter-buttons">
            <button class="filter-btn active" data-filter="all"><?= $t['event_filter_all'] ?></button>
            <button class="filter-btn" data-filter="futo"><?= $t['event_filter_run'] ?></button>
            <button class="filter-btn" data-filter="kerekpar"><?= $t['event_filter_bike'] ?></button>
            <button class="filter-btn" data-filter="labda"><?= $t['event_filter_ball'] ?></button>
            <button class="filter-btn" data-filter="extreme"><?= $t['event_filter_extreme'] ?></button>
        </div>

        //Esemeny kartyak
        <div class="events-grid" id="eventsGrid">
            <!-- Running Festival -->
            <a class="event-card" data-category="futo" href="<?= htmlspecialchars($eventLinks['running_festival']) ?>" target="_blank" rel="noopener noreferrer">
                <img src="public/img/running_festival.png" alt="<?= $t['event1_title'] ?>" class="event-image">
                <div class="event-content">
                    <span class="event-date">
                        <i class="fas fa-calendar"></i> <?= $t['event1_date'] ?>
                    </span>
                    <h3 class="event-title"><?= $t['event1_title'] ?></h3>
                    <p class="event-description"><?= $t['event1_desc'] ?></p>
                    <div class="event-details">
                        <div class="event-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $t['event1_loc'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['event1_time'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-users"></i>
                            <span><?= sprintf($t['event_max_pax'], 500) ?></span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <span class="event-price">50<?= $t['event_currency'] ?></span>
                    </div>
                </div>
            </a>

            <!-- Fuss neki Csík -->
            <a class="event-card" data-category="futo" href="<?= htmlspecialchars($eventLinks['fuss_neki_csik']) ?>" target="_blank" rel="noopener noreferrer">
                <img src="public/img/fuss_neki.png" alt="<?= $t['event2_title'] ?>" class="event-image">
                <div class="event-content">
                    <span class="event-date">
                        <i class="fas fa-calendar"></i> <?= $t['event2_date'] ?>
                    </span>
                    <h3 class="event-title"><?= $t['event2_title'] ?></h3>
                    <p class="event-description"><?= $t['event2_desc'] ?></p>
                    <div class="event-details">
                        <div class="event-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $t['event2_loc'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['event2_time'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-users"></i>
                            <span><?= sprintf($t['event_max_pax'], 300) ?></span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <span class="event-price">30<?= $t['event_currency'] ?></span>
                    </div>
                </div>
            </a>

            <!-- Spartan Race -->
            <a class="event-card" data-category="extreme" href="<?= htmlspecialchars($eventLinks['spartan_race']) ?>" target="_blank" rel="noopener noreferrer">
                <img src="public/img/spartan.png" alt="<?= $t['event3_title'] ?>" class="event-image">
                <div class="event-content">
                    <span class="event-date">
                        <i class="fas fa-calendar"></i> <?= $t['event3_date'] ?>
                    </span>
                    <h3 class="event-title"><?= $t['event3_title'] ?></h3>
                    <p class="event-description"><?= $t['event3_desc'] ?></p>
                    <div class="event-details">
                        <div class="event-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $t['event3_loc'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['event3_time'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-users"></i>
                            <span><?= sprintf($t['event_max_pax'], 1000) ?></span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <span class="event-price">150<?= $t['event_currency'] ?></span>
                    </div>
                </div>
            </a>

            <!-- Kerékpáros túra -->
            <div class="event-card" data-category="kerekpar">
                <img src="public/img/kerekpar.png" alt="<?= $t['event4_title'] ?>" class="event-image">
                <div class="event-content">
                    <span class="event-date">
                        <i class="fas fa-calendar"></i> <?= $t['event4_date'] ?>
                    </span>
                    <h3 class="event-title"><?= $t['event4_title'] ?></h3>
                    <p class="event-description"><?= $t['event4_desc'] ?></p>
                    <div class="event-details">
                        <div class="event-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $t['event4_loc'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['event4_time'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-users"></i>
                            <span><?= sprintf($t['event_max_pax'], 200) ?></span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <span class="event-price">40<?= $t['event_currency'] ?></span>
                    </div>
                </div>
            </div>

            <!-- Foci mérkőzés -->
            <a class="event-card" data-category="labda" href="<?= htmlspecialchars($eventLinks['fk_csikszereda']) ?>" target="_blank" rel="noopener noreferrer">
                <img src="public/img/fk.png" alt="<?= $t['event5_title'] ?>" class="event-image">
                <div class="event-content">
                    <span class="event-date">
                        <i class="fas fa-calendar"></i> <?= $t['event5_date'] ?>
                    </span>
                    <h3 class="event-title"><?= $t['event5_title'] ?></h3>
                    <p class="event-description"><?= $t['event5_desc'] ?></p>
                    <div class="event-details">
                        <div class="event-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $t['event5_loc'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['event5_time'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-users"></i>
                            <span><?= $t['event_unlimited'] ?></span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <span class="event-price">20<?= $t['event_currency'] ?></span>
                    </div>
                </div>
            </a>

            <!-- Hoki mérkőzés -->
            <a class="event-card" data-category="labda" href="<?= htmlspecialchars($eventLinks['hsc_csikszereda']) ?>" target="_blank" rel="noopener noreferrer">
                <img src="public/img/hsc.png" alt="<?= $t['event6_title'] ?>" class="event-image">
                <div class="event-content">
                    <span class="event-date">
                        <i class="fas fa-calendar"></i> <?= $t['event6_date'] ?>
                    </span>
                    <h3 class="event-title"><?= $t['event6_title'] ?></h3>
                    <p class="event-description"><?= $t['event6_desc'] ?></p>
                    <div class="event-details">
                        <div class="event-detail">
                            <i class="fas fa-map-marker-alt"></i>
                            <span><?= $t['event6_loc'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-clock"></i>
                            <span><?= $t['event6_time'] ?></span>
                        </div>
                        <div class="event-detail">
                            <i class="fas fa-users"></i>
                            <span><?= sprintf($t['event_max_pax'], 1500) ?></span>
                        </div>
                    </div>
                    <div class="event-footer">
                        <span class="event-price">30<?= $t['event_currency'] ?></span>
                    </div>
                </div>
            </a>
        </div>
    </div>

    <script>
        // Események szűrése
        const filterBtns = document.querySelectorAll('.filter-btn');
        const eventCards = document.querySelectorAll('.event-card');

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Aktív osztály eltávolítása minden gombról
                filterBtns.forEach(b => b.classList.remove('active'));
                // Aktív osztály hozzáadása a kattintott gombhoz
                btn.classList.add('active');

                const filter = btn.getAttribute('data-filter');

                eventCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.style.display = '';
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>

<?php include 'includes/footer.php'; ?>
