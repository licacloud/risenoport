/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `acceptances`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `acceptances` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'accepted' COMMENT '内定承諾ステータス',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `acceptances_user_id_foreign` (`user_id`),
  CONSTRAINT `acceptances_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `applications` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `applicable_id` int(11) NOT NULL,
  `applicable_type` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `applications_user_id_index` (`user_id`),
  CONSTRAINT `applications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='応募情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cancellations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cancellations` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL COMMENT '理由',
  `message` text DEFAULT NULL COMMENT 'メッセージ',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cancellations_user_id_foreign` (`user_id`),
  CONSTRAINT `cancellations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `career_drafts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `career_drafts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `profile_draft_id` bigint(20) unsigned NOT NULL,
  `type` enum('education','work','license') NOT NULL COMMENT '経歴タイプ',
  `target_date` date DEFAULT NULL COMMENT '対象年月',
  `body` varchar(255) DEFAULT NULL COMMENT '内容',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `career_drafts_profile_draft_id_index` (`profile_draft_id`),
  CONSTRAINT `career_drafts_profile_draft_id_foreign` FOREIGN KEY (`profile_draft_id`) REFERENCES `profile_drafts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='履歴書の経歴の一時保存';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `careers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `careers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `profile_id` bigint(20) unsigned NOT NULL,
  `type` enum('education','work','license') NOT NULL COMMENT '経歴タイプ',
  `target_date` date NOT NULL COMMENT '対象年月',
  `body` varchar(255) NOT NULL COMMENT '内容',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `careers_profile_id_index` (`profile_id`),
  CONSTRAINT `careers_profile_id_foreign` FOREIGN KEY (`profile_id`) REFERENCES `profiles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='履歴書の経歴';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `cities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cities` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `prefecture` enum('hokkaido','aomori','iwate','miyagi','akita','yamagata','fukushima','ibaraki','tochigi','gunma','saitama','chiba','tokyo','kanagawa','niigata','toyama','ishikawa','fukui','yamanashi','nagano','gifu','shizuoka','aichi','mie','shiga','kyoto','osaka','hyogo','nara','wakayama','tottori','shimane','okayama','hiroshima','yamaguchi','tokushima','kagawa','ehime','kochi','fukuoka','saga','nagasaki','kumamoto','oita','miyazaki','kagoshima','okinawa') NOT NULL,
  `code` varchar(5) NOT NULL COMMENT '市区町村コード',
  `label` varchar(255) NOT NULL COMMENT '市区町村名',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `cities_code_unique` (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='市区町村データ';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `company_schedules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `company_schedules` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `date` date NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `method` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL CHECK (json_valid(`method`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `company_schedules_user_id_foreign` (`user_id`),
  CONSTRAINT `company_schedules_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `declines`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `declines` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `reason` varchar(255) NOT NULL COMMENT '理由',
  `message` text DEFAULT NULL COMMENT 'メッセージ',
  `status` varchar(255) NOT NULL DEFAULT 'declined' COMMENT '辞退ステータス',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `declines_user_id_foreign` (`user_id`),
  CONSTRAINT `declines_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `hello_work_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hello_work_companies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `jgshono` varchar(20) DEFAULT NULL COMMENT 'ハローワーク事業所番号',
  `hojin_no` varchar(20) DEFAULT NULL COMMENT '法人番号',
  `city_id` bigint(20) unsigned DEFAULT NULL,
  `zip_code_id` bigint(20) unsigned DEFAULT NULL,
  `name` varchar(100) NOT NULL COMMENT '会社名',
  `founded` varchar(255) DEFAULT NULL COMMENT '設立年',
  `capital` bigint(20) DEFAULT NULL COMMENT '資本金',
  `headquarters` varchar(255) DEFAULT NULL COMMENT '本社所在地',
  `business_content` text DEFAULT NULL COMMENT '事業内容',
  `features` text DEFAULT NULL COMMENT '特徴',
  `employees` int(11) DEFAULT NULL COMMENT '従業員数',
  `representative` varchar(50) DEFAULT NULL COMMENT '代表者名',
  `website_url` varchar(255) DEFAULT NULL COMMENT '会社URL',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hello_work_companies_jgshono_unique` (`jgshono`),
  KEY `hello_work_companies_city_id_index` (`city_id`),
  KEY `hello_work_companies_zip_code_id_index` (`zip_code_id`),
  CONSTRAINT `hello_work_companies_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `hello_work_companies_zip_code_id_foreign` FOREIGN KEY (`zip_code_id`) REFERENCES `zip_codes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ハローワーク会社情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `hello_work_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hello_work_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kjno` varchar(20) DEFAULT NULL COMMENT 'ハローワーク求人番号',
  `hello_work_company_id` bigint(20) unsigned DEFAULT NULL,
  `zip_code_id` bigint(20) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL COMMENT '求人タイトル',
  `description` text DEFAULT NULL COMMENT '仕事内容（詳細）',
  `contract_period` varchar(255) DEFAULT NULL COMMENT '雇用期間',
  `trial_period` varchar(255) DEFAULT NULL COMMENT '試用期間',
  `employment_type` varchar(255) DEFAULT NULL COMMENT '雇用形態',
  `address` varchar(255) DEFAULT NULL COMMENT '住所',
  `station` varchar(255) DEFAULT NULL COMMENT '最寄り駅',
  `workspace_remark` text DEFAULT NULL COMMENT '就業場所特記事項',
  `smoking_measures` varchar(255) DEFAULT NULL COMMENT '受動喫煙対策',
  `is_remote` tinyint(1) NOT NULL DEFAULT 0 COMMENT '在宅勤務',
  `transfer_range` varchar(255) DEFAULT NULL COMMENT '転勤範囲',
  `salary_min` varchar(255) DEFAULT NULL COMMENT '下限給与',
  `salary_max` varchar(255) DEFAULT NULL COMMENT '上限給与',
  `base_salary` varchar(255) DEFAULT NULL COMMENT '基本給',
  `base_salary_remarks` text DEFAULT NULL COMMENT '基本給補足',
  `pay_raise` varchar(255) DEFAULT NULL COMMENT '昇給',
  `bonus` varchar(255) DEFAULT NULL COMMENT '賞与',
  `allowance1` varchar(255) DEFAULT NULL COMMENT '手当1',
  `allowance2` varchar(255) DEFAULT NULL COMMENT '手当2',
  `allowance3` varchar(255) DEFAULT NULL COMMENT '手当3',
  `allowance4` varchar(255) DEFAULT NULL COMMENT '手当4',
  `allowance_remarks` text DEFAULT NULL COMMENT 'その他手当等付記事項',
  `commuting_allowance` varchar(255) DEFAULT NULL COMMENT '通勤手当',
  `fixed_overtime_pay` varchar(255) DEFAULT NULL COMMENT '固定残業代',
  `fixed_overtime_pay_remarks` text DEFAULT NULL COMMENT '固定残業代に関する特記事項',
  `number_of_working_days` double DEFAULT NULL COMMENT '平均勤務日数',
  `worktime1` varchar(255) DEFAULT NULL COMMENT '就業時間1',
  `worktime2` varchar(255) DEFAULT NULL COMMENT '就業時間2',
  `worktime3` varchar(255) DEFAULT NULL COMMENT '就業時間3',
  `worktime_remarks` varchar(255) DEFAULT NULL COMMENT '就業時間補足',
  `overtime_work` varchar(255) DEFAULT NULL COMMENT '時間外労働',
  `annual_leave` varchar(255) DEFAULT NULL COMMENT '年間休日',
  `holiday` varchar(255) DEFAULT NULL COMMENT '休日',
  `leave` varchar(255) DEFAULT NULL COMMENT '休暇',
  `insurance_coverage` varchar(255) DEFAULT NULL COMMENT '加入保険',
  `required_experience` text DEFAULT NULL COMMENT '必要な経験等',
  `required_pc_skill` text DEFAULT NULL COMMENT '必要なPCスキル',
  `posted_at` timestamp NULL DEFAULT NULL COMMENT '受付年月日',
  `is_published` tinyint(1) NOT NULL DEFAULT 1 COMMENT '公開フラグ',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `hello_work_jobs_kjno_unique` (`kjno`),
  KEY `hello_work_jobs_hello_work_company_id_index` (`hello_work_company_id`),
  KEY `hello_work_jobs_zip_code_id_index` (`zip_code_id`),
  CONSTRAINT `hello_work_jobs_hello_work_company_id_foreign` FOREIGN KEY (`hello_work_company_id`) REFERENCES `hello_work_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `hello_work_jobs_zip_code_id_foreign` FOREIGN KEY (`zip_code_id`) REFERENCES `zip_codes` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ハローワーク求人情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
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
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobins_companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobins_companies` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL COMMENT '会社名',
  `listed` varchar(255) DEFAULT NULL COMMENT '上場',
  `sales` varchar(255) DEFAULT NULL COMMENT '売上高',
  `capital` varchar(255) DEFAULT NULL COMMENT '資本金',
  `employees` varchar(255) DEFAULT NULL COMMENT '従業員数',
  `founded` varchar(255) DEFAULT NULL COMMENT '設立年月',
  `description` text DEFAULT NULL COMMENT '会社概要',
  `headquarters` varchar(255) DEFAULT NULL COMMENT '本社所在地',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='JoBins会社情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobins_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobins_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `kjno` varchar(20) DEFAULT NULL COMMENT 'JoBins求人番号',
  `jobins_company_id` bigint(20) unsigned DEFAULT NULL,
  `jobins_agent` varchar(255) DEFAULT NULL COMMENT 'JoBinsエージェント',
  `title` varchar(255) NOT NULL COMMENT '求人名',
  `employment_type` varchar(255) DEFAULT NULL COMMENT '雇用形態',
  `contract_period` varchar(255) DEFAULT NULL COMMENT '契約期間',
  `required_experience` text DEFAULT NULL COMMENT '応募条件',
  `welcome_experience` text DEFAULT NULL COMMENT '歓迎条件',
  `description` text DEFAULT NULL COMMENT '仕事内容',
  `description_remark` text DEFAULT NULL COMMENT '仕事内容（変更の範囲）',
  `background` text DEFAULT NULL COMMENT '募集背景',
  `prefecture` varchar(255) DEFAULT NULL COMMENT '勤務地',
  `address` text DEFAULT NULL COMMENT '勤務地詳細',
  `workspace_remark` text DEFAULT NULL COMMENT '勤務地（変更の範囲）',
  `worktime` varchar(255) DEFAULT NULL COMMENT '就業時間',
  `way_of_working` varchar(255) DEFAULT NULL COMMENT '働き方',
  `holiday` text DEFAULT NULL COMMENT '休日',
  `overtime_work` text DEFAULT NULL COMMENT '残業時間詳細',
  `trial_period` text DEFAULT NULL COMMENT '試用期間',
  `transfer_range` varchar(255) DEFAULT NULL COMMENT '転勤の可能性',
  `smoking_measures` text DEFAULT NULL COMMENT '受動喫煙対策',
  `salary_min` varchar(255) DEFAULT NULL COMMENT '年収下限',
  `salary_max` varchar(255) DEFAULT NULL COMMENT '年収上限',
  `salary_remarks` text DEFAULT NULL COMMENT '給与詳細',
  `welfare_benefits` text DEFAULT NULL COMMENT '福利厚生詳細',
  `bonus` text DEFAULT NULL COMMENT '賞与等詳細',
  `posted_at` timestamp NULL DEFAULT NULL COMMENT '受付年月日',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `jobins_jobs_kjno_unique` (`kjno`),
  KEY `jobins_jobs_jobins_company_id_index` (`jobins_company_id`),
  CONSTRAINT `jobins_jobs_jobins_company_id_foreign` FOREIGN KEY (`jobins_company_id`) REFERENCES `jobins_companies` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='JoBins求人情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `profile_drafts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profile_drafts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL COMMENT 'プロフィール画像',
  `last_name` varchar(255) NOT NULL COMMENT '姓',
  `first_name` varchar(255) NOT NULL COMMENT '名',
  `last_name_kana` varchar(255) NOT NULL COMMENT '姓（かな）',
  `first_name_kana` varchar(255) NOT NULL COMMENT '名（かな）',
  `birth_date` date NOT NULL COMMENT '生年月日',
  `gender` varchar(255) DEFAULT NULL COMMENT '性別',
  `phone_number` varchar(255) NOT NULL COMMENT '電話番号',
  `email` varchar(255) NOT NULL COMMENT 'メールアドレス',
  `zip_code` varchar(255) NOT NULL COMMENT '郵便番号',
  `address` varchar(255) NOT NULL COMMENT '住所',
  `address_kana` varchar(255) NOT NULL COMMENT '住所（かな）',
  `contact_zip_code` varchar(255) DEFAULT NULL COMMENT '連絡先郵便番号',
  `contact_address` varchar(255) DEFAULT NULL COMMENT '連絡先住所',
  `contact_address_kana` varchar(255) DEFAULT NULL COMMENT '連絡先住所（かな）',
  `contact_phone_number` varchar(255) DEFAULT NULL COMMENT '連絡先電話番号',
  `appeal` text DEFAULT NULL COMMENT '自己PR',
  `requirements` text DEFAULT NULL COMMENT '希望条件',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `profile_drafts_user_id_index` (`user_id`),
  CONSTRAINT `profile_drafts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='履歴書の基本情報の一時保存';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `profile_files`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profile_files` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `type` varchar(255) NOT NULL,
  `filename` varchar(255) NOT NULL,
  `path_s3` varchar(255) NOT NULL,
  `notes` text DEFAULT NULL,
  `portfolio_url` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `profile_files_user_id_type_unique` (`user_id`,`type`),
  CONSTRAINT `profile_files_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `profiles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `profiles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `profile_image` varchar(255) DEFAULT NULL COMMENT 'プロフィール画像',
  `last_name` varchar(255) NOT NULL COMMENT '姓',
  `first_name` varchar(255) NOT NULL COMMENT '名',
  `last_name_kana` varchar(255) NOT NULL COMMENT '姓（かな）',
  `first_name_kana` varchar(255) NOT NULL COMMENT '名（かな）',
  `birth_date` date NOT NULL COMMENT '生年月日',
  `gender` varchar(255) DEFAULT NULL COMMENT '性別',
  `phone_number` varchar(255) NOT NULL COMMENT '電話番号',
  `email` varchar(255) NOT NULL COMMENT 'メールアドレス',
  `zip_code` varchar(255) NOT NULL COMMENT '郵便番号',
  `address` varchar(255) NOT NULL COMMENT '住所',
  `address_kana` varchar(255) NOT NULL COMMENT '住所（かな）',
  `contact_zip_code` varchar(255) DEFAULT NULL COMMENT '連絡先郵便番号',
  `contact_address` varchar(255) DEFAULT NULL COMMENT '連絡先住所',
  `contact_address_kana` varchar(255) DEFAULT NULL COMMENT '連絡先住所（かな）',
  `contact_phone_number` varchar(255) DEFAULT NULL COMMENT '連絡先電話番号',
  `appeal` text DEFAULT NULL COMMENT '自己PR',
  `requirements` text DEFAULT NULL COMMENT '希望条件',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `profiles_user_id_index` (`user_id`),
  CONSTRAINT `profiles_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='履歴書の基本情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `schedule_adjustments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `schedule_adjustments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `selected_date` varchar(255) DEFAULT NULL,
  `reschedule` varchar(255) DEFAULT NULL,
  `status` enum('submit','decline') NOT NULL COMMENT '日程調整ステータス',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `schedule_adjustments_user_id_foreign` (`user_id`),
  CONSTRAINT `schedule_adjustments_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `selections`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `selections` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `application_id` bigint(20) unsigned NOT NULL,
  `status` enum('document_screening','first_interview','second_interview','final_interview','offer') NOT NULL COMMENT '選考ステータス',
  `result` enum('pass','fail','pending','withdrawn') DEFAULT NULL COMMENT '選考結果',
  `scheduled_interview_at` datetime DEFAULT NULL COMMENT '面接予定日時',
  `interviewed_at` datetime DEFAULT NULL COMMENT '面接実施日時',
  `result_confirmed_at` datetime DEFAULT NULL COMMENT '結果確定日時',
  `information` text DEFAULT NULL COMMENT '選考内容',
  `note` text DEFAULT NULL COMMENT '備考',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `selections_application_id_index` (`application_id`),
  CONSTRAINT `selections_application_id_foreign` FOREIGN KEY (`application_id`) REFERENCES `applications` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='選考情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `telescope_monitoring`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `telescope_monitoring` (
  `tag` varchar(255) NOT NULL,
  PRIMARY KEY (`tag`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `two_factor_secret` text DEFAULT NULL,
  `two_factor_recovery_codes` text DEFAULT NULL,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_company_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_company_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `work_history_id` bigint(20) unsigned NOT NULL,
  `company_name` varchar(255) NOT NULL COMMENT '会社名',
  `start_date` date NOT NULL COMMENT '入社年月',
  `end_date` date DEFAULT NULL COMMENT '退社年月',
  `employment_type` varchar(255) DEFAULT NULL COMMENT '雇用形態',
  `business_content` varchar(255) DEFAULT NULL COMMENT '事業内容',
  `capital` varchar(255) DEFAULT NULL COMMENT '資本金',
  `employees` varchar(255) DEFAULT NULL COMMENT '従業員数',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_company_histories_work_history_id_index` (`work_history_id`),
  CONSTRAINT `work_company_histories_work_history_id_foreign` FOREIGN KEY (`work_history_id`) REFERENCES `work_histories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='職務経歴書の会社履歴';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_company_history_drafts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_company_history_drafts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `work_history_draft_id` bigint(20) unsigned NOT NULL,
  `company_name` varchar(255) NOT NULL COMMENT '会社名',
  `start_date` date NOT NULL COMMENT '入社年月',
  `end_date` date DEFAULT NULL COMMENT '退社年月',
  `employment_type` varchar(255) DEFAULT NULL COMMENT '雇用形態',
  `business_content` varchar(255) DEFAULT NULL COMMENT '事業内容',
  `capital` varchar(255) DEFAULT NULL COMMENT '資本金',
  `employees` varchar(255) DEFAULT NULL COMMENT '従業員数',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_company_history_drafts_work_history_draft_id_index` (`work_history_draft_id`),
  CONSTRAINT `work_company_history_drafts_work_history_draft_id_foreign` FOREIGN KEY (`work_history_draft_id`) REFERENCES `work_history_drafts` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='職務経歴書の会社履歴の一時保存する';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `summary` text NOT NULL COMMENT '職務経歴要約',
  `skills` text DEFAULT NULL COMMENT 'スキル・知識',
  `license` text DEFAULT NULL COMMENT '資格・免許',
  `appeal` text DEFAULT NULL COMMENT '自己PR',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_histories_user_id_index` (`user_id`),
  CONSTRAINT `work_histories_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='職務経歴書の基本情報';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_history_drafts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_history_drafts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) unsigned NOT NULL,
  `summary` text NOT NULL COMMENT '職務経歴要約',
  `skills` text DEFAULT NULL COMMENT 'スキル・知識',
  `license` text DEFAULT NULL COMMENT '資格・免許',
  `appeal` text DEFAULT NULL COMMENT '自己PR',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_history_drafts_user_id_index` (`user_id`),
  CONSTRAINT `work_history_drafts_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='職務経歴書の基本情報の一時保存する';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_project_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_project_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `work_company_history_id` bigint(20) unsigned NOT NULL,
  `start_date` date NOT NULL COMMENT '開始年月',
  `end_date` date DEFAULT NULL COMMENT '終了年月',
  `body` text NOT NULL COMMENT '業務内容・実績等',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_project_histories_work_company_history_id_index` (`work_company_history_id`),
  CONSTRAINT `work_project_histories_work_company_history_id_foreign` FOREIGN KEY (`work_company_history_id`) REFERENCES `work_company_histories` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='職務経歴書のプロジェクト履歴';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `work_project_history_drafts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `work_project_history_drafts` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `work_company_history_draft_id` bigint(20) unsigned NOT NULL,
  `start_date` date NOT NULL COMMENT '開始年月',
  `end_date` date DEFAULT NULL COMMENT '終了年月',
  `body` text NOT NULL COMMENT '業務内容・実績等',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `work_project_history_drafts_work_company_history_draft_id_index` (`work_company_history_draft_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='職務経歴書のプロジェクト履歴の一時保存する';
/*!40101 SET character_set_client = @saved_cs_client */;
DROP TABLE IF EXISTS `zip_codes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `zip_codes` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(255) NOT NULL COMMENT '郵便番号',
  `city_id` bigint(20) unsigned NOT NULL,
  `label` varchar(255) DEFAULT NULL COMMENT '町域名',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `zip_codes_code_unique` (`code`),
  KEY `zip_codes_city_id_index` (`city_id`),
  CONSTRAINT `zip_codes_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='郵便番号データ';
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (1,'0001_01_01_000000_create_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (2,'0001_01_01_000001_create_cache_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (3,'0001_01_01_000002_create_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (4,'2025_10_03_192442_add_two_factor_columns_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (5,'2025_10_06_132405_create_telescope_entries_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (6,'2025_10_06_150628_create_cities_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (7,'2025_10_06_153458_create_zip_codes_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (8,'2025_10_06_153653_create_hello_work_companies_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (9,'2025_10_06_153929_create_hello_work_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (10,'2025_10_08_172713_create_profiles_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (11,'2025_10_08_173954_create_careers_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (12,'2025_10_09_103323_create_work_histories_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (13,'2025_10_09_103441_create_work_company_histories_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (14,'2025_10_09_103451_create_work_project_histories_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (15,'2025_10_10_100629_create_applications_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (16,'2025_10_10_103706_create_selections_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (17,'2025_10_16_165806_create_profile_files_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (18,'2025_10_22_102225_create_cancellations_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (19,'2025_10_22_110727_add_is_active_to_users_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (20,'2025_10_22_163159_create_declines_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (21,'2025_10_23_144135_create_jobins_companies_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (22,'2025_10_23_144141_create_jobins_jobs_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (23,'2025_10_23_154349_create_adjustments_table',1);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (24,'2025_10_24_154456_create_acceptances_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (25,'2025_10_27_145709_add_status_to_declines_table',2);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (26,'2025_10_28_113516_create_company_schedules_table',3);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (27,'2025_11_06_101241_create_profile_drafts_table',4);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (28,'2025_11_06_103823_create_career_drafts_table',5);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (29,'2025_11_06_142839_create_work_history_drafts_table',6);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (30,'2025_11_06_142840_create_work_company_history_drafts_table',7);
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES (31,'2025_11_06_142842_create_work_project_history_drafts_table',8);
