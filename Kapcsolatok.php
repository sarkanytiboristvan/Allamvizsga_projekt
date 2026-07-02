<?php
include 'includes/header.php';
?>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-purple: #7c3aed;
            --dark-purple: #5b21b6;
            --light-purple: #a78bfa;
            --very-dark-purple: #4c1d95;
        }

        .contact-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 100px;
        }

        .contact-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 80px 20px;
            background:
                    linear-gradient(135deg, rgba(91, 33, 182, 0.95) 0%, rgba(76, 29, 149, 0.95) 100%),
                    url('https://images.unsplash.com/photo-1423666639041-f56000c27a9a?w=1200&q=80') center/cover;
            color: white;
            border-radius: 15px;
            box-shadow: 0 10px 40px rgba(91, 33, 182, 0.4);
            position: relative;
            overflow: hidden;
        }

        .contact-header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: linear-gradient(135deg, rgba(91, 33, 182, 0.9) 0%, rgba(76, 29, 149, 0.9) 100%);
            z-index: 1;
        }

        .contact-header > * {
            position: relative;
            z-index: 2;
        }

        .contact-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .contact-header p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        .contact-content {
            margin-bottom: 50px;
        }

        .contact-info-section {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 25px;
        }

        .info-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.15);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid rgba(124, 58, 237, 0.1);
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 35px rgba(124, 58, 237, 0.25);
        }

        .info-card-header {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 3px solid var(--light-purple);
        }

        .info-card h3 {
            font-size: 1.5rem;
            color: var(--dark-purple);
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .info-card h3 i {
            color: var(--primary-purple);
            font-size: 1.4rem;
        }

        .info-item {
            display: flex;
            align-items: flex-start;
            gap: 0;
            padding: 15px 0;
            margin-bottom: 12px;
            transition: all 0.3s ease;
            border-bottom: 1px solid #f0f0f0;
        }

        .info-item:hover {
            padding-left: 10px;
        }

        .info-item:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }

        .info-item-content {
            flex: 1;
        }

        .info-item-label {
            font-size: 0.85rem;
            color: var(--dark-purple);
            margin-bottom: 5px;
            text-transform: uppercase;
            font-weight: 600;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-item-label i {
            color: var(--primary-purple);
            font-size: 1rem;
        }

        .info-item-text {
            font-size: 1.05rem;
            color: var(--very-dark-purple);
            font-weight: 500;
        }

        .info-item-text a {
            color: var(--primary-purple);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .info-item-text a:hover {
            color: var(--dark-purple);
            text-decoration: underline;
        }

        /* Közösségi média szekció */
        .social-media-section {
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
            border-radius: 15px;
            padding: 50px 40px;
            text-align: center;
            color: white;
            margin-bottom: 50px;
            box-shadow: 0 10px 40px rgba(124, 58, 237, 0.4);
        }

        .social-media-section h2 {
            font-size: 2.2rem;
            color: white;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .social-media-section h2 i {
            font-size: 2rem;
        }

        .social-media-section p {
            font-size: 1.1rem;
            opacity: 0.95;
            margin-bottom: 35px;
        }

        .social-links {
            display: flex;
            justify-content: center;
            gap: 25px;
            flex-wrap: wrap;
        }

        .social-link {
            width: 80px;
            height: 80px;
            background: white;
            border: none;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: all 0.3s ease;
            font-size: 2.5rem;
            position: relative;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.2);
        }

        .social-link:hover {
            transform: translateY(-8px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
        }

        .social-facebook {
            color: #1877f2;
        }

        .social-facebook:hover {
            background: #1877f2;
            color: white;
        }

        .social-youtube {
            color: #ff0000;
        }

        .social-youtube:hover {
            background: #ff0000;
            color: white;
        }

        .social-email {
            color: var(--primary-purple);
        }

        .social-email:hover {
            background: var(--primary-purple);
            color: white;
        }

        .social-phone {
            color: #27ae60;
        }

        .social-phone:hover {
            background: #27ae60;
            color: white;
        }

        /* Csapat szekció */
        .team-section {
            background: white;
            border-radius: 15px;
            padding: 50px 40px;
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.15);
            margin-bottom: 50px;
            border: 2px solid rgba(124, 58, 237, 0.1);
        }

        .team-section h2 {
            font-size: 2rem;
            color: var(--dark-purple);
            margin-bottom: 15px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .team-section h2 i {
            color: var(--primary-purple);
        }

        .team-intro {
            text-align: center;
            color: #555;
            font-size: 1.05rem;
            margin-bottom: 35px;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
        }

        .team-grid {
            display: flex;
            justify-content: center;
        }

        .team-member {
            text-align: center;
            transition: transform 0.3s ease;
            max-width: 520px;
            padding: 35px;
            border-radius: 15px;
            background: linear-gradient(135deg, rgba(124, 58, 237, 0.08) 0%, rgba(167, 139, 250, 0.16) 100%);
            border: 2px solid rgba(124, 58, 237, 0.12);
        }

        .team-member:hover {
            transform: translateY(-10px);
        }

        .team-avatar {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 20px;
            border: 5px solid var(--light-purple);
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.2);
            background: linear-gradient(135deg, var(--primary-purple) 0%, var(--dark-purple) 100%);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2.5rem;
            font-weight: 700;
        }

        .team-name {
            font-size: 1.6rem;
            font-weight: 600;
            color: var(--dark-purple);
            margin-bottom: 8px;
        }

        .team-role {
            font-size: 1.05rem;
            color: var(--primary-purple);
            font-weight: 600;
            margin-bottom: 16px;
        }

        .team-description {
            font-size: 1rem;
            color: #666;
            line-height: 1.6;
        }

        /* GYIK szekció */
        .faq-section {
            background: white;
            border-radius: 15px;
            padding: 40px;
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.15);
            margin-bottom: 50px;
            border: 2px solid rgba(124, 58, 237, 0.1);
        }

        .faq-section h2 {
            font-size: 2rem;
            color: var(--dark-purple);
            margin-bottom: 30px;
            text-align: center;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .faq-section h2 i {
            color: var(--primary-purple);
        }

        .faq-item {
            border-bottom: 2px solid #f0f0f0;
            margin-bottom: 15px;
        }

        .faq-item:last-child {
            border-bottom: none;
        }

        .faq-question {
            padding: 20px;
            background: linear-gradient(135deg, #f9f5ff 0%, #f5f3ff 100%);
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            color: var(--dark-purple);
            font-size: 1.1rem;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border: 2px solid transparent;
        }

        .faq-question:hover {
            background: linear-gradient(135deg, #f5f3ff 0%, #ede9fe 100%);
            border-color: var(--light-purple);
        }

        .faq-question::after {
            content: '\f067';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            color: var(--primary-purple);
            transition: transform 0.3s ease;
            font-size: 1rem;
        }

        .faq-question.active::after {
            content: '\f068';
        }

        .faq-answer {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.4s ease, padding 0.4s ease;
            color: #555;
            line-height: 1.8;
            font-size: 0.95rem;
        }

        .faq-answer.show {
            max-height: 500px;
            padding: 20px;
        }

        .faq-answer strong {
            color: var(--primary-purple);
        }

        @media (max-width: 968px) {
            .contact-info-section {
                grid-template-columns: 1fr;
            }

            .contact-header h1 {
                font-size: 2rem;
            }

            .social-links {
                gap: 15px;
            }

            .social-link {
                width: 70px;
                height: 70px;
            }
        }

    </style>

    <div class="contact-container">
        <!-- Fejléc háttérképpel -->
        <div class="contact-header">
            <h1><i class="fas fa-envelope"></i> <?= $t['contact_hero_title'] ?></h1>
            <p><?= $t['contact_hero_desc'] ?></p>
        </div>

        <!-- Kapcsolat információk -->
        <div class="contact-content">
            <!-- Kapcsolat info -->
            <div class="contact-info-section">
                <!-- Elérhetőségek kártya -->
                <div class="info-card">
                    <div class="info-card-header">
                        <h3><i class="fas fa-address-book"></i> <?= $t['contact_info_title'] ?></h3>
                    </div>

                    <div class="info-item">
                        <div class="info-item-content">
                            <div class="info-item-label">
                                <i class="fas fa-envelope"></i> <?= $t['contact_email_label'] ?>
                            </div>
                            <div class="info-item-text">
                                <a href="mailto:info@onemovecsikszereda.ro">info@onemovecsikszereda.ro</a>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-item-content">
                            <div class="info-item-label">
                                <i class="fas fa-phone"></i> <?= $t['contact_phone_label'] ?>
                            </div>
                            <div class="info-item-text">
                                <a href="tel:+40269123456">+40 269 123 456</a>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-item-content">
                            <div class="info-item-label">
                                <i class="far fa-clock"></i> <?= $t['contact_hours_label'] ?>
                            </div>
                            <div class="info-item-text"><?= $t['contact_hours_val'] ?></div>
                        </div>
                    </div>
                </div>

                <!-- Partner / Együttműködés kártya -->
                <div class="info-card">
                    <div class="info-card-header">
                        <h3><i class="fas fa-handshake"></i> <?= $t['contact_collab_title'] ?></h3>
                    </div>

                    <div class="info-item">
                        <div class="info-item-content">
                            <div class="info-item-label">
                                <i class="fas fa-building"></i> <?= $t['contact_collab_facility'] ?>
                            </div>
                            <div class="info-item-text">
                                <a href="mailto:partnerek@onemovecsikszereda.ro">partnerek@onemovecsikszereda.ro</a>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-item-content">
                            <div class="info-item-label">
                                <i class="fas fa-bullhorn"></i> <?= $t['contact_collab_marketing'] ?>
                            </div>
                            <div class="info-item-text">
                                <a href="mailto:marketing@onemovecsikszereda.ro">marketing@onemovecsikszereda.ro</a>
                            </div>
                        </div>
                    </div>

                    <div class="info-item">
                        <div class="info-item-content">
                            <div class="info-item-label">
                                <i class="fas fa-pen"></i> <?= $t['contact_collab_blog'] ?>
                            </div>
                            <div class="info-item-text">
                                <a href="mailto:blog@onemovecsikszereda.ro">blog@onemovecsikszereda.ro</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Közösségi média szekció -->
        <div class="social-media-section">
            <h2><i class="fas fa-share-alt"></i> <?= $t['contact_social_title'] ?></h2>
            <p><?= $t['contact_social_desc'] ?></p>
            <div class="social-links">
                <a href="https://facebook.com/onemovecsikszereda" target="_blank" rel="noopener noreferrer" class="social-link social-facebook" title="<?= $t['contact_social_fb_title'] ?>">
                    <i class="fab fa-facebook-f"></i>
                </a>
                <a href="https://youtube.com/@onemovecsikszereda" target="_blank" rel="noopener noreferrer" class="social-link social-youtube" title="<?= $t['contact_social_yt_title'] ?>">
                    <i class="fab fa-youtube"></i>
                </a>
                <a href="mailto:info@onemovecsikszereda.ro" class="social-link social-email" title="<?= $t['contact_social_email_title'] ?>">
                    <i class="fas fa-envelope"></i>
                </a>
                <a href="tel:+40269123456" class="social-link social-phone" title="<?= $t['contact_social_phone_title'] ?>">
                    <i class="fas fa-phone"></i>
                </a>
            </div>
        </div>

        <!-- Csapatunk szekció -->
        <div class="team-section">
            <h2><i class="fas fa-users"></i> <?= $t['contact_team_title'] ?></h2>
            <p class="team-intro">
                <?= $t['contact_team_intro'] ?>
            </p>
            <div class="team-grid">
                <div class="team-member">
                    <div class="team-avatar">ST</div>
                    <div class="team-name">Sárkány Tibor István</div>
                    <div class="team-role"><?= $t['contact_team_role1'] ?></div>
                    <div class="team-description">
                        <?= $t['contact_team_desc1'] ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- GYIK szekció -->
        <div class="faq-section">
            <h2><i class="fas fa-question-circle"></i> <?= $t['contact_faq_title'] ?></h2>

            <div class="faq-item">
                <div class="faq-question"><?= $t['contact_faq_q1'] ?></div>
                <div class="faq-answer">
                    <?= $t['contact_faq_a1'] ?>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question"><?= $t['contact_faq_q2'] ?></div>
                <div class="faq-answer">
                    <?= $t['contact_faq_a2'] ?>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question"><?= $t['contact_faq_q3'] ?></div>
                <div class="faq-answer">
                    <?= $t['contact_faq_a3'] ?>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question"><?= $t['contact_faq_q4'] ?></div>
                <div class="faq-answer">
                    <?= $t['contact_faq_a4'] ?>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question"><?= $t['contact_faq_q5'] ?></div>
                <div class="faq-answer">
                    <?= $t['contact_faq_a5'] ?>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question"><?= $t['contact_faq_q6'] ?></div>
                <div class="faq-answer">
                    <?= $t['contact_faq_a6'] ?>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // GYIK accordion funkció
            const faqQuestions = document.querySelectorAll('.faq-question');

            faqQuestions.forEach(question => {
                question.addEventListener('click', function() {
                    const answer = this.nextElementSibling;
                    const isActive = this.classList.contains('active');

                    // Összes többi kérdés bezárása
                    faqQuestions.forEach(q => {
                        q.classList.remove('active');
                        q.nextElementSibling.classList.remove('show');
                    });

                    // Ha nem volt aktív, kinyitjuk
                    if (!isActive) {
                        this.classList.add('active');
                        answer.classList.add('show');
                    }
                });
            });

        });
    </script>

<?php
include 'includes/footer.php';
?>

