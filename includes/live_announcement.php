<?php
/**
 * ANVNA Care — Live Visitor Counter & Festival Offer Announcement Helpers
 */

const LIVE_VISITOR_TTL_SECONDS = 180; // 3 minutes active window
const FESTIVAL_COUPONS_MIGRATION_KEY = 'seed_festival_coupons_v1';

function get_festival_offers(): array {
    return [
        [
            'name' => 'Makar Sankranti',
            'code' => 'SANKRANTI20',
            'discount' => 20,
            'text' => '🪁 Celebrate the joy of Makar Sankranti! Flat 20% OFF on Medicines & Lab Tests — Use code SANKRANTI20',
        ],
        [
            'name' => 'Maha Shivratri',
            'code' => 'SHIVRATRI15',
            'discount' => 15,
            'text' => '❤️ Blessed Maha Shivratri! Flat 15% OFF on Medicines & Lab Tests — Use code SHIVRATRI15',
        ],
        [
            'name' => 'Holi',
            'code' => 'HOLI20',
            'discount' => 20,
            'text' => '🎨 Add colours to your celebrations, not healthcare expenses! Flat 20% OFF on Medicines & Lab Tests — Use code HOLI20',
        ],
        [
            'name' => 'Ram Navami',
            'code' => 'RAMNAVAMI15',
            'discount' => 15,
            'text' => '🚩 Celebrate Ram Navami with good health! Flat 15% OFF on Medicines & Lab Tests — Use code RAMNAVAMI15',
        ],
        [
            'name' => 'Hanuman Jayanti',
            'code' => 'HANUMAN15',
            'discount' => 15,
            'text' => '🐒 Wishing you strength & wellness this Hanuman Jayanti! Flat 15% OFF on Medicines & Lab Tests — Use code HANUMAN15',
        ],
        [
            'name' => 'Akshaya Tritiya',
            'code' => 'AKSHAYA20',
            'discount' => 20,
            'text' => '🌸 Endless wellness this Akshaya Tritiya! Flat 20% OFF on Medicines & Lab Tests — Use code AKSHAYA20',
        ],
        [
            'name' => 'Rath Yatra',
            'code' => 'RATHYATRA15',
            'discount' => 15,
            'text' => '🛕 Joyous Rath Yatra Savings! Flat 15% OFF on Medicines & Lab Tests — Use code RATHYATRA15',
        ],
        [
            'name' => 'Guru Purnima',
            'code' => 'GURUPURNIMA15',
            'discount' => 15,
            'text' => '🙏 Gratitude & Care this Guru Purnima! Flat 15% OFF on Medicines & Lab Tests — Use code GURUPURNIMA15',
        ],
        [
            'name' => 'Raksha Bandhan',
            'code' => 'RAKHI20',
            'discount' => 20,
            'text' => '🪢 Gift your loved ones the care they deserve! Flat 20% OFF on Medicines & Lab Tests — Use code RAKHI20',
        ],
        [
            'name' => 'Janmashtami',
            'code' => 'JANMASHTAMI20',
            'discount' => 20,
            'text' => '🦚 Celebrate the birth of Lord Krishna with healthy beginnings! Flat 20% OFF on Medicines & Lab Tests — Use code JANMASHTAMI20',
        ],
        [
            'name' => 'Ganesh Chaturthi',
            'code' => 'GANESHFEST20',
            'discount' => 20,
            'text' => '🐘 Ganesh Chaturthi Special! Flat 20% OFF on Medicines & Lab Tests — Use code GANESHFEST20',
        ],
        [
            'name' => 'Navratri',
            'code' => 'NAVRATRI20',
            'discount' => 20,
            'text' => '🌺 Nine Nights of Celebration, Nine Days of Care! Flat 20% OFF on Medicines & Lab Tests — Use code NAVRATRI20',
        ],
        [
            'name' => 'Dussehra',
            'code' => 'DUSSEHRA20',
            'discount' => 20,
            'text' => '🏹 Celebrate Victory & Vitality this Dussehra! Flat 20% OFF on Medicines & Lab Tests — Use code DUSSEHRA20',
        ],
        [
            'name' => 'Karwa Chauth',
            'code' => 'KARWACHAUTH15',
            'discount' => 15,
            'text' => '🌙 Care & Wellness this Karwa Chauth! Flat 15% OFF on Medicines & Lab Tests — Use code KARWACHAUTH15',
        ],
        [
            'name' => 'Dhanteras',
            'code' => 'DHANTERAS25',
            'discount' => 25,
            'text' => '🪔 This Dhanteras, invest in your health! Flat 25% OFF on Medicines & Lab Tests — Use code DHANTERAS25',
        ],
        [
            'name' => 'Diwali',
            'code' => 'DIWALI25',
            'discount' => 25,
            'text' => '🎉 Celebrate the Festival of Lights with Special Savings! Flat 25% OFF on Medicines & Lab Tests — Use code DIWALI25',
        ],
        [
            'name' => 'Chhath Puja',
            'code' => 'CHHATH20',
            'discount' => 20,
            'text' => '☀️ Healthy Blessings this Chhath Puja! Flat 20% OFF on Medicines & Lab Tests — Use code CHHATH20',
        ],
        [
            'name' => 'New Year',
            'code' => 'NEWYEAR20',
            'discount' => 20,
            'text' => '🎄 Ring in a Healthy New Year! Flat 20% OFF on Medicines & Lab Tests — Use code NEWYEAR20',
        ],
    ];
}

function ensure_festival_coupons(PDO $pdo): void {
    try {
        $check = $pdo->prepare("SELECT 1 FROM site_migrations WHERE migration_key = ?");
        $check->execute([FESTIVAL_COUPONS_MIGRATION_KEY]);
        if ($check->fetchColumn()) {
            return;
        }
    } catch (PDOException $e) {
        // site_migrations may not exist yet; ensure_restock_tables creates it if available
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

function track_and_count_live_visitors(PDO $pdo): int {
    $sid = session_id();
    if ($sid === '') {
        $sid = ($_SERVER['REMOTE_ADDR'] ?? 'unknown') . '|' . ($_SERVER['HTTP_USER_AGENT'] ?? 'ua');
    }
    $visitorKey = hash('sha256', $sid);
    $now = time();
    $cutoff = $now - LIVE_VISITOR_TTL_SECONDS;

    try {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS live_visitors (
                visitor_key VARCHAR(64) PRIMARY KEY,
                last_seen INT NOT NULL,
                INDEX idx_last_seen (last_seen)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
        ");

        $upsert = $pdo->prepare("
            INSERT INTO live_visitors (visitor_key, last_seen)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE last_seen = VALUES(last_seen)
        ");
        $upsert->execute([$visitorKey, $now]);

        // Clean up expired sessions
        $pdo->prepare("DELETE FROM live_visitors WHERE last_seen < ?")->execute([$cutoff]);

        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM live_visitors WHERE last_seen >= ?");
        $countStmt->execute([$cutoff]);
        return max(1, (int)$countStmt->fetchColumn());
    } catch (PDOException $e) {
        error_log('Live visitor count error: ' . $e->getMessage());
        return 1;
    }
}

function format_live_testers_text(int $count): string {
    if ($count === 1) {
        return '1 tester is online checking this site 👀';
    }
    return $count . ' testers are online checking this site 👀';
}
