<?php

include 'includes/header.php';
require_once 'includes/config.php';

// URL-ből olvassuk ki az aktív tabot
$active_tab = isset($_GET['tab']) ? $_GET['tab'] : 'blog';
if (!in_array($active_tab, ['blog', 'kihivasok', 'kozosseg'])) {
    $active_tab = 'blog';
}

// Bejegyzések lekérdezése az adatbázisból
try {
    $stmt = $pdo->query("SELECT * FROM kozossegi_bejegyzesek ORDER BY created_at DESC");
    $community_posts = $stmt->fetchAll();
} catch (PDOException $e) {
    $community_posts = [];
}

// Kihívások teljesítési számai
$kihivas_counts = [];
$user_teljesitett = [];
try {
    $cnt_stmt = $pdo->query("SELECT kihivas_id, COUNT(*) AS cnt FROM kihivas_teljesitesek GROUP BY kihivas_id");
    foreach ($cnt_stmt->fetchAll() as $row) {
        $kihivas_counts[$row['kihivas_id']] = (int)$row['cnt'];
    }
    if (isset($_SESSION['user_id'])) {
        $ut_stmt = $pdo->prepare("SELECT kihivas_id FROM kihivas_teljesitesek WHERE user_id = ?");
        $ut_stmt->execute([$_SESSION['user_id']]);
        foreach ($ut_stmt->fetchAll() as $row) {
            $user_teljesitett[] = $row['kihivas_id'];
        }
    }
} catch (PDOException $e) {
    // csendben kezeljük
}

$community_category_labels = [
    'training' => $t['kh_cat_training'],
    'nutrition' => $t['kh_cat_nutrition'],
    'motivation' => $t['kh_cat_motivation'],
    'question' => $t['kh_cp_cat_q'],
    'success' => $t['kh_cp_cat_suc'],
    'partner' => $t['kh_cp_cat_partner'],
];

function khCommunityCategoryLabel($category, $labels) {
    $legacy_map = [
        'Edzéstippek' => 'training',
        'Training Tips' => 'training',
        'Sfaturi Antrenament' => 'training',
        'Táplálkozás' => 'nutrition',
        'Nutrition' => 'nutrition',
        'Nutriție' => 'nutrition',
        'Motiváció' => 'motivation',
        'Motivation' => 'motivation',
        'Motivație' => 'motivation',
        'Kérdés' => 'question',
        'Question' => 'question',
        'Întrebare' => 'question',
        'Sikersztori' => 'success',
        'Success Story' => 'success',
        'Poveste de Succes' => 'success',
        'Edzőpartner keresés' => 'partner',
        'Looking for workout partner' => 'partner',
        'Caut partener de antrenament' => 'partner',
    ];

    $category = trim((string)$category);
    if (isset($labels[$category])) {
        return $labels[$category];
    }

    if (isset($legacy_map[$category], $labels[$legacy_map[$category]])) {
        return $labels[$legacy_map[$category]];
    }

    return $category;
}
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

        /* Hub konténer és fülnavigáció */

        .hub-container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            margin-top: 120px;
        }

        /* Fülnavigáció */
        .hub-tabs {
            display: flex;
            gap: 8px;
            margin-bottom: 40px;
            background: white;
            padding: 8px;
            border-radius: 16px;
            box-shadow: 0 5px 25px rgba(0,0,0,0.08);
            border: 2px solid rgba(124, 58, 237, 0.1);
            flex-wrap: wrap;
        }

        .tab-btn {
            flex: 1;
            min-width: 160px;
            padding: 16px 20px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            background: transparent;
            color: #7f8c8d;
            font-family: inherit;
        }

        .tab-btn:hover {
            background: rgba(124, 58, 237, 0.07);
            color: var(--primary-purple);
        }

        .tab-btn.active {
            background: var(--gradient-2);
            color: white;
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.35);
        }

        .tab-btn i {
            font-size: 1.2rem;
        }

        /* Fültartalmak */
        .tab-content {
            display: none;
            animation: fadeInTab 0.35s ease;
        }

        .tab-content.active {
            display: block;
        }

        @keyframes fadeInTab {
            from { opacity: 0; transform: translateY(12px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* Blog fül stílusok */

        .blog-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 50px 20px;
            background: var(--gradient-3);
            color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
        }

        .blog-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .blog-header p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        .blog-posts {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .blog-post {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid rgba(124, 58, 237, 0.1);
            display: flex;
            flex-direction: column;
        }

        .blog-post:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(124, 58, 237, 0.25);
        }

        .post-image {
            width: 100%;
            height: 250px;
            object-fit: cover;
            display: block;
        }

        .post-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .post-category {
            display: inline-block;
            padding: 6px 16px;
            background: var(--gradient-2);
            color: white;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .post-title {
            font-size: 1.5rem;
            color: var(--dark-blue);
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .post-title a {
            color: var(--dark-blue);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .post-title a:hover {
            color: var(--primary-purple);
        }

        .post-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 15px;
            font-size: 0.85rem;
            color: #7f8c8d;
        }

        .post-meta span {
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .post-meta i {
            color: var(--primary-purple);
        }

        .post-excerpt {
            color: #555;
            line-height: 1.7;
            margin-bottom: 20px;
            font-size: 0.95rem;
            flex: 1;
        }

        .read-more {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 10px 22px;
            background: var(--gradient-2);
            color: white;
            text-decoration: none;
            border-radius: 25px;
            transition: all 0.3s ease;
            font-weight: 600;
            font-size: 0.9rem;
            align-self: flex-start;
        }

        .read-more:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }

        .read-more i {
            transition: transform 0.3s ease;
        }

        .read-more:hover i {
            transform: translateX(3px);
        }

        /* Hírlevél */
        .newsletter-widget {
            background: var(--gradient-3);
            border-radius: 15px;
            padding: 40px;
            margin-bottom: 50px;
            text-align: center;
            color: white;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
        }

        .newsletter-widget h3 {
            font-size: 2rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
        }

        .newsletter-widget p {
            font-size: 1.1rem;
            margin-bottom: 25px;
            opacity: 0.95;
        }

        .newsletter-form {
            display: flex;
            gap: 12px;
            max-width: 500px;
            margin: 0 auto;
            flex-wrap: wrap;
            justify-content: center;
        }

        .newsletter-form input {
            flex: 1;
            min-width: 250px;
            padding: 14px 20px;
            border-radius: 30px;
            border: none;
            font-size: 1rem;
            outline: none;
        }

        .newsletter-cta {
            padding: 14px 35px;
            background: white;
            color: var(--dark-purple);
            border: 2px solid rgba(255, 255, 255, 0.95);
            border-radius: 30px;
            font-weight: 700;
            cursor: pointer;
            transition: transform 0.25s ease, box-shadow 0.25s ease, background 0.25s ease, color 0.25s ease, border-color 0.25s ease;
            font-size: 1rem;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 170px;
            box-shadow: 0 8px 20px rgba(20, 0, 90, 0.18);
        }

        .newsletter-cta:hover,
        .newsletter-cta:focus-visible {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            color: white;
            border-color: white;
            transform: translateY(-3px);
            box-shadow: 0 14px 30px rgba(37, 99, 235, 0.35), 0 0 0 4px rgba(167, 139, 250, 0.24);
            outline: none;
        }

        .newsletter-cta i {
            font-size: 0.95rem;
            transition: transform 0.25s ease;
        }

        .newsletter-cta:hover i,
        .newsletter-cta:focus-visible i {
            transform: translateX(3px);
        }

        /* Lapozás */
        .pagination {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 10px;
            margin-top: 50px;
            flex-wrap: wrap;
        }

        .pagination a,
        .pagination span {
            padding: 10px 18px;
            background: white;
            color: var(--dark-blue);
            text-decoration: none;
            border-radius: 8px;
            border: 2px solid rgba(124, 58, 237, 0.2);
            transition: all 0.3s ease;
            font-weight: 600;
        }

        .pagination a:hover {
            background: var(--gradient-2);
            color: white;
            transform: translateY(-2px);
            border-color: var(--primary-purple);
        }

        .pagination span.active {
            background: var(--gradient-2);
            color: white;
            border-color: var(--primary-purple);
        }

        /* Kihívások fül stílusok */

        .challenges-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 60px 20px;
            background: var(--gradient-3);
            color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
        }

        .challenges-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.2);
        }

        .challenges-header p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        .challenges-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
            gap: 30px;
            margin-bottom: 50px;
        }

        .challenge-card {
            background: white;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid rgba(124, 58, 237, 0.1);
            display: flex;
            flex-direction: column;
            height: 100%;
        }

        .challenge-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 15px 40px rgba(124, 58, 237, 0.25);
        }

        .challenge-header-img {
            height: 220px;
            background-size: cover;
            background-position: center;
            position: relative;
        }

        .challenge-difficulty {
            position: absolute;
            top: 15px;
            right: 15px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            color: white;
            backdrop-filter: blur(10px);
        }

        .difficulty-easy   { background: rgba(39, 174, 96, 0.9); }
        .difficulty-medium { background: rgba(243, 156, 18, 0.9); }
        .difficulty-hard   { background: rgba(231, 76, 60, 0.9); }

        .challenge-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            padding: 8px 16px;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
            background: rgba(255,255,255,0.95);
            color: var(--dark-blue);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .challenge-content {
            padding: 25px;
            display: flex;
            flex-direction: column;
            flex: 1;
        }

        .challenge-title {
            font-size: 1.5rem;
            font-weight: bold;
            color: var(--dark-blue);
            margin-bottom: 12px;
        }

        .challenge-description {
            color: #555;
            line-height: 1.7;
            margin-bottom: 20px;
            font-size: 0.95rem;
        }

        .challenge-meta {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
            margin-bottom: 20px;
        }

        .meta-item {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #7f8c8d;
            font-size: 0.9rem;
        }

        .meta-item i      { color: var(--primary-purple); }
        .meta-item strong { color: var(--dark-blue); }

        .progress-section { margin-bottom: 20px; }

        .progress-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 8px;
            font-size: 0.9rem;
        }

        .progress-label { color: var(--dark-blue); font-weight: 600; }
        .progress-value { color: var(--primary-purple); font-weight: 600; }

        .progress-bar {
            height: 12px;
            background: #e0e0e0;
            border-radius: 10px;
            overflow: hidden;
        }

        .progress-bar-fill {
            height: 100%;
            background: var(--gradient-2);
            transition: width 0.8s ease;
            border-radius: 10px;
        }

        .challenge-actions {
            display: flex;
            gap: 12px;
            margin-top: auto;
        }

        .join-btn, .details-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: inherit;
        }

        .join-btn {
            background: var(--gradient-2);
            color: white;
        }

        .join-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
        }

        .join-btn.joined { background: #27ae60; }

        .details-btn {
            background: #f8f9fa;
            color: var(--dark-blue);
            border: 2px solid #e0e0e0;
        }

        .details-btn:hover {
            background: #e9ecef;
            border-color: var(--primary-purple);
        }

        /* Teljesítés beküldő form */
        .submission-form-section {
            background: white;
            border-radius: 15px;
            padding: 35px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 50px;
            border: 2px solid rgba(124, 58, 237, 0.1);
        }

        .submission-form-section h2 {
            font-size: 2rem;
            color: var(--dark-blue);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .submission-form-section h2 i { color: var(--primary-purple); }

        /* Teljesített kihívások */
        .completed-challenges { margin-bottom: 50px; }

        .completed-challenges h2 {
            font-size: 2rem;
            color: var(--dark-blue);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .completed-challenges h2 i { color: #27ae60; }

        .completed-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(180px, 1fr));
            gap: 20px;
        }

        .completed-card {
            background: white;
            padding: 25px;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            border: 2px solid rgba(39, 174, 96, 0.2);
            transition: transform 0.3s ease;
            position: relative;
        }

        .completed-card:hover { transform: translateY(-5px); }

        .checkmark {
            position: absolute;
            top: 10px;
            right: 10px;
            width: 30px;
            height: 30px;
            background: #27ae60;
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            font-size: 1.2rem;
        }

        .completed-icon {
            font-size: 3rem;
            margin-bottom: 12px;
        }

        .completed-title {
            font-weight: 600;
            color: var(--dark-blue);
            margin-bottom: 6px;
        }

        .completed-date {
            color: #7f8c8d;
            font-size: 0.85rem;
        }

        /* Hogyan működik */
        .how-it-works {
            background: var(--gradient-3);
            border-radius: 15px;
            padding: 50px 40px;
            color: white;
            margin-bottom: 50px;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
        }

        .how-it-works h2 {
            font-size: 2.2rem;
            text-align: center;
            margin-bottom: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .steps-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 25px;
        }

        .step-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 30px;
            border-radius: 12px;
            border: 2px solid rgba(255, 255, 255, 0.2);
            transition: transform 0.3s ease;
        }

        .step-card:hover {
            transform: translateY(-5px);
            background: rgba(255, 255, 255, 0.15);
        }

        .step-number {
            width: 50px;
            height: 50px;
            background: white;
            color: var(--dark-purple);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .step-title {
            font-size: 1.3rem;
            font-weight: 600;
            margin-bottom: 12px;
        }

        .step-description {
            font-size: 0.95rem;
            line-height: 1.7;
            opacity: 0.95;
        }

        /* Közösség fül stílusok */

        .community-header {
            text-align: center;
            margin-bottom: 50px;
            padding: 50px 20px;
            background:
                    linear-gradient(135deg, rgba(24, 0, 173, 0.9) 0%, rgba(91, 33, 182, 0.9) 100%),
                    url('https://images.unsplash.com/photo-1571902943202-507ec2618e8f?w=1200&q=80') center/cover;
            color: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
            position: relative;
            overflow: hidden;
        }

        .community-header::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(135deg, rgba(24, 0, 173, 0.85) 0%, rgba(91, 33, 182, 0.85) 100%);
            z-index: 1;
        }

        .community-header > * {
            position: relative;
            z-index: 2;
        }

        .community-header h1 {
            font-size: 3rem;
            margin-bottom: 15px;
            text-shadow: 2px 2px 4px rgba(0,0,0,0.3);
        }

        .community-header p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 700px;
            margin: 0 auto;
        }

        /* Új bejegyzés form */
        .create-post-form {
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            margin-bottom: 40px;
            border: 2px solid rgba(124, 58, 237, 0.1);
        }

        .create-post-form h2 {
            font-size: 1.8rem;
            color: var(--dark-blue);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .create-post-form h2 i { color: var(--primary-purple); }

        /* <?= $t['kh_cat_motivation'] ?>s szekció */
        .motivation-section {
            background: var(--gradient-3);
            border-radius: 15px;
            padding: 50px 40px;
            margin: 50px 0;
            text-align: center;
            color: white;
            box-shadow: 0 10px 30px rgba(91, 33, 182, 0.3);
        }

        .motivation-section h2 {
            font-size: 2.2rem;
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            color: white;
        }

        .motivation-section p {
            font-size: 1.2rem;
            opacity: 0.95;
            max-width: 800px;
            margin: 0 auto 30px;
            line-height: 1.8;
        }

        .motivation-quotes {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .quote-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 25px;
            border-radius: 12px;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }

        .quote-card i {
            font-size: 2rem;
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .quote-text {
            font-size: 1rem;
            font-style: italic;
            line-height: 1.6;
        }

        /* Bejegyzések */
        .posts-section { margin-top: 40px; }

        .section-title {
            font-size: 2rem;
            color: var(--dark-blue);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title i { color: var(--primary-purple); }

        .post-card {
            background: white;
            border-radius: 15px;
            padding: 30px;
            margin-bottom: 25px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 2px solid rgba(124, 58, 237, 0.1);
        }

        .post-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(124, 58, 237, 0.2);
        }

        .post-header {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .post-avatar {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--gradient-2);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.3rem;
            font-weight: bold;
            flex-shrink: 0;
        }

        .post-user-info { flex: 1; }

        .post-username {
            font-weight: 600;
            color: var(--dark-blue);
            font-size: 1.1rem;
            margin-bottom: 3px;
        }

        .post-card .post-meta {
            display: flex;
            gap: 15px;
            font-size: 0.85rem;
            color: #7f8c8d;
            margin-bottom: 0;
        }

        .post-card .post-meta span {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .post-card .post-meta i { color: var(--primary-purple); }

        .post-category-badge {
            padding: 6px 14px;
            background: var(--gradient-2);
            color: white;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .post-card .post-content { margin-bottom: 20px; }

        .post-card .post-title {
            font-size: 1.6rem;
            color: var(--dark-blue);
            margin-bottom: 12px;
            line-height: 1.4;
        }

        .post-text {
            color: #555;
            line-height: 1.8;
            font-size: 1rem;
        }

        .post-actions {
            display: flex;
            gap: 20px;
            padding-top: 20px;
            border-top: 2px solid #f0f0f0;
        }

        .post-action {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            background: #f8f9fa;
            border: none;
            border-radius: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.9rem;
            color: #555;
            font-weight: 600;
            font-family: inherit;
        }

        .post-action:hover {
            background: var(--gradient-2);
            color: white;
            transform: translateY(-2px);
        }

        .post-action i { font-size: 1.1rem; }

        /* KÖZÖS FORM STÍLUSOK */

        .form-group { margin-bottom: 20px; }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--dark-blue);
            font-weight: 600;
            font-size: 0.95rem;
        }

        .form-group label i {
            color: var(--primary-purple);
            margin-right: 6px;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            font-family: inherit;
            box-sizing: border-box;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary-purple);
            box-shadow: 0 0 0 3px rgba(124, 58, 237, 0.1);
        }

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
        }

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .submit-btn {
            width: 100%;
            padding: 15px;
            background: var(--gradient-2);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: inherit;
        }

        .submit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(124, 58, 237, 0.4);
        }

        /* Fájlfeltöltés */
        .file-upload-area {
            border: 3px dashed #e0e0e0;
            border-radius: 10px;
            padding: 30px;
            text-align: center;
            transition: all 0.3s ease;
            cursor: pointer;
            background: #f8f9fa;
        }

        .file-upload-area:hover {
            border-color: var(--primary-purple);
            background: #f0f4ff;
        }

        .file-upload-area.dragover {
            border-color: var(--primary-purple);
            background: #e8f0ff;
        }

        .file-upload-area i {
            font-size: 3rem;
            color: var(--primary-purple);
            margin-bottom: 15px;
        }

        .file-upload-text {
            color: #555;
            font-size: 0.95rem;
            margin-bottom: 10px;
        }

        .file-upload-hint {
            color: #7f8c8d;
            font-size: 0.85rem;
        }

        #imagePreview {
            display: none;
            margin-top: 15px;
            max-width: 100%;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0,0,0,0.1);
        }

        /* RESZPONZÍV */

        @media (max-width: 768px) {
            .hub-tabs { flex-direction: column; }
            .tab-btn { min-width: auto; }

            .blog-header h1,
            .challenges-header h1,
            .community-header h1 { font-size: 2rem; }

            .blog-posts,
            .challenges-grid { grid-template-columns: 1fr; }

            .newsletter-widget { padding: 30px 20px; }
            .newsletter-form { flex-direction: column; }
            .newsletter-form input { min-width: 100%; }

            .form-row { grid-template-columns: 1fr; }

            .how-it-works { padding: 40px 25px; }

            .post-actions { flex-wrap: wrap; gap: 10px; }
        }

        /* Kihívás teljesítés és modal stílusok */
        .teljesit-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            font-size: 0.95rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            font-family: inherit;
            background: var(--gradient-2);
            color: white;
        }

        .teljesit-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(124, 58, 237, 0.4);
        }

        .teljesit-btn.is-done {
            background: #27ae60;
            color: white;
        }

        .teljesit-btn.is-done:hover {
            background: #219653;
            box-shadow: 0 5px 20px rgba(39, 174, 96, 0.4);
        }

        .card-done {
            border: 2px solid #27ae60 !important;
            box-shadow: 0 10px 30px rgba(39, 174, 96, 0.15) !important;
        }

        .card-done-badge {
            position: absolute;
            top: 15px;
            left: 15px;
            background: #27ae60;
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 0.8rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 6px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.15);
            z-index: 2;
        }

        /* Felugró ablakok */
        .kh-modal-overlay {
            position: fixed;
            inset: 0;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 9999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            animation: fadeInOverlay 0.3s ease;
        }

        .kh-modal {
            background: white;
            border-radius: 20px;
            width: 100%;
            max-width: 480px;
            padding: 40px;
            text-align: center;
            position: relative;
            box-shadow: 0 15px 50px rgba(0,0,0,0.2);
            animation: scaleInModal 0.3s cubic-bezier(0.34, 1.56, 0.64, 1);
        }

        .kh-modal-close {
            position: absolute;
            top: 20px;
            right: 20px;
            border: none;
            background: transparent;
            font-size: 1.8rem;
            color: #7f8c8d;
            cursor: pointer;
            transition: color 0.2s;
            line-height: 1;
        }

        .kh-modal-close:hover {
            color: #333;
        }

        .kh-modal-icon {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(124, 58, 237, 0.1);
            color: var(--primary-purple);
            font-size: 2.2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
        }

        .kh-modal-icon.kh-icon-success {
            background: rgba(39, 174, 96, 0.1);
            color: #27ae60;
        }

        .kh-modal-icon.kh-icon-info {
            background: rgba(37, 99, 235, 0.1);
            color: #2563eb;
        }

        .kh-modal h3 {
            font-size: 1.6rem;
            color: var(--dark-blue);
            margin-bottom: 12px;
            font-weight: 700;
        }

        .kh-modal p {
            font-size: 1rem;
            color: #555;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        .kh-modal-btns {
            display: flex;
            gap: 15px;
            justify-content: center;
        }

        .kh-modal-btn-primary, .kh-modal-btn-secondary {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            padding: 12px 24px;
            border-radius: 10px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.25s ease;
            font-size: 0.95rem;
            cursor: pointer;
            border: none;
            font-family: inherit;
        }

        .kh-modal-btn-primary {
            background: var(--gradient-2);
            color: white;
        }

        .kh-modal-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(124, 58, 237, 0.3);
        }

        .kh-modal-btn-secondary {
            background: #f1f5f9;
            color: #334155;
        }

        .kh-modal-btn-secondary:hover {
            background: #e2e8f0;
            color: #1e293b;
        }

        @keyframes fadeInOverlay {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes scaleInModal {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }

        .count-bump {
            animation: bump 0.4s ease;
        }

        @keyframes bump {
            0% { transform: scale(1); }
            50% { transform: scale(1.3); color: #27ae60; font-weight: 700; }
            100% { transform: scale(1); }
        }
    </style>

    <div class="hub-container">

        <!-- Fülnavigáció -->
        <div class="hub-tabs" role="tablist">
            <button class="tab-btn <?php echo $active_tab === 'blog' ? 'active' : ''; ?>"
                    onclick="switchTab('blog')"
                    role="tab"
                    aria-selected="<?php echo $active_tab === 'blog' ? 'true' : 'false'; ?>">
                <i class="fas fa-book-open"></i> <?= $t['kh_tab_blog'] ?>
            </button>
            <button class="tab-btn <?php echo $active_tab === 'kihivasok' ? 'active' : ''; ?>"
                    onclick="switchTab('kihivasok')"
                    role="tab"
                    aria-selected="<?php echo $active_tab === 'kihivasok' ? 'true' : 'false'; ?>">
                <i class="fas fa-trophy"></i> <?= $t['kh_tab_challenges'] ?>
            </button>
            <button class="tab-btn <?php echo $active_tab === 'kozosseg' ? 'active' : ''; ?>"
                    onclick="switchTab('kozosseg')"
                    role="tab"
                    aria-selected="<?php echo $active_tab === 'kozosseg' ? 'true' : 'false'; ?>">
                <i class="fas fa-users"></i> <?= $t['kh_tab_community'] ?>
            </button>
        </div>

        <!-- Blog fül -->
        <div id="tab-blog" class="tab-content <?php echo $active_tab === 'blog' ? 'active' : ''; ?>">

            <div class="blog-header">
                <h1><i class="fas fa-book-open"></i> <?= $t['kh_tab_blog'] ?></h1>
                <p><?= $t['kh_blog_desc'] ?></p>
            </div>

            <?php
            $blog_posts = [
                [
                    'url' => 'https://www.mayoclinic.org/healthy-lifestyle/fitness/in-depth/strength-training/art-20046670',
                    'category' => 'edzestippek',
                    'category_label' => 'kh_cat_training',
                    'image' => 'https://images.unsplash.com/photo-1534438327276-14e5300c3a48?w=800&q=80',
                    'alt' => 'kh_b1_img_alt',
                    'title' => 'kh_b1_title',
                    'date' => 'kh_b1_date',
                    'source' => 'Mayo Clinic',
                    'excerpt' => 'kh_b1_exc',
                ],
                [
                    'url' => 'https://www.strongerbyscience.com/how-to-squat/',
                    'category' => 'edzestippek',
                    'category_label' => 'kh_cat_training',
                    'image' => 'https://images.unsplash.com/photo-1571019614242-c5c5dee9f50b?w=800&q=80',
                    'alt' => 'kh_b2_img_alt',
                    'title' => 'kh_b2_title',
                    'date' => 'kh_b2_date',
                    'source' => 'Stronger by Science',
                    'excerpt' => 'kh_b2_exc',
                ],
                [
                    'url' => 'https://www.nhs.uk/live-well/exercise/how-to-warm-up-before-exercising/',
                    'category' => 'edzestippek',
                    'category_label' => 'kh_cat_training',
                    'image' => 'https://images.unsplash.com/photo-1581009146145-b5ef050c2e1e?w=800&q=80',
                    'alt' => 'kh_b3_img_alt',
                    'title' => 'kh_b3_title',
                    'date' => 'kh_b3_date',
                    'source' => 'NHS',
                    'excerpt' => 'kh_b3_exc',
                ],
                [
                    'url' => 'https://www.health.com/nutrition/how-much-protein-per-day',
                    'category' => 'tudomany',
                    'category_label' => 'kh_cat_science',
                    'image' => 'https://images.unsplash.com/photo-1576678927484-cc907957088c?w=800&q=80',
                    'alt' => 'kh_b4_img_alt',
                    'title' => 'kh_b4_title',
                    'date' => 'kh_b4_date',
                    'source' => 'Health',
                    'excerpt' => 'kh_b4_exc',
                ],
                [
                    'url' => 'https://www.sleepfoundation.org/physical-activity/exercise-and-sleep',
                    'category' => 'tudomany',
                    'category_label' => 'kh_cat_science',
                    'image' => 'https://images.unsplash.com/photo-1540206395-68808572332f?w=800&q=80',
                    'alt' => 'kh_b5_img_alt',
                    'title' => 'kh_b5_title',
                    'date' => 'kh_b5_date',
                    'source' => 'Sleep Foundation',
                    'excerpt' => 'kh_b5_exc',
                ],
                [
                    'url' => 'https://www.health.com/fitness/warm-up',
                    'category' => 'edzestippek',
                    'category_label' => 'kh_cat_training',
                    'image' => 'https://images.unsplash.com/photo-1518611012118-696072aa579a?w=800&q=80',
                    'alt' => 'kh_b6_img_alt',
                    'title' => 'kh_b6_title',
                    'date' => 'kh_b6_date',
                    'source' => 'Health',
                    'excerpt' => 'kh_b6_exc',
                ],
            ];
            ?>

            <div class="blog-posts">
                <?php foreach ($blog_posts as $post): ?>
                <article class="blog-post" data-category="<?= htmlspecialchars($post['category']) ?>">
                    <img src="<?= htmlspecialchars($post['image']) ?>" alt="<?= $t[$post['alt']] ?>" class="post-image">
                    <div class="post-content">
                        <span class="post-category"><?= $t[$post['category_label']] ?></span>
                        <h2 class="post-title">
                            <a href="<?= htmlspecialchars($post['url']) ?>" target="_blank" rel="noopener noreferrer"><?= $t[$post['title']] ?></a>
                        </h2>
                        <div class="post-meta">
                            <span><i class="far fa-calendar"></i> <?= $t[$post['date']] ?></span>
                            <span><i class="fas fa-external-link-alt"></i> <?= $t['kh_source'] ?>: <?= htmlspecialchars($post['source']) ?></span>
                        </div>
                        <p class="post-excerpt">
                            <?= $t[$post['excerpt']] ?>
                        </p>
                        <a href="<?= htmlspecialchars($post['url']) ?>" class="read-more" target="_blank" rel="noopener noreferrer">
                            <?= $t['kh_read_more'] ?> <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <!-- Hírlevél feliratkozás -->
            <div class="newsletter-widget">
                <h3><i class="fas fa-envelope"></i> <?= $t['kh_news_title'] ?></h3>
                <p><?= $t['kh_news_desc'] ?></p>
                <div class="newsletter-form">
                    <a class="newsletter-cta" href="<?= $base_url ?>/auth/Register.php?newsletter=1">
                        <?= $t['kh_news_btn'] ?> <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
        </div>

        <!-- Kihívások fül -->
        <div id="tab-kihivasok" class="tab-content <?php echo $active_tab === 'kihivasok' ? 'active' : ''; ?>">

            <div class="challenges-header">
                <h1><i class="fas fa-trophy"></i> <?= $t['kh_tab_challenges'] ?></h1>
                <p><?= $t['kh_chal_desc'] ?></p>
            </div>

            <div class="challenges-grid">
                <!-- Kihívás 1 -->
                <?php $c1_done = in_array('c1', $user_teljesitett); $c1_cnt = $kihivas_counts['c1'] ?? 0; ?>
                <div class="challenge-card <?= $c1_done ? 'card-done' : '' ?>" data-id="c1">
                    <div class="challenge-header-img" style="background-image: url('https://images.unsplash.com/photo-1476480862126-209bfaa8edc8?w=800&q=80');">
                        <?php if ($c1_done): ?><div class="card-done-badge"><i class="fas fa-check-circle"></i> <?= $t['kh_done_badge'] ?></div><?php endif; ?>
                        <div class="challenge-badge"><i class="fas fa-running"></i> <?= $t['kh_chal_run'] ?></div>
                        <div class="challenge-difficulty difficulty-medium"><?= $t['kh_chal_med'] ?></div>
                    </div>
                    <div class="challenge-content">
                        <h3 class="challenge-title"><?= $t['kh_c1_title'] ?></h3>
                        <p class="challenge-description"><?= $t['kh_c1_desc'] ?></p>
                        <div class="challenge-meta">
                            <div class="meta-item"><i class="far fa-clock"></i><span><strong>31 <?= $t['kh_chal_days'] ?></strong> <?= $t['kh_chal_left'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-users"></i><span><strong class="done-count" data-id="c1"><?= $c1_cnt ?></strong> <?= $t['kh_done_count'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-chart-line"></i><span><strong><?= $t['kh_chal_adv'] ?></strong></span></div>
                        </div>
                        <div class="challenge-actions">
                            <button class="teljesit-btn <?= $c1_done ? 'is-done' : '' ?>" data-id="c1">
                                <?php if ($c1_done): ?><i class="fas fa-check-circle"></i> <?= $t['kh_btn_already_done'] ?><?php else: ?><i class="fas fa-flag-checkered"></i> <?= $t['kh_btn_mark_done'] ?><?php endif; ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kihívás 2 -->
                <?php $c2_done = in_array('c2', $user_teljesitett); $c2_cnt = $kihivas_counts['c2'] ?? 0; ?>
                <div class="challenge-card <?= $c2_done ? 'card-done' : '' ?>" data-id="c2">
                    <div class="challenge-header-img" style="background-image: url('https://images.unsplash.com/photo-1517836357463-d25dfeac3438?w=800&q=80');">
                        <?php if ($c2_done): ?><div class="card-done-badge"><i class="fas fa-check-circle"></i> <?= $t['kh_done_badge'] ?></div><?php endif; ?>
                        <div class="challenge-badge"><i class="fas fa-dumbbell"></i> <?= $t['kh_chal_strength'] ?></div>
                        <div class="challenge-difficulty difficulty-easy"><?= $t['kh_chal_easy'] ?></div>
                    </div>
                    <div class="challenge-content">
                        <h3 class="challenge-title"><?= $t['kh_c2_title'] ?></h3>
                        <p class="challenge-description"><?= $t['kh_c2_desc'] ?></p>
                        <div class="challenge-meta">
                            <div class="meta-item"><i class="far fa-clock"></i><span><strong>31 <?= $t['kh_chal_days'] ?></strong> <?= $t['kh_chal_left'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-users"></i><span><strong class="done-count" data-id="c2"><?= $c2_cnt ?></strong> <?= $t['kh_done_count'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-chart-line"></i><span><strong><?= $t['kh_chal_beg'] ?></strong></span></div>
                        </div>
                        <div class="challenge-actions">
                            <button class="teljesit-btn <?= $c2_done ? 'is-done' : '' ?>" data-id="c2">
                                <?php if ($c2_done): ?><i class="fas fa-check-circle"></i> <?= $t['kh_btn_already_done'] ?><?php else: ?><i class="fas fa-flag-checkered"></i> <?= $t['kh_btn_mark_done'] ?><?php endif; ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kihívás 3 -->
                <?php $c3_done = in_array('c3', $user_teljesitett); $c3_cnt = $kihivas_counts['c3'] ?? 0; ?>
                <div class="challenge-card <?= $c3_done ? 'card-done' : '' ?>" data-id="c3">
                    <div class="challenge-header-img" style="background-image: url('https://images.unsplash.com/photo-1517838277536-f5f99be501cd?w=800&q=80');">
                        <?php if ($c3_done): ?><div class="card-done-badge"><i class="fas fa-check-circle"></i> <?= $t['kh_done_badge'] ?></div><?php endif; ?>
                        <div class="challenge-badge"><i class="fas fa-mountain"></i> <?= $t['kh_chal_hike'] ?></div>
                        <div class="challenge-difficulty difficulty-hard"><?= $t['kh_chal_hard'] ?></div>
                    </div>
                    <div class="challenge-content">
                        <h3 class="challenge-title"><?= $t['kh_c3_title'] ?></h3>
                        <p class="challenge-description"><?= $t['kh_c3_desc'] ?></p>
                        <div class="challenge-meta">
                            <div class="meta-item"><i class="far fa-clock"></i><span><strong>31 <?= $t['kh_chal_days'] ?></strong> <?= $t['kh_chal_left'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-users"></i><span><strong class="done-count" data-id="c3"><?= $c3_cnt ?></strong> <?= $t['kh_done_count'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-chart-line"></i><span><strong><?= $t['kh_chal_adv'] ?></strong></span></div>
                        </div>
                        <div class="challenge-actions">
                            <button class="teljesit-btn <?= $c3_done ? 'is-done' : '' ?>" data-id="c3">
                                <?php if ($c3_done): ?><i class="fas fa-check-circle"></i> <?= $t['kh_btn_already_done'] ?><?php else: ?><i class="fas fa-flag-checkered"></i> <?= $t['kh_btn_mark_done'] ?><?php endif; ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kihívás 4 -->
                <?php $c4_done = in_array('c4', $user_teljesitett); $c4_cnt = $kihivas_counts['c4'] ?? 0; ?>
                <div class="challenge-card <?= $c4_done ? 'card-done' : '' ?>" data-id="c4">
                    <div class="challenge-header-img" style="background-image: url('https://images.unsplash.com/photo-1571019613454-1cb2f99b2d8b?w=800&q=80');">
                        <?php if ($c4_done): ?><div class="card-done-badge"><i class="fas fa-check-circle"></i> <?= $t['kh_done_badge'] ?></div><?php endif; ?>
                        <div class="challenge-badge"><i class="fas fa-sun"></i> <?= $t['kh_chal_dawn'] ?></div>
                        <div class="challenge-difficulty difficulty-medium"><?= $t['kh_chal_med'] ?></div>
                    </div>
                    <div class="challenge-content">
                        <h3 class="challenge-title"><?= $t['kh_c4_title'] ?></h3>
                        <p class="challenge-description"><?= $t['kh_c4_desc'] ?></p>
                        <div class="challenge-meta">
                            <div class="meta-item"><i class="far fa-clock"></i><span><strong>31 <?= $t['kh_chal_days'] ?></strong> <?= $t['kh_chal_left'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-users"></i><span><strong class="done-count" data-id="c4"><?= $c4_cnt ?></strong> <?= $t['kh_done_count'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-chart-line"></i><span><strong><?= $t['kh_chal_med'] ?></strong></span></div>
                        </div>
                        <div class="challenge-actions">
                            <button class="teljesit-btn <?= $c4_done ? 'is-done' : '' ?>" data-id="c4">
                                <?php if ($c4_done): ?><i class="fas fa-check-circle"></i> <?= $t['kh_btn_already_done'] ?><?php else: ?><i class="fas fa-flag-checkered"></i> <?= $t['kh_btn_mark_done'] ?><?php endif; ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kihívás 5 -->
                <?php $c5_done = in_array('c5', $user_teljesitett); $c5_cnt = $kihivas_counts['c5'] ?? 0; ?>
                <div class="challenge-card <?= $c5_done ? 'card-done' : '' ?>" data-id="c5">
                    <div class="challenge-header-img" style="background-image: url('https://images.unsplash.com/photo-1549060279-7e168fcee0c2?w=800&q=80');">
                        <?php if ($c5_done): ?><div class="card-done-badge"><i class="fas fa-check-circle"></i> <?= $t['kh_done_badge'] ?></div><?php endif; ?>
                        <div class="challenge-badge"><i class="fas fa-bicycle"></i> <?= $t['kh_chal_bike'] ?></div>
                        <div class="challenge-difficulty difficulty-hard"><?= $t['kh_chal_hard'] ?></div>
                    </div>
                    <div class="challenge-content">
                        <h3 class="challenge-title"><?= $t['kh_c5_title'] ?></h3>
                        <p class="challenge-description"><?= $t['kh_c5_desc'] ?></p>
                        <div class="challenge-meta">
                            <div class="meta-item"><i class="far fa-clock"></i><span><strong>31 <?= $t['kh_chal_days'] ?></strong> <?= $t['kh_chal_left'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-users"></i><span><strong class="done-count" data-id="c5"><?= $c5_cnt ?></strong> <?= $t['kh_done_count'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-chart-line"></i><span><strong><?= $t['kh_chal_adv'] ?></strong></span></div>
                        </div>
                        <div class="challenge-actions">
                            <button class="teljesit-btn <?= $c5_done ? 'is-done' : '' ?>" data-id="c5">
                                <?php if ($c5_done): ?><i class="fas fa-check-circle"></i> <?= $t['kh_btn_already_done'] ?><?php else: ?><i class="fas fa-flag-checkered"></i> <?= $t['kh_btn_mark_done'] ?><?php endif; ?>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Kihívás 6 -->
                <?php $c6_done = in_array('c6', $user_teljesitett); $c6_cnt = $kihivas_counts['c6'] ?? 0; ?>
                <div class="challenge-card <?= $c6_done ? 'card-done' : '' ?>" data-id="c6">
                    <div class="challenge-header-img" style="background-image: url('https://images.unsplash.com/photo-1593079831268-3381b0db4a77?w=800&q=80');">
                        <?php if ($c6_done): ?><div class="card-done-badge"><i class="fas fa-check-circle"></i> <?= $t['kh_done_badge'] ?></div><?php endif; ?>
                        <div class="challenge-badge"><i class="fas fa-apple-alt"></i> <?= $t['kh_cat_nutrition'] ?></div>
                        <div class="challenge-difficulty difficulty-easy"><?= $t['kh_chal_easy'] ?></div>
                    </div>
                    <div class="challenge-content">
                        <h3 class="challenge-title"><?= $t['kh_c6_title'] ?></h3>
                        <p class="challenge-description"><?= $t['kh_c6_desc'] ?></p>
                        <div class="challenge-meta">
                            <div class="meta-item"><i class="far fa-clock"></i><span><strong>31 <?= $t['kh_chal_days'] ?></strong> <?= $t['kh_chal_left'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-users"></i><span><strong class="done-count" data-id="c6"><?= $c6_cnt ?></strong> <?= $t['kh_done_count'] ?></span></div>
                            <div class="meta-item"><i class="fas fa-chart-line"></i><span><strong><?= $t['kh_chal_beg'] ?></strong></span></div>
                        </div>
                        <div class="challenge-actions">
                            <button class="teljesit-btn <?= $c6_done ? 'is-done' : '' ?>" data-id="c6">
                                <?php if ($c6_done): ?><i class="fas fa-check-circle"></i> <?= $t['kh_btn_already_done'] ?><?php else: ?><i class="fas fa-flag-checkered"></i> <?= $t['kh_btn_mark_done'] ?><?php endif; ?>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bejelentkezési modal -->
            <div id="loginModal" class="kh-modal-overlay" style="display:none;">
                <div class="kh-modal">
                    <button class="kh-modal-close" onclick="document.getElementById('loginModal').style.display='none'">&times;</button>
                    <div class="kh-modal-icon"><i class="fas fa-lock"></i></div>
                    <h3><?= $t['kh_login_required_title'] ?></h3>
                    <p><?= $t['kh_login_required_desc'] ?></p>
                    <div class="kh-modal-btns">
                        <a href="<?= $base_url ?>/auth/Login.php" class="kh-modal-btn-primary"><i class="fas fa-sign-in-alt"></i> <?= $t['nav_login'] ?></a>
                        <a href="<?= $base_url ?>/auth/Register.php" class="kh-modal-btn-secondary"><i class="fas fa-user-plus"></i> <?= $t['auth_reg_title'] ?></a>
                    </div>
                </div>
            </div>

            <!-- Teljesítés visszaigazoló modal -->
            <div id="doneModal" class="kh-modal-overlay" style="display:none;">
                <div class="kh-modal kh-modal-success">
                    <div class="kh-modal-icon kh-icon-success"><i class="fas fa-trophy"></i></div>
                    <h3><?= $t['kh_done_modal_title'] ?></h3>
                    <p id="doneModalText"><?= $t['kh_done_modal_text'] ?></p>
                    <button class="kh-modal-btn-primary" onclick="document.getElementById('doneModal').style.display='none'"><?= $t['kh_done_modal_thanks'] ?></button>
                </div>
            </div>

            <!-- Már teljesítve modal -->
            <div id="alreadyDoneModal" class="kh-modal-overlay" style="display:none;">
                <div class="kh-modal">
                    <button class="kh-modal-close" onclick="document.getElementById('alreadyDoneModal').style.display='none'">&times;</button>
                    <div class="kh-modal-icon kh-icon-info"><i class="fas fa-check-double"></i></div>
                    <h3><?= $t['kh_already_done_title'] ?></h3>
                    <p><?= $t['kh_already_done_desc'] ?></p>
                    <button class="kh-modal-btn-primary" onclick="document.getElementById('alreadyDoneModal').style.display='none'"><?= $t['kh_modal_ok'] ?></button>
                </div>
            </div>

        </div>


        <!-- Közösség fül -->
        <div id="tab-kozosseg" class="tab-content <?php echo $active_tab === 'kozosseg' ? 'active' : ''; ?>">

            <div class="community-header">
                <h1><i class="fas fa-users"></i> <?= $t['kh_tab_community'] ?></h1>
                <p><?= $t['kh_com_desc'] ?></p>
            </div>

            <!-- Új bejegyzés létrehozása form -->
            <div class="create-post-form">
                <h2><i class="fas fa-edit"></i> <?= $t['kh_cp_title'] ?></h2>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <p><?= $t['kh_post_login_required_desc'] ?></p>
                    <div class="kh-modal-btns" style="justify-content:flex-start;margin-top:1rem;">
                        <a href="<?= $base_url ?>/auth/Login.php" class="kh-modal-btn-primary"><i class="fas fa-sign-in-alt"></i> <?= $t['nav_login'] ?></a>
                        <a href="<?= $base_url ?>/auth/Register.php" class="kh-modal-btn-secondary"><i class="fas fa-user-plus"></i> <?= $t['auth_reg_title'] ?></a>
                    </div>
                <?php else: ?>
                <form id="createPostForm">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="postAuthor"><i class="fas fa-user"></i> <?= $t['kh_sub_name'] ?></label>
                            <input type="text" id="postAuthor" class="form-control" placeholder="<?= $t['kh_sub_name_ph'] ?>" value="<?php echo htmlspecialchars($user_name ?? ''); ?>" required>
                        </div>
                        <div class="form-group">
                            <label for="postCategory"><i class="fas fa-tag"></i> <?= $t['kh_cp_cat'] ?></label>
                            <select id="postCategory" class="form-control" required>
                                <option value=""><?= $t['kh_cp_cat_ph'] ?></option>
                                <option value="training"><?= $t['kh_cat_training'] ?></option>
                                <option value="nutrition"><?= $t['kh_cat_nutrition'] ?></option>
                                <option value="motivation"><?= $t['kh_cat_motivation'] ?></option>
                                <option value="question"><?= $t['kh_cp_cat_q'] ?></option>
                                <option value="success"><?= $t['kh_cp_cat_suc'] ?></option>
                                <option value="partner"><?= $t['kh_cp_cat_partner'] ?></option>
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="postTitle"><i class="fas fa-heading"></i> <?= $t['kh_cp_title_l'] ?></label>
                        <input type="text" id="postTitle" class="form-control" placeholder="<?= $t['kh_cp_title_ph'] ?>" required>
                    </div>
                    <div class="form-group">
                        <label for="postContent"><i class="fas fa-align-left"></i> <?= $t['kh_cp_cont_l'] ?></label>
                        <textarea id="postContent" class="form-control" placeholder="<?= $t['kh_cp_cont_ph'] ?>" required></textarea>
                    </div>
                    <button type="submit" class="submit-btn">
                        <i class="fas fa-paper-plane"></i> <?= $t['kh_cp_submit'] ?>
                    </button>
                </form>
                <?php endif; ?>
            </div>

            <!-- <?= $t['kh_cat_motivation'] ?>s szekció -->
            <div class="motivation-section">
                <h2><i class="fas fa-fire"></i> <?= $t['kh_mot_title'] ?></h2>
                <p><?= $t['kh_mot_desc'] ?></p>
                <div class="motivation-quotes">
                    <div class="quote-card">
                        <i class="fas fa-quote-left"></i>
                        <div class="quote-text"><?= $t['kh_mot_q1'] ?></div>
                    </div>
                    <div class="quote-card">
                        <i class="fas fa-quote-left"></i>
                        <div class="quote-text"><?= $t['kh_mot_q2'] ?></div>
                    </div>
                    <div class="quote-card">
                        <i class="fas fa-quote-left"></i>
                        <div class="quote-text"><?= $t['kh_mot_q3'] ?></div>
                    </div>
                </div>
            </div>

            <!-- Bejegyzések -->
            <div class="posts-section">
                <h2 class="section-title"><i class="fas fa-comments"></i> <?= $t['kh_post_title'] ?></h2>

                <?php if (empty($community_posts)): ?>
                    <div style="text-align: center; padding: 40px; color: #7f8c8d;">
                        <i class="fas fa-comment-slash" style="font-size: 3rem; margin-bottom: 15px; color: #cbd5e1;"></i>
                        <p><?= $t['kh_post_empty'] ?></p>
                    </div>
                <?php else: ?>
                    <?php foreach ($community_posts as $post): ?>
                        <?php 
                        // Monogram generálása
                        $words = explode(' ', $post['author_name']);
                        $initials = '';
                        foreach ($words as $w) {
                            if (!empty($w)) {
                                $initials .= mb_substr($w, 0, 1, 'UTF-8');
                            }
                        }
                        $initials = mb_strtoupper(mb_substr($initials, 0, 2, 'UTF-8'));
                        
                        // Idő relatív formázása egyszerűen
                        $date = date('Y-m-d H:i', strtotime($post['created_at']));
                        ?>
                        <div class="post-card">
                            <div class="post-header">
                                <div class="post-avatar"><?php echo htmlspecialchars($initials); ?></div>
                                <div class="post-user-info">
                                    <div class="post-username"><?php echo htmlspecialchars($post['author_name']); ?></div>
                                    <div class="post-meta">
                                        <span><i class="far fa-clock"></i> <?php echo $date; ?></span>
                                    </div>
                                </div>
                                <div class="post-category-badge"><?php echo htmlspecialchars(khCommunityCategoryLabel($post['category'], $community_category_labels)); ?></div>
                            </div>
                            <div class="post-content">
                                <h3 class="post-title"><?php echo htmlspecialchars($post['title']); ?></h3>
                                <p class="post-text"><?php echo nl2br(htmlspecialchars($post['content'])); ?></p>
                            </div>
                            <div class="post-actions">
                                <button class="post-action"><i class="far fa-heart"></i><span>0 <?= $t['kh_post_likes'] ?></span></button>
                                <button class="post-action"><i class="far fa-comment"></i><span>0 <?= $t['kh_post_comments'] ?></span></button>
                                <button class="post-action"><i class="far fa-share-square"></i><span><?= $t['kh_post_share'] ?></span></button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

            </div>
        </div>

    </div>

    <script>
        // Fülek kezelése
        function switchTab(tabName) {
            // Összes tab elrejtése
            document.querySelectorAll('.tab-content').forEach(function(tab) {
                tab.classList.remove('active');
            });

            // Összes gomb deaktiválása
            document.querySelectorAll('.tab-btn').forEach(function(btn) {
                btn.classList.remove('active');
                btn.setAttribute('aria-selected', 'false');
            });

            // Kiválasztott tab megjelenítése
            document.getElementById('tab-' + tabName).classList.add('active');

            // Kiválasztott gomb aktiválása
            var activeBtn = document.querySelector('[onclick="switchTab(\'' + tabName + '\')"]');
            if (activeBtn) {
                activeBtn.classList.add('active');
                activeBtn.setAttribute('aria-selected', 'true');
            }

            // URL frissítése (oldal újratöltés nélkül)
            var url = new URL(window.location);
            url.searchParams.set('tab', tabName);
            window.history.pushState({tab: tabName}, '', url);

            // Progress bar animáció kihívás tabnál
            if (tabName === 'kihivasok') {
                setTimeout(function() {
                    document.querySelectorAll('.progress-bar-fill').forEach(function(bar) {
                        var width = bar.style.width;
                        bar.style.width = '0%';
                        setTimeout(function() { bar.style.width = width; }, 50);
                    });
                }, 50);
            }

            // Oldal tetejére görgetés
            window.scrollTo({ top: 0, behavior: 'smooth' });
        }

        // Böngésző vissza/előre gombja
        window.addEventListener('popstate', function(e) {
            if (e.state && e.state.tab) {
                switchTab(e.state.tab);
            }
        });

        // KIHÍVÁS TELJESÍTÉS
        var isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
        var khChallengeText = {
            saving: <?= json_encode($t['kh_saving']) ?>,
            alreadyDone: <?= json_encode($t['kh_btn_already_done']) ?>,
            markDone: <?= json_encode($t['kh_btn_mark_done']) ?>,
            doneBadge: <?= json_encode($t['kh_done_badge']) ?>,
            doneModalCount: <?= json_encode($t['kh_done_modal_count']) ?>,
            genericError: <?= json_encode($t['kh_generic_error']) ?>,
            networkError: <?= json_encode($t['kh_network_error']) ?>
        };
        var khPostText = {
            saveSuccess: <?= json_encode($t['kh_post_save_success']) ?>,
            saveError: <?= json_encode($t['kh_post_save_error']) ?>,
            unexpectedError: <?= json_encode($t['kh_save_unexpected_error']) ?>
        };

        //Kattintas figyelo
        document.querySelectorAll('.teljesit-btn').forEach(function(btn) {
            btn.addEventListener('click', function() {
                var kihivasId = this.dataset.id;
                var self = this;

                // Ha már teljesítve van, mutasd a "már teljesítve" modalt
                if (self.classList.contains('is-done')) {
                    document.getElementById('alreadyDoneModal').style.display = 'flex';
                    return;
                }

                // Ha nincs bejelentkezve, mutasd a login modalt
                if (!isLoggedIn) {
                    document.getElementById('loginModal').style.display = 'flex';
                    return;
                }

                // Gomb tiltása dupla kattintás ellen
                self.disabled = true;
                self.innerHTML = '<i class="fas fa-spinner fa-spin"></i> ' + khChallengeText.saving;

                //Api keres inditasa
                fetch('api/kihivas_teljesit.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ kihivas_id: kihivasId })
                })
                .then(function(r) { return r.json(); })
                .then(function(data) {
                    if (data.success) {
                        if (data.already) {
                            // Már teljesítve volt – frissítsük a UI-t
                            self.classList.add('is-done');
                            self.innerHTML = '<i class="fas fa-check-circle"></i> ' + khChallengeText.alreadyDone;
                            self.disabled = false;
                            document.getElementById('alreadyDoneModal').style.display = 'flex';
                        } else {
                            // Sikeres teljesítés
                            self.classList.add('is-done');
                            self.innerHTML = '<i class="fas fa-check-circle"></i> ' + khChallengeText.alreadyDone;
                            self.disabled = false;

                            // Kártya vizuális frissítése
                            var card = self.closest('.challenge-card');
                            card.classList.add('card-done');
                            if (!card.querySelector('.card-done-badge')) {
                                var badge = document.createElement('div');
                                badge.className = 'card-done-badge';
                                badge.innerHTML = '<i class="fas fa-check-circle"></i> ' + khChallengeText.doneBadge;
                                card.querySelector('.challenge-header-img').appendChild(badge);
                            }

                            // Számláló frissítése animálva
                            var countEl = document.querySelector('.done-count[data-id="' + kihivasId + '"]');
                            if (countEl) {
                                var oldVal = parseInt(countEl.textContent) || 0;
                                var newVal = data.count;
                                countEl.classList.add('count-bump');
                                setTimeout(function() {
                                    countEl.textContent = newVal;
                                    countEl.classList.remove('count-bump');
                                }, 200);
                            }

                            // Siker modal
                            document.getElementById('doneModalText').textContent =
                                khChallengeText.doneModalCount.replace('%s', data.count);
                            document.getElementById('doneModal').style.display = 'flex';
                        }
                    } else {
                        self.disabled = false;
                        self.innerHTML = '<i class="fas fa-flag-checkered"></i> ' + khChallengeText.markDone;
                        alert(khChallengeText.genericError);
                    }
                })
                .catch(function() {
                    self.disabled = false;
                    self.innerHTML = '<i class="fas fa-flag-checkered"></i> ' + khChallengeText.markDone;
                    alert(khChallengeText.networkError);
                });
            });
        });

        // Felugró ablak bezárása kattintással a háttérre
        ['loginModal','doneModal','alreadyDoneModal'].forEach(function(id) {
            var el = document.getElementById(id);
            if (el) el.addEventListener('click', function(e) {
                if (e.target === el) el.style.display = 'none';
            });
        });

        // KÖZÖSSÉG: BEJEGYZÉSEK

        var createPostForm = document.getElementById('createPostForm');
        if (createPostForm) {
        createPostForm.addEventListener('submit', function(e) {
            e.preventDefault();
            if (!isLoggedIn) {
                document.getElementById('loginModal').style.display = 'flex';
                return;
            }

            var author = document.getElementById('postAuthor').value;
            var categorySelect = document.getElementById('postCategory');
            var category = categorySelect.value;
            var title = document.getElementById('postTitle').value;
            var content = document.getElementById('postContent').value;

            var data = {
                author_name: author,
                category: category,
                title: title,
                content: content
            };

            fetch('api/save_post.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    alert(khPostText.saveSuccess);
                    window.location.reload(); // Újratöltjük az oldalt a friss adatokhoz
                } else if (data.message === 'not_logged_in') {
                    document.getElementById('loginModal').style.display = 'flex';
                } else {
                    alert(khPostText.saveError);
                }
            })
            .catch(error => {
                console.error('Save error:', error);
                alert(khPostText.unexpectedError);
            });
        });
        }

        function attachPostActionListeners() {
            document.querySelectorAll('.post-action').forEach(function(action) {
                action.addEventListener('click', function() {
                    if (this.innerHTML.includes('fa-heart')) {
                        var likeSpan = this.querySelector('span');
                        var currentLikes = parseInt(likeSpan.textContent);
                        likeSpan.textContent = (currentLikes + 1) + ' <?= $t['kh_post_likes'] ?>';
                        this.querySelector('i').classList.remove('far');
                        this.querySelector('i').classList.add('fas');
                        this.style.color = '#e74c3c';
                    }
                });
            });
        }

        attachPostActionListeners();
    </script>

<?php
include 'includes/footer.php';
?>
