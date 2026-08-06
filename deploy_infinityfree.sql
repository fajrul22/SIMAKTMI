-- ==========================================================
-- SIMAK TMI Full Database Schema & Data Dump for MySQL
-- Generated: 2026-08-07 04:26:09
-- ==========================================================

SET FOREIGN_KEY_CHECKS=0;
SET SQL_MODE = 'NO_AUTO_VALUE_ON_ZERO';

-- --------------------------------------------------------
-- Table structure for `migrations` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
      `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT,
      `migration` varchar(255) NOT NULL,
      `batch` int(11) NOT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `migrations` --
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '0001_01_01_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '0001_01_01_000001_create_cache_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '0001_01_01_000002_create_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2026_01_01_000010_create_roles_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2026_01_01_000011_create_departments_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2026_01_01_000012_create_positions_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2026_01_01_000013_create_vendors_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2026_01_01_000014_create_sites_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2026_01_01_000016_create_foodcourts_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('10', '2026_01_01_000017_create_gates_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('11', '2026_01_01_000018_create_transports_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('12', '2026_01_01_000020_create_employees_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('13', '2026_01_01_000021_add_role_employee_to_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('14', '2026_01_01_000022_create_rosters_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('15', '2026_01_01_000023_create_scan_logs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('16', '2026_01_01_000024_create_visitors_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('17', '2026_01_01_000026_create_support_tables', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('18', '2026_08_05_181611_create_personal_access_tokens_table', '1');

-- --------------------------------------------------------
-- Table structure for `password_reset_tokens` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
      `email` varchar(255) NOT NULL,
      `token` varchar(255) NOT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`email`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `sessions` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
      `id` varchar(255) NOT NULL,
      `user_id` bigint(20) UNSIGNED DEFAULT NULL,
      `ip_address` varchar(45) DEFAULT NULL,
      `user_agent` text DEFAULT NULL,
      `payload` longtext NOT NULL,
      `last_activity` int(11) NOT NULL,
      PRIMARY KEY (`id`),
      KEY `sessions_user_id_index` (`user_id`),
      KEY `sessions_last_activity_index` (`last_activity`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `cache` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
      `key` varchar(255) NOT NULL,
      `value` longtext NOT NULL,
      `expiration` int(11) NOT NULL,
      PRIMARY KEY (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `cache_locks` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
      `key` varchar(255) NOT NULL,
      `owner` varchar(255) NOT NULL,
      `expiration` int(11) NOT NULL,
      PRIMARY KEY (`key`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `jobs` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `queue` varchar(255) NOT NULL,
      `payload` longtext NOT NULL,
      `attempts` tinyint(3) UNSIGNED NOT NULL,
      `reserved_at` int(10) UNSIGNED DEFAULT NULL,
      `available_at` int(10) UNSIGNED NOT NULL,
      `created_at` int(10) UNSIGNED NOT NULL,
      PRIMARY KEY (`id`),
      KEY `jobs_queue_index` (`queue`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `job_batches` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `failed_jobs` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `uuid` varchar(255) NOT NULL,
      `connection` text NOT NULL,
      `queue` text NOT NULL,
      `payload` longtext NOT NULL,
      `exception` longtext NOT NULL,
      `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
      PRIMARY KEY (`id`),
      UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `roles` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `name` varchar(255) NOT NULL,
      `display_name` varchar(255) NOT NULL,
      `guard` varchar(50) NOT NULL DEFAULT 'web',
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `roles` --
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('1', 'admin', 'Administrator', 'admin', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('2', 'hr', 'HR Manager', 'admin', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('3', 'security_supervisor', 'Security Supervisor', 'admin', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('4', 'control_room', 'Control Room Supervisor', 'admin', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('5', 'it_admin', 'IT Administrator', 'admin', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('6', 'scanner_foodcourt', 'Foodcourt Scanner', 'scanner', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('7', 'scanner_gate', 'Security Gate', 'scanner', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('8', 'scanner_transport', 'Transport Officer', 'scanner', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('9', 'scanner_visitor', 'Visitor Officer', 'scanner', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `roles` (`id`, `name`, `display_name`, `guard`, `created_at`, `updated_at`) VALUES ('10', 'employee', 'Karyawan', 'employee', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `departments` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `departments`;
CREATE TABLE IF NOT EXISTS `departments` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `description` text DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `departments` --
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'PROD', 'Produksi', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'MAINT', 'Maintenance', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'HR', 'Human Resource', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'FIN', 'Finance', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'IT', 'Information Technology', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'SEC', 'Security', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'LOG', 'Logistik', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('8', 'QC', 'Quality Control', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('9', 'MKT', 'Marketing', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `departments` (`id`, `code`, `name`, `description`, `is_active`, `created_at`, `updated_at`) VALUES ('10', 'HSE', 'HSE', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `positions` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `positions`;
CREATE TABLE IF NOT EXISTS `positions` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `department_id` bigint(20) UNSIGNED DEFAULT NULL,
      `level` varchar(50) DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `positions` --
INSERT INTO `positions` (`id`, `code`, `name`, `department_id`, `level`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'OPR', 'Operator', NULL, 'staff', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `positions` (`id`, `code`, `name`, `department_id`, `level`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'SPV', 'Supervisor', NULL, 'supervisor', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `positions` (`id`, `code`, `name`, `department_id`, `level`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'MGR', 'Manager', NULL, 'manager', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `positions` (`id`, `code`, `name`, `department_id`, `level`, `is_active`, `created_at`, `updated_at`) VALUES ('4', 'TECH', 'Teknisi', NULL, 'staff', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `positions` (`id`, `code`, `name`, `department_id`, `level`, `is_active`, `created_at`, `updated_at`) VALUES ('5', 'STAFF', 'Staff', NULL, 'staff', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `positions` (`id`, `code`, `name`, `department_id`, `level`, `is_active`, `created_at`, `updated_at`) VALUES ('6', 'SEC', 'Security Guard', NULL, 'staff', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `positions` (`id`, `code`, `name`, `department_id`, `level`, `is_active`, `created_at`, `updated_at`) VALUES ('7', 'DR', 'Driver', NULL, 'staff', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `vendors` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `vendors`;
CREATE TABLE IF NOT EXISTS `vendors` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `vendors` --
INSERT INTO `vendors` (`id`, `code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'VND001', 'PT. Mitra Jaya Abadi', NULL, NULL, NULL, NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `vendors` (`id`, `code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'VND002', 'PT. Karya Mandiri', NULL, NULL, NULL, NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `vendors` (`id`, `code`, `name`, `contact_person`, `phone`, `email`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'VND003', 'PT. Sumber Sejahtera', NULL, NULL, NULL, NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `sites` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `sites`;
CREATE TABLE IF NOT EXISTS `sites` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `location` varchar(255) DEFAULT NULL,
      `address` text DEFAULT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `sites` --
INSERT INTO `sites` (`id`, `code`, `name`, `location`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'SITE-A', 'Site A - Plant Utama', 'Kawasan Industri', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `sites` (`id`, `code`, `name`, `location`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'SITE-B', 'Site B - Gudang', 'Kawasan Industri', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `sites` (`id`, `code`, `name`, `location`, `address`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'SITE-C', 'Site C - Kantor', 'Pusat Kota', NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `foodcourts` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `foodcourts`;
CREATE TABLE IF NOT EXISTS `foodcourts` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `foodcourts` --
INSERT INTO `foodcourts` (`id`, `code`, `name`, `location`, `pic_name`, `capacity`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'FC-01', 'Kantin Utama', 'Gedung A Lt.1', NULL, '500', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `foodcourts` (`id`, `code`, `name`, `location`, `pic_name`, `capacity`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'FC-02', 'Kantin Malam', 'Gedung B Lt.1', NULL, '300', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `meal_schedules` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `meal_schedules`;
CREATE TABLE IF NOT EXISTS `meal_schedules` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `foodcourt_id` bigint(20) UNSIGNED NOT NULL,
      `meal_type` varchar(50) NOT NULL,
      `start_time` time NOT NULL,
      `end_time` time NOT NULL,
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `meal_schedules` --
INSERT INTO `meal_schedules` (`id`, `foodcourt_id`, `meal_type`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES ('1', '1', 'breakfast', '06:00', '08:00', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `meal_schedules` (`id`, `foodcourt_id`, `meal_type`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES ('2', '1', 'lunch', '11:30', '13:30', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `meal_schedules` (`id`, `foodcourt_id`, `meal_type`, `start_time`, `end_time`, `is_active`, `created_at`, `updated_at`) VALUES ('3', '2', 'dinner', '18:00', '20:00', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `gates` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `gates`;
CREATE TABLE IF NOT EXISTS `gates` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `code` varchar(50) NOT NULL,
      `name` varchar(255) NOT NULL,
      `location` varchar(255) DEFAULT NULL,
      `type` varchar(50) NOT NULL DEFAULT 'in_out',
      `is_active` tinyint(1) NOT NULL DEFAULT 1,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `gates` --
INSERT INTO `gates` (`id`, `code`, `name`, `location`, `type`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'GATE-01', 'Gate Utama', 'Pintu Utara', 'in_out', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `gates` (`id`, `code`, `name`, `location`, `type`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'GATE-02', 'Gate Selatan', 'Pintu Selatan', 'in_out', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `gates` (`id`, `code`, `name`, `location`, `type`, `is_active`, `created_at`, `updated_at`) VALUES ('3', 'GATE-03', 'Gate VIP', 'Pintu VIP', 'in_out', '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `transports` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `transports`;
CREATE TABLE IF NOT EXISTS `transports` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `transports` --
INSERT INTO `transports` (`id`, `code`, `name`, `plate_number`, `type`, `capacity`, `route`, `driver_name`, `driver_phone`, `is_active`, `created_at`, `updated_at`) VALUES ('1', 'BUS-01', 'Bus 01', 'B 1234 AB', 'bus', '40', 'Rute A', NULL, NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');
INSERT INTO `transports` (`id`, `code`, `name`, `plate_number`, `type`, `capacity`, `route`, `driver_name`, `driver_phone`, `is_active`, `created_at`, `updated_at`) VALUES ('2', 'BUS-02', 'Bus 02', 'B 5678 CD', 'bus', '40', 'Rute B', NULL, NULL, '1', '2026-08-07 01:06:45', '2026-08-07 01:06:45');

-- --------------------------------------------------------
-- Table structure for `employees` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `employees`;
CREATE TABLE IF NOT EXISTS `employees` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `employees` --
INSERT INTO `employees` (`id`, `nrp`, `name`, `photo`, `email`, `phone`, `gender`, `birth_date`, `address`, `department_id`, `position_id`, `site_id`, `vendor_id`, `join_date`, `id_card_expiry`, `employment_type`, `status`, `qr_token`, `created_at`, `updated_at`) VALUES ('16', '12345', 'fajrul', NULL, 'fajrulas04@gmail.com', NULL, NULL, NULL, NULL, '1', '5', NULL, NULL, NULL, NULL, 'permanent', 'active', 'ou2AqfaMQd12j1lR9mghcOuLM6Qn8pi31786035588', '2026-08-07 01:59:48', '2026-08-07 01:59:48');

-- --------------------------------------------------------
-- Table structure for `users` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `users` --
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `employee_id`, `guard`, `is_active`) VALUES ('1', 'Administrator', 'admin@simak.test', NULL, '$2y$12$XuC2jKwQ8ZvaOd1x0h9H5eS74FSwuhc2zivLadLnmPj6hB4mrjMau', NULL, '2026-08-07 01:06:46', '2026-08-07 01:06:46', '1', NULL, 'admin', '1');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `employee_id`, `guard`, `is_active`) VALUES ('2', 'HR Manager', 'hr@simak.test', NULL, '$2y$12$5o6oO.ClJB/LFmd9dl4U9.PQl.5zbCzQr9NLzYFjVqXWl.lrmS2X.', NULL, '2026-08-07 01:06:47', '2026-08-07 01:06:47', '2', NULL, 'admin', '1');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `employee_id`, `guard`, `is_active`) VALUES ('3', 'Scanner Gate', 'scanner@simak.test', NULL, '$2y$12$sjNfix1rlu8rRhQF03C8Zepmb8.g8Ody3gHyud0iq.HNAJ90l.j32', NULL, '2026-08-07 01:06:47', '2026-08-07 01:06:47', '7', NULL, 'scanner', '1');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `employee_id`, `guard`, `is_active`) VALUES ('4', 'Staff Kantin', 'kantin@simak.test', NULL, '$2y$12$6lrw/E6UoZnijOR1VCvqXOiq4MZ6ArgKSH4HvvNne7LmHolExZ8Uu', NULL, '2026-08-07 01:06:47', '2026-08-07 01:06:47', '6', NULL, 'foodcourt', '1');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `employee_id`, `guard`, `is_active`) VALUES ('20', 'fajrul', 'fajrulas04@gmail.com', NULL, '$2y$12$ZrJ2RCifCz48ChMpyoU1LeJLnyGv.9FhVESkKuBkzfH3TF71uFWSu', NULL, '2026-08-07 01:59:48', '2026-08-07 01:59:48', '10', '16', 'employee', '1');
INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role_id`, `employee_id`, `guard`, `is_active`) VALUES ('21', 'MUHAMMAD FAJRUL A. SAHA', 'fajrulas22@gmail.com', NULL, '$2y$12$Z35kLp4QmmtiB/a1U2Eo8e59b66htsFRPH/oHQdLM2y8sYmriW/ma', NULL, '2026-08-07 02:13:24', '2026-08-07 02:13:24', '1', NULL, 'admin', '1');

-- --------------------------------------------------------
-- Table structure for `rosters` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `rosters`;
CREATE TABLE IF NOT EXISTS `rosters` (
      `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
      `employee_id` bigint(20) UNSIGNED NOT NULL,
      `roster_date` date NOT NULL,
      `status` varchar(50) NOT NULL DEFAULT 'working',
      `note` text DEFAULT NULL,
      `upload_id` bigint(20) UNSIGNED DEFAULT NULL,
      `created_at` timestamp NULL DEFAULT NULL,
      `updated_at` timestamp NULL DEFAULT NULL,
      PRIMARY KEY (`id`)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `roster_uploads` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `roster_uploads`;
CREATE TABLE IF NOT EXISTS `roster_uploads` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `scan_logs` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `scan_logs`;
CREATE TABLE IF NOT EXISTS `scan_logs` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `visitors` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `visitors`;
CREATE TABLE IF NOT EXISTS `visitors` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `notifications` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE IF NOT EXISTS `notifications` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `announcements` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `announcements`;
CREATE TABLE IF NOT EXISTS `announcements` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------
-- Table structure for `audit_logs` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `audit_logs` --
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES ('1', '1', 'login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 16; Infinix X6855 Build/BP2A.250605.031.A3; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 WebViewApp/1.0.2', '2026-08-07 01:45:55', '2026-08-07 01:45:55');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES ('2', '1', 'logout', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 16; Infinix X6855 Build/BP2A.250605.031.A3; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 WebViewApp/1.0.2', '2026-08-07 01:59:59', '2026-08-07 01:59:59');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES ('3', '20', 'login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Linux; Android 16; Infinix X6855 Build/BP2A.250605.031.A3; wv) AppleWebKit/537.36 (KHTML, like Gecko) Version/4.0 Chrome/150.0.7871.181 Mobile Safari/537.36 WebViewApp/1.0.2', '2026-08-07 02:00:13', '2026-08-07 02:00:13');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES ('4', '1', 'logout', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-07 02:13:33', '2026-08-07 02:13:33');
INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `model_type`, `model_id`, `old_values`, `new_values`, `ip_address`, `user_agent`, `created_at`, `updated_at`) VALUES ('5', '21', 'login', NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/150.0.0.0 Safari/537.36', '2026-08-07 02:13:38', '2026-08-07 02:13:38');

-- --------------------------------------------------------
-- Table structure for `settings` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `settings`;
CREATE TABLE IF NOT EXISTS `settings` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data inserts for `settings` --
INSERT INTO `settings` (`id`, `key`, `value`, `group`, `label`, `type`, `created_at`, `updated_at`) VALUES ('1', 'app_name', 'SIMAK', 'system', 'Nama Aplikasi', 'text', '2026-08-07 01:06:52', '2026-08-07 01:06:52');
INSERT INTO `settings` (`id`, `key`, `value`, `group`, `label`, `type`, `created_at`, `updated_at`) VALUES ('2', 'company_name', 'PT. Industri Nusantara', 'system', 'Nama Perusahaan', 'text', '2026-08-07 01:06:52', '2026-08-07 01:06:52');
INSERT INTO `settings` (`id`, `key`, `value`, `group`, `label`, `type`, `created_at`, `updated_at`) VALUES ('3', 'meal_tolerance_min', '15', 'meal', 'Toleransi Makan (menit)', 'number', '2026-08-07 01:06:52', '2026-08-07 01:06:52');
INSERT INTO `settings` (`id`, `key`, `value`, `group`, `label`, `type`, `created_at`, `updated_at`) VALUES ('4', 'scan_duplicate_min', '60', 'scan', 'Duplikat Scan (menit)', 'number', '2026-08-07 01:06:52', '2026-08-07 01:06:52');
INSERT INTO `settings` (`id`, `key`, `value`, `group`, `label`, `type`, `created_at`, `updated_at`) VALUES ('5', 'no_activity_hour', '4', 'system', 'No Activity (jam)', 'number', '2026-08-07 01:06:52', '2026-08-07 01:06:52');

-- --------------------------------------------------------
-- Table structure for `personal_access_tokens` 
-- --------------------------------------------------------
DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

SET FOREIGN_KEY_CHECKS=1;
