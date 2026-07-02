<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: /Allamvizsga_fo_projekt_php/auth/Login.php');
    exit;
}

include 'includes/header.php';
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

        .calorie-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        /* Fő szakasz */
        .calorie-hero {
            background: var(--gradient-3);
            padding: 80px 20px 60px;
            margin-top: 0;
            padding-top: 120px;
            color: white;
            text-align: center;
        }

        .calorie-hero h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .calorie-hero p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.7;
        }

        /* Információs szakasz */
        .info-section {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            padding: 3rem 2rem;
            border-radius: 15px;
            margin-bottom: 3rem;
        }

        .info-section h2 {
            color: var(--dark-blue);
            font-size: 2rem;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .info-content {
            max-width: 900px;
            margin: 0 auto;
        }

        .info-content p {
            color: #555;
            font-size: 1.05rem;
            line-height: 1.8;
            margin-bottom: 1.2rem;
        }

        .info-content strong {
            color: var(--primary-blue);
            font-weight: 600;
        }

        /* Kalkulátor kártyák */
        .calculator-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            border: 2px solid rgba(124, 58, 237, 0.1);
            margin-bottom: 30px;
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--primary-purple);
        }

        .card-header h2 {
            font-size: 1.6rem;
            color: var(--dark-blue);
            margin: 0;
        }

        .card-header h2 i {
            color: var(--primary-purple);
            margin-right: 10px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-blue);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-purple);
        }

        select.form-control {
            cursor: pointer;
        }

        .btn-calculate {
            width: 100%;
            padding: 15px;
            background: var(--gradient-2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.2s, box-shadow 0.2s;
            margin-top: 20px;
        }

        .btn-calculate:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(124, 58, 237, 0.4);
        }

        .result-box {
            background: linear-gradient(135deg, #f5f3ff 0%, #eff6ff 100%);
            padding: 25px;
            border-radius: 12px;
            margin-top: 25px;
            border-left: 5px solid var(--primary-purple);
            display: none;
            box-shadow: 0 10px 25px rgba(124, 58, 237, 0.14);
        }

        .result-box.show {
            display: block;
            animation: slideIn 0.4s ease;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .result-box h3 {
            color: var(--dark-purple);
            margin-bottom: 15px;
            font-size: 1.3rem;
        }

        .result-value {
            font-size: 2rem;
            font-weight: 700;
            color: var(--primary-blue);
            margin-bottom: 15px;
        }

        .result-details {
            color: #4b5563;
            line-height: 1.7;
        }

        .result-details p {
            margin-bottom: 10px;
        }

        .macro-results {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(160px, 1fr));
            gap: 15px;
            margin-top: 15px;
        }

        .macro-item {
            background: rgba(255, 255, 255, 0.78);
            border-radius: 10px;
            padding: 15px;
            border: 1px solid rgba(124, 58, 237, 0.18);
        }

        .macro-item strong {
            display: block;
            color: var(--dark-blue);
            font-size: 1.7rem;
            margin-bottom: 4px;
        }

        .macro-item span {
            color: var(--dark-purple);
            font-weight: 600;
        }

        /* Testsúlycél táblázat */
        .goals-table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }

        .goals-table th,
        .goals-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e5e7eb;
        }

        .goals-table th {
            background: #f5f3ff;
            color: var(--dark-blue);
            font-weight: 600;
        }

        .goals-table tr:hover {
            background: rgba(167, 139, 250, 0.12);
        }

        /* Képletek szakasza */
        .formulas-section {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            margin-top: 3rem;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
        }

        .formulas-section h2 {
            color: var(--dark-blue);
            font-size: 1.8rem;
            margin-bottom: 1.5rem;
        }

        .formula-box {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            border-left: 4px solid var(--primary-blue);
        }

        .formula-box h3 {
            color: var(--dark-blue);
            font-size: 1.2rem;
            margin-bottom: 1rem;
        }

        .formula-box code {
            background: white;
            padding: 0.5rem 1rem;
            border-radius: 5px;
            display: block;
            margin: 0.5rem 0;
            font-family: 'Courier New', monospace;
            color: #333;
        }

        .formula-box p {
            color: #666;
            line-height: 1.6;
            margin-top: 1rem;
        }

        /* Reszponzív */
        @media (max-width: 768px) {
            .calorie-hero h1 {
                font-size: 2rem;
            }

            .calorie-hero p {
                font-size: 1rem;
            }

            .form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <!-- Fő szakasz -->
    <section class="calorie-hero">
        <h1><i class="fas fa-calculator"></i> <?= $t['kal_title'] ?></h1>
        <p><?= $t['kal_hero_desc'] ?></p>
    </section>

    <div class="calorie-container">

        <!-- Információs szakasz -->
        <div class="info-section">
            <h2><?= $t['kal_info_title'] ?></h2>
            <div class="info-content">
                <p><?= $t['kal_info_p1'] ?></p>

                <p><?= $t['kal_info_p2'] ?></p>

                <p><?= $t['kal_info_p3'] ?></p>
            </div>
        </div>

        <!-- 1. kalkulátor: részletes kalóriaszámláló -->
        <div class="calculator-card">
            <div class="card-header">
                <h2><i class="fas fa-chart-line"></i> <?= $t['kal_calc1_title'] ?></h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="age"><?= $t['kal_age'] ?></label>
                    <input type="number" id="age" class="form-control" min="15" max="100" value="25">
                </div>

                <div class="form-group">
                    <label for="gender"><?= $t['kal_gender'] ?></label>
                    <select id="gender" class="form-control">
                        <option value="male"><?= $t['kal_male'] ?></option>
                        <option value="female"><?= $t['kal_female'] ?></option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="height"><?= $t['kal_height'] ?></label>
                    <input type="number" id="height" class="form-control" min="100" max="250" value="175">
                </div>

                <div class="form-group">
                    <label for="weight"><?= $t['kal_weight'] ?></label>
                    <input type="number" id="weight" class="form-control" min="30" max="300" value="70" step="0.1">
                </div>
            </div>

            <div class="form-group">
                <label for="activity"><?= $t['kal_activity'] ?></label>
                <select id="activity" class="form-control">
                    <option value="1.2"><?= $t['kal_act_1'] ?></option>
                    <option value="1.375"><?= $t['kal_act_2'] ?></option>
                    <option value="1.55" selected><?= $t['kal_act_3'] ?></option>
                    <option value="1.725"><?= $t['kal_act_4'] ?></option>
                    <option value="1.9"><?= $t['kal_act_5'] ?></option>
                </select>
            </div>

            <button class="btn-calculate" onclick="calculateTDEE()">
                <i class="fas fa-calculator"></i> <?= $t['kal_btn_calc'] ?>
            </button>

            <div id="tdee-result" class="result-box">
                <h3><i class="fas fa-fire"></i> <?= $t['kal_res_tdee_title'] ?></h3>
                <div class="result-value" id="tdee-value"></div>
                <div class="result-details" id="tdee-details"></div>

                <table class="goals-table">
                    <thead>
                    <tr>
                        <th><?= $t['kal_table_goal'] ?></th>
                        <th><?= $t['kal_table_cal'] ?></th>
                        <th><?= $t['kal_table_change'] ?></th>
                    </tr>
                    </thead>
                    <tbody id="goals-tbody"></tbody>
                </table>
            </div>
        </div>

        <!-- 2. kalkulátor: BMI számoló -->
        <div class="calculator-card">
            <div class="card-header">
                <h2><i class="fas fa-weight-scale"></i> <?= $t['kal_calc_bmi_title'] ?></h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="bmi-weight"><?= $t['kal_weight'] ?></label>
                    <input type="number" id="bmi-weight" class="form-control" min="30" max="300" value="70" step="0.1">
                </div>

                <div class="form-group">
                    <label for="bmi-height"><?= $t['kal_height'] ?></label>
                    <input type="number" id="bmi-height" class="form-control" min="100" max="250" value="175">
                </div>
            </div>

            <button class="btn-calculate" onclick="calculateBMI()">
                <i class="fas fa-calculator"></i> <?= $t['kal_btn_calc'] ?>
            </button>

            <div id="bmi-result" class="result-box">
                <h3><i class="fas fa-weight-scale"></i> <?= $t['kal_res_bmi_title'] ?></h3>
                <div class="result-value" id="bmi-value"></div>
                <div class="result-details" id="bmi-details"></div>
            </div>
        </div>

        <!-- 3. kalkulátor: BMR számoló -->
        <div class="calculator-card">
            <div class="card-header">
                <h2><i class="fas fa-heartbeat"></i> <?= $t['kal_calc2_title'] ?></h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="bmr-age"><?= $t['kal_age'] ?></label>
                    <input type="number" id="bmr-age" class="form-control" min="15" max="100" value="25">
                </div>

                <div class="form-group">
                    <label for="bmr-gender"><?= $t['kal_gender'] ?></label>
                    <select id="bmr-gender" class="form-control">
                        <option value="male"><?= $t['kal_male'] ?></option>
                        <option value="female"><?= $t['kal_female'] ?></option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="bmr-height"><?= $t['kal_height'] ?></label>
                    <input type="number" id="bmr-height" class="form-control" min="100" max="250" value="175">
                </div>

                <div class="form-group">
                    <label for="bmr-weight"><?= $t['kal_weight'] ?></label>
                    <input type="number" id="bmr-weight" class="form-control" min="30" max="300" value="70" step="0.1">
                </div>
            </div>

            <button class="btn-calculate" onclick="calculateBMR()">
                <i class="fas fa-calculator"></i> <?= $t['kal_btn_calc'] ?>
            </button>

            <div id="bmr-result" class="result-box">
                <h3><i class="fas fa-heartbeat"></i> <?= $t['kal_res_bmr_title'] ?></h3>
                <div class="result-value" id="bmr-value"></div>
                <div class="result-details">
                    <p><?= $t['kal_bmr_what'] ?></p>
                    <p><?= $t['kal_bmr_why'] ?></p>
                </div>
            </div>
        </div>

        <!-- 4. kalkulátor: egyszerű kalória kalkulátor -->
        <div class="calculator-card">
            <div class="card-header">
                <h2><i class="fas fa-bullseye"></i> <?= $t['kal_calc3_title'] ?></h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="current-weight"><?= $t['kal_curr_weight'] ?></label>
                    <input type="number" id="current-weight" class="form-control" min="30" max="300" value="75" step="0.1">
                </div>

                <div class="form-group">
                    <label for="target-weight"><?= $t['kal_target_weight'] ?></label>
                    <input type="number" id="target-weight" class="form-control" min="30" max="300" value="70" step="0.1">
                </div>

                <div class="form-group">
                    <label for="target-weeks"><?= $t['kal_duration'] ?></label>
                    <input type="number" id="target-weeks" class="form-control" min="1" max="104" value="8">
                </div>

                <div class="form-group">
                    <label for="current-tdee"><?= $t['kal_curr_tdee'] ?></label>
                    <input type="number" id="current-tdee" class="form-control" min="1000" max="5000" value="2200">
                </div>
            </div>

            <button class="btn-calculate" onclick="calculateGoal()">
                <i class="fas fa-calculator"></i> <?= $t['kal_btn_calc'] ?>
            </button>

            <div id="goal-result" class="result-box">
                <h3><i class="fas fa-bullseye"></i> <?= $t['kal_res_goal_title'] ?></h3>
                <div class="result-value" id="goal-value"></div>
                <div class="result-details" id="goal-details"></div>
            </div>
        </div>

        <!-- 5. kalkulátor: makrotápanyag kalkulátor -->
        <div class="calculator-card">
            <div class="card-header">
                <h2><i class="fas fa-utensils"></i> <?= $t['kal_calc_macro_title'] ?></h2>
            </div>

            <div class="form-grid">
                <div class="form-group">
                    <label for="macro-calories"><?= $t['kal_macro_calories'] ?></label>
                    <input type="number" id="macro-calories" class="form-control" min="1000" max="6000" value="2200">
                </div>

                <div class="form-group">
                    <label for="macro-weight"><?= $t['kal_weight'] ?></label>
                    <input type="number" id="macro-weight" class="form-control" min="30" max="300" value="70" step="0.1">
                </div>

                <div class="form-group">
                    <label for="macro-goal"><?= $t['kal_macro_goal'] ?></label>
                    <select id="macro-goal" class="form-control">
                        <option value="maintain"><?= $t['kal_macro_goal_maintain'] ?></option>
                        <option value="cut"><?= $t['kal_macro_goal_cut'] ?></option>
                        <option value="gain"><?= $t['kal_macro_goal_gain'] ?></option>
                    </select>
                </div>
            </div>

            <button class="btn-calculate" onclick="calculateMacros()">
                <i class="fas fa-calculator"></i> <?= $t['kal_btn_calc'] ?>
            </button>

            <div id="macro-result" class="result-box">
                <h3><i class="fas fa-utensils"></i> <?= $t['kal_res_macro_title'] ?></h3>
                <div class="result-details" id="macro-details"></div>
                <div class="macro-results">
                    <div class="macro-item">
                        <strong id="macro-protein"></strong>
                        <span><?= $t['kal_macro_protein'] ?></span>
                    </div>
                    <div class="macro-item">
                        <strong id="macro-fat"></strong>
                        <span><?= $t['kal_macro_fat'] ?></span>
                    </div>
                    <div class="macro-item">
                        <strong id="macro-carbs"></strong>
                        <span><?= $t['kal_macro_carbs'] ?></span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Képletek szakasza -->
        <div class="formulas-section">
            <h2><i class="fas fa-flask"></i> <?= $t['kal_form_title'] ?></h2>

            <div class="formula-box">
                <h3><?= $t['kal_form_bmi_title'] ?></h3>
                <code><?= $t['kal_form_bmi_f'] ?></code>
                <p><?= $t['kal_form_bmi_desc'] ?></p>
            </div>

            <div class="formula-box">
                <h3><?= $t['kal_form1_title'] ?></h3>
                <p><?= $t['kal_form1_desc'] ?></p>
                <code><?= $t['kal_form1_m'] ?></code>
                <code><?= $t['kal_form1_f'] ?></code>
                <p><em><?= $t['kal_form1_where'] ?></em></p>
            </div>

            <div class="formula-box">
                <h3><?= $t['kal_form2_title'] ?></h3>
                <code><?= $t['kal_form2_f'] ?></code>
                <p><?= $t['kal_form2_desc'] ?></p>
                <ul style="margin-left: 20px; color: #666;">
                    <li>1.2 - <?= $t['kal_act_1'] ?></li>
                    <li>1.375 - <?= $t['kal_act_2'] ?></li>
                    <li>1.55 - <?= $t['kal_act_3'] ?></li>
                    <li>1.725 - <?= $t['kal_act_4'] ?></li>
                    <li>1.9 - <?= $t['kal_act_5'] ?></li>
                </ul>
            </div>

            <div class="formula-box">
                <h3><?= $t['kal_form3_title'] ?></h3>
                <code><?= $t['kal_form3_f1'] ?></code>
                <p><?= $t['kal_form3_desc1'] ?></p>
                <code><?= $t['kal_form3_f2'] ?></code>
                <p><?= $t['kal_form3_desc2'] ?></p>
            </div>

            <div class="formula-box">
                <h3><?= $t['kal_form_macro_title'] ?></h3>
                <code><?= $t['kal_form_macro_f1'] ?></code>
                <code><?= $t['kal_form_macro_f2'] ?></code>
                <code><?= $t['kal_form_macro_f3'] ?></code>
                <p><?= $t['kal_form_macro_desc'] ?></p>
            </div>
        </div>

        <!-- Tippek szakasza -->
        <div class="info-section" style="margin-top: 3rem;">
            <h2><?= $t['kal_tips_title'] ?></h2>
            <div class="info-content">
                <p><strong><?= $t['kal_tip1_t'] ?></strong></p>
                <p><?= $t['kal_tip1_d'] ?></p>

                <p><strong><?= $t['kal_tip2_t'] ?></strong></p>
                <p><?= $t['kal_tip2_d'] ?></p>

                <p><strong><?= $t['kal_tip3_t'] ?></strong></p>
                <p><?= $t['kal_tip3_d'] ?></p>

                <p><strong><?= $t['kal_tip4_t'] ?></strong></p>
                <p><?= $t['kal_tip4_d'] ?></p>

                <p><strong><?= $t['kal_tip5_t'] ?></strong></p>
                <p><?= $t['kal_tip5_d'] ?></p>
            </div>
        </div>
    </div>

    <script>
        // TDEE kalkulátor
        function calculateTDEE() {
            const age = parseFloat(document.getElementById('age').value);
            const gender = document.getElementById('gender').value;
            const height = parseFloat(document.getElementById('height').value);
            const weight = parseFloat(document.getElementById('weight').value);
            const activity = parseFloat(document.getElementById('activity').value);

            // Mifflin-St Jeor képlet
            let bmr;
            if (gender === 'male') {
                bmr = 10 * weight + 6.25 * height - 5 * age + 5;
            } else {
                bmr = 10 * weight + 6.25 * height - 5 * age - 161;
            }

            const tdee = Math.round(bmr * activity);

            // Eredmények megjelenítése
            document.getElementById('tdee-value').textContent = tdee + ' <?= $t['kal_js_kcal_day'] ?>';
            document.getElementById('tdee-details').innerHTML = `
        <p><strong><?= $t['kal_js_bmr_base'] ?></strong> ${Math.round(bmr)} <?= $t['kal_js_kcal_day'] ?></p>
        <p><strong><?= $t['kal_js_act_mult'] ?></strong> ${activity}</p>
        <p><?= $t['kal_js_maintain_msg'] ?></p>
    `;

            // Cel tablazat
            const goalsHTML = `
        <tr>
            <td><strong><?= $t['kal_js_fast_loss'] ?></strong></td>
            <td>${tdee - 1100} kcal</td>
            <td>-1 kg</td>
        </tr>
        <tr>
            <td><strong><?= $t['kal_js_mod_loss'] ?></strong></td>
            <td>${tdee - 550} kcal</td>
            <td>-0.5 kg</td>
        </tr>
        <tr>
            <td><strong><?= $t['kal_js_slow_loss'] ?></strong></td>
            <td>${tdee - 275} kcal</td>
            <td>-0.25 kg</td>
        </tr>
        <tr style="background: rgba(167, 139, 250, 0.16);">
            <td><strong><?= $t['kal_js_maintain'] ?></strong></td>
            <td>${tdee} kcal</td>
            <td>0 kg</td>
        </tr>
        <tr>
            <td><strong><?= $t['kal_js_slow_gain'] ?></strong></td>
            <td>${tdee + 275} kcal</td>
            <td>+0.25 kg</td>
        </tr>
        <tr>
            <td><strong><?= $t['kal_js_mod_gain'] ?></strong></td>
            <td>${tdee + 550} kcal</td>
            <td>+0.5 kg</td>
        </tr>
    `;

            document.getElementById('goals-tbody').innerHTML = goalsHTML;
            document.getElementById('tdee-result').classList.add('show');
        }

        // BMI kalkulátor
        function calculateBMI() {
            const weight = parseFloat(document.getElementById('bmi-weight').value);
            const height = parseFloat(document.getElementById('bmi-height').value) / 100;

            const bmi = weight / (height * height);
            let category = '';

            if (bmi < 18.5) {
                category = '<?= $t['kal_js_bmi_under'] ?>';
            } else if (bmi < 25) {
                category = '<?= $t['kal_js_bmi_normal'] ?>';
            } else if (bmi < 30) {
                category = '<?= $t['kal_js_bmi_over'] ?>';
            } else {
                category = '<?= $t['kal_js_bmi_obese'] ?>';
            }

            document.getElementById('bmi-value').textContent = bmi.toFixed(1);
            document.getElementById('bmi-details').innerHTML = `
        <p><strong><?= $t['kal_js_bmi_category'] ?></strong> ${category}</p>
        <p><?= $t['kal_js_bmi_note'] ?></p>
    `;
            document.getElementById('bmi-result').classList.add('show');
        }

        // BMR kalkulátor
        function calculateBMR() {
            const age = parseFloat(document.getElementById('bmr-age').value);
            const gender = document.getElementById('bmr-gender').value;
            const height = parseFloat(document.getElementById('bmr-height').value);
            const weight = parseFloat(document.getElementById('bmr-weight').value);

            // Mifflin-St Jeor képlet
            let bmr;
            if (gender === 'male') {
                bmr = 10 * weight + 6.25 * height - 5 * age + 5;
            } else {
                bmr = 10 * weight + 6.25 * height - 5 * age - 161;
            }

            bmr = Math.round(bmr);

            document.getElementById('bmr-value').textContent = bmr + ' <?= $t['kal_js_kcal_day'] ?>';
            document.getElementById('bmr-result').classList.add('show');
        }

        // Célkalória kalkulátor
        function calculateGoal() {
            const currentWeight = parseFloat(document.getElementById('current-weight').value);
            const targetWeight = parseFloat(document.getElementById('target-weight').value);
            const weeks = parseFloat(document.getElementById('target-weeks').value);
            const tdee = parseFloat(document.getElementById('current-tdee').value);

            const weightDiff = currentWeight - targetWeight;
            const totalDays = weeks * 7;
            const totalCalories = weightDiff * 7700; // 1 kg = 7700 kcal
            const dailyDeficit = Math.round(totalCalories / totalDays);
            const targetCalories = Math.round(tdee - dailyDeficit);

            let message = '';
            let warning = '';

            if (weightDiff > 0) {
                message = `<?= $t['kal_js_loss_msg'] ?> (${Math.abs(weightDiff).toFixed(1)} <?= $t['kal_js_loss_week_1'] ?> ${weeks} <?= $t['kal_js_loss_week_2'] ?>)`;
                if (dailyDeficit > 1000) {
                    warning = `<p style="color: #dc2626; font-weight: 600;"><i class="fas fa-exclamation-triangle"></i> <?= $t['kal_js_warning'] ?> ${dailyDeficit} <?= $t['kal_js_warning_2'] ?></p>`;
                }
            } else if (weightDiff < 0) {
                message = `<?= $t['kal_js_gain_msg'] ?> (${Math.abs(weightDiff).toFixed(1)} <?= $t['kal_js_gain_week_1'] ?> ${weeks} <?= $t['kal_js_gain_week_2'] ?>)`;
            } else {
                message = `<?= $t['kal_js_maintain_target'] ?>`;
            }

            document.getElementById('goal-value').textContent = targetCalories + ' <?= $t['kal_js_kcal_day'] ?>';
            document.getElementById('goal-details').innerHTML = `
        ${warning}
        <p><strong>${message}</strong></p>
        <p><?= $t['kal_js_curr_tdee'] ?> ${tdee} <?= $t['kal_js_kcal_day'] ?></p>
        <p><?= $t['kal_js_daily_change'] ?> ${dailyDeficit > 0 ? '-' : '+'}${Math.abs(dailyDeficit)} kcal</p>
        <p><?= $t['kal_js_weekly_change'] ?> ${(weightDiff / weeks).toFixed(2)} kg</p>
    `;

            document.getElementById('goal-result').classList.add('show');
        }

        // Makrotápanyag kalkulátor
        function calculateMacros() {
            const calories = parseFloat(document.getElementById('macro-calories').value);
            const weight = parseFloat(document.getElementById('macro-weight').value);
            const goal = document.getElementById('macro-goal').value;

            const proteinPerKg = goal === 'cut' ? 2.0 : (goal === 'gain' ? 1.6 : 1.8);
            const protein = Math.round(weight * proteinPerKg);
            const proteinCalories = protein * 4;
            const fat = Math.round((calories * 0.25) / 9);
            const fatCalories = fat * 9;
            const carbs = Math.max(0, Math.round((calories - proteinCalories - fatCalories) / 4));

            document.getElementById('macro-protein').textContent = protein + ' g';
            document.getElementById('macro-fat').textContent = fat + ' g';
            document.getElementById('macro-carbs').textContent = carbs + ' g';
            document.getElementById('macro-details').innerHTML = `
        <p><strong><?= $t['kal_js_macro_split'] ?></strong> <?= $t['kal_js_macro_split_desc'] ?></p>
        <p><?= $t['kal_js_macro_energy'] ?></p>
    `;
            document.getElementById('macro-result').classList.add('show');
        }
    </script>

<?php
include 'includes/footer.php';
?>
