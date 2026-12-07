<?php
/**
 * ANVNA Care — One-Time Medicine Restock Migration & User Notice Helpers
 */

const RESTOCK_NOTICE_KEY = 'restock_all_medicines_plus_50_v1';

function ensure_restock_tables(PDO $pdo): void {
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS site_migrations (
            migration_key VARCHAR(100) PRIMARY KEY,
            applied_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
    $pdo->exec("
        CREATE TABLE IF NOT EXISTS user_notices (
            user_id INT NOT NULL,
            notice_key VARCHAR(100) NOT NULL,
            acknowledged_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
            PRIMARY KEY (user_id, notice_key)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
    ");
}

function ensure_restock_migration(PDO $pdo): void {
    try {
        $check = $pdo->prepare("SELECT 1 FROM site_migrations WHERE migration_key = ?");
        $check->execute([RESTOCK_NOTICE_KEY]);
        if ($check->fetchColumn()) {
            return;
        }
    } catch (PDOException $e) {
        // Table likely does not exist yet; create it below.
    }

    try {
        ensure_restock_tables($pdo);

        $pdo->beginTransaction();
        $ins = $pdo->prepare("INSERT IGNORE INTO site_migrations (migration_key) VALUES (?)");
        $ins->execute([RESTOCK_NOTICE_KEY]);

        if ($ins->rowCount() === 1) {
            $pdo->exec("UPDATE medicines SET stock = stock + 50");
        }
        $pdo->commit();
    } catch (PDOException $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        error_log('Restock migration error: ' . $e->getMessage());
    }
}

function should_show_restock_notice(PDO $pdo, ?int $userId): bool {
    if (!$userId || $userId <= 0) {
        return true; // Guest visibility is gated client-side via localStorage
    }
    try {
        $stmt = $pdo->prepare("SELECT 1 FROM user_notices WHERE user_id = ? AND notice_key = ?");
        $stmt->execute([$userId, RESTOCK_NOTICE_KEY]);
        return !$stmt->fetchColumn();
    } catch (PDOException $e) {
        error_log('Notice check error: ' . $e->getMessage());
        return false;
    }
}
