CREATE TABLE IF NOT EXISTS wordpress_destinations (
  domain_id INT UNSIGNED PRIMARY KEY,
  site_id INT UNSIGNED NOT NULL,
  site_name VARCHAR(190),
  locale VARCHAR(32),
  username VARCHAR(190) NOT NULL,
  encrypted_password TEXT NOT NULL,
  enabled BOOLEAN NOT NULL DEFAULT FALSE,
  publish_mode ENUM('draft','publish') NOT NULL DEFAULT 'draft',
  retention_enabled BOOLEAN NOT NULL DEFAULT FALSE,
  retention_days SMALLINT UNSIGNED NOT NULL DEFAULT 180,
  grace_days SMALLINT UNSIGNED NOT NULL DEFAULT 7,
  verified_at DATETIME,
  last_success DATETIME,
  last_error VARCHAR(120),
  FOREIGN KEY (domain_id) REFERENCES domains(id)
);
CREATE TABLE IF NOT EXISTS wordpress_publications (
  article_id INT UNSIGNED NOT NULL,
  domain_id INT UNSIGNED NOT NULL,
  translation_id INT UNSIGNED NOT NULL,
  remote_post_id BIGINT UNSIGNED,
  remote_url VARCHAR(1500),
  remote_media_id BIGINT UNSIGNED,
  action ENUM('draft','publish','withdraw','expire') NOT NULL,
  status ENUM('pending','retrying','failed','synced','removed') NOT NULL DEFAULT 'pending',
  attempts INT UNSIGNED NOT NULL DEFAULT 0,
  generation INT UNSIGNED NOT NULL DEFAULT 1,
  error_code VARCHAR(120),
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (domain_id,article_id),
  INDEX (status,updated_at),
  FOREIGN KEY (domain_id) REFERENCES wordpress_destinations(domain_id),
  FOREIGN KEY (article_id) REFERENCES articles(id),
  FOREIGN KEY (translation_id) REFERENCES article_translations(id)
);
CREATE TABLE IF NOT EXISTS wordpress_migrations (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  plan JSON NOT NULL,
  state ENUM('pending','running','completed','failed','cancelled') NOT NULL DEFAULT 'pending',
  source_cursor BIGINT UNSIGNED NOT NULL DEFAULT 0,
  processed INT UNSIGNED NOT NULL DEFAULT 0,
  retry_generation INT UNSIGNED NOT NULL DEFAULT 1,
  attempts INT UNSIGNED NOT NULL DEFAULT 0,
  error_code VARCHAR(120),
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS wordpress_migration_jobs (
  job_id INT UNSIGNED PRIMARY KEY,
  migration_id INT UNSIGNED NOT NULL,
  publish_mode ENUM('draft','publish') NOT NULL,
  FOREIGN KEY (job_id) REFERENCES translation_jobs(id),
  FOREIGN KEY (migration_id) REFERENCES wordpress_migrations(id)
);
