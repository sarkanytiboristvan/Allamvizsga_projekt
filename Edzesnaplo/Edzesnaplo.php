<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /Allamvizsga_fo_projekt_php/auth/Login.php');
    exit;
}

include '../includes/config.php';
include '../includes/header.php';

$user_id = $_SESSION['user_id'];
$betoltesHiba = '';
$edzesek = [];
$stats = [
    'osszes_edzes' => 0,
    'osszes_percek' => 0,
    'heti_edzes' => 0,
    'havi_edzes' => 0,
];
$edzettDatumok = [];
$datumokJson = '[]';
$streak = 0;

// 1. EDZÉSEK LEKÉRÉSE
//    Legutóbbi 50 edzés, legújabb elöl
try {
    $stmt = $pdo->prepare("
        SELECT *
        FROM edzesek
        WHERE user_id = ?
        ORDER BY datum DESC -- a legfrissebb elményék legyenek legfelül
        LIMIT 50
    ");
    $stmt->execute([$user_id]);
    $edzesek = $stmt->fetchAll();

    // 2. STATISZTIKÁK – a 4 számlálókhoz
    $stmt2 = $pdo->prepare("
        SELECT
            COUNT(*) AS osszes_edzes,
            COALESCE(SUM(idotartam_perc), 0) AS osszes_percek,
            COUNT(CASE WHEN datum >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)  THEN 1 END) AS heti_edzes,
            COUNT(CASE WHEN datum >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) THEN 1 END) AS havi_edzes
        FROM edzesek
        WHERE user_id = ?
    ");
    $stmt2->execute([$user_id]);
    $stats = $stmt2->fetch() ?: $stats;
// 3. NAPTÁRHOZ – az összes edzett dátum

$stmtDatumok = $pdo->prepare("
        SELECT DISTINCT DATE_FORMAT(datum, '%Y-%m-%d') AS datum
        FROM edzesek
        WHERE user_id = ?
        ORDER BY datum DESC
    ");
    $stmtDatumok->execute([$user_id]);
    $edzettDatumok = $stmtDatumok->fetchAll(PDO::FETCH_COLUMN);
    $datumokJson = json_encode($edzettDatumok);
    if ($datumokJson === false) {
        $datumokJson = '[]';
    }
// 4. STREAK
if (!empty($edzettDatumok)) {
    // Megnézzük a sorozatot (streak)
        $ma = new DateTime();
        $ma->setTime(0, 0, 0);
        $elso = new DateTime($edzettDatumok[0]);
        $elso->setTime(0, 0, 0);
        $diff = (int) $ma->diff($elso)->days;

        if ($diff <= 1) {
            $streak = 1;
            for ($i = 1; $i < count($edzettDatumok); $i++) {
                $eloz = new DateTime($edzettDatumok[$i - 1]);
                $akt = new DateTime($edzettDatumok[$i]);
                if ((int) $eloz->diff($akt)->days === 1) {
                    $streak++;
                } else {
                    break;
                }
            }
        }
    }
} catch (PDOException $e) {
    error_log('Edzésnapló betöltési hiba: ' . $e->getMessage());
    $betoltesHiba = true;
}

$tr_types = [
    'Erőedzés' => $t['log_type_strength'],
    'Kardió' => $t['log_type_cardio'],
    'Futás' => $t['log_type_run'],
    'Funkcionális edzés' => $t['log_type_func'],
    'Testsúlyos edzés' => $t['log_type_body'],
    'Stretching / Mobilitás' => $t['log_type_stretch'],
    'Küzdősport' => $t['log_type_fight'],
    'Egyéb' => $t['log_type_other']
];
$tipusCSSMap = [
    'Erőedzés' => ['t-ero', 'fa-dumbbell'],
    'Kardió' => ['t-kardio', 'fa-heart-pulse'],
    'Futás' => ['t-kardio', 'fa-shoe-prints'],
    'Funkcionális edzés' => ['t-fitas', 'fa-fire'],
    'Testsúlyos edzés' => ['t-test', 'fa-person-running'],
    'Stretching / Mobilitás' => ['t-stretch', 'fa-person-rays'],
    'Küzdősport' => ['t-fitas', 'fa-hand-fist'],
    'Egyéb' => ['t-egyeb', 'fa-ellipsis'],
];

$honapNevek = [
    1 => $t['month_january'],
    2 => $t['month_february'],
    3 => $t['month_march'],
    4 => $t['month_april'],
    5 => $t['month_may'],
    6 => $t['month_june'],
    7 => $t['month_july'],
    8 => $t['month_august'],
    9 => $t['month_september'],
    10 => $t['month_october'],
    11 => $t['month_november'],
    12 => $t['month_december']
];
$honapRovid = [
    1 => $t['month_short_january'],
    2 => $t['month_short_february'],
    3 => $t['month_short_march'],
    4 => $t['month_short_april'],
    5 => $t['month_short_may'],
    6 => $t['month_short_june'],
    7 => $t['month_short_july'],
    8 => $t['month_short_august'],
    9 => $t['month_short_september'],
    10 => $t['month_short_october'],
    11 => $t['month_short_november'],
    12 => $t['month_short_december']
];
?>
<!DOCTYPE html>
<html lang="hu">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['log_title'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Allamvizsga_fo_projekt_php/Edzesnaplo/edzesnaplo.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
    </style>
</head>

<body>

    <!-- Fő szakasz -->
    <section class="hero">
        <div class="hero-inner">
            <div>
                <h1><?= $t['log_title'] ?></h1>
                <p><?= $t['log_hero_desc'] ?></p>
            </div>
            <a href="/Allamvizsga_fo_projekt_php/Edzesnaplo/uj_edzes.php" class="btn-new">
                <i class="fas fa-plus"></i> <?= $t['log_new_workout'] ?>
            </a>
        </div>
    </section>

    <!-- FLASH ÜZENET -->
    <?php if (isset($_GET['torolt'])): ?>
        <div class="flash">
            <div class="flash-msg flash-success">
                <i class="fas fa-check-circle"></i> <?= $t['log_del_success'] ?>
            </div>
        </div>
    <?php elseif (isset($_GET['hiba'])): ?>
        <div class="flash">
            <div class="flash-msg flash-error">
                <i class="fas fa-exclamation-circle"></i> <?= $t['log_del_error'] ?>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($betoltesHiba)): ?>
        <div class="flash">
            <div class="flash-msg flash-error">
                <i class="fas fa-triangle-exclamation"></i>
                <?= $t['log_load_error'] ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- STAT KÁRTYÁK -->
    <div class="stats-strip">
        <div class="stat-card">
            <div class="stat-icon si-1"><i class="fas fa-dumbbell"></i></div>
            <div>
                <div class="stat-val"><?= (int) $stats['osszes_edzes'] ?></div>
                <div class="stat-lbl"><?= $t['log_stat_total'] ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-2"><i class="fas fa-fire"></i></div>
            <div>
                <div class="stat-val"><?= $streak ?></div>
                <div class="stat-lbl"><?= $t['log_stat_streak'] ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-3"><i class="fas fa-calendar-week"></i></div>
            <div>
                <div class="stat-val"><?= (int) $stats['heti_edzes'] ?></div>
                <div class="stat-lbl"><?= $t['log_stat_week'] ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon si-4"><i class="fas fa-clock"></i></div>
            <div>
                <div class="stat-val"><?= round((int) $stats['osszes_percek'] / 60) ?>h</div>
                <div class="stat-lbl"><?= $t['log_stat_time'] ?></div>
            </div>
        </div>
    </div>

    <!-- FŐ TARTALOM -->
    <div class="main-wrap">

        <!-- BAL: naptár + edzéslista -->
        <div>

            <!-- NAPTÁR -->
            <div class="calendar-card" style="margin-bottom:2rem">
                <div class="cal-header">
                    <div>
                        <div class="cal-month-name" id="calMonthName"></div>
                        <div class="cal-year" id="calYear"></div>
                    </div>
                    <div class="cal-nav">
                        <button id="prevMonth"><i class="fas fa-chevron-left"></i></button>
                        <button id="nextMonth"><i class="fas fa-chevron-right"></i></button>
                    </div>
                </div>
                <div class="cal-body">
                    <div class="cal-weekdays">
                        <span><?= $t['weekday_short_monday'] ?></span><span><?= $t['weekday_short_tuesday'] ?></span><span><?= $t['weekday_short_wednesday'] ?></span>
                        <span><?= $t['weekday_short_thursday'] ?></span><span><?= $t['weekday_short_friday'] ?></span><span><?= $t['weekday_short_saturday'] ?></span><span><?= $t['weekday_short_sunday'] ?></span>
                    </div>
                    <div class="cal-grid" id="calGrid"></div>
                </div>
                <div class="cal-footer">
                    <div class="cal-legend">
                        <div class="legend-dot active"></div> <?= $t['log_cal_worked'] ?>
                    </div>
                    <div class="cal-legend">
                        <div class="legend-dot today"></div> <?= $t['log_cal_today'] ?>
                    </div>
                    <div class="cal-stat">
                        <strong id="monthWorkoutCount">0</strong> <?= $t['log_cal_month_workouts'] ?>
                    </div>
                </div>
            </div>

            <!-- EDZÉSLISTA -->
            <div class="log-section">
                <div class="log-header">
                    <h2><?= $t['log_list_title'] ?></h2>
                    <span><?= count($edzesek) ?> <?= $t['log_list_count'] ?></span>
                </div>

                <?php if (empty($edzesek)): ?>
                    <div class="empty-state">
                        <!--                    <i class="fas fa-dumbbell"></i>-->
                        <h3><?= $t['log_empty_title'] ?></h3>
                        <p><?= $t['log_empty_desc'] ?></p>
                        <a href="/Allamvizsga_fo_projekt_php/Edzesnaplo/uj_edzes.php"><i class="fas fa-plus"></i> <?= $t['log_empty_btn'] ?></a>
                    </div>
                <?php else: ?>

                    <?php
                    // Hónapok szerint csoportosítjuk az edzéseket
                    $csoportok = [];
                    foreach ($edzesek as $e) {
                        $dt = new DateTime($e['datum']);
                        $key = $dt->format('Y-m'); // pl. "2026-02"
                        $csoportok[$key][] = $e;
                    }
                    ?>

                    <?php foreach ($csoportok as $honapKey => $lista): ?>
                        <?php
                        $dt = new DateTime($honapKey . '-01');
                        $honap = $honapNevek[(int) $dt->format('n')];
                        $ev = $dt->format('Y');
                        ?>

                        <div class="log-month-divider">
                            <span><?= $honap ?>         <?= $ev ?></span>
                        </div>

                        <div class="log-grid" style="margin-bottom:1rem">
                            <?php foreach ($lista as $e):
                                $dt = new DateTime($e['datum']);
                                $nap = $dt->format('d');
                                $hon = $honapRovid[(int) $dt->format('n')];
                                $css = $tipusCSSMap[$e['tipus']][0] ?? 't-egyeb';
                                ?>
                                <div class="log-card <?= $css ?>">
                                    <div class="lc-top">
                                        <div class="lc-date-block">
                                            <div class="lc-day"><?= $nap ?></div>
                                            <div class="lc-month"><?= $hon ?></div>
                                        </div>
                                    </div>
                                    <div class="lc-tipus"><?= htmlspecialchars($tr_types[$e['tipus']] ?? $e['tipus']) ?></div>
                                    <div class="lc-meta">
                                        <?php if ($e['idotartam_perc'] > 0): ?>
                                            <span class="lc-meta-item">
                                                <i class="fas fa-clock"></i> <?= $e['idotartam_perc'] ?> <?= $t['log_min'] ?>
                                            </span>
                                        <?php endif; ?>
                                        <?php if (!empty($e['intenzitas'])): ?>
                                            <span class="lc-meta-item">
                                                <i class="fas fa-bolt"></i> <?= $e['intenzitas'] ?>/10
                                            </span>
                                        <?php endif; ?>
                                    </div>
                                    <?php if (!empty($e['megjegyzes'])): ?>
                                        <div class="lc-note">
                                            <i class="fas fa-comment"></i>
                                            <?= htmlspecialchars(mb_substr($e['megjegyzes'], 0, 40)) ?>...
                                        </div>
                                    <?php endif; ?>
                                    <a href="/Allamvizsga_fo_projekt_php/Edzesnaplo/Torles.php?id=<?= $e['id'] ?>"
                                        class="btn-delete" onclick="return confirm('<?= $t['log_del_confirm'] ?>')">
                                        <i class="fas fa-trash"></i> <?= $t['log_btn_delete'] ?>
                                    </a>
                                </div>
                            <?php endforeach; ?>

                            <a href="/Allamvizsga_fo_projekt_php/Edzesnaplo/uj_edzes.php" class="log-card-empty">
                                <i class="fas fa-plus"></i>
                                <span><?= $t['log_new_workout'] ?></span>
                            </a>
                        </div>

                    <?php endforeach; ?>

                <?php endif; ?>
            </div>
        </div>

    </div>
    </div>

    <script>
        // NAPTÁR
        // $datumokJson egy JSON tömb, pl. ["2026-02-28","2026-02-27",...]
        const workedOutDates = new Set(<?= $datumokJson ?>);

        const MONTHS = ["<?= $honapNevek[1] ?>", "<?= $honapNevek[2] ?>", "<?= $honapNevek[3] ?>", "<?= $honapNevek[4] ?>", "<?= $honapNevek[5] ?>", "<?= $honapNevek[6] ?>", "<?= $honapNevek[7] ?>", "<?= $honapNevek[8] ?>", "<?= $honapNevek[9] ?>", "<?= $honapNevek[10] ?>", "<?= $honapNevek[11] ?>", "<?= $honapNevek[12] ?>"];

        const now = new Date();
        let currentYear = now.getFullYear();
        let currentMonth = now.getMonth();

        // Dátum formázó segédfüggvény
        function pad(n) { return String(n).padStart(2, '0'); }

        // Naptár újrarajzolása az aktuális hónap alapján
        function renderCalendar() {
            const grid = document.getElementById('calGrid');
            const mName = document.getElementById('calMonthName');
            const yearEl = document.getElementById('calYear');
            const countEl = document.getElementById('monthWorkoutCount');

            mName.textContent = MONTHS[currentMonth];
            yearEl.textContent = currentYear;
            grid.innerHTML = '';

            const firstDay = new Date(currentYear, currentMonth, 1);
            let startOffset = firstDay.getDay();
            startOffset = startOffset === 0 ? 6 : startOffset - 1;

            const daysInMonth = new Date(currentYear, currentMonth + 1, 0).getDate();

            const today = new Date();
            const todayStr = `${today.getFullYear()}-${pad(today.getMonth() + 1)}-${pad(today.getDate())}`;

            // Hónap első napja előtti üres cellák kitöltése
            for (let i = 0; i < startOffset; i++) {
                const e = document.createElement('div');
                e.className = 'cal-day empty';
                grid.appendChild(e);
            }

            // Napok cellájának generálása, edzett/mai nap kiemelésével
            let monthCount = 0;
            for (let d = 1; d <= daysInMonth; d++) {
                const dateStr = `${currentYear}-${pad(currentMonth + 1)}-${pad(d)}`;
                const dayOfWeek = new Date(currentYear, currentMonth, d).getDay();
                const isSunday = dayOfWeek === 0;
                const isToday = dateStr === todayStr;
                const isWorked = workedOutDates.has(dateStr);

                if (isWorked) monthCount++;

                const cell = document.createElement('div');
                cell.className = 'cal-day'
                    + (isWorked ? ' worked-out' : '')
                    + (isToday ? ' today' : '')
                    + (isSunday ? ' sunday' : '');
                cell.dataset.date = dateStr;
                cell.innerHTML = `<span class="day-num">${d}</span><span class="day-dot"></span>`;

                // Kattintásra átirányítás új edzés felviteléhez
                cell.addEventListener('click', () => {
                    if (!isWorked) {
                        window.location.href = `/Allamvizsga_fo_projekt_php/Edzesnaplo/uj_edzes.php?datum=${dateStr}`;
                    }
                });

                grid.appendChild(cell);
            }

            countEl.textContent = monthCount;
        }

        // Hónap léptető gombok kezelése
        document.getElementById('prevMonth').addEventListener('click', () => {
            currentMonth--;
            if (currentMonth < 0) { currentMonth = 11; currentYear--; }
            renderCalendar();
        });
        document.getElementById('nextMonth').addEventListener('click', () => {
            currentMonth++;
            if (currentMonth > 11) { currentMonth = 0; currentYear++; }
            renderCalendar();
        });

        renderCalendar();
    </script>

    <!-- ÉRTESÍTÉS RENDSZER -->
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <script>
        // Segédfüggvény: szép, stílusos toast megjelenítése
        function mutatToast(szoveg, szin1, szin2) {
            Toastify({
                text: szoveg,
                duration: 7000,
                gravity: 'bottom',
                position: 'right',
                stopOnFocus: true,
                close: true,
                style: {
                    background: 'linear-gradient(135deg, ' + szin1 + ', ' + szin2 + ')',
                    borderRadius: '12px',
                    fontFamily: 'Outfit, sans-serif',
                    fontSize: '0.88rem',
                    fontWeight: '600',
                    boxShadow: '0 8px 32px rgba(0,0,0,0.2)',
                    padding: '14px 20px',
                    maxWidth: '340px'
                }
            }).showToast();
        }

        // Polling: 10 másodpercenként ellenőrzi az esedékes értesítéseket.
        function ertesitesPoll() {
            fetch('/Allamvizsga_fo_projekt_php/Edzesnaplo/get_notifications.php')
                .then(r => r.json())
                .then(data => {
                    if (data.messages && data.messages.length > 0) {
                        data.messages.forEach((msg, i) => {
                            setTimeout(() => {
                                const isEmlekezeto = msg.message.includes('Emlékeztető') || msg.message.includes('🏋');
                                if (isEmlekezeto) {
                                    mutatToast(msg.message, '#7c3aed', '#2563eb');
                                } else {
                                    mutatToast(msg.message, '#059669', '#10b981');
                                }
                            }, i * 800);
                        });
                    }
                })
                .catch(err => console.warn('Értesítés lekérdezési hiba:', err));
        }

        ertesitesPoll();
        setInterval(ertesitesPoll, 10000);
    </script>

    <?php include '../includes/footer.php'; ?>
</body>

</html>
