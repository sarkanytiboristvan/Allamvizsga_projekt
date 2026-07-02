<?php
$muscleKey = $muscleKey ?? '';
$muscleCss = $muscleCss ?? '';

require __DIR__ . '/../includes/header.php';

$currentLang = $_SESSION['lang'] ?? 'HU';
$dataFile = __DIR__ . '/../includes/lang/izom_pages_' . $currentLang . '.php';
if (!file_exists($dataFile)) {
    $dataFile = __DIR__ . '/../includes/lang/izom_pages_HU.php';
}
$musclePages = include $dataFile;
$page = $musclePages[$muscleKey] ?? null;

if (!$page) {
    http_response_code(404);
    echo '<p>Missing muscle page data.</p>';
    require __DIR__ . '/../includes/footer.php';
    return;
}

function izom_e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

$pageDir = dirname($_SERVER['SCRIPT_FILENAME']);
$coverImg = $page['cover_img'] ?? 'img/borito.jpg';
$anatomyImg = $page['anatomy_img'] ?? 'img/anatomy.jpg';

if (!is_file($pageDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $coverImg))) {
    $coverImg = 'img/borito.jpg';
}

if (!is_file($pageDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $anatomyImg))) {
    foreach (['img/anatomy.jpg', 'img/anatomi.jpg', 'img/backAnatomy.png'] as $candidate) {
        if (is_file($pageDir . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $candidate))) {
            $anatomyImg = $candidate;
            break;
        }
    }
}

$musclePagePaths = [
    'mell' => '../Mell/Mell.php',
    'hat' => '../Hát/Hát.php',
    'vall' => '../Váll/Váll.php',
    'bicepsz' => '../Bicepsz/Bicepsz.php',
    'tricepsz' => '../Tricepsz/Tricepsz.php',
    'hasizom' => '../Hasizom/Hasizom.php',
    'combizom' => '../Combizom/Combizom.php',
    'hatsocombizom' => '../Hátsócombizom/Hátsócombizom.php',
    'farizmok' => '../Farizmok/Farizmok.php',
    'vadli' => '../Vádli/Vádli.php',
];

$allRelatedMuscles = [];
foreach ($musclePagePaths as $key => $href) {
    if (!isset($musclePages[$key])) {
        continue;
    }
    $allRelatedMuscles[] = [
        'href' => $href,
        'label' => $musclePages[$key]['title'],
        'current' => $key === $muscleKey,
    ];
}
?>
<link rel="stylesheet" href="<?= izom_e($muscleCss) ?>">
<style>
    .video-link {
        min-height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        gap: .8rem;
        padding: 2rem;
        color: #fff;
        text-align: center;
        text-decoration: none;
        background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
    }

    .video-link span {
        font-weight: 700;
        line-height: 1.4;
    }
</style>

<div class="muscle-hero">
    <div class="muscle-hero-text">
        <h1><?= izom_e($page['title']) ?><br><span style="font-size:2rem;opacity:.85">(<?= izom_e($page['subtitle']) ?>)</span></h1>
        <p><?= izom_e($page['desc']) ?></p>
        <div class="hero-stats">
            <?php foreach ($page['stats'] as $stat): ?>
                <div class="hero-stat">
                    <span class="stat-value"><?= izom_e($stat['value']) ?></span>
                    <span class="stat-label"><?= izom_e($stat['label']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <div class="muscle-hero-img">
        <img src="<?= izom_e($coverImg) ?>" alt="<?= izom_e($page['cover_alt']) ?>">
    </div>
</div>

<div class="container">
    <h2 class="sec"><i class="fas fa-info-circle" style="color:var(--primary-purple);margin-right:.6rem"></i><?= izom_e($t['izom_intro_title']) ?></h2>
    <?php foreach ($page['intro'] as $paragraph): ?>
        <p class="prose"><?= $paragraph ?></p>
    <?php endforeach; ?>

    <div class="fact-box">
        <i class="fas fa-lightbulb"></i>
        <p><?= $page['fact'] ?></p>
    </div>

    <h2 class="sec"><?= izom_e($t['izom_anatomy_title']) ?></h2>
    <div class="anatomy-split">
        <div class="anatomy-img-wrap">
            <img src="<?= izom_e($anatomyImg) ?>" alt="<?= izom_e($page['anatomy_alt']) ?>">
        </div>
        <div class="anatomy-text">
            <?php foreach ($page['anatomy'] as $item): ?>
                <p class="prose"><strong><?= izom_e($item['title']) ?>:</strong> <?= $item['text'] ?></p>
            <?php endforeach; ?>
            <div class="fact-box" style="margin-top:1.5rem">
                <p><?= $page['anatomy_fact'] ?></p>
            </div>
        </div>
    </div>

    <h2 class="sec"><?= izom_e($t['izom_exercises_title']) ?></h2>
    <div class="exercises-grid">
        <?php foreach ($page['exercises'] as $exercise): ?>
            <div class="exercise-card">
                <h4><?= izom_e($exercise['title']) ?></h4>
                <p><?= izom_e($exercise['desc']) ?></p>
                <div class="exercise-muscles">
                    <?php foreach ($exercise['muscles'] as $muscle): ?>
                        <span><?= izom_e($muscle) ?></span>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <h2 class="sec"><?= izom_e($t['izom_technique_title']) ?></h2>
    <div class="tips-grid">
        <div class="tips-block do">
            <h3><i class="fas fa-thumbs-up"></i> <?= izom_e($t['izom_do']) ?></h3>
            <ul>
                <?php foreach ($page['do'] as $tip): ?>
                    <li><?= izom_e($tip) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
        <div class="tips-block dont">
            <h3><i class="fas fa-thumbs-down"></i> <?= izom_e($t['izom_dont']) ?></h3>
            <ul>
                <?php foreach ($page['dont'] as $tip): ?>
                    <li><?= izom_e($tip) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    </div>

    <h2 class="sec"><?= izom_e($t['izom_videos_title']) ?></h2>
    <div class="videos-grid">
        <?php foreach ($page['videos'] as $video): ?>
            <div class="video-card">
                <div class="video-wrap">
                    <?php if (!empty($video['src'])): ?>
                        <iframe src="<?= izom_e($video['src']) ?>" title="<?= izom_e($video['title']) ?>" allowfullscreen loading="lazy"></iframe>
                    <?php else: ?>
                        <a class="video-link" href="<?= izom_e($video['url']) ?>" target="_blank" rel="noopener">
                            <span><?= izom_e($video['title']) ?></span>
                        </a>
                    <?php endif; ?>
                </div>
                <div class="video-label"><i class="fab fa-youtube"></i> <?= izom_e($video['label']) ?></div>
            </div>
        <?php endforeach; ?>
    </div>

    <h2 class="sec"><?= izom_e($t['izom_sources_title']) ?></h2>
    <div class="sources-section">
        <ul class="sources-list">
            <?php foreach ($page['sources'] as $source): ?>
                <li>
                    <a href="<?= izom_e($source['url']) ?>" target="_blank" rel="noopener">
                        <i class="<?= izom_e($source['icon']) ?>"></i>
                        <div class="src-text">
                            <strong><?= izom_e($source['title']) ?></strong>
                            <span><?= izom_e($source['desc']) ?></span>
                        </div>
                    </a>
                </li>
            <?php endforeach; ?>
        </ul>
    </div>

    <div class="related-section">
        <h3><i class="fas fa-link" style="color:var(--primary-purple);margin-right:.6rem"></i><?= izom_e($t['izom_related_title']) ?></h3>
        <div class="related-links">
            <?php foreach ($allRelatedMuscles as $related): ?>
                <a href="<?= izom_e($related['href']) ?>" class="related-link"<?= $related['current'] ? ' aria-current="page"' : '' ?>><?= izom_e($related['label']) ?></a>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php require __DIR__ . '/../includes/footer.php'; ?>

<script>
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, { threshold: 0.05, rootMargin: '0px 0px -40px 0px' });

    document.querySelectorAll(
        '.exercise-card, .video-card, .tips-block, .fact-box, .anatomy-split, .related-section, .sources-section'
    ).forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(20px)';
        el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
        observer.observe(el);
    });
</script>
