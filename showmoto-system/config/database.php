<?php
declare(strict_types=1);
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'showmoto_db');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_ROOT', dirname(__DIR__));
define('APP_URL', '/showmoto-system');

function db(): PDO {
    static $pdo = null;
    if ($pdo instanceof PDO) return $pdo;
    $server = new PDO('mysql:host='.DB_HOST.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    $server->exec("CREATE DATABASE IF NOT EXISTS `".DB_NAME."` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
    $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false
    ]);
    initializeDatabase($pdo);
    return $pdo;
}
function initializeDatabase(PDO $pdo): void {
    $sql = [
    "CREATE TABLE IF NOT EXISTS users (
      user_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, full_name VARCHAR(120) NOT NULL,
      username VARCHAR(30) NOT NULL UNIQUE, email VARCHAR(190) NOT NULL UNIQUE,
      password_hash VARCHAR(255) NOT NULL, role ENUM('Admin','Client') NOT NULL DEFAULT 'Client',
      status ENUM('Active','Disabled') NOT NULL DEFAULT 'Active', created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS productions (
      production_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, title VARCHAR(180) NOT NULL,
      synopsis TEXT NULL, director VARCHAR(120) NULL, cast_list TEXT NULL, poster_path VARCHAR(255) NULL, start_date DATE NULL, end_date DATE NULL,
      status ENUM('Draft','Showing Soon','Now Showing','Ended','Archived') NOT NULL DEFAULT 'Draft',
      created_by BIGINT UNSIGNED NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (created_by) REFERENCES users(user_id) ON DELETE SET NULL
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS schedules (
      schedule_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, production_id BIGINT UNSIGNED NOT NULL,
      show_date DATE NOT NULL, show_time TIME NOT NULL, ticket_price DECIMAL(10,2) NOT NULL,
      status ENUM('Scheduled','Cancelled','Completed') NOT NULL DEFAULT 'Scheduled',
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY (production_id) REFERENCES productions(production_id) ON DELETE CASCADE,
      INDEX idx_schedule_date(show_date,status)
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS seats (
      seat_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, row_label CHAR(1) NOT NULL,
      seat_number TINYINT UNSIGNED NOT NULL, UNIQUE KEY uq_seat(row_label,seat_number)
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS promos (
      promo_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, code VARCHAR(40) NOT NULL UNIQUE,
      title VARCHAR(100) NOT NULL DEFAULT '', description VARCHAR(500) NOT NULL, discount_percent DECIMAL(5,2) NOT NULL,
      min_seats TINYINT UNSIGNED NOT NULL DEFAULT 1, valid_from DATE NULL, valid_until DATE NULL,
      is_active TINYINT(1) NOT NULL DEFAULT 1, max_uses INT UNSIGNED NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS bookings (
      booking_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, booking_ref VARCHAR(24) NOT NULL UNIQUE,
      user_id BIGINT UNSIGNED NULL, schedule_id BIGINT UNSIGNED NOT NULL,
      walkin_name VARCHAR(120) NULL, booking_type ENUM('Online','Walk-in') NOT NULL DEFAULT 'Online',
      status ENUM('Pending','Proof Submitted','Confirmed','Completed','Expired','Cancelled') NOT NULL DEFAULT 'Pending',
      promo_id BIGINT UNSIGNED NULL, promo_code_snapshot VARCHAR(40) NULL,
      subtotal DECIMAL(10,2) NOT NULL, discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0,
      total_amount DECIMAL(10,2) NOT NULL, expires_at DATETIME NULL,
      created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP, updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
      verified_by BIGINT UNSIGNED NULL, verified_at DATETIME NULL,
      FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE SET NULL,
      FOREIGN KEY(schedule_id) REFERENCES schedules(schedule_id),
      FOREIGN KEY(promo_id) REFERENCES promos(promo_id) ON DELETE SET NULL,
      FOREIGN KEY(verified_by) REFERENCES users(user_id) ON DELETE SET NULL,
      INDEX idx_booking_status(status,expires_at)
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS booking_seats (
      booking_seat_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, booking_id BIGINT UNSIGNED NOT NULL,
      seat_id BIGINT UNSIGNED NOT NULL, price_snapshot DECIMAL(10,2) NOT NULL,
      UNIQUE KEY uq_booking_seat(booking_id,seat_id),
      FOREIGN KEY(booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
      FOREIGN KEY(seat_id) REFERENCES seats(seat_id),
      INDEX idx_seat_booking(seat_id,booking_id)
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS payments (
      payment_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, booking_id BIGINT UNSIGNED NOT NULL,
      amount DECIMAL(10,2) NOT NULL, method VARCHAR(50) NOT NULL DEFAULT 'QR Transfer',
      proof_path VARCHAR(255) NULL, status ENUM('Unpaid','Submitted','Verified','Rejected','Refunded') NOT NULL DEFAULT 'Unpaid',
      reference_number VARCHAR(100) NULL, submitted_at DATETIME NULL, verified_by BIGINT UNSIGNED NULL,
      verified_at DATETIME NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY(booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
      FOREIGN KEY(verified_by) REFERENCES users(user_id) ON DELETE SET NULL
    ) ENGINE=InnoDB",
    "CREATE TABLE IF NOT EXISTS promo_usages (
      promo_usage_id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY, promo_id BIGINT UNSIGNED NOT NULL,
      booking_id BIGINT UNSIGNED NOT NULL UNIQUE, user_id BIGINT UNSIGNED NULL,
      used_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
      FOREIGN KEY(promo_id) REFERENCES promos(promo_id), FOREIGN KEY(booking_id) REFERENCES bookings(booking_id) ON DELETE CASCADE,
      FOREIGN KEY(user_id) REFERENCES users(user_id) ON DELETE SET NULL
    ) ENGINE=InnoDB"
    ];
    foreach ($sql as $q) $pdo->exec($q);

    // Safe additive migrations for databases created by earlier ShowMoTo versions.
    $migrations = [
      "ALTER TABLE productions ADD COLUMN IF NOT EXISTS start_date DATE NULL",
      "ALTER TABLE productions ADD COLUMN IF NOT EXISTS end_date DATE NULL",
      "ALTER TABLE promos ADD COLUMN IF NOT EXISTS title VARCHAR(100) NOT NULL DEFAULT ''",
      "ALTER TABLE promos MODIFY description VARCHAR(500) NOT NULL"
    ];
    foreach ($migrations as $migration) {
      try { $pdo->exec($migration); }
      catch (PDOException $e) {
        // MySQL versions before 8.0.29 do not support ADD COLUMN IF NOT EXISTS.
        if (str_contains(strtolower($e->getMessage()), 'syntax')) {
          if (str_contains($migration, 'productions')) {
            foreach (['start_date'=>'DATE NULL','end_date'=>'DATE NULL'] as $column=>$definition) {
              $check=$pdo->prepare("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='productions' AND COLUMN_NAME=?");
              $check->execute([$column]);
              if (!(int)$check->fetchColumn()) $pdo->exec("ALTER TABLE productions ADD COLUMN `$column` $definition");
            }
          } elseif (str_contains($migration, 'promos ADD')) {
            $check=$pdo->query("SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='promos' AND COLUMN_NAME='title'");
            if (!(int)$check->fetchColumn()) $pdo->exec("ALTER TABLE promos ADD COLUMN title VARCHAR(100) NOT NULL DEFAULT ''");
          } else { $pdo->exec($migration); }
        } else { throw $e; }
      }
    }
    $count=(int)$pdo->query("SELECT COUNT(*) FROM seats")->fetchColumn();
    if (!$count) {
      $ins=$pdo->prepare("INSERT INTO seats(row_label,seat_number) VALUES(?,?)");
      foreach (range('A','H') as $row) for($n=1;$n<=10;$n++) $ins->execute([$row,$n]);
    }
    // Starter admin: change this password immediately after first login.
    $check=$pdo->prepare("SELECT user_id FROM users WHERE username=?");
    $check->execute(['admin']);
    if (!$check->fetch()) {
      $ins=$pdo->prepare("INSERT INTO users(full_name,username,email,password_hash,role) VALUES(?,?,?,?, 'Admin')");
      $ins->execute(['ShowMoTo Administrator','admin','admin@localhost',password_hash('ChangeMe123!',PASSWORD_DEFAULT)]);
    }
}
