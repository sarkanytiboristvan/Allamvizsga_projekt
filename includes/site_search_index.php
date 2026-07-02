<?php
$lang = $siteSearchLang ?? ($_SESSION['lang'] ?? 'HU');
$lang = strtoupper((string) $lang);
$lang = in_array($lang, ['HU', 'RO', 'EN'], true) ? $lang : 'HU';

$items = require __DIR__ . '/site_search_index_i18n.php';

return array_map(static function (array $item) use ($lang): array {
    $translated = $item[$lang] ?? $item['HU'];

    return [
        'title' => $translated['title'],
        'desc' => $translated['desc'],
        'path' => $item['path'],
        'keywords' => $translated['keywords'],
        'external' => $item['external'] ?? false,
    ];
}, $items);
