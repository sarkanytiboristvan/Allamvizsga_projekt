<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /Allamvizsga_fo_projekt_php/auth/Login.php');
    exit;
}

// config.php tartalmazza a $pdo kapcsolatot
include '../includes/config.php';
include '../includes/header.php';

// PHP FELDOLGOZÁS – POST beküldéskor fut le
$success = false;
$error   = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // 1. Adatok kinyerése
    $user_id     = $_SESSION['user_id'];
    $tipus       = trim($_POST['tipus']       ?? '');
    $datum       = trim($_POST['datum']       ?? '');
    $idotartam   = (int)($_POST['idotartam']  ?? 0);
    $intenzitas  = (int)($_POST['intenzitas'] ?? 5);
    $bemelegites = isset($_POST['bemelegites']) ? 1 : 0;
    $lehutes     = isset($_POST['lehutes'])     ? 1 : 0;
    $megjegyzes  = trim($_POST['megjegyzes']  ?? '');

    // 2. Validálás
    if (empty($tipus)) {
        $error = $t['log_new_err_type'];
    } elseif (empty($datum)) {
        $error = $t['log_new_err_date'];
    } elseif ($idotartam < 1 || $idotartam > 600) {
        $error = $t['log_new_err_dur'];
    } else {

        // 3. Mentés az adatbázisba
        try {
            $stmt = $pdo->prepare("
                INSERT INTO edzesek
                    (user_id, datum, tipus, idotartam_perc, intenzitas, bemelegites, lehutes, megjegyzes)
                VALUES
                    (:user_id, :datum, :tipus, :idotartam, :intenzitas, :bemelegites, :lehutes, :megjegyzes)
            ");

            $stmt->execute([
                    ':user_id'     => $user_id,
                    ':datum'       => $datum,
                    ':tipus'       => $tipus,
                    ':idotartam'   => $idotartam,
                    ':intenzitas'  => $intenzitas,
                    ':bemelegites' => $bemelegites,
                    ':lehutes'     => $lehutes,
                    ':megjegyzes'  => $megjegyzes,
            ]);

            $success = true;

            // Ha jövőbeli edzés, beütemezünk egy emlékeztetőt.
            $ma = new DateTime();
            $ma->setTime(0, 0, 0);

            $edzesNap = new DateTime($datum);
            $edzesNap->setTime(0, 0, 0);

            if ($edzesNap > $ma) {
                $emlekeztetoIdo = new DateTime($datum);
                $emlekeztetoIdo->setTime(8, 0, 0);
                $showAfter = $emlekeztetoIdo->format('Y-m-d H:i:s');

                $uzenetEmlek = sprintf($t['log_new_remind_msg'], $tipus);
                $emStmt = $pdo->prepare("
                    INSERT INTO notifications (user_id, message, icon, show_after)
                    VALUES (?, ?, '🏋️', ?)
                ");
                $emStmt->execute([$user_id, $uzenetEmlek, $showAfter]);
            }

        } catch (PDOException $e) {
            error_log('Edzés mentési hiba: ' . $e->getMessage());
            $error = $t['log_new_err_db'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $t['log_new_page_title'] ?></title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/Allamvizsga_fo_projekt_php/Edzesnaplo/edzesnaplo.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <style>
        .form-page {
            max-width: 680px;
            margin: 80px auto;
            padding: 3rem 2rem 5rem;
        }

        .back-link {
            display: inline-flex;
            align-items: center;
            gap: .5rem;
            font-size: .85rem;
            font-weight: 600;
            color: var(--primary-purple);
            text-decoration: none;
            margin-bottom: 2rem;
            transition: opacity .2s;
        }
        .back-link span {
            background: var(--gradient-2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .back-link:hover { opacity: .75; }

        .form-title { font-size: 2rem; font-weight: 800; background: var(--gradient-2); -webkit-background-clip: text; -webkit-text-fill-color: transparent; letter-spacing: -.4px; margin-bottom: .4rem; }
        .form-title em { font-style: normal; }
        .form-subtitle { font-size: .9rem; color: var(--ink-muted); margin-bottom: 2.5rem; }

        .alert {
            border-radius: var(--r-md);
            padding: .9rem 1.2rem;
            font-size: .88rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: .6rem;
            margin-bottom: 1.5rem;
        }
        .alert-success { background: #d1fae5; color: #065f46; border: 1px solid #6ee7b7; }
        .alert-error   { background: #fee2e2; color: #991b1b; border: 1px solid #fca5a5; }
        .alert a       { color: inherit; margin-left: .5rem; }

        /* Űrlapkártya */
        .form-card { background: #fff; border-radius: var(--r-xl); box-shadow: var(--shadow-lg); overflow: hidden; }

        /* Típusválasztó sáv a tetején */
        .type-selector { background: var(--gradient-3); padding: 1.8rem 2rem; }
        .type-selector-label {
            font-size: .73rem; font-weight: 700; letter-spacing: 1px;
            text-transform: uppercase; color: rgba(255,255,255,.55); margin-bottom: 1rem;
        }
        .type-options { display: grid; grid-template-columns: repeat(4, 1fr); gap: .6rem; }

        .type-btn {
            background: rgba(255,255,255,.08);
            border: 1.5px solid rgba(255,255,255,.15);
            border-radius: var(--r-md);
            padding: .75rem .4rem;
            color: rgba(255,255,255,.7);
            font-family: 'Outfit', sans-serif;
            font-size: .72rem; font-weight: 600;
            text-align: center; cursor: pointer;
            transition: all .18s;
            display: flex; flex-direction: column; align-items: center; gap: .35rem;
        }
        .type-btn i { font-size: 1.1rem; }
        .type-btn:hover { background: rgba(255,255,255,.18); border-color: rgba(255,255,255,.4); color: #fff; }
        .type-btn.active { background: rgba(255,255,255,.22); border-color: #fff; color: #fff; box-shadow: 0 4px 16px rgba(0,0,0,.2); }

        /* Mezők */
        .form-body { padding: 2rem; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 1.2rem; margin-bottom: 1.2rem; }
        .form-row.full { grid-template-columns: 1fr; }
        .form-group { display: flex; flex-direction: column; gap: .45rem; }
        .form-label { font-size: .78rem; font-weight: 700; color: var(--ink-soft); }
        .form-label .req { color: var(--primary-purple); }

        .form-input, .form-select, .form-textarea {
            font-family: 'Outfit', sans-serif; font-size: .9rem; color: var(--ink);
            background: var(--surface); border: 1.5px solid var(--border);
            border-radius: var(--r-md); padding: .75rem 1rem;
            outline: none; width: 100%;
            transition: border-color .2s, box-shadow .2s, background .2s;
        }
        .form-input:focus, .form-select:focus, .form-textarea:focus {
            border-color: var(--primary-purple);
            background: #fff;
            box-shadow: 0 0 0 3px rgba(124,58,237,.1);
        }
        .form-input::placeholder, .form-textarea::placeholder { color: #c0b8d8; }
        .form-input.error, .form-select.error { border-color: #ef4444; }
        .field-error { font-size: .74rem; color: #ef4444; display: none; margin-top: .1rem; }

        .form-textarea { resize: vertical; min-height: 100px; line-height: 1.5; }

        /* <?= $t['log_new_int_label'] ?> csúszka */
        .intensity-labels { display: flex; justify-content: space-between; font-size: .72rem; color: var(--ink-muted); margin-bottom: .5rem; }
        .intensity-slider {
            -webkit-appearance: none; appearance: none;
            width: 100%; height: 6px; border-radius: 100px;
            background: linear-gradient(to right, var(--primary-blue), var(--primary-purple));
            outline: none; cursor: pointer;
        }
        .intensity-slider::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 22px; height: 22px; border-radius: 50%;
            background: #fff; border: 3px solid var(--primary-purple);
            box-shadow: 0 2px 8px rgba(124,58,237,.3); cursor: pointer;
            transition: transform .15s;
        }
        .intensity-slider::-webkit-slider-thumb:hover { transform: scale(1.2); }
        .intensity-value { text-align: center; font-size: .88rem; font-weight: 700; color: var(--primary-purple); margin-top: .5rem; }

        /* Kapszula jelölőnégyzetek */
        .check-group { display: flex; flex-wrap: wrap; gap: .6rem; margin-top: .2rem; }
        .check-pill {
            display: flex; align-items: center; gap: .4rem;
            background: var(--surface); border: 1.5px solid var(--border);
            border-radius: 100px; padding: .45rem .9rem;
            font-size: .8rem; font-weight: 600; color: var(--ink-soft);
            cursor: pointer; transition: all .18s; user-select: none;
        }
        .check-pill input { display: none; }
        .check-pill:hover { border-color: var(--primary-purple); color: var(--primary-purple); }
        .check-pill.checked { background: var(--violet-lt); border-color: var(--primary-purple); color: var(--primary-purple); }

        .form-divider { height: 1px; background: var(--border); margin: 1.5rem 0; }

        /* Gombok */
        .form-footer { padding: 0 2rem 2rem; display: flex; gap: 1rem; align-items: center; }
        .btn-submit {
            flex: 1;
            background: var(--gradient-2); color: #fff;
            font-family: 'Outfit', sans-serif; font-size: 1rem; font-weight: 700;
            padding: .9rem 2rem; border-radius: var(--r-md); border: none;
            cursor: pointer; display: flex; align-items: center; justify-content: center; gap: .6rem;
            transition: opacity .2s, transform .2s;
            box-shadow: 0 6px 24px rgba(37,99,235,.3);
        }
        .btn-submit:hover { opacity: .9; transform: translateY(-2px); }

        .btn-cancel {
            background: var(--surface); color: var(--ink-muted);
            font-family: 'Outfit', sans-serif; font-size: .9rem; font-weight: 600;
            padding: .9rem 1.5rem; border-radius: var(--r-md);
            border: 1.5px solid var(--border); cursor: pointer;
            text-decoration: none; transition: border-color .2s, color .2s;
        }
        .btn-cancel:hover { border-color: var(--ink-muted); color: var(--ink); }

        /* Típus hiba jelzés */
        .type-selector.has-error { outline: 3px solid #ef4444; }
        .type-error-msg { color: #ff6b6b; font-size: .75rem; margin-top: .5rem; display: none; }
        .type-selector.has-error .type-error-msg { display: block; }

        @media (max-width: 600px) {
            .form-page { padding: 1.5rem 1rem 4rem; }
            .type-options { grid-template-columns: repeat(4, 1fr); }
            .type-btn { font-size: .62rem; padding: .55rem .25rem; }
            .form-body { padding: 1.2rem; }
            .form-row { grid-template-columns: 1fr; }
            .form-footer { flex-direction: column; }
            .btn-cancel { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<div class="form-page">

    <a href="/Allamvizsga_fo_projekt_php/Edzesnaplo/Edzesnaplo.php" class="back-link">
        <i class="fas fa-arrow-left"></i> <span><?= $t['log_new_back'] ?></span>
    </a>

    <h1 class="form-title"><?= $t['log_new_h1'] ?></h1>
    <p class="form-subtitle"><?= $t['log_new_sub'] ?></p>



    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fas fa-exclamation-circle"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" id="edzesForm" novalidate class="form-card">

        <!-- TÍPUSVÁLASZTÓ -->
        <div class="type-selector" id="typeSelectorWrap">
            <div class="type-selector-label">
                <?= $t['log_new_type_label'] ?> <span style="color:#ff6b6b">*</span>
            </div>
            <div class="type-options">
                <?php
                // Az összes típus tömbben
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
                $tipusok = [
                        'Erőedzés'               => 'fa-dumbbell',
                        'Kardió'                 => 'fa-heart-pulse',
                        'Futás'                  => 'fa-shoe-prints',
                        'Funkcionális edzés'     => 'fa-fire',
                        'Testsúlyos edzés'       => 'fa-person-running',
                        'Stretching / Mobilitás' => 'fa-person-rays',
                        'Küzdősport'             => 'fa-hand-fist',
                        'Egyéb'                  => 'fa-ellipsis',
                ];
                $kivalasztott = $_POST['tipus'] ?? '';
                foreach ($tipusok as $nev => $ikon):
                    $active = ($kivalasztott === $nev) ? 'active' : '';
                    ?>
                    <button type="button" class="type-btn <?= $active ?>"
                            data-tipus="<?= htmlspecialchars($nev) ?>">
                        <i class="fas <?= $ikon ?>"></i>
                        <?= htmlspecialchars($tr_types[$nev] ?? $nev) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="type-error-msg"><i class="fas fa-exclamation-circle"></i> <?= $t['log_new_type_req'] ?></div>
            <!-- Rejtett input – JS tölti be a kiválasztott értéket -->
            <input type="hidden" name="tipus" id="tipus-hidden"
                   value="<?= htmlspecialchars($kivalasztott) ?>">
        </div>

        <div class="form-body">

            <!-- DÁTUM + IDŐTARTAM -->
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="datum">
                        <?= $t['log_new_date_label'] ?> <span class="req">*</span>
                    </label>
                    <input type="date" name="datum" id="datum" class="form-input"
                           value="<?= htmlspecialchars($_POST['datum'] ?? $_GET['datum'] ?? '') ?>"
                           required>
                    <span class="field-error" id="datum-error"><?= $t['log_new_date_req'] ?></span>
                </div>

                <div class="form-group">
                    <label class="form-label" for="idotartam">
                        <?= $t['log_new_dur_label'] ?> <span class="req">*</span>
                    </label>
                    <input type="number" name="idotartam" id="idotartam" class="form-input"
                           placeholder="<?= $t['log_new_dur_ph'] ?>" min="1" max="600"
                           value="<?= htmlspecialchars($_POST['idotartam'] ?? '') ?>"
                           required>
                    <span class="field-error" id="idotartam-error"><?= $t['log_new_dur_req'] ?></span>
                </div>
            </div>

            <!-- INTENZITÁS -->
            <div class="form-row full">
                <div class="form-group">
                    <label class="form-label"><?= $t['log_new_int_label'] ?></label>
                    <div class="intensity-labels">
                        <span><i class="fas fa-feather"></i> <?= $t['log_new_int_easy'] ?></span>
                        <span><i class="fas fa-bolt"></i> <?= $t['log_new_int_mid'] ?></span>
                        <span><i class="fas fa-fire-flame-curved"></i> <?= $t['log_new_int_max'] ?></span>
                    </div>
                    <input type="range" name="intenzitas" id="intenzitas"
                           class="intensity-slider" min="1" max="10" step="1"
                           value="<?= htmlspecialchars($_POST['intenzitas'] ?? '5') ?>">
                    <div class="intensity-value" id="intenzitas-val">5 / 10</div>
                </div>
            </div>

            <div class="form-divider"></div>

            <!-- BEMELEGÍTÉS / LEHŰTÉS -->
            <div class="form-row full">
                <div class="form-group">
                    <label class="form-label"><?= $t['log_new_extra_label'] ?></label>
                    <div class="check-group">
                        <label class="check-pill <?= isset($_POST['bemelegites']) ? 'checked' : '' ?>">
                            <input type="checkbox" name="bemelegites" value="1"
                                    <?= isset($_POST['bemelegites']) ? 'checked' : '' ?>>
                            <i class="fas fa-temperature-high"></i> <?= $t['log_new_warmup'] ?>
                        </label>
                        <label class="check-pill <?= isset($_POST['lehutes']) ? 'checked' : '' ?>">
                            <input type="checkbox" name="lehutes" value="1"
                                    <?= isset($_POST['lehutes']) ? 'checked' : '' ?>>
                            <i class="fas fa-snowflake"></i> <?= $t['log_new_cooldown'] ?>
                        </label>
                    </div>
                </div>
            </div>

            <!-- MEGJEGYZÉS -->
            <div class="form-row full">
                <div class="form-group">
                    <label class="form-label" for="megjegyzes"><?= $t['log_new_note_label'] ?></label>
                    <textarea name="megjegyzes" id="megjegyzes" class="form-textarea"
                              placeholder="<?= $t['log_new_note_ph'] ?>"
                              maxlength="500"><?= htmlspecialchars($_POST['megjegyzes'] ?? '') ?></textarea>
                </div>
            </div>

        </div>

        <div class="form-footer">
            <button type="submit" class="btn-submit">
                <i class="fas fa-check"></i> <?= $t['log_new_btn_save'] ?>
            </button>
            <a href="/Allamvizsga_fo_projekt_php/Edzesnaplo/Edzesnaplo.php" class="btn-cancel"><?= $t['log_new_btn_cancel'] ?></a>
        </div>

    </form>
</div>

<script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
<script>
    // ÉRTESÍTÉS RENDSZER

    // Segédfüggvény: Toast megjelenítés
    function mutatToast(szoveg, szin1, szin2) {
        Toastify({
            text: szoveg,
            duration: 6000,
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
                boxShadow: '0 8px 32px rgba(0,0,0,0.18)',
                padding: '14px 20px'
            }
        }).showToast();
    }

    // 1. Ha épp most mentettük el az edzést → azonnal mutassuk a sikeres toast-ot
    <?php if ($success): ?>
    window.addEventListener('DOMContentLoaded', () => {
        mutatToast(
            "<?= $t['log_new_toast_ok'] ?>",
            '#059669', '#10b981'
        );
        <?php
        $edzesNapCheck = new DateTime($datum ?? 'today');
        $maCheck = new DateTime();
        $maCheck->setTime(0,0,0);
        $edzesNapCheck->setTime(0,0,0);
        if ($edzesNapCheck > $maCheck):
            $datumForJavascript = (new DateTime($datum))->format('Y. m. d.');
        ?>
        setTimeout(() => {
            mutatToast(
                `<?= sprintf($t['log_new_toast_remind'], $datumForJavascript) ?>`,
                '#7c3aed', '#2563eb'
            );
        }, 1500);
        <?php endif; ?>
    });
    <?php endif; ?>

    // 2. Polling: 10 másodpercenként ellenőrzi van-e új értesítés (emlékeztetők)
    setInterval(() => {
        fetch('/Allamvizsga_fo_projekt_php/Edzesnaplo/get_notifications.php')
            .then(r => r.json())
            .then(data => {
                if (data.messages && data.messages.length > 0) {
                    data.messages.forEach(msg => {
                        mutatToast(msg.message, '#7c3aed', '#2563eb');
                    });
                }
            })
            .catch(err => console.warn('Értesítés lekérdezési hiba:', err));
    }, 10000);
</script>

<script>
    // 1. Mai dátum alapértelmezetten
    const datumInput = document.getElementById('datum');
    if (!datumInput.value) {
        const ma  = new Date();
        const ev  = ma.getFullYear();
        const ho  = String(ma.getMonth() + 1).padStart(2, '0');
        const nap = String(ma.getDate()).padStart(2, '0');
        datumInput.value = `${ev}-${ho}-${nap}`;
    }

    // 2. Típusgombok kezelése
    const typeBtns      = document.querySelectorAll('.type-btn');
    const tipusInput    = document.getElementById('tipus-hidden');
    const typeWrap      = document.getElementById('typeSelectorWrap');

    typeBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            typeBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');
            tipusInput.value = btn.dataset.tipus;
            // Hiba eltüntetése ha választottak
            typeWrap.classList.remove('has-error');
        });
    });

    // 3. <?= $t['log_new_int_label'] ?> csúszka – élő érték frissítés
    const slider   = document.getElementById('intenzitas');
    const valLabel = document.getElementById('intenzitas-val');

    function updateSlider() {
        valLabel.textContent = `${slider.value} / 10`;
    }
    slider.addEventListener('input', updateSlider);
    updateSlider(); // első betöltéskor is fusson le

    // 4. Checkbox pill-ek vizuális frissítés
    document.querySelectorAll('.check-pill').forEach(pill => {
        pill.querySelector('input').addEventListener('change', function() {
            pill.classList.toggle('checked', this.checked);
        });
    });

    // 5. Űrlap validálása beküldés előtt
    document.getElementById('edzesForm').addEventListener('submit', function(e) {
        let valid = true;

        // Típus ellenőrzés
        if (!tipusInput.value) {
            e.preventDefault();
            typeWrap.classList.add('has-error');
            typeWrap.scrollIntoView({ behavior: 'smooth', block: 'center' });
            valid = false;
        }

        // Időtartam ellenőrzés
        const ido = parseInt(document.getElementById('idotartam').value);
        const idoInput = document.getElementById('idotartam');
        if (!ido || ido < 1 || ido > 600) {
            e.preventDefault();
            idoInput.classList.add('error');
            document.getElementById('idotartam-error').style.display = 'block';
            valid = false;
        } else {
            idoInput.classList.remove('error');
            document.getElementById('idotartam-error').style.display = 'none';
        }

        return valid;
    });
</script>

</body>
</html>
