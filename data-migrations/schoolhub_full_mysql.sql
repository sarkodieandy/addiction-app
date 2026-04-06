-- SchoolHub Full MySQL/MariaDB schema + core seed
-- Generated from Laravel migrations in this repository.
-- Target: MySQL 8+ / MariaDB 10.5+

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `schoolhub`
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;
USE `schoolhub`;

DROP TABLE IF EXISTS `planner_items`;
DROP TABLE IF EXISTS `student_goals`;
DROP TABLE IF EXISTS `parent_contact_requests`;
DROP TABLE IF EXISTS `saved_table_views`;
DROP TABLE IF EXISTS `user_notifications`;
DROP TABLE IF EXISTS `dashboard_preferences`;
DROP TABLE IF EXISTS `two_factor_challenges`;
DROP TABLE IF EXISTS `login_activities`;
DROP TABLE IF EXISTS `api_keys`;
DROP TABLE IF EXISTS `communication_recipients`;
DROP TABLE IF EXISTS `communication_messages`;
DROP TABLE IF EXISTS `backup_snapshots`;
DROP TABLE IF EXISTS `approval_requests`;
DROP TABLE IF EXISTS `system_settings`;
DROP TABLE IF EXISTS `activity_logs`;
DROP TABLE IF EXISTS `timetable_entries`;
DROP TABLE IF EXISTS `student_promotions`;
DROP TABLE IF EXISTS `announcements`;
DROP TABLE IF EXISTS `results`;
DROP TABLE IF EXISTS `exams`;
DROP TABLE IF EXISTS `attendance`;
DROP TABLE IF EXISTS `payments`;
DROP TABLE IF EXISTS `fee_bills`;
DROP TABLE IF EXISTS `fees`;
DROP TABLE IF EXISTS `students`;
DROP TABLE IF EXISTS `subjects`;
DROP TABLE IF EXISTS `classes`;
DROP TABLE IF EXISTS `teachers`;
DROP TABLE IF EXISTS `parents`;
DROP TABLE IF EXISTS `role_has_permissions`;
DROP TABLE IF EXISTS `model_has_roles`;
DROP TABLE IF EXISTS `model_has_permissions`;
DROP TABLE IF EXISTS `roles`;
DROP TABLE IF EXISTS `permissions`;
DROP TABLE IF EXISTS `failed_jobs`;
DROP TABLE IF EXISTS `job_batches`;
DROP TABLE IF EXISTS `jobs`;
DROP TABLE IF EXISTS `cache_locks`;
DROP TABLE IF EXISTS `cache`;
DROP TABLE IF EXISTS `sessions`;
DROP TABLE IF EXISTS `password_reset_tokens`;
DROP TABLE IF EXISTS `users`;
DROP TABLE IF EXISTS `migrations`;

CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `role` varchar(255) DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `must_change_password` tinyint(1) NOT NULL DEFAULT 1,
  `avatar_path` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `suspended_at` timestamp NULL DEFAULT NULL,
  `last_login_at` timestamp NULL DEFAULT NULL,
  `last_login_ip` varchar(45) DEFAULT NULL,
  `two_factor_required` tinyint(1) NOT NULL DEFAULT 0,
  `session_version` int unsigned NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `payload` longtext NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` bigint NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`, `guard_name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`, `model_id`, `model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_permissions_permission_id_foreign`
    FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `model_has_roles` (
  `role_id` bigint unsigned NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`role_id`, `model_id`, `model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`, `model_type`),
  CONSTRAINT `model_has_roles_role_id_foreign`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  PRIMARY KEY (`permission_id`, `role_id`),
  CONSTRAINT `role_has_permissions_permission_id_foreign`
    FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_has_permissions_role_id_foreign`
    FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `parents` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `occupation` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `parents_user_id_unique` (`user_id`),
  CONSTRAINT `parents_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `teachers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `staff_id` varchar(255) NOT NULL,
  `specialization` varchar(255) DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `teachers_user_id_unique` (`user_id`),
  UNIQUE KEY `teachers_staff_id_unique` (`staff_id`),
  CONSTRAINT `teachers_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `classes` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `level` varchar(255) NOT NULL,
  `stream` varchar(255) DEFAULT NULL,
  `class_teacher_id` bigint unsigned DEFAULT NULL,
  `capacity` int unsigned NOT NULL DEFAULT 40,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `classes_name_stream_unique` (`name`, `stream`),
  KEY `classes_class_teacher_id_foreign` (`class_teacher_id`),
  CONSTRAINT `classes_class_teacher_id_foreign`
    FOREIGN KEY (`class_teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `subjects` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `class_id` bigint unsigned NOT NULL,
  `teacher_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `code` varchar(255) DEFAULT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `subjects_class_id_name_unique` (`class_id`, `name`),
  KEY `subjects_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `subjects_class_id_foreign`
    FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `subjects_teacher_id_foreign`
    FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `students` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `admission_no` varchar(255) NOT NULL,
  `class_id` bigint unsigned DEFAULT NULL,
  `parent_id` bigint unsigned DEFAULT NULL,
  `dob` date DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `address` text,
  `medical_info` json DEFAULT NULL,
  `guardian_info` json DEFAULT NULL,
  `admission_date` date DEFAULT NULL,
  `passport_photo_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `students_user_id_unique` (`user_id`),
  UNIQUE KEY `students_admission_no_unique` (`admission_no`),
  KEY `students_class_id_foreign` (`class_id`),
  KEY `students_parent_id_foreign` (`parent_id`),
  CONSTRAINT `students_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `students_class_id_foreign`
    FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `students_parent_id_foreign`
    FOREIGN KEY (`parent_id`) REFERENCES `parents` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `class_id` bigint unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `year` smallint unsigned NOT NULL,
  `term` varchar(255) NOT NULL,
  `due_date` date DEFAULT NULL,
  `description` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fees_class_id_year_term_index` (`class_id`, `year`, `term`),
  CONSTRAINT `fees_class_id_foreign`
    FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `fee_bills` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `fee_id` bigint unsigned NOT NULL,
  `student_id` bigint unsigned NOT NULL,
  `billed_amount` decimal(10,2) NOT NULL,
  `balance` decimal(10,2) NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'unpaid',
  `due_date` date DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `fee_bills_fee_id_student_id_unique` (`fee_id`, `student_id`),
  CONSTRAINT `fee_bills_fee_id_foreign`
    FOREIGN KEY (`fee_id`) REFERENCES `fees` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fee_bills_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `fee_bill_id` bigint unsigned DEFAULT NULL,
  `received_by` bigint unsigned DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `method` varchar(255) NOT NULL,
  `reference` varchar(255) DEFAULT NULL,
  `phone_number` varchar(255) DEFAULT NULL,
  `paid_at` timestamp NULL DEFAULT NULL,
  `notes` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_student_id_paid_at_index` (`student_id`, `paid_at`),
  KEY `payments_fee_bill_id_foreign` (`fee_bill_id`),
  KEY `payments_received_by_foreign` (`received_by`),
  CONSTRAINT `payments_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_fee_bill_id_foreign`
    FOREIGN KEY (`fee_bill_id`) REFERENCES `fee_bills` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_received_by_foreign`
    FOREIGN KEY (`received_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `attendance` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `class_id` bigint unsigned NOT NULL,
  `teacher_id` bigint unsigned DEFAULT NULL,
  `date` date NOT NULL,
  `status` varchar(255) NOT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `attendance_student_id_date_unique` (`student_id`, `date`),
  KEY `attendance_class_id_date_index` (`class_id`, `date`),
  KEY `attendance_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `attendance_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_class_id_foreign`
    FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `attendance_teacher_id_foreign`
    FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `exams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `term` varchar(255) NOT NULL,
  `year` smallint unsigned NOT NULL,
  `class_id` bigint unsigned NOT NULL,
  `starts_at` date DEFAULT NULL,
  `ends_at` date DEFAULT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `exams_class_id_year_term_index` (`class_id`, `year`, `term`),
  CONSTRAINT `exams_class_id_foreign`
    FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `results` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `subject_id` bigint unsigned NOT NULL,
  `exam_id` bigint unsigned NOT NULL,
  `class_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `exam_score` decimal(5,2) NOT NULL DEFAULT 0.00,
  `total` decimal(5,2) NOT NULL DEFAULT 0.00,
  `grade` varchar(4) DEFAULT NULL,
  `remarks` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `results_student_id_subject_id_exam_id_unique` (`student_id`, `subject_id`, `exam_id`),
  CONSTRAINT `results_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `results_subject_id_foreign`
    FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `results_exam_id_foreign`
    FOREIGN KEY (`exam_id`) REFERENCES `exams` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `announcements` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `audience` varchar(255) NOT NULL DEFAULT 'all',
  `published_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `announcements_created_by_foreign` (`created_by`),
  CONSTRAINT `announcements_created_by_foreign`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `student_promotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `from_class_id` bigint unsigned DEFAULT NULL,
  `to_class_id` bigint unsigned NOT NULL,
  `promoted_by` bigint unsigned DEFAULT NULL,
  `year` smallint unsigned NOT NULL,
  `notes` text,
  `promoted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `student_promotions_from_class_id_foreign` (`from_class_id`),
  KEY `student_promotions_to_class_id_foreign` (`to_class_id`),
  KEY `student_promotions_promoted_by_foreign` (`promoted_by`),
  CONSTRAINT `student_promotions_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_promotions_from_class_id_foreign`
    FOREIGN KEY (`from_class_id`) REFERENCES `classes` (`id`) ON DELETE SET NULL,
  CONSTRAINT `student_promotions_to_class_id_foreign`
    FOREIGN KEY (`to_class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `student_promotions_promoted_by_foreign`
    FOREIGN KEY (`promoted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `timetable_entries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `class_id` bigint unsigned NOT NULL,
  `subject_id` bigint unsigned NOT NULL,
  `teacher_id` bigint unsigned DEFAULT NULL,
  `day_of_week` varchar(255) NOT NULL,
  `starts_at` time NOT NULL,
  `ends_at` time NOT NULL,
  `room` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `timetable_entries_teacher_id_foreign` (`teacher_id`),
  CONSTRAINT `timetable_entries_class_id_foreign`
    FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`) ON DELETE CASCADE,
  CONSTRAINT `timetable_entries_subject_id_foreign`
    FOREIGN KEY (`subject_id`) REFERENCES `subjects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `timetable_entries_teacher_id_foreign`
    FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `activity_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint unsigned DEFAULT NULL,
  `subject_type` varchar(255) DEFAULT NULL,
  `subject_id` bigint unsigned DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `description` text,
  `properties` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_actor_id_foreign` (`actor_id`),
  KEY `activity_logs_subject_type_subject_id_index` (`subject_type`, `subject_id`),
  CONSTRAINT `activity_logs_actor_id_foreign`
    FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `system_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `group` varchar(255) NOT NULL,
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'string',
  `is_secret` tinyint(1) NOT NULL DEFAULT 0,
  `updated_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_group_key_unique` (`group`, `key`),
  KEY `system_settings_group_index` (`group`),
  KEY `system_settings_updated_by_foreign` (`updated_by`),
  CONSTRAINT `system_settings_updated_by_foreign`
    FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `approval_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reference` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `payload` json DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `requested_by` bigint unsigned NOT NULL,
  `approved_by` bigint unsigned DEFAULT NULL,
  `notes` text,
  `requested_at` timestamp NULL DEFAULT NULL,
  `decided_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `approval_requests_reference_unique` (`reference`),
  KEY `approval_requests_status_index` (`status`),
  KEY `approval_requests_approved_by_foreign` (`approved_by`),
  CONSTRAINT `approval_requests_requested_by_foreign`
    FOREIGN KEY (`requested_by`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `approval_requests_approved_by_foreign`
    FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `backup_snapshots` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `disk` varchar(255) NOT NULL DEFAULT 'local',
  `file_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `size_bytes` bigint unsigned DEFAULT NULL,
  `meta` json DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `backup_snapshots_status_index` (`status`),
  KEY `backup_snapshots_created_by_foreign` (`created_by`),
  CONSTRAINT `backup_snapshots_created_by_foreign`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `communication_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `subject` varchar(255) NOT NULL,
  `body` text NOT NULL,
  `channel` varchar(255) NOT NULL DEFAULT 'announcement',
  `audience_type` varchar(255) NOT NULL DEFAULT 'role',
  `status` varchar(255) NOT NULL DEFAULT 'draft',
  `scheduled_at` timestamp NULL DEFAULT NULL,
  `sent_at` timestamp NULL DEFAULT NULL,
  `meta` json DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `communication_messages_status_index` (`status`),
  KEY `communication_messages_created_by_foreign` (`created_by`),
  CONSTRAINT `communication_messages_created_by_foreign`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `communication_recipients` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `communication_message_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'queued',
  `delivered_at` timestamp NULL DEFAULT NULL,
  `error` text,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `communication_recipients_unique_message_user` (`communication_message_id`, `user_id`),
  KEY `communication_recipients_status_index` (`status`),
  KEY `communication_recipients_user_id_foreign` (`user_id`),
  CONSTRAINT `communication_recipients_communication_message_id_foreign`
    FOREIGN KEY (`communication_message_id`) REFERENCES `communication_messages` (`id`) ON DELETE CASCADE,
  CONSTRAINT `communication_recipients_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `api_keys` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `token_prefix` varchar(16) NOT NULL,
  `token_hash` varchar(64) NOT NULL,
  `abilities` json DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_by` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `api_keys_token_hash_unique` (`token_hash`),
  KEY `api_keys_created_by_foreign` (`created_by`),
  CONSTRAINT `api_keys_created_by_foreign`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `login_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text,
  `status` varchar(255) NOT NULL,
  `context` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `login_activities_user_id_foreign` (`user_id`),
  KEY `login_activities_email_index` (`email`),
  KEY `login_activities_ip_address_index` (`ip_address`),
  KEY `login_activities_status_index` (`status`),
  CONSTRAINT `login_activities_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `two_factor_challenges` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `code_hash` varchar(64) NOT NULL,
  `expires_at` timestamp NOT NULL,
  `verified_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `two_factor_challenges_user_id_expires_at_index` (`user_id`, `expires_at`),
  CONSTRAINT `two_factor_challenges_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `dashboard_preferences` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `scope` varchar(255) NOT NULL,
  `preferences` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `dashboard_preferences_user_id_scope_unique` (`user_id`, `scope`),
  CONSTRAINT `dashboard_preferences_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `user_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'system',
  `title` varchar(255) NOT NULL,
  `body` text,
  `url` varchar(255) DEFAULT NULL,
  `level` varchar(255) NOT NULL DEFAULT 'info',
  `meta` json DEFAULT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_notifications_read_at_index` (`read_at`),
  CONSTRAINT `user_notifications_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `saved_table_views` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `context` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `route_name` varchar(255) NOT NULL,
  `query` json DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `saved_table_views_user_id_foreign`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `parent_contact_requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `parent_profile_id` bigint unsigned NOT NULL,
  `teacher_id` bigint unsigned DEFAULT NULL,
  `student_id` bigint unsigned DEFAULT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `reply_message` text,
  `replied_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `parent_contact_requests_teacher_id_foreign` (`teacher_id`),
  KEY `parent_contact_requests_student_id_foreign` (`student_id`),
  CONSTRAINT `parent_contact_requests_parent_profile_id_foreign`
    FOREIGN KEY (`parent_profile_id`) REFERENCES `parents` (`id`) ON DELETE CASCADE,
  CONSTRAINT `parent_contact_requests_teacher_id_foreign`
    FOREIGN KEY (`teacher_id`) REFERENCES `teachers` (`id`) ON DELETE SET NULL,
  CONSTRAINT `parent_contact_requests_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `student_goals` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `term` varchar(255) DEFAULT NULL,
  `year` smallint unsigned DEFAULT NULL,
  `target_average` decimal(5,2) DEFAULT NULL,
  `target_attendance` decimal(5,2) DEFAULT NULL,
  `target_grade` varchar(255) DEFAULT NULL,
  `notes` text,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  CONSTRAINT `student_goals_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `planner_items` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `student_id` bigint unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL DEFAULT 'task',
  `due_date` date DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` text,
  `source_type` varchar(255) DEFAULT NULL,
  `source_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `planner_items_source_type_source_id_index` (`source_type`, `source_id`),
  CONSTRAINT `planner_items_student_id_foreign`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Core roles and permissions
INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
  (1, 'manage students', 'web', NOW(), NOW()),
  (2, 'manage classes', 'web', NOW(), NOW()),
  (3, 'manage subjects', 'web', NOW(), NOW()),
  (4, 'manage fees', 'web', NOW(), NOW()),
  (5, 'record payments', 'web', NOW(), NOW()),
  (6, 'manage attendance', 'web', NOW(), NOW()),
  (7, 'manage exams', 'web', NOW(), NOW()),
  (8, 'manage results', 'web', NOW(), NOW()),
  (9, 'manage announcements', 'web', NOW(), NOW()),
  (10, 'view parent portal', 'web', NOW(), NOW()),
  (11, 'view student portal', 'web', NOW(), NOW()),
  (12, 'manage users', 'web', NOW(), NOW()),
  (13, 'manage roles permissions', 'web', NOW(), NOW()),
  (14, 'manage settings', 'web', NOW(), NOW()),
  (15, 'manage integrations', 'web', NOW(), NOW()),
  (16, 'manage backups', 'web', NOW(), NOW()),
  (17, 'manage approvals', 'web', NOW(), NOW()),
  (18, 'view audit logs', 'web', NOW(), NOW()),
  (19, 'manage communications', 'web', NOW(), NOW()),
  (20, 'manage security', 'web', NOW(), NOW()),
  (21, 'manage data governance', 'web', NOW(), NOW()),
  (22, 'impersonate users', 'web', NOW(), NOW());

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
  (1, 'Super Admin', 'web', NOW(), NOW()),
  (2, 'Admin', 'web', NOW(), NOW()),
  (3, 'Teacher', 'web', NOW(), NOW()),
  (4, 'Accountant', 'web', NOW(), NOW()),
  (5, 'Parent', 'web', NOW(), NOW()),
  (6, 'Student', 'web', NOW(), NOW());

-- Super Admin gets all permissions
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`)
SELECT `id`, 1 FROM `permissions`;

-- Admin role permissions
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
  (1,2),(2,2),(3,2),(4,2),(5,2),(6,2),(7,2),(8,2),(9,2),(10,2),(11,2);

-- Accountant
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
  (4,4),(5,4),(9,4);

-- Teacher
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
  (6,3),(8,3);

-- Parent
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
  (10,5);

-- Student
INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
  (11,6);

-- Default super admin account
-- Email: superadmin@schoolhub.test
-- Password: Password123!
INSERT INTO `users` (
  `id`, `name`, `email`, `phone`, `role`, `email_verified_at`, `password`,
  `must_change_password`, `avatar_path`, `is_active`, `suspended_at`,
  `last_login_at`, `last_login_ip`, `two_factor_required`, `session_version`,
  `remember_token`, `created_at`, `updated_at`
) VALUES (
  1, 'System Owner', 'superadmin@schoolhub.test', '0550000001', 'Super Admin', NOW(),
  '$2y$12$4c65ZngkjmPed0MCtDYwpOUHOTgYwNJ7J6goI4FuIEsD8/iMFSuGS',
  0, NULL, 1, NULL, NULL, NULL, 0, 1, NULL, NOW(), NOW()
);

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
  (1, 'App\\Models\\User', 1);

-- Core system settings
INSERT INTO `system_settings` (`id`, `group`, `key`, `value`, `type`, `is_secret`, `updated_by`, `created_at`, `updated_at`) VALUES
  (1, 'security', 'enforce_two_factor_for_super_admins', 'false', 'boolean', 0, 1, NOW(), NOW()),
  (2, 'security', 'max_failed_attempts_per_ip', '5', 'number', 0, 1, NOW(), NOW()),
  (3, 'security', 'session_timeout_minutes', '120', 'number', 0, 1, NOW(), NOW()),
  (4, 'security', 'force_password_reset_days', '90', 'number', 0, 1, NOW(), NOW()),
  (5, 'integrations', 'momo_provider', 'MTN', 'string', 0, 1, NOW(), NOW()),
  (6, 'integrations', 'momo_api_key', NULL, 'string', 1, 1, NOW(), NOW()),
  (7, 'integrations', 'momo_webhook_secret', NULL, 'string', 1, 1, NOW(), NOW()),
  (8, 'integrations', 'sms_sender_id', 'SchoolHub', 'string', 0, 1, NOW(), NOW()),
  (9, 'integrations', 'api_base_url', '/api', 'string', 0, 1, NOW(), NOW()),
  (10, 'academic', 'default_grading_scale', '{"A":80,"B":70,"C":60,"D":50,"F":0}', 'json', 0, 1, NOW(), NOW()),
  (11, 'academic', 'current_academic_year', '2026', 'number', 0, 1, NOW(), NOW());

-- Mark migrations as already executed.
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
  (1, '0001_01_01_000000_create_users_table', 1),
  (2, '0001_01_01_000001_create_cache_table', 1),
  (3, '0001_01_01_000002_create_jobs_table', 1),
  (4, '2026_04_05_075811_add_school_fields_to_users_table', 1),
  (5, '2026_04_05_075813_create_permission_tables', 1),
  (6, '2026_04_05_075814_create_parent_profiles_table', 1),
  (7, '2026_04_05_075815_create_teachers_table', 1),
  (8, '2026_04_05_075816_create_classes_table', 1),
  (9, '2026_04_05_075817_create_subjects_table', 1),
  (10, '2026_04_05_075818_create_students_table', 1),
  (11, '2026_04_05_075819_create_fees_table', 1),
  (12, '2026_04_05_075820_create_fee_bills_table', 1),
  (13, '2026_04_05_075820_create_payments_table', 1),
  (14, '2026_04_05_075821_create_attendance_table', 1),
  (15, '2026_04_05_075822_create_exams_table', 1),
  (16, '2026_04_05_075823_create_results_table', 1),
  (17, '2026_04_05_075824_create_announcements_table', 1),
  (18, '2026_04_05_075825_create_student_promotions_table', 1),
  (19, '2026_04_05_075826_create_timetable_entries_table', 1),
  (20, '2026_04_05_075827_create_activity_logs_table', 1),
  (21, '2026_04_05_120001_add_super_admin_security_fields_to_users_table', 1),
  (22, '2026_04_05_120002_create_system_settings_table', 1),
  (23, '2026_04_05_120003_create_approval_requests_table', 1),
  (24, '2026_04_05_120004_create_backup_snapshots_table', 1),
  (25, '2026_04_05_120005_create_communication_messages_table', 1),
  (26, '2026_04_05_120006_create_communication_recipients_table', 1),
  (27, '2026_04_05_120007_create_api_keys_table', 1),
  (28, '2026_04_05_120008_create_login_activities_table', 1),
  (29, '2026_04_05_120009_create_two_factor_challenges_table', 1),
  (30, '2026_04_05_130001_create_dashboard_preferences_table', 1),
  (31, '2026_04_05_130002_create_user_notifications_table', 1),
  (32, '2026_04_05_130003_create_saved_table_views_table', 1),
  (33, '2026_04_05_130004_create_parent_contact_requests_table', 1),
  (34, '2026_04_05_130005_create_student_goals_table', 1),
  (35, '2026_04_05_130006_create_planner_items_table', 1);

SET FOREIGN_KEY_CHECKS = 1;

