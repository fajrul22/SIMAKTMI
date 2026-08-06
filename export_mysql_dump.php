<?php

require __DIR__ . '/vendor/autoload.php';

$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

$outputFile = __DIR__ . '/deploy_infinityfree.sql';
$sql = "-- ==========================================================\n";
$sql .= "-- SIMAK TMI Full Database Schema & Data Dump for MySQL\n";
$sql .= "-- Generated: " . date('Y-m-d H:i:s') . "\n";
$sql .= "-- ==========================================================\n\n";
$sql .= "SET FOREIGN_KEY_CHECKS=0;\n";
$sql .= "SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';\n\n";

$tables = [
    'migrations' => "CREATE TABLE IF NOT EXISTS `migrations` (
      `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
      `migration` varchar(255) NOT NULL,
      `batch` int(11) NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'password_reset_tokens' => "CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
      `email` varchar(255) NOT NULL,
      `token` varchar(255) NOT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'sessions' => "CREATE TABLE IF NOT EXISTS `sessions` (
      `id` varchar(255) NOT NULL,
      `user_id` bigint(20) UNSIGNED DEFAULT NULL,
      `ip_address` varchar(45) DEFAULT NULL,
      `user_agent` text DEFAULT NULL,
      `payload` longtext NOT NULL,
      `last_activity` int(11) NOT NULL,
      PRIMARY KEY (`id`),
      KEY `sessions_user_id_index` (`user_id`),
      KEY `sessions_last_activity_index` (`last_activity`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'cache' => "CREATE TABLE IF NOT EXISTS `cache` (
      `key` varchar(255) NOT NULL,
      `value` longtext NOT NULL,
      `expiration` int(11) NOT NULL,
      PRIMARY KEY (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'cache_locks' => "CREATE TABLE IF NOT EXISTS `cache_locks` (
      `key` varchar(255) NOT NULL,
      `owner` varchar(255) NOT NULL,
      `expiration` int(11) NOT NULL,
      PRIMARY KEY (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'jobs' => "CREATE TABLE IF NOT EXISTS `jobs` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `queue` varchar(255) NOT NULL,
      `payload` longtext NOT NULL,
      `attempts` tinyint(3) UNSIGNED NOT NULL,
      `reserved_at` int(10) UNSIGNED DEFAULT NULL,
      `available_at` int(10) UNSIGNED NOT NULL,
      `created_at` int(10) UNSIGNED NOT NULL,
      PRIMARY KEY (`id`),
      KEY `jobs_queue_index` (`queue`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'job_batches' => "CREATE TABLE IF NOT EXISTS `job_batches` (
      `id` varchar(255) NOT NULL,
      `name` varchar(255) NOT NULL,
      `total_jobs` int(11) NOT NULL,
      `pending_jobs` int(11) NOT NULL,
      `failed_jobs` int(11) NOT NULL,
      `failed_job_ids` longtext NOT NULL,
      `options` mediumtext DEFAULT NULL,
      `cancelled_at` int(11) DEFAULT NULL,
      `created_at` int(11) NOT NULL,
      `finished_at` int(11) DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'failed_jobs' => "CREATE TABLE IF NOT EXISTS `failed_jobs` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `uuid` varchar(255) NOT NULL,
      `connection` text NOT NULL,
      `queue` text NOT NULL,
      `payload` longtext NOT NULL,
      `exception` longtext NOT NULL,
      `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'roles' => "CREATE TABLE IF NOT EXISTS `roles` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `display_name` varchar(255) NOT NULL,
      `guard` varchar(50) NOT NULL DEFAULT 'web',
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'departments' => "CREATE TABLE IF NOT EXISTS `departments` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `description` text DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'positions' => "CREATE TABLE IF NOT EXISTS `positions` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `department_id` bigint(20) UNSIGNED DEFAULT NULL,
      `level` varchar(50) DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'vendors' => "CREATE TABLE IF NOT EXISTS `vendors` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `contact_person` varchar(255) DEFAULT NULL,
      `phone` varchar(50) DEFAULT NULL,
      `email` varchar(255) DEFAULT NULL,
      `address` text DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'sites' => "CREATE TABLE IF NOT EXISTS `sites` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `location` varchar(255) DEFAULT NULL,
      `address` text DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'foodcourts' => "CREATE TABLE IF NOT EXISTS `foodcourts` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `location` varchar(255) DEFAULT NULL,
      `pic_name` varchar(255) DEFAULT NULL,
      `capacity` int(11) NOT NULL DEFAULT 0,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'meal_schedules' => "CREATE TABLE IF NOT EXISTS `meal_schedules` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `foodcourt_id` bigint(20) UNSIGNED NOT NULL,
      `meal_type` varchar(50) NOT NULL,
      `start_time` time NOT NULL,
      `end_time` time NOT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'gates' => "CREATE TABLE IF NOT EXISTS `gates` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `location` varchar(255) DEFAULT NULL,
      `type` varchar(50) NOT NULL DEFAULT 'in_out',
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'transports' => "CREATE TABLE IF NOT EXISTS `transports` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `plate_number` varchar(50) DEFAULT NULL,
      `type` varchar(50) DEFAULT NULL,
      `capacity` int(11) NOT NULL DEFAULT 0,
      `route` varchar(255) DEFAULT NULL,
      `driver_name` varchar(255) DEFAULT NULL,
      `driver_phone` varchar(50) DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'employees' => "CREATE TABLE IF NOT EXISTS `employees` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `nrp` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `photo` varchar(255) DEFAULT NULL,
      `email` varchar(255) DEFAULT NULL,
      `phone` varchar(50) DEFAULT NULL,
      `gender` enum('male','female') DEFAULT NULL,
      `birth_date` date DEFAULT NULL,
      `address` text DEFAULT NULL,
      `department_id` bigint(20) UNSIGNED DEFAULT NULL,
      `position_id` bigint(20) UNSIGNED DEFAULT NULL,
      `site_id` bigint(20) UNSIGNED DEFAULT NULL,
      `vendor_id` bigint(20) UNSIGNED DEFAULT NULL,
      `join_date` date DEFAULT NULL,
      `id_card_expiry` date DEFAULT NULL,
      `employment_type` varchar(50) NOT NULL DEFAULT 'permanent',
      `status` enum('active','inactive','resign') NOT NULL DEFAULT 'active',
      `qr_token` varchar(255) DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'users' => "CREATE TABLE IF NOT EXISTS `users` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `email` varchar(255) NOT NULL,
      `email_verified_at` timestamp NULL DEFAULT NULL,
      `password` varchar(255) NOT NULL,
      `remember_token` varchar(100) DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      `role_id` bigint(20) UNSIGNED DEFAULT NULL,
      `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
      `guard` varchar(50) NOT NULL DEFAULT 'admin',
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      PRIMARY KEY (`id`),
      UNIQUE KEY `users_email_unique` (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'rosters' => "CREATE TABLE IF NOT EXISTS `rosters` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `employee_id` bigint(20) UNSIGNED NOT NULL,
      `roster_date` date NOT NULL,
      `status` varchar(50) NOT NULL DEFAULT 'working',
      `note` text DEFAULT NULL,
      `upload_id` bigint(20) UNSIGNED DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'roster_uploads' => "CREATE TABLE IF NOT EXISTS `roster_uploads` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `filename` varchar(255) NOT NULL,
      `original_filename` varchar(255) NOT NULL,
      `period` varchar(50) NOT NULL,
      `total_rows` int(11) NOT NULL DEFAULT 0,
      `success_rows` int(11) NOT NULL DEFAULT 0,
      `failed_rows` int(11) NOT NULL DEFAULT 0,
      `status` varchar(50) NOT NULL DEFAULT 'pending',
      `notes` text DEFAULT NULL,
      `uploaded_by` bigint(20) UNSIGNED NOT NULL,
      `approved_by` bigint(20) UNSIGNED DEFAULT NULL,
      `approved_at` timestamp NULL DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'scan_logs' => "CREATE TABLE IF NOT EXISTS `scan_logs` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `employee_id` bigint(20) UNSIGNED DEFAULT NULL,
      `qr_token` varchar(255) DEFAULT NULL,
      `scan_type` varchar(50) NOT NULL,
      `scan_location` varchar(255) DEFAULT NULL,
      `gate_id` bigint(20) UNSIGNED DEFAULT NULL,
      `foodcourt_id` bigint(20) UNSIGNED DEFAULT NULL,
      `transport_id` bigint(20) UNSIGNED DEFAULT NULL,
      `status` enum('success','rejected') NOT NULL DEFAULT 'success',
      `reject_reason` varchar(255) DEFAULT NULL,
      `scanned_by` varchar(255) DEFAULT NULL,
      `scanned_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'visitors' => "CREATE TABLE IF NOT EXISTS `visitors` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `id_number` varchar(100) DEFAULT NULL,
      `phone` varchar(50) DEFAULT NULL,
      `company` varchar(255) DEFAULT NULL,
      `purpose` text DEFAULT NULL,
      `host_name` varchar(255) DEFAULT NULL,
      `department_id` bigint(20) UNSIGNED DEFAULT NULL,
      `vehicle_plate` varchar(50) DEFAULT NULL,
      `photo` varchar(255) DEFAULT NULL,
      `check_in` timestamp NULL DEFAULT NULL,
      `check_out` timestamp NULL DEFAULT NULL,
      `badge_number` varchar(50) DEFAULT NULL,
      `qr_token` varchar(255) DEFAULT NULL,
      `status` varchar(50) NOT NULL DEFAULT 'checked_in',
      `created_by` bigint(20) UNSIGNED DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'notifications' => "CREATE TABLE IF NOT EXISTS `notifications` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `message` text NOT NULL,
      `type` varchar(50) NOT NULL DEFAULT 'info',
      `target_guard` varchar(50) NOT NULL DEFAULT 'all',
      `target_user_id` bigint(20) UNSIGNED DEFAULT NULL,
      `created_by` bigint(20) UNSIGNED DEFAULT NULL,
      `read_at` timestamp NULL DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'announcements' => "CREATE TABLE IF NOT EXISTS `announcements` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `title` varchar(255) NOT NULL,
      `content` text NOT NULL,
      `type` varchar(50) NOT NULL DEFAULT 'general',
      `start_date` date DEFAULT NULL,
      `end_date` date DEFAULT NULL,
      `is_published` tinyint(1) NOT NULL DEFAULT 0,
      `created_by` bigint(20) UNSIGNED DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'audit_logs' => "CREATE TABLE IF NOT EXISTS `audit_logs` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `user_id` bigint(20) UNSIGNED DEFAULT NULL,
      `action` varchar(255) NOT NULL,
      `model_type` varchar(255) DEFAULT NULL,
      `model_id` bigint(20) UNSIGNED DEFAULT NULL,
      `old_values` longtext DEFAULT NULL,
      `new_values` longtext DEFAULT NULL,
      `ip_address` varchar(45) DEFAULT NULL,
      `user_agent` text DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'settings' => "CREATE TABLE IF NOT EXISTS `settings` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `key` varchar(255) NOT NULL,
      `value` text DEFAULT NULL,
      `group` varchar(50) NOT NULL DEFAULT 'general',
      `label` varchar(255) DEFAULT NULL,
      `type` varchar(50) NOT NULL DEFAULT 'text',
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `settings_key_unique` (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;",

    'personal_access_tokens' => "CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `tokenable_type` varchar(255) NOT NULL,
      `tokenable_id` bigint(20) UNSIGNED NOT NULL,
      `name` varchar(255) NOT NULL,
      `token` varchar(64) NOT NULL,
      `abilities` text DEFAULT NULL,
      `last_used_at` timestamp NULL DEFAULT NULL,
      `expires_at` timestamp NULL DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`),
      UNIQUE KEY `personal_access_tokens_token_unique` (`token`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;"
];

foreach ($tables as $table => $createDdl) {
    $sql .= "-- --------------------------------------------------------\n";
    $sql .= "-- Table structure for `$table` \n";
    $sql .= "-- --------------------------------------------------------\n";
    $sql .= "DROP TABLE IF EXISTS `$table`;\n";
    $sql .= $createDdl . "\n\n";

    if (Schema::hasTable($table)) {
        $rows = DB::table($table)->get();
        if ($rows->count() > 0) {
            $sql .= "-- Data inserts for `$table` --\n";
            foreach ($rows as $row) {
                $rowArray = (array)$row;
                $keys = array_keys($rowArray);
                $values = array_map(function($val) {
                    if (is_null($val)) return 'NULL';
                    if (is_bool($val)) return $val ? 1 : 0;
                    return "'" . addslashes((string)$val) . "'";
                }, array_values($rowArray));

                $sql .= "INSERT INTO `$table` (`" . implode("`, `", $keys) . "`) VALUES (" . implode(", ", $values) . ");\n";
            }
            $sql .= "\n";
        }
    }
}

$sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

file_put_contents($outputFile, $sql);
echo "SUCCESS: Clean MySQL DDL and INSERT dump written to deploy_infinityfree.sql (" . strlen($sql) . " bytes)\n";
