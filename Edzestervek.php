<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /Allamvizsga_fo_projekt_php/auth/Login.php');
    exit;
}

include 'includes/header.php';
?>

    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #2563eb;
            --dark-blue: #173aaf;
            --light-blue: #60a5fa;
            --primary-purple: #7c3aed;
            --dark-purple: #5b21b6;
            --light-purple: #a78bfa;
            --gradient-2: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            --gradient-3: linear-gradient(135deg, #1800ad 0%, #5b21b6 100%);
            --text-dark: #1f2937;
            --muted: #6b7280;
            --border: #e5e7eb;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body {
            font-family: 'Roboto', sans-serif;
            background: #fff;
            color: var(--text-dark);
            line-height: 1.8;
            font-size: 1rem;
        }

        /* Fő szakasz */
        .hero-section {
            margin: 100px auto 0;
            width: 100%;
            min-height: 30vh;
            padding: 60px 20px;
            text-align: center;
            background: var(--gradient-3);
            box-shadow: 0 10px 30px rgba(91,33,182,0.3);
            display: flex; flex-direction: column;
            align-items: center; justify-content: center;
        }
        .hero-section h1 {
            font-size: 3rem; color: #fff; font-weight: 700;
            text-shadow: 2px 2px 4px rgba(0,0,0,.2); margin-bottom: 14px;
        }
        .hero-section p { font-size: 1.2rem; color: #fff; max-width: 700px; opacity: .95; }

        /* Fő tartalomkeret */
        .container { max-width: 1100px; margin: 0 auto; padding: 50px 40px 80px; }

        /* Szakaszcímek */
        h2.sec {
            font-size: 1.85rem;
            color: var(--dark-purple);
            font-weight: 700;
            margin: 3rem 0 1.2rem;
            padding-bottom: .5rem;
            border-bottom: 3px solid var(--light-purple);
        }

        /* Generátor doboz */
        .generator-box {
            border: 2px solid var(--border);
            border-radius: 16px;
            padding: 2.5rem 2.8rem;
            margin: 2.5rem 0;
            background: #fff;
        }
        .generator-box h3 {
            font-size: 1.4rem;
            color: var(--dark-purple);
            font-weight: 700;
            margin-bottom: .4rem;
            padding-bottom: .6rem;
            border-bottom: 2px solid var(--light-purple);
            display: flex; align-items: center; gap: .7rem;
        }
        .generator-box h3 i { color: var(--primary-purple); }
        .gen-subtitle { color: var(--muted); font-size: .93rem; margin-bottom: 2rem; margin-top: .5rem; }

        /* Lépésjelző */
        .steps-bar {
            display: flex;
            align-items: center;
            gap: 0;
            margin-bottom: 2rem;
            border-bottom: 2px solid var(--border);
            padding-bottom: 0;
        }
        .step-item {
            flex: 1;
            text-align: center;
            padding-bottom: 12px;
            font-size: .82rem;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: .04em;
            text-transform: uppercase;
            border-bottom: 3px solid transparent;
            margin-bottom: -2px;
            transition: all .25s;
            cursor: default;
        }
        .step-item span {
            display: inline-block;
            width: 24px; height: 24px;
            border-radius: 50%;
            background: #f3f4f6;
            border: 2px solid var(--border);
            font-size: .78rem;
            line-height: 20px;
            margin-bottom: 6px;
            transition: all .25s;
        }
        .step-item.active {
            color: var(--primary-purple);
            border-bottom-color: var(--primary-purple);
        }
        .step-item.active span {
            background: var(--primary-purple);
            border-color: var(--primary-purple);
            color: #fff;
        }
        .step-item.done {
            color: var(--dark-blue);
            border-bottom-color: var(--dark-blue);
        }
        .step-item.done span {
            background: var(--dark-blue);
            border-color: var(--dark-blue);
            color: #fff;
        }

        /* Kérdéspanelok */
        .question-panel { display: none; }
        .question-panel.active { display: block; animation: fadeUp .35s ease; }
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }
        .q-label { font-size: .75rem; letter-spacing: .1em; text-transform: uppercase; color: var(--light-purple); font-weight: 700; margin-bottom: 8px; }
        .q-title  { font-size: 1.3rem; font-weight: 700; color: var(--text-dark); margin-bottom: 1.4rem; }

        /* Opciókártyák */
        .options-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(190px, 1fr));
            gap: 12px;
            margin-bottom: 1.8rem;
        }
        .option-card {
            border: 2px solid var(--border);
            border-radius: 12px;
            padding: 18px 16px;
            cursor: pointer;
            transition: border-color .2s, background .2s;
            background: #fafafa;
        }
        .option-card:hover {
            border-color: var(--light-purple);
            background: #fff;
        }
        .option-card.selected {
            border-color: var(--primary-purple);
            background: rgba(124,58,237,.06);
        }
        .option-card.selected::after { /* pipa a cím elemen keresztül */ }
        .opt-icon { font-size: 1.3rem; color: var(--primary-purple); margin-bottom: 8px; }
        .opt-title { font-size: .95rem; font-weight: 700; color: var(--text-dark); margin-bottom: 4px; }
        .opt-desc  { font-size: .78rem; color: var(--muted); line-height: 1.5; }

        /* Csúszka */
        .range-wrap { margin-bottom: 1.8rem; }
        .range-header { display: flex; justify-content: space-between; align-items: baseline; margin-bottom: 10px; }
        .range-header label { font-size: .9rem; color: var(--text-dark); font-weight: 500; }
        .range-val { font-size: 1.4rem; font-weight: 700; color: var(--primary-purple); }
        input[type=range] {
            width: 100%; height: 4px;
            -webkit-appearance: none;
            background: #e5e7eb;
            border-radius: 2px;
            outline: none;
            cursor: pointer;
        }
        input[type=range]::-webkit-slider-thumb {
            -webkit-appearance: none;
            width: 20px; height: 20px;
            background: var(--primary-purple);
            border-radius: 50%;
            cursor: pointer;
            border: 3px solid #fff;
            box-shadow: 0 0 0 2px var(--primary-purple);
        }
        .range-minmax { display: flex; justify-content: space-between; margin-top: 6px; font-size: .72rem; color: var(--muted); }

        /* Navigációs gombok */
        .q-nav { display: flex; gap: 10px; justify-content: flex-end; margin-top: .5rem; }
        .btn-back {
            background: transparent;
            border: 2px solid var(--border);
            color: var(--muted);
            padding: 10px 22px;
            border-radius: 8px;
            font-family: 'Roboto', sans-serif;
            font-size: .88rem; font-weight: 500;
            cursor: pointer;
            transition: border-color .2s, color .2s;
        }
        .btn-back:hover { border-color: var(--primary-purple); color: var(--primary-purple); }
        .btn-next {
            background: var(--gradient-2);
            border: none;
            color: #fff;
            padding: 11px 28px;
            border-radius: 8px;
            font-family: 'Roboto', sans-serif;
            font-size: .88rem; font-weight: 700;
            cursor: pointer;
            transition: opacity .2s, transform .2s;
            display: flex; align-items: center; gap: 7px;
        }
        .btn-next:hover { opacity: .88; transform: translateY(-1px); }
        .btn-next:disabled { opacity: .35; cursor: not-allowed; transform: none; }

        /* Eredménypanel */
        #ez-result { display: none; }
        #ez-result.visible { display: block; animation: fadeUp .4s ease; }

        .result-header {
            background: var(--gradient-3);
            border-radius: 14px;
            padding: 2.2rem 2.5rem;
            margin-bottom: 1.5rem;
            color: #fff;
        }
        .result-tag {
            display: inline-block;
            background: rgba(255,255,255,.18);
            border: 1px solid rgba(255,255,255,.3);
            color: #fff;
            padding: 3px 12px;
            border-radius: 20px;
            font-size: .72rem;
            font-weight: 600;
            letter-spacing: .08em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .result-title { font-size: 2rem; font-weight: 700; color: #fff; margin-bottom: 8px; }
        .result-subtitle { font-size: 1rem; color: rgba(255,255,255,.8); line-height: 1.6; }
        .result-meta { display: flex; gap: 10px; flex-wrap: wrap; margin-top: 1.2rem; }
        .result-chip {
            background: rgba(255,255,255,.15);
            border: 1px solid rgba(255,255,255,.2);
            color: rgba(255,255,255,.9);
            padding: 4px 14px;
            border-radius: 20px;
            font-size: .8rem;
            font-weight: 500;
            display: flex; align-items: center; gap: 6px;
        }

        /* Tudományos megjegyzés */
        .science-note {
            background: rgba(37,99,235,.05);
            border-left: 4px solid var(--primary-blue);
            border-radius: 0 10px 10px 0;
            padding: 1rem 1.4rem;
            margin-bottom: 1.8rem;
            font-size: .9rem;
            line-height: 1.65;
            color: var(--text-dark);
        }
        .science-note strong { color: var(--primary-blue); }

        /* Heti rács */
        .week-grid {
            display: grid;
            grid-template-columns: repeat(7, 1fr);
            gap: 8px;
            margin: 1.5rem 0 2rem;
        }
        .day-cell {
            border: 2px solid var(--border);
            border-radius: 10px;
            padding: 12px 6px;
            text-align: center;
            background: #fafafa;
        }
        .day-cell.training-day {
            border-color: rgba(124,58,237,.35);
            background: rgba(124,58,237,.05);
        }
        .day-cell.rest-day { opacity: .5; }
        .day-name { font-size: .62rem; font-weight: 700; text-transform: uppercase; letter-spacing: .08em; color: var(--muted); margin-bottom: 6px; }
        .day-cell.training-day .day-name { color: var(--primary-purple); }
        .day-icon { font-size: 1rem; color: var(--muted); margin-bottom: 5px; }
        .day-cell.training-day .day-icon { color: var(--primary-purple); }
        .day-type { font-size: .65rem; color: var(--muted); line-height: 1.3; }
        .day-cell.training-day .day-type { color: var(--dark-purple); font-weight: 600; }

        /* Edzéskártyák */
        .workouts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 16px;
            margin-bottom: 1.5rem;
        }
        .workout-card {
            border: 2px solid var(--border);
            border-radius: 12px;
            overflow: hidden;
            background: #fff;
        }
        .workout-card-head {
            background: var(--gradient-2);
            padding: 14px 18px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .workout-card-title { font-size: .85rem; font-weight: 700; color: #fff; letter-spacing: .05em; }
        .workout-card-day {
            background: rgba(255,255,255,.2);
            color: #fff;
            padding: 2px 9px;
            border-radius: 6px;
            font-size: .7rem; font-weight: 600;
            text-transform: uppercase; letter-spacing: .06em;
        }
        .workout-card-body { padding: 16px 18px; }
        .exercise-row {
            display: flex; align-items: center; justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f3f4f6;
        }
        .exercise-row:last-child { border-bottom: none; padding-bottom: 0; }
        .ex-name { font-size: .88rem; color: var(--text-dark); }
        .ex-sets {
            background: rgba(124,58,237,.1);
            color: var(--primary-purple);
            padding: 2px 9px;
            border-radius: 6px;
            font-size: .76rem; font-weight: 700;
            white-space: nowrap;
        }

        .btn-reset {
            background: transparent;
            border: 2px solid var(--border);
            color: var(--muted);
            padding: 9px 22px;
            border-radius: 8px;
            font-family: 'Roboto', sans-serif;
            font-size: .85rem; font-weight: 500;
            cursor: pointer;
            transition: border-color .2s, color .2s;
            display: flex; align-items: center; gap: 7px;
            margin-top: 1rem;
        }
        .btn-reset:hover { border-color: var(--primary-purple); color: var(--primary-purple); }

        /* Ismert programok */
        .programs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(310px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        .program-card {
            border: 2px solid var(--border);
            border-radius: 14px;
            padding: 1.8rem 2rem;
            background: #fff;
            transition: border-color .25s, box-shadow .25s;
        }
        .program-card:hover {
            border-color: var(--light-purple);
            box-shadow: 0 4px 20px rgba(124,58,237,.1);
        }
        .prog-icon { font-size: 1.5rem; color: var(--primary-purple); margin-bottom: 12px; display: block; }
        .prog-name {
            font-size: 1.2rem;
            font-weight: 700;
            color: var(--text-dark);
            margin-bottom: 4px;
        }
        .prog-author {
            font-size: .78rem;
            color: var(--primary-purple);
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            margin-bottom: 12px;
        }
        .prog-desc { font-size: .88rem; color: var(--muted); line-height: 1.7; margin-bottom: 16px; }
        .prog-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 16px; }
        .prog-tag {
            background: rgba(124,58,237,.08);
            color: var(--primary-purple);
            border: 1px solid rgba(124,58,237,.2);
            padding: 2px 10px;
            border-radius: 20px;
            font-size: .72rem; font-weight: 600;
        }
        .prog-facts {
            display: grid; grid-template-columns: 1fr 1fr;
            gap: 8px; margin-bottom: 18px;
        }
        .prog-fact {
            background: #f8f8f8;
            border-radius: 8px;
            padding: 8px 12px;
        }
        .prog-fact-label { font-size: .62rem; text-transform: uppercase; letter-spacing: .07em; color: var(--muted); margin-bottom: 2px; }
        .prog-fact-val { font-size: .88rem; font-weight: 700; color: var(--text-dark); }
        .prog-link {
            display: inline-flex; align-items: center; gap: 6px;
            color: var(--primary-blue);
            text-decoration: none;
            font-size: .85rem; font-weight: 600;
            transition: color .2s, gap .2s;
        }
        .prog-link:hover { color: var(--primary-purple); gap: 10px; }
        .prog-articles {
            border-top: 1px solid var(--border);
            margin-top: 16px;
            padding-top: 14px;
        }
        .prog-articles-title {
            font-size: .7rem;
            text-transform: uppercase;
            letter-spacing: .08em;
            color: var(--muted);
            font-weight: 700;
            margin-bottom: 8px;
        }
        .prog-article-link {
            display: flex;
            align-items: flex-start;
            gap: 8px;
            color: var(--text-dark);
            text-decoration: none;
            font-size: .82rem;
            line-height: 1.45;
            padding: 5px 0;
            transition: color .2s, transform .2s;
        }
        .prog-article-link i {
            color: var(--primary-purple);
            font-size: .76rem;
            margin-top: 4px;
            flex-shrink: 0;
        }
        .prog-article-link:hover {
            color: var(--primary-purple);
            transform: translateX(3px);
        }

        /* Reszponzív */
        @media (max-width: 768px) {
            .hero-section { margin-top: 120px; }
            .hero-section h1 { font-size: 2rem; }
            .container { padding: 30px 18px 60px; }
            .generator-box { padding: 1.5rem 1.2rem; }
            .week-grid { grid-template-columns: repeat(4, 1fr); }
            .programs-grid { grid-template-columns: 1fr; }
            .workouts-grid { grid-template-columns: 1fr; }
            .options-grid { grid-template-columns: 1fr 1fr; }
        }
    </style>

    <!-- Fő szakasz -->
    <div class="hero-section">
        <h1><?= $t['eg_hero_title'] ?></h1>
        <p><?= $t['eg_hero_desc'] ?></p>
    </div>

    <div class="container">

        <!-- Generátor -->
        <h2 class="sec"><i class="fas fa-dumbbell" style="color:var(--primary-purple);margin-right:.5rem"></i><?= $t['eg_sec1_title'] ?></h2>
        <p class="prose" style="color:var(--muted);font-size:.95rem;margin-bottom:1.5rem;"><?= $t['eg_sec1_desc'] ?></p>

        <div class="generator-box">

            <!-- Lépéssáv -->
            <div class="steps-bar">
                <div class="step-item active" id="step-0"><span>1</span><br><?= $t['eg_step1'] ?></div>
                <div class="step-item" id="step-1"><span>2</span><br><?= $t['eg_step2'] ?></div>
                <div class="step-item" id="step-2"><span>3</span><br><?= $t['eg_step3'] ?></div>
                <div class="step-item" id="step-3"><span>4</span><br><?= $t['eg_step4'] ?></div>
            </div>

            <!-- Q1: Szint -->
            <div class="question-panel active" id="qpanel-0">
                <div class="q-label"><?= $t['eg_q1_label'] ?></div>
                <div class="q-title"><?= $t['eg_q1_title'] ?></div>
                <div class="options-grid">
                    <div class="option-card" onclick="selectOption(this,'level','beginner')">
                        <div class="opt-icon"><i class="fas fa-seedling"></i></div>
                        <div class="opt-title"><?= $t['eg_level_beg'] ?></div>
                        <div class="opt-desc"><?= $t['eg_level_beg_desc'] ?></div>
                    </div>
                    <div class="option-card" onclick="selectOption(this,'level','intermediate')">
                        <div class="opt-icon"><i class="fas fa-bolt"></i></div>
                        <div class="opt-title"><?= $t['eg_level_int'] ?></div>
                        <div class="opt-desc"><?= $t['eg_level_int_desc'] ?></div>
                    </div>
                    <div class="option-card" onclick="selectOption(this,'level','advanced')">
                        <div class="opt-icon"><i class="fas fa-fire"></i></div>
                        <div class="opt-title"><?= $t['eg_level_adv'] ?></div>
                        <div class="opt-desc"><?= $t['eg_level_adv_desc'] ?></div>
                    </div>
                </div>
                <div class="q-nav">
                    <button class="btn-next" id="btn-q0" onclick="nextStep(0)" disabled><?= $t['eg_btn_next'] ?> <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Q2: Cél -->
            <div class="question-panel" id="qpanel-1">
                <div class="q-label"><?= $t['eg_q2_label'] ?></div>
                <div class="q-title"><?= $t['eg_q2_title'] ?></div>
                <div class="options-grid">
                    <div class="option-card" onclick="selectOption(this,'goal','muscle')">
                        <div class="opt-icon"><i class="fas fa-dumbbell"></i></div>
                        <div class="opt-title"><?= $t['eg_goal_muscle'] ?></div>
                        <div class="opt-desc"><?= $t['eg_goal_muscle_desc'] ?></div>
                    </div>
                    <div class="option-card" onclick="selectOption(this,'goal','strength')">
                        <div class="opt-icon"><i class="fas fa-weight-hanging"></i></div>
                        <div class="opt-title"><?= $t['eg_goal_strength'] ?></div>
                        <div class="opt-desc"><?= $t['eg_goal_strength_desc'] ?></div>
                    </div>
                    <div class="option-card" onclick="selectOption(this,'goal','fat_loss')">
                        <div class="opt-icon"><i class="fas fa-person-running"></i></div>
                        <div class="opt-title"><?= $t['eg_goal_fat'] ?></div>
                        <div class="opt-desc"><?= $t['eg_goal_fat_desc'] ?></div>
                    </div>
                    <div class="option-card" onclick="selectOption(this,'goal','general')">
                        <div class="opt-icon"><i class="fas fa-scale-balanced"></i></div>
                        <div class="opt-title"><?= $t['eg_goal_gen'] ?></div>
                        <div class="opt-desc"><?= $t['eg_goal_gen_desc'] ?></div>
                    </div>
                </div>
                <div class="q-nav">
                    <button class="btn-back" onclick="prevStep(1)"><i class="fas fa-arrow-left"></i> <?= $t['eg_btn_back'] ?></button>
                    <button class="btn-next" id="btn-q1" onclick="nextStep(1)" disabled><?= $t['eg_btn_next'] ?> <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Q3: Napok -->
            <div class="question-panel" id="qpanel-2">
                <div class="q-label"><?= $t['eg_q3_label'] ?></div>
                <div class="q-title"><?= $t['eg_q3_title'] ?></div>
                <div class="range-wrap">
                    <div class="range-header">
                        <label><?= $t['eg_q3_range_label'] ?></label>
                        <div class="range-val" id="days-val">3 <?= $t['eg_day_unit'] ?></div>
                    </div>
                    <input type="range" min="2" max="6" value="3" id="days-range"
                           oninput="document.getElementById('days-val').textContent=this.value+' <?= $t['eg_day_unit'] ?>'; userData.days=parseInt(this.value);">
                    <div class="range-minmax"><span>2 <?= $t['eg_day_unit'] ?></span><span>6 <?= $t['eg_day_unit'] ?></span></div>
                </div>
                <div class="q-nav">
                    <button class="btn-back" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> <?= $t['eg_btn_back'] ?></button>
                    <button class="btn-next" id="btn-q2" onclick="nextStep(2)"><?= $t['eg_btn_next'] ?> <i class="fas fa-arrow-right"></i></button>
                </div>
            </div>

            <!-- Q4: Felszerelés -->
            <div class="question-panel" id="qpanel-3">
                <div class="q-label"><?= $t['eg_q4_label'] ?></div>
                <div class="q-title"><?= $t['eg_q4_title'] ?></div>
                <div class="options-grid">
                    <div class="option-card" onclick="selectOption(this,'equipment','none')">
                        <div class="opt-icon"><i class="fas fa-house"></i></div>
                        <div class="opt-title"><?= $t['eg_eq_none'] ?></div>
                        <div class="opt-desc"><?= $t['eg_eq_none_desc'] ?></div>
                    </div>
                    <div class="option-card" onclick="selectOption(this,'equipment','dumbbells')">
                        <div class="opt-icon"><i class="fas fa-weight-hanging"></i></div>
                        <div class="opt-title"><?= $t['eg_eq_dumbbells'] ?></div>
                        <div class="opt-desc"><?= $t['eg_eq_dumbbells_desc'] ?></div>
                    </div>
                    <div class="option-card" onclick="selectOption(this,'equipment','gym')">
                        <div class="opt-icon"><i class="fas fa-building"></i></div>
                        <div class="opt-title"><?= $t['eg_eq_gym'] ?></div>
                        <div class="opt-desc"><?= $t['eg_eq_gym_desc'] ?></div>
                    </div>
                </div>
                <div class="q-nav">
                    <button class="btn-back" onclick="prevStep(3)"><i class="fas fa-arrow-left"></i> <?= $t['eg_btn_back'] ?></button>
                    <button class="btn-next" id="btn-q3" onclick="generatePlan()" disabled>
                        <i class="fas fa-check"></i> <?= $t['eg_btn_generate'] ?>
                    </button>
                </div>
            </div>

        </div><!-- generátor doboz vége -->

        <!-- Eredmény -->
        <div id="ez-result">
            <div class="result-header">
                <div class="result-tag"><?= $t['eg_res_tag'] ?></div>
                <div class="result-title" id="res-title"></div>
                <div class="result-subtitle" id="res-subtitle"></div>
                <div class="result-meta" id="res-meta"></div>
            </div>

            <div class="science-note" id="res-science-text"></div>

            <div class="week-grid" id="res-schedule"></div>

            <div class="workouts-grid" id="res-workouts"></div>

            <button class="btn-reset" onclick="resetGenerator()">
                <i class="fas fa-rotate-left"></i> <?= $t['eg_btn_reset'] ?>
            </button>
        </div>

        <!-- Ismert programok -->
        <h2 class="sec" style="margin-top:4rem;"><?= $t['eg_prog_sec_title'] ?></h2>
        <p style="color:var(--muted);font-size:.95rem;margin-bottom:0;"><?= $t['eg_prog_sec_desc'] ?></p>

        <div class="programs-grid">

            <div class="program-card">
                <span class="prog-icon"><i class="fas fa-trophy"></i></span>
                <div class="prog-name">Starting Strength</div>
                <div class="prog-author">Mark Rippetoe</div>
                <div class="prog-desc"><?= $t['eg_p1_desc'] ?></div>
                <div class="prog-tags">
                    <span class="prog-tag"><?= $t['eg_p1_tag1'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p1_tag2'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p1_tag3'] ?></span>
                </div>
                <div class="prog-facts">
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_duration'] ?></div><div class="prog-fact-val"><?= $t['eg_p1_val1'] ?></div></div>
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_exercises'] ?></div><div class="prog-fact-val"><?= $t['eg_p1_val2'] ?></div></div>
                </div>
                <a href="https://startingstrength.com/" target="_blank" rel="noopener" class="prog-link"><?= $t['eg_prog_link'] ?> <i class="fas fa-arrow-right"></i></a>
                <div class="prog-articles">
                    <div class="prog-articles-title"><?= $t['eg_articles_title'] ?></div>
                    <a href="https://startingstrength.com/get-started/programs" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_ss_1'] ?></a>
                    <a href="https://startingstrength.com/article/what-is-starting-strength" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_ss_2'] ?></a>
                </div>
            </div>

            <div class="program-card">
                <span class="prog-icon"><i class="fas fa-bolt"></i></span>
                <div class="prog-name">StrongLifts 5&times;5</div>
                <div class="prog-author">Mehdi Hadim</div>
                <div class="prog-desc"><?= $t['eg_p2_desc'] ?></div>
                <div class="prog-tags">
                    <span class="prog-tag"><?= $t['eg_p2_tag1'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p2_tag2'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p2_tag3'] ?></span>
                </div>
                <div class="prog-facts">
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_duration'] ?></div><div class="prog-fact-val"><?= $t['eg_p2_val1'] ?></div></div>
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_progression'] ?></div><div class="prog-fact-val"><?= $t['eg_p2_val2'] ?></div></div>
                </div>
                <a href="https://stronglifts.com/5x5/" target="_blank" rel="noopener" class="prog-link"><?= $t['eg_prog_link'] ?> <i class="fas fa-arrow-right"></i></a>
                <div class="prog-articles">
                    <div class="prog-articles-title"><?= $t['eg_articles_title'] ?></div>
                    <a href="https://stronglifts.com/stronglifts-5x5/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_sl_1'] ?></a>
                    <a href="https://stronglifts.com/stronglifts-5x5/workout-program/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_sl_2'] ?></a>
                </div>
            </div>

            <div class="program-card">
                <span class="prog-icon"><i class="fas fa-gear"></i></span>
                <div class="prog-name">5/3/1</div>
                <div class="prog-author">Jim Wendler</div>
                <div class="prog-desc"><?= $t['eg_p3_desc'] ?></div>
                <div class="prog-tags">
                    <span class="prog-tag"><?= $t['eg_p3_tag1'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p3_tag2'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p3_tag3'] ?></span>
                </div>
                <div class="prog-facts">
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_cycle'] ?></div><div class="prog-fact-val"><?= $t['eg_p3_val1'] ?></div></div>
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_progression'] ?></div><div class="prog-fact-val"><?= $t['eg_p3_val2'] ?></div></div>
                </div>
                <a href="https://www.jimwendler.com/" target="_blank" rel="noopener" class="prog-link"><?= $t['eg_prog_link'] ?> <i class="fas fa-arrow-right"></i></a>
                <div class="prog-articles">
                    <div class="prog-articles-title"><?= $t['eg_articles_title'] ?></div>
                    <a href="https://www.jimwendler.com/blogs/jimwendler-com/101077382-boring-but-big" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_531_1'] ?></a>
                    <a href="https://www.t-nation.com/workouts/5-3-1-how-to-build-pure-strength/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_531_2'] ?></a>
                </div>
            </div>

            <div class="program-card">
                <span class="prog-icon"><i class="fas fa-fire-flame-curved"></i></span>
                <div class="prog-name">Push / Pull / Legs</div>
                <div class="prog-author">Reddit r/Fitness</div>
                <div class="prog-desc"><?= $t['eg_p4_desc'] ?></div>
                <div class="prog-tags">
                    <span class="prog-tag"><?= $t['eg_p4_tag1'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p4_tag2'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p4_tag3'] ?></span>
                </div>
                <div class="prog-facts">
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_freq'] ?></div><div class="prog-fact-val"><?= $t['eg_p4_val1'] ?></div></div>
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_duration'] ?></div><div class="prog-fact-val"><?= $t['eg_p4_val2'] ?></div></div>
                </div>
                <a href="https://www.reddit.com/r/Fitness/wiki/recommended_routines" target="_blank" rel="noopener" class="prog-link"><?= $t['eg_prog_link'] ?> <i class="fas fa-arrow-right"></i></a>
                <div class="prog-articles">
                    <div class="prog-articles-title"><?= $t['eg_articles_title'] ?></div>
                    <a href="https://thefitness.wiki/reddit-archive/a-linear-progression-based-ppl-program-for-beginners/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_ppl_1'] ?></a>
                    <a href="https://thefitness.wiki/routines/strength-training-muscle-building/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_ppl_2'] ?></a>
                </div>
            </div>

            <div class="program-card">
                <span class="prog-icon"><i class="fas fa-bullseye"></i></span>
                <div class="prog-name">GZCLP</div>
                <div class="prog-author">Cody Lefever</div>
                <div class="prog-desc"><?= $t['eg_p5_desc'] ?></div>
                <div class="prog-tags">
                    <span class="prog-tag"><?= $t['eg_p5_tag1'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p5_tag2'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p5_tag3'] ?></span>
                </div>
                <div class="prog-facts">
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_sys'] ?></div><div class="prog-fact-val"><?= $t['eg_p5_val1'] ?></div></div>
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_duration'] ?></div><div class="prog-fact-val"><?= $t['eg_p5_val2'] ?></div></div>
                </div>
                <a href="https://www.reddit.com/r/gainit/comments/6i2k0u/gzclp_a_linear_progression_program/" target="_blank" rel="noopener" class="prog-link"><?= $t['eg_prog_link'] ?> <i class="fas fa-arrow-right"></i></a>
                <div class="prog-articles">
                    <div class="prog-articles-title"><?= $t['eg_articles_title'] ?></div>
                    <a href="https://www.reddit.com/r/gainit/comments/6i2k0u/gzclp_a_linear_progression_program/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_gzclp_1'] ?></a>
                    <a href="https://thefitness.wiki/routines/gzclp/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_gzclp_2'] ?></a>
                </div>
            </div>

            <div class="program-card">
                <span class="prog-icon"><i class="fas fa-person-running"></i></span>
                <div class="prog-name">Couch to 5K</div>
                <div class="prog-author">Josh Clark</div>
                <div class="prog-desc"><?= $t['eg_p6_desc'] ?></div>
                <div class="prog-tags">
                    <span class="prog-tag"><?= $t['eg_p6_tag1'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p6_tag2'] ?></span>
                    <span class="prog-tag"><?= $t['eg_p6_tag3'] ?></span>
                </div>
                <div class="prog-facts">
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_duration'] ?></div><div class="prog-fact-val"><?= $t['eg_p6_val1'] ?></div></div>
                    <div class="prog-fact"><div class="prog-fact-label"><?= $t['eg_fact_goal'] ?></div><div class="prog-fact-val"><?= $t['eg_p6_val2'] ?></div></div>
                </div>
                <a href="https://c25k.com/" target="_blank" rel="noopener" class="prog-link"><?= $t['eg_prog_link'] ?> <i class="fas fa-arrow-right"></i></a>
                <div class="prog-articles">
                    <div class="prog-articles-title"><?= $t['eg_articles_title'] ?></div>
                    <a href="https://www.nhs.uk/live-well/exercise/get-running-with-couch-to-5k/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_c25k_1'] ?></a>
                    <a href="https://c25k.com/c25k_plan/" target="_blank" rel="noopener" class="prog-article-link"><i class="fas fa-book-open"></i> <?= $t['eg_article_c25k_2'] ?></a>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Felhasználói adatok tárolása
        const userData = { level: null, goal: null, days: 3, equipment: null };

        // Opció kiválasztása és következő gomb engedélyezése
        function selectOption(el, key, val) {
            const group = el.closest('.options-grid');
            group.querySelectorAll('.option-card').forEach(o => o.classList.remove('selected'));
            el.classList.add('selected');
            userData[key] = val;

            const panelIdx = parseInt(el.closest('.question-panel').id.replace('qpanel-', ''));
            const btnMap = { 0: 'btn-q0', 1: 'btn-q1', 3: 'btn-q3' };
            if (btnMap[panelIdx]) document.getElementById(btnMap[panelIdx]).disabled = false;
        }

        // Lépések közötti navigáció
        function nextStep(current) {
            document.getElementById('qpanel-' + current).classList.remove('active');
            document.getElementById('qpanel-' + (current + 1)).classList.add('active');
            document.getElementById('step-' + current).classList.remove('active');
            document.getElementById('step-' + current).classList.add('done');
            document.getElementById('step-' + (current + 1)).classList.add('active');
        }

        function prevStep(current) {
            document.getElementById('qpanel-' + current).classList.remove('active');
            document.getElementById('qpanel-' + (current - 1)).classList.add('active');
            document.getElementById('step-' + current).classList.remove('active');
            document.getElementById('step-' + (current - 1)).classList.remove('done');
            document.getElementById('step-' + (current - 1)).classList.add('active');
        }

        // Edzéstervek betöltése
        const PLANS = <?= json_encode($t['eg_plans'] ?? [], JSON_UNESCAPED_UNICODE) ?>;

        // Megfelelő edzésterv kulcsának meghatározása
        function getPlanKey() {
            const { level, goal, equipment } = userData;
            const eq = equipment === 'gym' || equipment === 'dumbbells' ? 'gym' : 'none';
            const key = `${level}_${goal}_${eq}`;

            if (PLANS[key]) return key;

            const keys = Object.keys(PLANS);
            const levelFallbacks = level === 'advanced'
                ? ['advanced', 'intermediate', 'beginner']
                : [level, 'beginner', 'intermediate'];

            for (const fallbackLevel of levelFallbacks) {
                const sameGoalAndEquipment = keys.find(k => k === `${fallbackLevel}_${goal}_${eq}`);
                if (sameGoalAndEquipment) return sameGoalAndEquipment;
            }

            if (eq === 'none') {
                const bodyweightPlan = keys.find(k => k.endsWith('_none'));
                if (bodyweightPlan) return bodyweightPlan;
            }

            for (const fallbackLevel of levelFallbacks) {
                const sameGoal = keys.find(k => k.startsWith(`${fallbackLevel}_${goal}_`));
                if (sameGoal) return sameGoal;
            }

            for (const fallbackLevel of levelFallbacks) {
                const sameLevel = keys.find(k => k.startsWith(`${fallbackLevel}_`));
                if (sameLevel) return sameLevel;
            }

            return keys[0];
        }

        // Edzésterv eredményének megjelenítése
        function generatePlan() {
            const key = getPlanKey();
            const plan = PLANS[key];
            if (!plan) return;

            document.querySelector('.generator-box').style.display = 'none';

            document.getElementById('res-title').textContent = plan.title;
            document.getElementById('res-subtitle').textContent = plan.subtitle;

            document.getElementById('res-meta').innerHTML = `
                <div class="result-chip"><i class="fas fa-calendar-days"></i> ${plan.freq}</div>
                <div class="result-chip"><i class="fas fa-clock"></i> ${plan.duration}</div>
                <div class="result-chip"><i class="fas fa-layer-group"></i> ${plan.type}</div>
            `;

            document.getElementById('res-science-text').innerHTML = plan.science;

            document.getElementById('res-schedule').innerHTML = plan.days.map(d => `
                <div class="day-cell ${d.training ? 'training-day' : 'rest-day'}">
                    <div class="day-name">${d.name}</div>
                    <div class="day-icon">${d.training ? '<i class="fas fa-dumbbell"></i>' : '<i class="fas fa-bed"></i>'}</div>
                    <div class="day-type">${d.type}</div>
                </div>
            `).join('');

            document.getElementById('res-workouts').innerHTML = plan.workouts.map(w => `
                <div class="workout-card">
                    <div class="workout-card-head">
                        <div class="workout-card-title">${w.title}</div>
                        <div class="workout-card-day">${w.day}</div>
                    </div>
                    <div class="workout-card-body">
                        ${w.exercises.map(e => `
                            <div class="exercise-row">
                                <div class="ex-name">${e.name}</div>
                                <div class="ex-sets">${e.sets}</div>
                            </div>
                        `).join('')}
                    </div>
                </div>
            `).join('');

            const result = document.getElementById('ez-result');
            result.classList.add('visible');
            result.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Generátor visszaállítása alapállapotba
        function resetGenerator() {
            userData.level = null;
            userData.goal = null;
            userData.days = 3;
            userData.equipment = null;
            document.getElementById('days-range').value = 3;
            document.getElementById('days-val').textContent = '3 <?= $t['eg_day_unit'] ?>';
            
            document.querySelectorAll('.option-card').forEach(o => o.classList.remove('selected'));
            document.querySelectorAll('.btn-next').forEach(b => {
                b.disabled = ['btn-q0', 'btn-q1', 'btn-q3'].includes(b.id);
            });
            document.querySelectorAll('.question-panel').forEach(p => p.classList.remove('active'));
            document.getElementById('qpanel-0').classList.add('active');
            document.querySelectorAll('.step-item').forEach(s => { s.classList.remove('active', 'done'); });
            document.getElementById('step-0').classList.add('active');
            document.querySelector('.generator-box').style.display = 'block';
            document.getElementById('ez-result').classList.remove('visible');
            document.querySelector('.generator-box').scrollIntoView({ behavior: 'smooth' });
        }

        // Görgetésre beúszó animáció
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, { threshold: 0.08, rootMargin: '0px 0px -40px 0px' });

        document.querySelectorAll('.program-card, .generator-box').forEach(el => {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });
    </script>

<?php include 'includes/footer.php'; ?>

