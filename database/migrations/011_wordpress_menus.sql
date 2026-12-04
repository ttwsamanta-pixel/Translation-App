CREATE TABLE wordpress_menu_sources (
  source_host VARCHAR(253) PRIMARY KEY,
  revision BIGINT UNSIGNED NOT NULL DEFAULT 1,
  content_hash CHAR(64) NOT NULL,
  menus JSON NOT NULL
);

CREATE TABLE wordpress_menu_deliveries (
  domain_id BIGINT UNSIGNED NOT NULL,
  source_host VARCHAR(253) NOT NULL,
  revision BIGINT UNSIGNED NOT NULL DEFAULT 0,
  next_attempt DATETIME NOT NULL,
  PRIMARY KEY (domain_id, source_host)
);
