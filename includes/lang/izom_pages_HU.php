<?php
$src = [
    ['url' => 'https://www.strongerbyscience.com/', 'icon' => 'fas fa-external-link-alt', 'title' => 'Stronger by Science', 'desc' => 'Tudományos alapú erőedzési és hipertrófia útmutatók.'],
    ['url' => 'https://exrx.net/', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx.net', 'desc' => 'Anatómiai és biomechanikai gyakorlat-adatbázis.'],
    ['url' => 'https://www.youtube.com/@RenaissancePeriodization', 'icon' => 'fab fa-youtube', 'title' => 'Renaissance Periodization', 'desc' => 'Hipertrófia-fókuszú edzésmagyarázatok és gyakorlati tanácsok.'],
];

$videos = fn($name) => [
    ['src' => 'https://www.youtube.com/embed/2-LAMcpzODU', 'title' => "$name technika", 'label' => "$name - technikai útmutató"],
    ['src' => 'https://www.youtube.com/embed/in5h2-BFid8', 'title' => "$name anatómia", 'label' => "$name anatómia és edzéslogika"],
    ['src' => 'https://www.youtube.com/embed/Dy28eq2PjcM', 'title' => "$name hibák", 'label' => "$name - gyakori hibák és javítások"],
];

$videoSets = [
    'bicepsz' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+biceps+training', 'title' => 'Bicepsz edzés - Renaissance Periodization keresés', 'label' => 'Bicepsz - hipertrófia és technika'],
        ['url' => 'https://www.youtube.com/results?search_query=Jeff+Nippard+biceps+science+explained', 'title' => 'Bicepsz gyakorlatok tudományos magyarázattal', 'label' => 'Bicepsz - tudományos gyakorlatválasztás'],
        ['url' => 'https://www.youtube.com/results?search_query=ExRx+biceps+curl+exercise+demonstration', 'title' => 'Bicepsz hajlítás gyakorlatbemutatók', 'label' => 'Bicepsz - gyakorlatbemutatók'],
    ],
    'tricepsz' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+triceps+training', 'title' => 'Tricepsz edzés - Renaissance Periodization keresés', 'label' => 'Tricepsz - hosszú fej és lenyomások'],
        ['url' => 'https://www.youtube.com/results?search_query=Jeff+Nippard+triceps+science+explained', 'title' => 'Tricepsz gyakorlatok tudományos magyarázattal', 'label' => 'Tricepsz - gyakorlatválasztás'],
        ['url' => 'https://www.youtube.com/results?search_query=overhead+triceps+extension+proper+form', 'title' => 'Fej feletti tricepsznyújtás technika', 'label' => 'Tricepsz - technikai fókusz'],
    ],
    'mell' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+chest+training', 'title' => 'Mellizom edzés - Renaissance Periodization keresés', 'label' => 'Mellizom - hipertrófia'],
        ['url' => 'https://www.youtube.com/results?search_query=Jeff+Nippard+chest+science+explained', 'title' => 'Mellizom gyakorlatok tudományos magyarázattal', 'label' => 'Mellizom - tudományos gyakorlatválasztás'],
        ['url' => 'https://www.youtube.com/results?search_query=bench+press+proper+form+chest', 'title' => 'Fekvenyomás technika mellizom fókuszhoz', 'label' => 'Mellizom - fekvenyomás technika'],
    ],
    'vall' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+shoulder+training', 'title' => 'Vállizom edzés - Renaissance Periodization keresés', 'label' => 'Vállizom - oldalsó és hátsó fej'],
        ['url' => 'https://www.youtube.com/results?search_query=Jeff+Nippard+shoulder+science+explained', 'title' => 'Vállizom gyakorlatok tudományos magyarázattal', 'label' => 'Vállizom - gyakorlatválasztás'],
        ['url' => 'https://www.youtube.com/results?search_query=lateral+raise+proper+form+shoulders', 'title' => 'Oldalemelés helyes technikával', 'label' => 'Vállizom - oldalemelés technika'],
    ],
    'hat' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+back+training', 'title' => 'Hátizom edzés - Renaissance Periodization keresés', 'label' => 'Hátizom - szélesség és vastagság'],
        ['url' => 'https://www.youtube.com/results?search_query=Jeff+Nippard+back+science+explained', 'title' => 'Hátizom gyakorlatok tudományos magyarázattal', 'label' => 'Hátizom - tudományos gyakorlatválasztás'],
        ['url' => 'https://www.youtube.com/results?search_query=pull+up+lat+pulldown+proper+form', 'title' => 'Húzódzkodás és lehúzás technika', 'label' => 'Hátizom - függőleges húzások'],
    ],
    'hasizom' => [
        ['url' => 'https://www.youtube.com/results?search_query=core+training+anti+extension+anti+rotation', 'title' => 'Core edzés anti-extenzióval és anti-rotációval', 'label' => 'Hasizom - stabilizáló core edzés'],
        ['url' => 'https://www.youtube.com/results?search_query=Jeff+Nippard+abs+science+explained', 'title' => 'Hasizom gyakorlatok tudományos magyarázattal', 'label' => 'Hasizom - gyakorlatválasztás'],
        ['url' => 'https://www.youtube.com/results?search_query=plank+proper+form+core+brace', 'title' => 'Plank és törzsfeszítés helyes technikával', 'label' => 'Hasizom - plank technika'],
    ],
    'combizom' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+quad+training', 'title' => 'Combizom edzés - Renaissance Periodization keresés', 'label' => 'Combizom - quadriceps fókusz'],
        ['url' => 'https://www.youtube.com/results?search_query=squat+proper+form+quadriceps', 'title' => 'Guggolás technika combizom fókuszhoz', 'label' => 'Combizom - guggolás technika'],
        ['url' => 'https://www.youtube.com/results?search_query=leg+extension+quad+training+proper+form', 'title' => 'Lábnyújtás és izolált quadriceps edzés', 'label' => 'Combizom - izoláció'],
    ],
    'hatsocombizom' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+hamstring+training', 'title' => 'Hátsó combizom edzés - Renaissance Periodization keresés', 'label' => 'Hátsó comb - hipertrófia'],
        ['url' => 'https://www.youtube.com/results?search_query=romanian+deadlift+proper+form+hamstrings', 'title' => 'Román felhúzás helyes technikával', 'label' => 'Hátsó comb - csípőhajlító minta'],
        ['url' => 'https://www.youtube.com/results?search_query=nordic+hamstring+curl+proper+form', 'title' => 'Nordic curl és excentrikus hamstring edzés', 'label' => 'Hátsó comb - sérülésmegelőzés'],
    ],
    'farizmok' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+glute+training', 'title' => 'Farizom edzés - Renaissance Periodization keresés', 'label' => 'Farizom - csípőnyújtás'],
        ['url' => 'https://www.youtube.com/results?search_query=hip+thrust+proper+form+glutes', 'title' => 'Hip thrust helyes technikával', 'label' => 'Farizom - hip thrust technika'],
        ['url' => 'https://www.youtube.com/results?search_query=glute+medius+training+band+walk', 'title' => 'Gluteus medius és medencestabilitás', 'label' => 'Farizom - oldalsó stabilitás'],
    ],
    'vadli' => [
        ['url' => 'https://www.youtube.com/results?search_query=Renaissance+Periodization+calf+training', 'title' => 'Vádli edzés - Renaissance Periodization keresés', 'label' => 'Vádli - teljes mozgástartomány'],
        ['url' => 'https://www.youtube.com/results?search_query=standing+calf+raise+proper+form', 'title' => 'Álló vádliemelés helyes technikával', 'label' => 'Vádli - gastrocnemius'],
        ['url' => 'https://www.youtube.com/results?search_query=seated+calf+raise+soleus+proper+form', 'title' => 'Ülő vádliemelés és soleus edzés', 'label' => 'Vádli - soleus'],
    ],
];

$sourceSets = [
    'bicepsz' => [
        ['url' => 'https://exrx.net/Muscles/BicepsBrachii', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Biceps Brachii', 'desc' => 'Anatómia, funkciók és kapcsolódó gyakorlatok bicepszhez.'],
        ['url' => 'https://exrx.net/Muscles/Brachialis', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Brachialis', 'desc' => 'A bicepsz alatti könyökhajlító szerepe és gyakorlati jelentősége.'],
        ['url' => 'https://en.wikipedia.org/wiki/Biceps', 'icon' => 'fas fa-book-open', 'title' => 'Biceps - anatómiai áttekintés', 'desc' => 'Eredés, tapadás és mozgásfunkciók részletesen.'],
    ],
    'tricepsz' => [
        ['url' => 'https://exrx.net/Muscles/TricepsBrachii', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Triceps Brachii', 'desc' => 'A tricepsz fejei, funkciói és gyakorlatkapcsolatai.'],
        ['url' => 'https://en.wikipedia.org/wiki/Triceps', 'icon' => 'fas fa-book-open', 'title' => 'Triceps - anatómiai áttekintés', 'desc' => 'A könyöknyújtás fő izma és a hosszú fej vállfunkciója.'],
        ['url' => 'https://www.strongerbyscience.com/how-to-bench/', 'icon' => 'fas fa-dumbbell', 'title' => 'Stronger by Science - Bench Press', 'desc' => 'Nyomógyakorlatok technikai háttere, tricepsz terheléssel is.'],
    ],
    'mell' => [
        ['url' => 'https://exrx.net/Muscles/PectoralisSternal', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Pectoralis Major, sternalis rész', 'desc' => 'A mellizom középső és alsó rostjainak funkciói.'],
        ['url' => 'https://exrx.net/Muscles/PectoralisClavicular', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Pectoralis Major, clavicularis rész', 'desc' => 'A felső mellrostok szerepe és gyakorlatkapcsolatai.'],
        ['url' => 'https://www.strongerbyscience.com/how-to-bench/', 'icon' => 'fas fa-dumbbell', 'title' => 'Stronger by Science - fekvenyomás útmutató', 'desc' => 'Részletes technikai cikk fekvenyomáshoz és nyomóerőhöz.'],
    ],
    'vall' => [
        ['url' => 'https://exrx.net/Muscles/DeltoidAnterior', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - elülső váll', 'desc' => 'Az elülső deltoid funkciói és terhelése.'],
        ['url' => 'https://exrx.net/Muscles/DeltoidLateral', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - oldalsó váll', 'desc' => 'A vállszélességért felelős deltoid fej.'],
        ['url' => 'https://exrx.net/Muscles/DeltoidPosterior', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - hátsó váll', 'desc' => 'Húzó mozgások, tartás és vállstabilitás.'],
    ],
    'hat' => [
        ['url' => 'https://exrx.net/Muscles/LatissimusDorsi', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Latissimus Dorsi', 'desc' => 'A széles hátizom funkciói és húzógyakorlatai.'],
        ['url' => 'https://exrx.net/Muscles/TrapeziusUpper', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Trapezius', 'desc' => 'A trapézizom szerepe lapockamozgásban és tartásban.'],
        ['url' => 'https://www.strongerbyscience.com/how-to-deadlift/', 'icon' => 'fas fa-dumbbell', 'title' => 'Stronger by Science - felhúzás útmutató', 'desc' => 'Hátsó lánc, törzsstabilitás és csípőhajlító minta.'],
    ],
    'hasizom' => [
        ['url' => 'https://exrx.net/Muscles/RectusAbdominis', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Rectus Abdominis', 'desc' => 'Az egyenes hasizom funkciói és célzott gyakorlatai.'],
        ['url' => 'https://exrx.net/Muscles/Obliques', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - ferde hasizmok', 'desc' => 'Rotáció, oldalirányú stabilitás és core kontroll.'],
        ['url' => 'https://en.wikipedia.org/wiki/Abdominal_external_oblique_muscle', 'icon' => 'fas fa-book-open', 'title' => 'Ferde hasizom - anatómiai áttekintés', 'desc' => 'A hasfal oldalsó rétegének anatómiai szerepe.'],
    ],
    'combizom' => [
        ['url' => 'https://exrx.net/Muscles/RectusFemoris', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Rectus Femoris', 'desc' => 'A quadriceps két ízületet áthidaló feje.'],
        ['url' => 'https://exrx.net/Muscles/VastusLateralis', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Vastus Lateralis', 'desc' => 'A külső combtömeg egyik fő izma.'],
        ['url' => 'https://www.strongerbyscience.com/how-to-squat/', 'icon' => 'fas fa-dumbbell', 'title' => 'Stronger by Science - guggolás útmutató', 'desc' => 'Technikai és biomechanikai cikk guggoláshoz.'],
    ],
    'hatsocombizom' => [
        ['url' => 'https://exrx.net/Muscles/Hamstrings', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Hamstrings', 'desc' => 'A hátsó combizmok funkciói és gyakorlatkapcsolatai.'],
        ['url' => 'https://en.wikipedia.org/wiki/Hamstring', 'icon' => 'fas fa-book-open', 'title' => 'Hamstrings - anatómiai áttekintés', 'desc' => 'Csípőnyújtás, térdhajlítás és sérülésmegelőzési háttér.'],
        ['url' => 'https://www.strongerbyscience.com/how-to-deadlift/', 'icon' => 'fas fa-dumbbell', 'title' => 'Stronger by Science - felhúzás útmutató', 'desc' => 'Csípődomináns mozgásminta és hátsó lánc terhelése.'],
    ],
    'farizmok' => [
        ['url' => 'https://exrx.net/Muscles/GluteusMaximus', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Gluteus Maximus', 'desc' => 'A fő csípőnyújtó farizom funkciói.'],
        ['url' => 'https://exrx.net/Muscles/GluteusMedius', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Gluteus Medius', 'desc' => 'Medencestabilitás, oldalsó kontroll és egyoldalas mozgások.'],
        ['url' => 'https://en.wikipedia.org/wiki/Gluteal_muscles', 'icon' => 'fas fa-book-open', 'title' => 'Farizmok - anatómiai áttekintés', 'desc' => 'A gluteus maximus, medius és minimus összefoglalása.'],
    ],
    'vadli' => [
        ['url' => 'https://exrx.net/Muscles/Gastrocnemius', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Gastrocnemius', 'desc' => 'Nyújtott térdes vádlimunka és boka plantarflexió.'],
        ['url' => 'https://exrx.net/Muscles/Soleus', 'icon' => 'fas fa-external-link-alt', 'title' => 'ExRx - Soleus', 'desc' => 'Hajlított térdes vádlimunka és állóképességi szerep.'],
        ['url' => 'https://en.wikipedia.org/wiki/Triceps_surae_muscle', 'icon' => 'fas fa-book-open', 'title' => 'Triceps surae - anatómiai áttekintés', 'desc' => 'A gastrocnemius és soleus közös működése.'],
    ],
];

$page = function ($key, $title, $subtitle, $desc, $stats, $intro, $fact, $anatomy, $anatomyFact, $exercises, $do, $dont, $related) use ($src, $videos, $videoSets, $sourceSets) {
    return [
        'title' => $title,
        'subtitle' => $subtitle,
        'desc' => $desc,
        'stats' => $stats,
        'cover_alt' => "$title borítókép",
        'intro' => $intro,
        'fact' => $fact,
        'anatomy_alt' => "$title anatómia",
        'anatomy' => $anatomy,
        'anatomy_fact' => $anatomyFact,
        'exercises' => $exercises,
        'do' => $do,
        'dont' => $dont,
        'videos' => $videoSets[$key] ?? $videos($title),
        'sources' => $sourceSets[$key] ?? $src,
        'related' => $related,
    ];
};

return [
    'bicepsz' => $page(
        'bicepsz',
        'Bicepsz',
        'Biceps Brachii & Brachialis',
        'A felkar legikonikusabb izma - a húzómozgások kulcsszereplője és a kar vastagságának meghatározója.',
        [['value' => '2', 'label' => 'fő fej'], ['value' => '~3%', 'label' => 'izomtömeg'], ['value' => '2-3x', 'label' => 'heti edzés']],
        [
            'A bicepsz a felkar elülső részén található kétfejű izom. Fő feladata a könyök hajlítása és az alkar kifelé forgatása, ezért minden húzógyakorlatban aktívan részt vesz.',
            'A bicepsz mellett a brachialis és a brachioradialis is fontos szerepet kap. Ha vastagabb, erősebb kart szeretnél, a különböző fogásokat és könyökpozíciókat érdemes tudatosan kombinálni.',
        ],
        'A tenyér felfelé fordítása növeli a bicepsz aktivációját, míg a kalapácsfogás jobban terheli a brachialist és az alkart.',
        [
            ['title' => 'Hosszú fej', 'text' => 'A felkar külső oldalán hangsúlyosabb, és nyújtott pozícióból indított hajlításokkal célozható jól.'],
            ['title' => 'Rövid fej', 'text' => 'A kar belső teltségéhez járul hozzá, főleg test előtt végzett hajlításoknál kap erősebb terhelést.'],
            ['title' => 'Brachialis', 'text' => 'A bicepsz alatt futó könyökhajlító izom, amely vastagabbá és erősebbé teszi a kart.'],
        ],
        'Egykezes súlyzónál a mozgás tetején fordítsd kissé felfelé a kisujjadat: ez segíti a teljes összehúzódást.',
        [
            ['title' => 'Rúdos bicepsz hajlítás', 'desc' => 'Alapgyakorlat nagyobb súlyhoz és progresszív terheléshez.', 'muscles' => ['Bicepsz', 'Brachialis']],
            ['title' => 'Egykezes bicepsz hajlítás', 'desc' => 'Szabadabb csukló- és alkarrotációt enged, jól izolálja a bicepszet.', 'muscles' => ['Bicepsz']],
            ['title' => 'Kalapács hajlítás', 'desc' => 'A brachialist és az alkart erősíti, kíméletesebb a csuklónak.', 'muscles' => ['Brachialis', 'Alkar']],
            ['title' => 'Döntött pados hajlítás', 'desc' => 'Megnyújtott helyzetből indít, ezért kiváló a hosszú fej fejlesztésére.', 'muscles' => ['Bicepsz hosszú fej']],
        ],
        ['Tartsd a könyököd stabilan a tested mellett.', 'Használj teljes mozgástartományt.', 'Engedd le kontrolláltan a súlyt.', 'Váltogasd a supinált és semleges fogást.'],
        ['Ne lendíts derékból.', 'Ne válassz akkora súlyt, ami elrontja a technikát.', 'Ne rövidítsd le az alsó megnyúlást.', 'Ne végezz túl sok közvetlen sorozatot hátedzés mellé.'],
        [['href' => '../Hát/Hát.php', 'label' => 'Hátizom'], ['href' => '../Tricepsz/Tricepsz.php', 'label' => 'Tricepsz'], ['href' => '../Váll/Váll.php', 'label' => 'Vállizom']]
    ),
    'tricepsz' => $page(
        'tricepsz',
        'Tricepsz',
        'Triceps Brachii',
        'A felkar hátulsó izma - a nyomómozgások kulcsszereplője és a kar tömegének meghatározója.',
        [['value' => '3', 'label' => 'fő fej'], ['value' => '~5%', 'label' => 'izomtömeg'], ['value' => '1-2x', 'label' => 'heti edzés']],
        [
            'A tricepsz a felkar hátsó részén található, és a kar tömegének nagy részét adja. Elsődleges feladata a könyök nyújtása.',
            'Minden nyomógyakorlatban dolgozik, ezért a közvetlen tricepszedzést a mell- és vállgyakorlatokkal együtt kell megtervezni.',
        ],
        'A vastagabb karhoz nem elég csak bicepszet edzeni: a tricepsz fejlesztése legalább ugyanilyen fontos.',
        [
            ['title' => 'Hosszú fej', 'text' => 'A lapockáról ered, ezért fej feletti gyakorlatokkal kap teljes megnyúlást.'],
            ['title' => 'Laterális fej', 'text' => 'A külső oldalon látható, és a patkó alakú tricepsz megjelenésében fontos.'],
            ['title' => 'Mediális fej', 'text' => 'Mélyebben fekvő fej, amely szinte minden könyöknyújtásnál aktívan dolgozik.'],
        ],
        'A fej feletti tricepsznyújtások azért értékesek, mert a hosszú fejet teljesebb megnyúlásban terhelik.',
        [
            ['title' => 'Szűk fekvenyomás', 'desc' => 'Összetett alapgyakorlat nagy terheléssel.', 'muscles' => ['Tricepsz', 'Mell', 'Elülső váll']],
            ['title' => 'Tolódzkodás', 'desc' => 'Testsúlyos nyomógyakorlat, egyenes törzzsel tricepsz-fókusszal.', 'muscles' => ['Tricepsz']],
            ['title' => 'Fej feletti tricepsznyújtás', 'desc' => 'A hosszú fej egyik legjobb izolációs gyakorlata.', 'muscles' => ['Tricepsz hosszú fej']],
            ['title' => 'Kábeles lenyomás', 'desc' => 'Folyamatos feszülést ad, jól kontrollálható izoláció.', 'muscles' => ['Tricepsz']],
        ],
        ['Rögzítsd a könyököd lenyomásoknál.', 'Használj fej feletti gyakorlatot is.', 'Engedd kontrolláltan a negatív szakaszt.', 'Figyelj a könyök komfortjára.'],
        ['Ne nyisd szét túlzottan a könyököd.', 'Ne hajolj rá testsúllyal a kötélre.', 'Ne használj lendületet.', 'Ne told túl a volument sok nyomógyakorlat mellé.'],
        [['href' => '../Mell/Mell.php', 'label' => 'Mellizom'], ['href' => '../Bicepsz/Bicepsz.php', 'label' => 'Bicepsz'], ['href' => '../Váll/Váll.php', 'label' => 'Vállizom']]
    ),
    'mell' => $page(
        'mell',
        'Mellizom',
        'Pectoralis Major & Minor',
        'A felső test egyik legmeghatározóbb izomcsoportja - a nyomó mozgások alapja.',
        [['value' => '3', 'label' => 'rostirány'], ['value' => '~5%', 'label' => 'izomtömeg'], ['value' => '1-2x', 'label' => 'heti edzés']],
        [
            'A mellizom a mellkas elülső részén elhelyezkedő nagy, legyező alakú izom. A nyomó mozgások, a kar test elé húzása és a váll belső rotációja során dolgozik.',
            'Edzésben felső, középső és alsó rostokra szoktuk bontani, mert a pad dőlésszöge és a mozgás iránya eltérő terhelést adhat.',
        ],
        'A lapockák stabil hátrahúzása védi a vállat és javítja a mellizom terhelését nyomásoknál.',
        [
            ['title' => 'Felső rész', 'text' => 'Döntött padon végzett nyomásokkal és alulról felfelé irányuló kábeles mozdulatokkal célozható.'],
            ['title' => 'Középső rész', 'text' => 'Síkpados nyomások és vízszintes tárogatások adják a fő stimulust.'],
            ['title' => 'Alsó rész', 'text' => 'Tolódzkodással, negatív padon és felülről lefelé irányuló összehúzásokkal terhelhető.'],
        ],
        'A könyököd ne legyen teljesen 90 fokban kitárva: a 45-75 fokos szög többnyire vállbarátabb.',
        [
            ['title' => 'Fekvenyomás', 'desc' => 'A mellizom klasszikus összetett alapgyakorlata.', 'muscles' => ['Mell', 'Tricepsz', 'Elülső váll']],
            ['title' => 'Döntött pados nyomás', 'desc' => 'Erősen terheli a felső mellrostokat.', 'muscles' => ['Felső mell', 'Váll']],
            ['title' => 'Tárogatás', 'desc' => 'Izolációs gyakorlat nagy nyújtással és kontrollált mozgással.', 'muscles' => ['Mell']],
            ['title' => 'Kábeles összehúzás', 'desc' => 'Folyamatos feszülést biztosít a teljes mozgástartományban.', 'muscles' => ['Mellizom']],
        ],
        ['Zárd és süllyeszd a lapockáidat.', 'Tarts stabil talajt a lábaddal.', 'Kontrolláld a leengedést.', 'Dolgozz fájdalommentes vállpozícióban.'],
        ['Ne pattintsd a súlyt a mellkasodon.', 'Ne tárd ki túlzottan a könyököd.', 'Ne hanyagold el a hátedzést.', 'Ne engedd összeesni a vállövet.'],
        [['href' => '../Váll/Váll.php', 'label' => 'Vállizom'], ['href' => '../Tricepsz/Tricepsz.php', 'label' => 'Tricepsz'], ['href' => '../Hát/Hát.php', 'label' => 'Hátizom']]
    ),
    'vall' => $page(
        'vall',
        'Vállizom',
        'Deltoideus',
        'A váll háromfejű izma - a kar minden irányú mozgásának alapja.',
        [['value' => '3', 'label' => 'fej'], ['value' => '360°', 'label' => 'mozgás'], ['value' => '2x', 'label' => 'heti edzés']],
        ['A vállizom három fő részre osztható: elülső, oldalsó és hátsó fejre. Együtt adják a váll kerek, atletikus formáját.', 'A kiegyensúlyozott vállfejlesztéshez nem elég csak nyomni: oldal- és hátsóváll gyakorlatokra is szükség van.'],
        'A hátsó váll rendszeres edzése javítja a tartást és segít ellensúlyozni a sok nyomógyakorlat hatását.',
        [
            ['title' => 'Elülső fej', 'text' => 'Nyomásoknál és kar előreemelésnél dolgozik legerősebben.'],
            ['title' => 'Oldalsó fej', 'text' => 'A váll szélességéért felel, oldalemelésekkel célozható.'],
            ['title' => 'Hátsó fej', 'text' => 'Húzó és hátrafelé emelő mozgásoknál aktív, fontos a vállstabilitásban.'],
        ],
        'A vállízület érzékeny: a kontrollált tempó és a fájdalommentes mozgástartomány fontosabb, mint a nagy súly.',
        [
            ['title' => 'Vállból nyomás', 'desc' => 'Összetett gyakorlat az elülső és oldalsó vállra.', 'muscles' => ['Váll', 'Tricepsz']],
            ['title' => 'Oldalemelés', 'desc' => 'A vállszélesség kulcsgyakorlata.', 'muscles' => ['Oldalsó váll']],
            ['title' => 'Hátsóváll emelés', 'desc' => 'Javítja a váll egyensúlyát és a tartást.', 'muscles' => ['Hátsó váll']],
            ['title' => 'Face pull', 'desc' => 'Stabilizáló és tartásjavító kiegészítő gyakorlat.', 'muscles' => ['Hátsó váll', 'Trapéz']],
        ],
        ['Melegítsd be alaposan a vállízületet.', 'Oldalemelésnél kontrolláld a lendületet.', 'Edd a hátsó vállat is.', 'Tarts természetes csukló- és könyökpozíciót.'],
        ['Ne nyomj fájdalmas tartományban.', 'Ne húzd fel a vállad minden ismétlésnél.', 'Ne csak elülső vállra dolgozz.', 'Ne lendíts túl nagy súllyal.'],
        [['href' => '../Mell/Mell.php', 'label' => 'Mellizom'], ['href' => '../Tricepsz/Tricepsz.php', 'label' => 'Tricepsz'], ['href' => '../Hát/Hát.php', 'label' => 'Hátizom']]
    ),
    'hat' => $page(
        'hat',
        'Hátizom',
        'Latissimus Dorsi & Trapézius',
        'A hát széles és erős izomzata - a húzó mozgások és a tartás alapköve.',
        [['value' => '4+', 'label' => 'fő régió'], ['value' => 'V', 'label' => 'forma'], ['value' => '2x', 'label' => 'heti edzés']],
        ['A hát több nagy izomcsoport együttműködése: széles hátizom, trapéz, rombuszizmok és gerincmerevítők.', 'Erős hát nélkül nincs stabil nyomás, jó testtartás vagy egészséges vállöv. A húzó mozdulatok ezért minden program alapjai.'],
        'A húzás iránya számít: a függőleges húzások szélességet, a vízszintes evezések vastagságot építenek.',
        [
            ['title' => 'Széles hátizom', 'text' => 'A V-alakért felel, húzódzkodással és lehúzásokkal célozható.'],
            ['title' => 'Trapéz és rombuszizmok', 'text' => 'A lapockák mozgatásában és stabilizálásában fontosak.'],
            ['title' => 'Gerincmerevítők', 'text' => 'A törzs hátsó támaszrendszerét adják, döntött és csípőhajlító mozdulatokban dolgoznak.'],
        ],
        'Húzógyakorlatoknál gondolj arra, hogy a könyöködet húzod, ne csak a kezedet: így könnyebb a hátizmokra fókuszálni.',
        [
            ['title' => 'Húzódzkodás', 'desc' => 'A hát szélességének egyik legjobb testsúlyos gyakorlata.', 'muscles' => ['Széles hát', 'Bicepsz']],
            ['title' => 'Evezés', 'desc' => 'Vastagságot és lapockastabilitást fejleszt.', 'muscles' => ['Hátközép']],
            ['title' => 'Lehúzás', 'desc' => 'Jól skálázható alternatíva húzódzkodáshoz.', 'muscles' => ['Széles hát']],
            ['title' => 'Felületes felhúzás / hip hinge', 'desc' => 'A hátsó láncot és törzsstabilitást erősíti.', 'muscles' => ['Gerincmerevítők', 'Farizom']],
        ],
        ['Indítsd a mozdulatot lapockával.', 'Tarts semleges gerincet.', 'Kontrolláld a visszaengedést.', 'Kombinálj vízszintes és függőleges húzásokat.'],
        ['Ne rángasd a súlyt.', 'Ne görbítsd túl a derekad.', 'Ne hagyd teljesen szétesni a vállövet.', 'Ne csak karral húzz.'],
        [['href' => '../Bicepsz/Bicepsz.php', 'label' => 'Bicepsz'], ['href' => '../Váll/Váll.php', 'label' => 'Vállizom'], ['href' => '../Hátsócombizom/Hátsócombizom.php', 'label' => 'Hátsó combizom']]
    ),
    'hasizom' => $page(
        'hasizom',
        'Hasizom',
        'Core & Rectus Abdominis',
        'A törzsizomzat motorja - a stabilitás, erőátvitel és az esztétikus középső rész alapja.',
        [['value' => '360°', 'label' => 'stabilitás'], ['value' => '4+', 'label' => 'izomréteg'], ['value' => '2-4x', 'label' => 'heti edzés']],
        ['A hasizom nem csak látványizom: a törzs stabilizálása, a medence kontrollja és az erőátvitel is a core feladata.', 'A jó core-edzés hajlítást, anti-extenziót, anti-rotációt és kontrollált légzést is tartalmaz.'],
        'A plank akkor hatékony, ha nem csak tartod magad, hanem aktívan feszíted a farizmot és a hasfalat.',
        [
            ['title' => 'Egyenes hasizom', 'text' => 'A törzs hajlításában és a medence billentésében vesz részt.'],
            ['title' => 'Ferde hasizmok', 'text' => 'Rotációt és oldalirányú stabilitást adnak.'],
            ['title' => 'Harát hasizom', 'text' => 'Mély stabilizáló réteg, amely fűzőként tartja a törzset.'],
        ],
        'A hasizomgyakorlatoknál a derék kontrollja fontosabb, mint az ismétlésszám.',
        [
            ['title' => 'Plank', 'desc' => 'Alap anti-extenziós gyakorlat törzsstabilitáshoz.', 'muscles' => ['Core']],
            ['title' => 'Lábemelés', 'desc' => 'Erősen terheli az alsó hasizomterületet és a csípőhajlítókat.', 'muscles' => ['Has', 'Csípőhajlító']],
            ['title' => 'Kábeles hasprés', 'desc' => 'Jól terhelhető hasizom-hajlító gyakorlat.', 'muscles' => ['Egyenes hasizom']],
            ['title' => 'Pallof press', 'desc' => 'Anti-rotációs gyakorlat a mély core izmoknak.', 'muscles' => ['Ferde has', 'Core']],
        ],
        ['Tartsd kontroll alatt a medencéd.', 'Fújd ki a levegőt összehúzáskor.', 'Végezz stabilizáló gyakorlatokat is.', 'Haladj fokozatosan nehezebb variációkra.'],
        ['Ne húzd a nyakad hasprésnél.', 'Ne engedd beesni a derekad planknél.', 'Ne csak végtelen ismétléseket csinálj.', 'Ne felejtsd el a légzést.'],
        [['href' => '../Hát/Hát.php', 'label' => 'Hátizom'], ['href' => '../Farizmok/Farizmok.php', 'label' => 'Farizmok'], ['href' => '../Combizom/Combizom.php', 'label' => 'Combizom']]
    ),
    'combizom' => $page(
        'combizom',
        'Combizom',
        'Quadriceps Femoris',
        'Az elülső combizom - a lábmunka alapja és a térdfeszítés elsődleges motorja.',
        [['value' => '4', 'label' => 'fej'], ['value' => 'nagy', 'label' => 'erőtermelés'], ['value' => '1-2x', 'label' => 'heti edzés']],
        ['A quadriceps a comb elülső oldalán található négyfejű izomcsoport. Fő feladata a térd nyújtása.', 'Erős combizom nélkül nincs stabil guggolás, futás, ugrás vagy lépcsőzés. A térd egészsége szempontjából is fontos a tudatos fejlesztése.'],
        'A guggolás mélysége és a térd előrehaladása erősen befolyásolja, mennyi terhelést kap a quadriceps.',
        [
            ['title' => 'Rectus femoris', 'text' => 'A csípőn és térden is áthalad, ezért csípőhajlításban is részt vesz.'],
            ['title' => 'Vastus lateralis', 'text' => 'A külső combtömeg jelentős részét adja.'],
            ['title' => 'Vastus medialis', 'text' => 'A térd stabilitásában fontos, gyakran könnycsepp izomként említik.'],
        ],
        'A kontrollált térdpálya és a stabil talp sokkal fontosabb, mint az, hogy mindenáron nagy súlyt használj.',
        [
            ['title' => 'Guggolás', 'desc' => 'Alapgyakorlat teljes alsótest-erőhöz.', 'muscles' => ['Comb', 'Farizom']],
            ['title' => 'Lábtoló', 'desc' => 'Stabil gépes gyakorlat nagy volumenhez.', 'muscles' => ['Combizom']],
            ['title' => 'Kitörés', 'desc' => 'Egyoldalas gyakorlat egyensúlyhoz és láberőhöz.', 'muscles' => ['Comb', 'Farizom']],
            ['title' => 'Lábnyújtás', 'desc' => 'Izolációs gyakorlat közvetlen quadriceps terheléshez.', 'muscles' => ['Quadriceps']],
        ],
        ['Tarts stabil térdpályát.', 'Használj teljes, kontrollált mozgástartományt.', 'Nyomd a talajt a teljes talpaddal.', 'Melegítsd be a térdet és csípőt.'],
        ['Ne engedd beomlani a térdeket.', 'Ne pattogj az alsó ponton.', 'Ne rövidítsd le mindig a mozgást.', 'Ne hagyd figyelmen kívül a hátsó láncot.'],
        [['href' => '../Hátsócombizom/Hátsócombizom.php', 'label' => 'Hátsó combizom'], ['href' => '../Farizmok/Farizmok.php', 'label' => 'Farizmok'], ['href' => '../Vádli/Vádli.php', 'label' => 'Vádli']]
    ),
    'hatsocombizom' => $page(
        'hatsocombizom',
        'Hátsó combizom',
        'Hamstrings',
        'A comb hátulsó izmai - futás, ugrás és a térdbehajtás motorja.',
        [['value' => '3', 'label' => 'fő izom'], ['value' => '2', 'label' => 'funkció'], ['value' => '1-2x', 'label' => 'heti edzés']],
        ['A hamstringek a comb hátulsó oldalán futnak, és egyszerre vesznek részt csípőnyújtásban és térdhajlításban.', 'Sportteljesítményben és sérülésmegelőzésben kulcsszerepük van, különösen futásnál, sprintnél és ugrásoknál.'],
        'A hamstring fejlesztéséhez térdhajlító és csípőhajlító mintát is érdemes edzeni.',
        [
            ['title' => 'Biceps femoris', 'text' => 'A külső oldalon fut, sprintnél és térdhajlításnál különösen aktív.'],
            ['title' => 'Semitendinosus', 'text' => 'A belső hátsó comb része, fontos a térd és csípő kontrolljában.'],
            ['title' => 'Semimembranosus', 'text' => 'Mélyebb izom, amely a hátsó comb stabilitásához járul hozzá.'],
        ],
        'A román felhúzásnál a csípőt told hátra, ne a derekad görbítsd: így kapja a hamstring a fő terhelést.',
        [
            ['title' => 'Román felhúzás', 'desc' => 'Csípődomináns gyakorlat nagy nyújtással.', 'muscles' => ['Hamstring', 'Farizom']],
            ['title' => 'Lábhajlítás', 'desc' => 'Izolált térdhajlító gyakorlat.', 'muscles' => ['Hátsó comb']],
            ['title' => 'Good morning', 'desc' => 'Technikás csípőhajlító gyakorlat hátsó láncra.', 'muscles' => ['Hamstring', 'Gerincmerevítő']],
            ['title' => 'Nordic curl', 'desc' => 'Erős excentrikus terhelés sérülésmegelőzéshez.', 'muscles' => ['Hamstring']],
        ],
        ['Tarts semleges gerincet.', 'Érezd a nyújtást a comb hátuljában.', 'Haladj fokozatos excentrikus terheléssel.', 'Kombináld a csípő- és térdhajlító gyakorlatokat.'],
        ['Ne görbítsd a derekad.', 'Ne rángasd a súlyt.', 'Ne hagyd ki a bemelegítést sprint előtt.', 'Ne csak gépes lábhajlítást végezz.'],
        [['href' => '../Combizom/Combizom.php', 'label' => 'Combizom'], ['href' => '../Farizmok/Farizmok.php', 'label' => 'Farizmok'], ['href' => '../Vádli/Vádli.php', 'label' => 'Vádli']]
    ),
    'farizmok' => $page(
        'farizmok',
        'Farizmok',
        'Gluteus Maximus, Medius & Minimus',
        'A test legnagyobb és legerősebb izomcsoportja - a mozgás, stabilitás és erő alapköve.',
        [['value' => '3', 'label' => 'fő izom'], ['value' => 'erő', 'label' => 'csípőnyújtás'], ['value' => '2x', 'label' => 'heti edzés']],
        ['A farizmok a csípő legerősebb mozgatói. Szerepük van a csípőnyújtásban, medencestabilitásban, járásban, futásban és ugrásban.', 'Erős farizom javítja a teljes alsótest teljesítményét és tehermentesítheti a derekat, ha megfelelő technikával dolgozol.'],
        'A farizom akkor dolgozik igazán jól, ha a csípő teljesen kinyúlik, de a derék nem veszi át a mozdulatot.',
        [
            ['title' => 'Gluteus maximus', 'text' => 'A legnagyobb farizom, fő feladata a csípő nyújtása.'],
            ['title' => 'Gluteus medius', 'text' => 'Oldalirányú stabilitást ad és segít a medence kontrolljában.'],
            ['title' => 'Gluteus minimus', 'text' => 'Mélyebb stabilizáló izom, fontos a csípő egészséges mozgásában.'],
        ],
        'Hip thrustnál a mozgás tetején feszíts rá a farizomra, de ne told túl homorításba a derekad.',
        [
            ['title' => 'Hip thrust', 'desc' => 'Kiemelt farizomgyakorlat nagy csípőnyújtással.', 'muscles' => ['Farizom']],
            ['title' => 'Guggolás', 'desc' => 'Összetett alsótest-gyakorlat, mélyebb tartományban erős farizomterheléssel.', 'muscles' => ['Farizom', 'Comb']],
            ['title' => 'Román felhúzás', 'desc' => 'Hátsó lánc gyakorlat nyújtott farizom- és hamstring terheléssel.', 'muscles' => ['Farizom', 'Hamstring']],
            ['title' => 'Oldalsó gumiszalagos lépés', 'desc' => 'A gluteus medius célzott stabilizáló gyakorlata.', 'muscles' => ['Oldalsó farizom']],
        ],
        ['Teljesen nyújtsd ki a csípőt.', 'Tarts stabil medencét.', 'Használj egyoldalas gyakorlatokat is.', 'Figyelj a térd és lábfej irányára.'],
        ['Ne homoríts túl a mozgás tetején.', 'Ne engedd befelé esni a térdet.', 'Ne csak gépes gyakorlatokra támaszkodj.', 'Ne kapkodd el a felső összehúzást.'],
        [['href' => '../Combizom/Combizom.php', 'label' => 'Combizom'], ['href' => '../Hátsócombizom/Hátsócombizom.php', 'label' => 'Hátsó combizom'], ['href' => '../Hasizom/Hasizom.php', 'label' => 'Hasizom']]
    ),
    'vadli' => $page(
        'vadli',
        'Vádli',
        'Gastrocnemius & Soleus',
        'A lábszár hátulsó izma - a rugaszkodás, futás és az állóképesség alapköve.',
        [['value' => '2', 'label' => 'fő izom'], ['value' => 'napi', 'label' => 'terhelés'], ['value' => '2-4x', 'label' => 'heti edzés']],
        ['A vádli a boka plantarflexiójáért felel: rugaszkodásnál, futásnál, ugrásnál és lépcsőzésnél dolgozik.', 'Mivel a mindennapokban sok terhelést kap, gyakran magasabb ismétlésszámra és tudatos teljes mozgástartományra reagál jól.'],
        'A vádlinál a teljes alsó nyújtás és a felső megállított összehúzás különösen fontos.',
        [
            ['title' => 'Gastrocnemius', 'text' => 'A látványosabb, kétfejű felszíni izom, nyújtott térddel terhelhető jobban.'],
            ['title' => 'Soleus', 'text' => 'Mélyebb izom, hajlított térdes vádligyakorlatoknál kap nagyobb szerepet.'],
            ['title' => 'Achilles-ín', 'text' => 'Az erőátvitel kulcsa, ezért a fokozatos terhelés és bemelegítés fontos.'],
        ],
        'Ha minden ismétlést elpattogtatsz, a vádli helyett az Achilles-ín rugózása végzi a munka nagy részét.',
        [
            ['title' => 'Álló vádliemelés', 'desc' => 'Nyújtott térddel főleg a gastrocnemiust terheli.', 'muscles' => ['Gastrocnemius']],
            ['title' => 'Ülő vádliemelés', 'desc' => 'Hajlított térddel jobban célozza a soleust.', 'muscles' => ['Soleus']],
            ['title' => 'Egylábas vádliemelés', 'desc' => 'Javítja az oldalak közti egyensúlyt és kontrollt.', 'muscles' => ['Vádli']],
            ['title' => 'Ugrókötél', 'desc' => 'Dinamikus állóképességi terhelés a lábszárnak.', 'muscles' => ['Vádli', 'Lábfej']],
        ],
        ['Állj meg röviden fent.', 'Engedd le teljes nyújtásba.', 'Váltogasd a nyújtott és hajlított térdes gyakorlatokat.', 'Haladj fokozatosan a terheléssel.'],
        ['Ne pattogj lendületből.', 'Ne rövidítsd le a mozgást.', 'Ne hanyagold el az Achilles bemelegítését.', 'Ne csak egy ismétléstartományban dolgozz.'],
        [['href' => '../Combizom/Combizom.php', 'label' => 'Combizom'], ['href' => '../Hátsócombizom/Hátsócombizom.php', 'label' => 'Hátsó combizom'], ['href' => '../Farizmok/Farizmok.php', 'label' => 'Farizmok']]
    ),
];
