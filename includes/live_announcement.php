<?php
/**
 * ANVNA Care — Live Visitor Counter & Date-Aware Festival Offer Helpers
 */

const LIVE_VISITOR_TTL_SECONDS = 180; // 3 minutes active window
const FESTIVAL_COUPONS_MIGRATION_KEY = 'seed_festival_coupons_v1';

function get_festival_offers(): array {
    return [
        [
            'name' => 'Makar Sankranti',
            'code' => 'SANKRANTI20',
            'discount' => 20,
            'dates' => ['2026-01-14', '2027-01-14', '2028-01-15'],
            'text' => '🪁 Celebrate the joy of Makar Sankranti! Flat 20% OFF on Medicines & Lab Tests — Use code SANKRANTI20',
        ],
        [
            'name' => 'Maha Shivratri',
            'code' => 'SHIVRATRI15',
            'discount' => 15,
            'dates' => ['2026-02-15', '2027-03-06', '2028-02-23'],
            'text' => '❤️ Blessed Maha Shivratri! Flat 15% OFF on Medicines & Lab Tests — Use code SHIVRATRI15',
        ],
        [
            'name' => 'Holi',
            'code' => 'HOLI20',
            'discount' => 20,
            'dates' => ['2026-03-04', '2027-03-22', '2028-03-11'],
            'text' => '🎨 Add colours to your celebrations, not healthcare expenses! Flat 20% OFF on Medicines & Lab Tests — Use code HOLI20',
        ],
        [
            'name' => 'Ram Navami',
            'code' => 'RAMNAVAMI15',
            'discount' => 15,
            'dates' => ['2026-03-26', '2027-04-15', '2028-04-03'],
            'text' => '🚩 Celebrate Ram Navami with good health! Flat 15% OFF on Medicines & Lab Tests — Use code RAMNAVAMI15',
        ],
        [
            'name' => 'Hanuman Jayanti',
            'code' => 'HANUMAN15',
            'discount' => 15,
            'dates' => ['2026-04-02', '2027-04-21', '2028-04-09'],
            'text' => '🐒 Wishing you strength & wellness this Hanuman Jayanti! Flat 15% OFF on Medicines & Lab Tests — Use code HANUMAN15',
        ],
        [
            'name' => 'Akshaya Tritiya',
            'code' => 'AKSHAYA20',
            'discount' => 20,
            'dates' => ['2026-04-19', '2027-05-08', '2028-04-27'],
            'text' => '🌸 Endless wellness this Akshaya Tritiya! Flat 20% OFF on Medicines & Lab Tests — Use code AKSHAYA20',
        ],
        [
            'name' => 'Rath Yatra',
            'code' => 'RATHYATRA15',
            'discount' => 15,
            'dates' => ['2026-07-16', '2027-07-05', '2028-06-23'],
            'text' => '🛕 Joyous Rath Yatra Savings! Flat 15% OFF on Medicines & Lab Tests — Use code RATHYATRA15',
        ],
        [
            'name' => 'Guru Purnima',
            'code' => 'GURUPURNIMA15',
            'discount' => 15,
            'dates' => ['2026-07-29', '2027-07-18', '2028-07-06'],
            'text' => '🙏 Gratitude & Care this Guru Purnima! Flat 15% OFF on Medicines & Lab Tests — Use code GURUPURNIMA15',
        ],
        [
            'name' => 'Raksha Bandhan',
            'code' => 'RAKHI20',
            'discount' => 20,
            'dates' => ['2026-08-28', '2027-08-17', '2028-08-05'],
            'text' => '🪢 Gift your loved ones the care they deserve! Flat 20% OFF on Medicines & Lab Tests — Use code RAKHI20',
        ],
        [
            'name' => 'Janmashtami',
            'code' => 'JANMASHTAMI20',
            'discount' => 20,
            'dates' => ['2026-09-04', '2027-08-25', '2028-08-13'],
            'text' => '🦚 Celebrate the birth of Lord Krishna with healthy beginnings! Flat 20% OFF on Medicines & Lab Tests — Use code JANMASHTAMI20',
        ],
        [
            'name' => 'Ganesh Chaturthi',
            'code' => 'GANESHFEST20',
            'discount' => 20,
            'dates' => ['2026-09-14', '2027-09-04', '2028-08-23'],
            'text' => '🐘 Ganesh Chaturthi Special! Flat 20% OFF on Medicines & Lab Tests — Use code GANESHFEST20',
        ],
        [
            'name' => 'Navratri',
            'code' => 'NAVRATRI20',
            'discount' => 20,
            'dates' => ['2026-10-11', '2027-10-01', '2028-09-19'],
            'text' => '🌺 Nine Nights of Celebration, Nine Days of Care! Flat 20% OFF on Medicines & Lab Tests — Use code NAVRATRI20',
        ],
        [
            'name' => 'Dussehra',
            'code' => 'DUSSEHRA20',
            'discount' => 20,
            'dates' => ['2026-10-20', '2027-10-10', '2028-09-28'],
            'text' => '🏹 Celebrate Victory & Vitality this Dussehra! Flat 20% OFF on Medicines & Lab Tests — Use code DUSSEHRA20',
        ],
        [
            'name' => 'Karwa Chauth',
            'code' => 'KARWACHAUTH15',
            'discount' => 15,
            'dates' => ['2026-10-29', '2027-10-18', '2028-10-06'],
            'text' => '🌙 Care & Wellness this Karwa Chauth! Flat 15% OFF on Medicines & Lab Tests — Use code KARWACHAUTH15',
        ],
        [
            'name' => 'Dhanteras',
            'code' => 'DHANTERAS25',
            'discount' => 25,
            'dates' => ['2026-11-06', '2027-10-27', '2028-10-15'],
            'text' => '🪔 This Dhanteras, invest in your health! Flat 25% OFF on Medicines & Lab Tests — Use code DHANTERAS25',
        ],
        [
            'name' => 'Diwali',
            'code' => 'DIWALI25',
            'discount' => 25,
            'dates' => ['2026-11-08', '2027-10-29', '2028-10-17'],
            'text' => '🎉 Celebrate the Festival of Lights with Special Savings! Flat 25% OFF on Medicines & Lab Tests — Use code DIWALI25',
        ],
        [
            'name' => 'Chhath Puja',
            'code' => 'CHHATH20',
            'discount' => 20,
            'dates' => ['2026-11-15', '2027-11-04', '2028-10-23'],
            'text' => '☀️ Healthy Blessings this Chhath Puja! Flat 20% OFF on Medicines & Lab Tests — Use code CHHATH20',
        ],
        [
            'name' => 'New Year',
            'code' => 'NEWYEAR20',
            'discount' => 20,
            'dates' => ['2026-01-01', '2027-01-01', '2028-01-01', '2029-01-01'],
            'text' => '🎄 Ring in a Healthy New Year! Flat 20% OFF on Medicines & Lab Tests — Use code NEWYEAR20',
        ],
    ];
}

/**
 * Returns the single nearest upcoming (or today's) festival offer in Asia/Kolkata time.
 */
function get_upcoming_festival_offer(): array {
    $tz = new DateTimeZone('Asia/Kolkata');
    $today = (new DateTimeImmutable('now', $tz))->format('Y-m-d');

    $offers = get_festival_offers();
    $bestOffer = $offers[0];
    $bestDate = null;

    foreach ($offers as $offer) {
        foreach ($offer['dates'] as $dateStr) {
            if ($dateStr >= $today && ($bestDate === null || $dateStr < $bestDate)) {
                $bestDate = $dateStr;
                $bestOffer = $offer;
            }
        }
    }

    return $bestOffer;
}

function ensure_festival_coupons(PDO $pdo): void {
    try {
        $check = $pdo->prepare("SELECT 1 FROM site_migrations WHERE migration_key = ?");
        $check->execute([FESTIVAL_COUPONS_MIGRATION_KEY]);
        if ($check->fetchColumn()) {
            return;
        }
    } catch (PDOException $e) {
        // site_migrations may not exist yet
    }

    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS site_migrations (
                migration_key VARCHAR(100) PRIMARY KEY,
                applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $pdo->beginTransaction();
        $insMig = $pdo->prepare("INSERT IGNORE INTO site_migrations (migration_key) VALUES (?)");
        $insMig->execute([FESTIVAL_COUPONS_MIGRATION_KEY]);

        if ($insMig->rowCount() === 1) {
            $findStmt = $pdo->prepare("SELECT id FROM coupons WHERE code = ?");
            $insertStmt = $pdo->prepare("
                INSERT INTO coupons (code, discount_type, discount_value, min_cart_value, expiry_date)
                VALUES (?, 'percentage', ?, 0.00, '2030-12-31')
            ");
            foreach (get_festival_offers() as $offer) {
                $findStmt->execute([$offer['code']]);
                if (!$findStmt->fetchColumn()) {
                    $insertStmt->execute([$offer['code'], (float)$offer['discount']]);
                }
            }
        }
        $pdo->commit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Festival coupons migration error: ' . $e->getMessage());
    }
}

function ensure_live_visitors_table(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS live_visitors (
            visitor_key VARCHAR(64) PRIMARY KEY,
            user_id INT NULL,
            user_name VARCHAR(150) NULL,
            user_email VARCHAR(190) NULL,
            ip_address VARCHAR(45) NULL,
            last_page VARCHAR(255) NULL,
            last_seen INT NOT NULL,
            INDEX idx_last_seen (last_seen)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");

    // Upgrade existing table if created before visitor detail columns were added
    $existingCols = $pdo->query("SHOW COLUMNS FROM live_visitors")->fetchAll(PDO::FETCH_COLUMN);
    $addCols = [
        'user_id'    => 'ALTER TABLE live_visitors ADD COLUMN user_id INT NULL',
        'user_name'  => 'ALTER TABLE live_visitors ADD COLUMN user_name VARCHAR(150) NULL',
        'user_email' => 'ALTER TABLE live_visitors ADD COLUMN user_email VARCHAR(190) NULL',
        'ip_address' => 'ALTER TABLE live_visitors ADD COLUMN ip_address VARCHAR(45) NULL',
        'last_page'  => 'ALTER TABLE live_visitors ADD COLUMN last_page VARCHAR(255) NULL',
    ];
    foreach ($addCols as $col => $sql) {
        if (!in_array($col, $existingCols, true)) {
            $pdo->exec($sql);
        }
    }
}

function track_and_count_live_visitors(PDO $pdo, ?string $pageOverride = null): int {
    $sid = session_id();
    if ($sid === '') {
        $sid = ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? 'ua');
    }
    $visitorKey = hash('sha256', $sid);
    $now = time();
    $onlineCutoff = $now - LIVE_VISITOR_TTL_SECONDS;
    $historyCutoff = $now - (7 * 24 * 60 * 60); // Keep 7 days of recent visitor history

    $userId = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
    $userName = $_SESSION['user_name'] ?? null;
    $userEmail = $_SESSION['user_email'] ?? null;
    $ipAddress = substr((string)($_SERVER['REMOTE_ADDR'] ?? ''), 0, 45);
    $lastPage = $pageOverride ?: (string)($_SERVER['REQUEST_URI'] ?? '/');
    $lastPage = substr($lastPage, 0, 255);

    try {
        ensure_live_visitors_table($pdo);

        $upsert = $pdo->prepare("
            INSERT INTO live_visitors (visitor_key, user_id, user_name, user_email, ip_address, last_page, last_seen)
            VALUES (?, ?, ?, ?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE
                user_id = COALESCE(VALUES(user_id), user_id),
                user_name = COALESCE(VALUES(user_name), user_name),
                user_email = COALESCE(VALUES(user_email), user_email),
                ip_address = VALUES(ip_address),
                last_page = CASE WHEN VALUES(last_page) LIKE '%/api/%' THEN last_page ELSE VALUES(last_page) END,
                last_seen = VALUES(last_seen)
        ");
        $upsert->execute([$visitorKey, $userId, $userName, $userEmail, $ipAddress, $lastPage, $now]);

        // Clean up visitors older than 7 days
        $pdo->prepare("DELETE FROM live_visitors WHERE last_seen < ?")->execute([$historyCutoff]);

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM live_visitors WHERE last_seen >= ?");
        $countStmt->execute([$onlineCutoff]);
        return max(1, (int)$countStmt->fetchColumn());
    } catch (PDOException $e) {
        error_log('Live visitor count error: ' . $e->getMessage());
        return 1;
    }
}

function get_recent_visitors(PDO $pdo, int $limit = 50): array {
    try {
        ensure_live_visitors_table($pdo);
        $stmt = $pdo->prepare("
            SELECT visitor_key, user_id, user_name, user_email, ip_address, last_page, last_seen
            FROM live_visitors
            ORDER BY last_seen DESC
            LIMIT ?
        ");
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    } catch (PDOException $e) {
        error_log('Recent visitors fetch error: ' . $e->getMessage());
        return [];
    }
}

function format_live_testers_text(int $count): string {
    if ($count === 1) {
        return '1 tester is online checking this site 👀';
    }
    return $count . ' testers are online checking this site 👀';
}
