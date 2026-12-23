CREATE DATABASE IF NOT EXISTS dsport CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE dsport;
CREATE TABLE users (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 email VARCHAR(190) NOT NULL UNIQUE,
 password_hash VARCHAR(255) NOT NULL,
 role ENUM('member','admin') NOT NULL DEFAULT 'member',
 created_at DATETIME NOT NULL,
 updated_at DATETIME NULL
) ENGINE=InnoDB;
CREATE TABLE subscription_plans (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(80) NOT NULL,
 description VARCHAR(255) NULL,
 price DECIMAL(10,2) NOT NULL DEFAULT 0,
 currency CHAR(3) NOT NULL DEFAULT 'UGX',
 duration_days SMALLINT UNSIGNED NOT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 1,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE subscriptions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 user_id BIGINT UNSIGNED NOT NULL,
 plan_id BIGINT UNSIGNED NOT NULL,
 status ENUM('pending','active','expired','cancelled') NOT NULL DEFAULT 'pending',
 starts_at DATETIME NULL,
 ends_at DATETIME NULL,
 payment_reference VARCHAR(190) NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_sub_user FOREIGN KEY(user_id) REFERENCES users(id),
 CONSTRAINT fk_sub_plan FOREIGN KEY(plan_id) REFERENCES subscription_plans(id)
) ENGINE=InnoDB;
CREATE TABLE channels (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(120) NOT NULL,
 category VARCHAR(80) NOT NULL,
 description TEXT NULL,
 logo_url VARCHAR(500) NULL,
 stream_url TEXT NULL,
 is_active TINYINT(1) NOT NULL DEFAULT 0,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;
CREATE TABLE competitions (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 name VARCHAR(150) NOT NULL,
 sport VARCHAR(80) NOT NULL,
 season VARCHAR(40) NULL,
 logo_url VARCHAR(500) NULL
) ENGINE=InnoDB;
CREATE TABLE matches (
 id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
 competition_id BIGINT UNSIGNED NULL,
 home_team VARCHAR(120) NOT NULL,
 away_team VARCHAR(120) NOT NULL,
 kickoff_at DATETIME NOT NULL,
 status ENUM('scheduled','live','finished','postponed') NOT NULL DEFAULT 'scheduled',
 home_score SMALLINT NULL,
 away_score SMALLINT NULL,
 created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
 CONSTRAINT fk_match_comp FOREIGN KEY(competition_id) REFERENCES competitions(id) ON DELETE SET NULL
) ENGINE=InnoDB;
-- Do not insert private stream URLs into a public repository. Populate them securely via admin tooling.
