CREATE DATABASE IF NOT EXISTS gd_presentation_scheduler CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE gd_presentation_scheduler;

CREATE TABLE IF NOT EXISTS admins (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(120) NOT NULL,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS presentation_dates (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  presentation_date DATE NOT NULL UNIQUE,
  is_published TINYINT(1) NOT NULL DEFAULT 1,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS time_slots (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  presentation_date_id INT UNSIGNED NOT NULL,
  start_time TIME NOT NULL,
  end_time TIME NOT NULL,
  status ENUM('available','unavailable') NOT NULL DEFAULT 'available',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_date_start (presentation_date_id,start_time),
  KEY idx_slot_times (start_time,end_time),
  CONSTRAINT fk_slot_date FOREIGN KEY (presentation_date_id) REFERENCES presentation_dates(id) ON DELETE CASCADE
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS bookings (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  slot_id INT UNSIGNED NOT NULL,
  booking_reference VARCHAR(30) NOT NULL UNIQUE,
  group_number VARCHAR(30) NOT NULL,
  project_name VARCHAR(180) NOT NULL,
  original_file_name VARCHAR(255) NOT NULL,
  stored_file_path VARCHAR(500) NOT NULL,
  file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
  status ENUM('confirmed','cancelled') NOT NULL DEFAULT 'confirmed',
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_booking_slot_status (slot_id,status),
  KEY idx_booking_group (group_number),
  CONSTRAINT fk_booking_slot FOREIGN KEY (slot_id) REFERENCES time_slots(id) ON DELETE RESTRICT
) ENGINE=InnoDB;

CREATE TABLE IF NOT EXISTS group_members (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id INT UNSIGNED NOT NULL,
  member_name VARCHAR(120) NOT NULL,
  university_id VARCHAR(40) NOT NULL,
  KEY idx_member_booking (booking_id),
  CONSTRAINT fk_member_booking FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB;
