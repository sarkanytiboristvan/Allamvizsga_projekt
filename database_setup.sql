CREATE DATABASE IF NOT EXISTS mozduljmegcsik
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE mozduljmegcsik;
SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci;

-- 0. Felhasznalok
CREATE TABLE IF NOT EXISTS users (
    user_id     INT AUTO_INCREMENT PRIMARY KEY,
    username    VARCHAR(150) NOT NULL,
    email       VARCHAR(150) NOT NULL UNIQUE,
    password    VARCHAR(255) NOT NULL,
    role        ENUM('user', 'admin') NOT NULL DEFAULT 'user',
    newsletter  TINYINT(1) NOT NULL DEFAULT 0,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    last_login  TIMESTAMP NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 1. Helyszinek
CREATE TABLE IF NOT EXISTS helyszinek (
    helyszin_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nev           VARCHAR(150) NOT NULL,
    leiras        TEXT,
    cim           VARCHAR(255) NOT NULL,
    gps_lat       DECIMAL(10,7),
    gps_lng       DECIMAL(10,7),
    telefon       VARCHAR(30),
    email         VARCHAR(150),
    weboldal      VARCHAR(255),
    kategoria     ENUM('konditerem','streetworkout','futopálya','uszoda','kuzdosport','labdasport','egyeb') NOT NULL,
    kornyezet     ENUM('belteri','szabadteri') NOT NULL,
    ar_kategoria  ENUM('ingyenes','kedvezo','premium') NOT NULL,
    bekuldotte_id INT DEFAULT NULL,
    jovahagyva    TINYINT(1) NOT NULL DEFAULT 0,
    letrehozva    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    modositva     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_helyszinek_kategoria (kategoria),
    INDEX idx_helyszinek_kornyezet (kornyezet),
    INDEX idx_helyszinek_ar (ar_kategoria),
    INDEX idx_helyszinek_jovahagyva (jovahagyva),
    CONSTRAINT fk_helyszinek_user
        FOREIGN KEY (bekuldotte_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 2. Helyszinkepek
CREATE TABLE IF NOT EXISTS helyszin_kepek (
    kep_id       INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    helyszin_id  INT UNSIGNED NOT NULL,
    kep_url      VARCHAR(500) NOT NULL,
    fo_kep       TINYINT(1) NOT NULL DEFAULT 0,
    feltoltve    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_helyszin_kepek_helyszin
        FOREIGN KEY (helyszin_id) REFERENCES helyszinek(helyszin_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 3. Nyitvatartas
CREATE TABLE IF NOT EXISTS nyitvatartas (
    nyitvatartas_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    helyszin_id     INT UNSIGNED NOT NULL,
    nap             TINYINT UNSIGNED NOT NULL,
    nyit            TIME DEFAULT NULL,
    zar             TIME DEFAULT NULL,

    UNIQUE KEY uq_nyitvatartas_helyszin_nap (helyszin_id, nap),
    CONSTRAINT fk_nyitvatartas_helyszin
        FOREIGN KEY (helyszin_id) REFERENCES helyszinek(helyszin_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 4. Szolgaltatok
CREATE TABLE IF NOT EXISTS szolgaltatok (
    szolgaltato_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nev            VARCHAR(150) NOT NULL,
    szakterulet    ENUM('szemelyi_edzo','masszor','csontkovacs','dietetikus','egyeb') NOT NULL,
    leiras         TEXT,
    telefon        VARCHAR(30),
    email          VARCHAR(150),
    helyszin_id    INT UNSIGNED DEFAULT NULL,
    user_id        INT DEFAULT NULL,
    kep_url        VARCHAR(500),
    jovahagyva     TINYINT(1) NOT NULL DEFAULT 0,
    letrehozva     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_szolgaltatok_helyszin
        FOREIGN KEY (helyszin_id) REFERENCES helyszinek(helyszin_id) ON DELETE SET NULL,
    CONSTRAINT fk_szolgaltatok_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 5. Esemenyek
CREATE TABLE IF NOT EXISTS esemenyek (
    esemeny_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    cim             VARCHAR(200) NOT NULL,
    leiras          TEXT,
    helyszin_id     INT UNSIGNED DEFAULT NULL,
    helyszin_szabad VARCHAR(255) DEFAULT NULL,
    kezdes          DATETIME NOT NULL,
    vege            DATETIME DEFAULT NULL,
    nevezesi_dij    DECIMAL(8,2) DEFAULT NULL,
    kategoria       ENUM('futes','kerekpar','labdasport','hoki','verseny','egyeb') NOT NULL DEFAULT 'egyeb',
    szervezo_id     INT DEFAULT NULL,
    kep_url         VARCHAR(500),
    jovahagyva      TINYINT(1) NOT NULL DEFAULT 0,
    letrehozva      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    modositva       TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,

    INDEX idx_esemenyek_kezdes (kezdes),
    INDEX idx_esemenyek_jovahagyva (jovahagyva),
    CONSTRAINT fk_esemenyek_helyszin
        FOREIGN KEY (helyszin_id) REFERENCES helyszinek(helyszin_id) ON DELETE SET NULL,
    CONSTRAINT fk_esemenyek_user
        FOREIGN KEY (szervezo_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 6. Esemeny resztvevok
CREATE TABLE IF NOT EXISTS esemeny_resztvevok (
    resztvevo_id      INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    esemeny_id        INT UNSIGNED NOT NULL,
    user_id           INT NOT NULL,
    jelentkezes_ideje TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_esemeny_user (esemeny_id, user_id),
    CONSTRAINT fk_esemeny_resztvevok_esemeny
        FOREIGN KEY (esemeny_id) REFERENCES esemenyek(esemeny_id) ON DELETE CASCADE,
    CONSTRAINT fk_esemeny_resztvevok_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 7. Taplalekkiegeszitok
CREATE TABLE IF NOT EXISTS kiegeszitok (
    kiegeszito_id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    nev           VARCHAR(150) NOT NULL,
    leiras        TEXT,
    elonyok       TEXT,
    hasznalat     TEXT,
    kategoria     ENUM('feherje','kreatin','vitamin','aminosav','egyeb') NOT NULL DEFAULT 'egyeb',
    kep_url       VARCHAR(500),
    letrehozva    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 8. Kozossegi bejegyzesek
CREATE TABLE IF NOT EXISTS kozossegi_bejegyzesek (
    post_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id     INT DEFAULT NULL,
    author_name VARCHAR(150) NOT NULL,
    category    VARCHAR(100) NOT NULL,
    title       VARCHAR(255) NOT NULL,
    content     TEXT NOT NULL,
    created_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    CONSTRAINT fk_kozossegi_bejegyzesek_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 9. Edzesnaplo
CREATE TABLE IF NOT EXISTS edzesek (
    id              INT AUTO_INCREMENT PRIMARY KEY,
    user_id         INT NOT NULL,
    datum           DATE NOT NULL,
    tipus           VARCHAR(100) NOT NULL,
    idotartam_perc  INT NOT NULL DEFAULT 0,
    intenzitas      TINYINT NOT NULL DEFAULT 5,
    bemelegites     TINYINT(1) NOT NULL DEFAULT 0,
    lehutes         TINYINT(1) NOT NULL DEFAULT 0,
    megjegyzes      TEXT,
    created_at      TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_edzesek_user (user_id),
    INDEX idx_edzesek_user_datum (user_id, datum),
    CONSTRAINT fk_edzesek_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 10. Kihivasok. A jelenlegi felulet c1-c6 szoveges azonositoit taroljuk.
CREATE TABLE IF NOT EXISTS kihivas_teljesitesek (
    id             INT AUTO_INCREMENT PRIMARY KEY,
    user_id        INT NOT NULL,
    kihivas_id     VARCHAR(50) NOT NULL,
    teljesitve_at  TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    UNIQUE KEY uq_kihivas_user (user_id, kihivas_id),
    CONSTRAINT fk_kihivas_teljesitesek_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- 11. Edzesertesitesek
CREATE TABLE IF NOT EXISTS notifications (
    id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id      INT NOT NULL,
    message      VARCHAR(500) NOT NULL,
    icon         VARCHAR(20) DEFAULT '🔔',
    is_notified  TINYINT(1) NOT NULL DEFAULT 0,
    show_after   DATETIME DEFAULT NULL,
    created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    INDEX idx_notifications_user (user_id),
    INDEX idx_notifications_pending (user_id, is_notified, show_after),
    CONSTRAINT fk_notifications_user
        FOREIGN KEY (user_id) REFERENCES users(user_id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Nem destruktiv mintaadatok
INSERT INTO helyszinek
    (nev, leiras, cim, gps_lat, gps_lng, kategoria, kornyezet, ar_kategoria, jovahagyva)
SELECT 'Csíki Erő Konditerem', 'Modern felszereléssel ellátott konditerem a városközpontban.',
       'Csíkszereda, Petőfi u. 12.', 46.3897, 25.8020, 'konditerem', 'belteri', 'kedvezo', 1
WHERE NOT EXISTS (
    SELECT 1 FROM helyszinek WHERE nev = 'Csíki Erő Konditerem' AND cim = 'Csíkszereda, Petőfi u. 12.'
);

INSERT INTO helyszinek
    (nev, leiras, cim, gps_lat, gps_lng, kategoria, kornyezet, ar_kategoria, jovahagyva)
SELECT 'Csíki Csobbanó Uszoda', 'Olimpiai méretű medence, szauna és vizes fitnesz lehetőségek.',
       'Csíkszereda, Sport u. 3.', 46.3860, 25.8010, 'uszoda', 'belteri', 'kedvezo', 1
WHERE NOT EXISTS (
    SELECT 1 FROM helyszinek WHERE nev = 'Csíki Csobbanó Uszoda' AND cim = 'Csíkszereda, Sport u. 3.'
);

INSERT INTO helyszinek
    (nev, leiras, cim, gps_lat, gps_lng, kategoria, kornyezet, ar_kategoria, jovahagyva)
SELECT 'Kossuth utcai futópálya', 'Ingyenesen használható, megvilágított futópálya.',
       'Csíkszereda, Kossuth u.', 46.3910, 25.7980, 'futopálya', 'szabadteri', 'ingyenes', 1
WHERE NOT EXISTS (
    SELECT 1 FROM helyszinek WHERE nev = 'Kossuth utcai futópálya' AND cim = 'Csíkszereda, Kossuth u.'
);

INSERT INTO helyszinek
    (nev, leiras, cim, gps_lat, gps_lng, kategoria, kornyezet, ar_kategoria, jovahagyva)
SELECT 'Spartan MMA Klub', 'Küzdősport, BJJ és box edzések professzionális oktatókkal.',
       'Csíkszereda, Szabadság tér 5.', 46.3880, 25.8050, 'kuzdosport', 'belteri', 'premium', 1
WHERE NOT EXISTS (
    SELECT 1 FROM helyszinek WHERE nev = 'Spartan MMA Klub' AND cim = 'Csíkszereda, Szabadság tér 5.'
);

INSERT INTO helyszinek
    (nev, leiras, cim, gps_lat, gps_lng, kategoria, kornyezet, ar_kategoria, jovahagyva)
SELECT 'Somlyó Street Workout Park', 'Szabadtéri tornaterem a Somlyó-hegy lábánál.',
       'Csíkszereda, Somlyó-hegy', 46.3950, 25.8100, 'streetworkout', 'szabadteri', 'ingyenes', 1
WHERE NOT EXISTS (
    SELECT 1 FROM helyszinek WHERE nev = 'Somlyó Street Workout Park' AND cim = 'Csíkszereda, Somlyó-hegy'
);

INSERT INTO helyszinek
    (nev, leiras, cim, gps_lat, gps_lng, kategoria, kornyezet, ar_kategoria, jovahagyva)
SELECT 'Csíkszereda Sportpálya', 'Futball és atlétika pálya, öltöző és tribün.',
       'Csíkszereda, Stadion u. 1.', 46.3840, 25.7960, 'labdasport', 'szabadteri', 'kedvezo', 1
WHERE NOT EXISTS (
    SELECT 1 FROM helyszinek WHERE nev = 'Csíkszereda Sportpálya' AND cim = 'Csíkszereda, Stadion u. 1.'
);

INSERT IGNORE INTO nyitvatartas (helyszin_id, nap, nyit, zar)
SELECT h.helyszin_id, d.nap, d.nyit, d.zar
FROM helyszinek h
JOIN (
    SELECT 1 AS nap, CAST('06:00:00' AS TIME) AS nyit, CAST('22:00:00' AS TIME) AS zar UNION ALL
    SELECT 2, '06:00:00', '22:00:00' UNION ALL SELECT 3, '06:00:00', '22:00:00' UNION ALL
    SELECT 4, '06:00:00', '22:00:00' UNION ALL SELECT 5, '06:00:00', '22:00:00' UNION ALL
    SELECT 6, '08:00:00', '18:00:00' UNION ALL SELECT 7, NULL, NULL
) d
WHERE h.nev = 'Csíki Erő Konditerem' AND h.cim = 'Csíkszereda, Petőfi u. 12.';

INSERT INTO esemenyek
    (cim, leiras, helyszin_szabad, kezdes, vege, nevezesi_dij, kategoria)
SELECT 'Running Festival Csíkszereda 2025', 'Évi nagy futóverseny, 5 km és 10 km-es táv.',
       'Csíkszereda, Főtér', '2025-09-13 09:00:00', '2025-09-13 16:00:00', 1500.00, 'futes'
WHERE NOT EXISTS (SELECT 1 FROM esemenyek WHERE cim = 'Running Festival Csíkszereda 2025');

INSERT INTO esemenyek
    (cim, leiras, helyszin_szabad, kezdes, vege, nevezesi_dij, kategoria)
SELECT 'Fuss Neki Csík 2025', 'Hegyvidéki futóverseny kezdőknek és haladóknak.',
       'Somlyó-hegy', '2025-07-05 08:00:00', '2025-07-05 14:00:00', 800.00, 'futes'
WHERE NOT EXISTS (SELECT 1 FROM esemenyek WHERE cim = 'Fuss Neki Csík 2025');

INSERT INTO esemenyek
    (cim, leiras, helyszin_szabad, kezdes, vege, nevezesi_dij, kategoria)
SELECT 'Kerékpáros Túra – Olt mentén', 'Csoportos kerékpáros túra az Olt folyó mentén.',
       'Csíkszereda, Főtér indulás', '2025-06-21 09:00:00', '2025-06-21 17:00:00', NULL, 'kerekpar'
WHERE NOT EXISTS (SELECT 1 FROM esemenyek WHERE cim = 'Kerékpáros Túra – Olt mentén');

INSERT INTO kiegeszitok (nev, leiras, elonyok, hasznalat, kategoria)
SELECT 'Tejsavó fehérje', 'Gyorsan felszívódó fehérjeforrás edzés után.',
       'Izomépítés, regeneráció gyorsítása.', 'Edzés után 30 percen belül, 25–30 g adag vízben.', 'feherje'
WHERE NOT EXISTS (SELECT 1 FROM kiegeszitok WHERE nev = 'Tejsavó fehérje');

INSERT INTO kiegeszitok (nev, leiras, elonyok, hasznalat, kategoria)
SELECT 'Kreatin monohidrát', 'Egyik legtöbbet kutatott teljesítménynövelő.',
       'Erő- és izomtömeg-növelés, anaerob kapacitás javítása.', '3–5 g naponta, bármikor.', 'kreatin'
WHERE NOT EXISTS (SELECT 1 FROM kiegeszitok WHERE nev = 'Kreatin monohidrát');

INSERT INTO kiegeszitok (nev, leiras, elonyok, hasznalat, kategoria)
SELECT 'D3-vitamin', 'Csont- és immunrendszer egészségéhez kulcsfontosságú.',
       'Immunrendszer erősítése, csontok védelme.', 'Napi 1000–2000 NE étkezés közben.', 'vitamin'
WHERE NOT EXISTS (SELECT 1 FROM kiegeszitok WHERE nev = 'D3-vitamin');
