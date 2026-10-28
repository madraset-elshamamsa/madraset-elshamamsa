-- Content foundation proposal | 2026-10-26 | REVIEW ONLY, not installed.
-- SQL_APPROVED authorizes preparation/review, never agent execution.
-- Assign the numbered migration at integration, after checking concurrent work.
-- HIGH overall: seven additive InnoDB tables, nontransactional DDL installation.
-- Existing tables/data are not altered; no editor/admin or content is seeded.
-- Before manual installation: confirm target/staging, backup and restore owner,
-- MySQL JSON support, InnoDB, utf8mb4, BasicInfo.UserID signed INT primary key,
-- sessions(session_id,user_id,revoked,expires_at), PHP >=8.1 + pdo_mysql,
-- and matching table definitions if a prior partial attempt exists.
-- Stop on ANY error. No IF NOT EXISTS: an old incompatible shape must not pass.
-- Local dump is evidence only, not proof of the host's current schema.
-- Read-only preflight (LOW):
SELECT VERSION() AS database_version, DATABASE() AS target_database;
SHOW CREATE TABLE BasicInfo;
SHOW CREATE TABLE sessions;

-- CREATE TABLE statements 1-7: HIGH structural risk, additive only.
CREATE TABLE cm_schema (
    id TINYINT NOT NULL PRIMARY KEY,
    version INT NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cm_editorial_accounts (
    user_id INT NOT NULL PRIMARY KEY,
    role ENUM('editor','publisher','administrator') NOT NULL,
    active TINYINT NOT NULL DEFAULT 1,
    granted_by INT NULL COMMENT 'NULL only for attributed offline bootstrap',
    change_reason VARCHAR(2000) NOT NULL,
    updated_at DATETIME NOT NULL,
    CHECK (active IN (0,1))
    -- No legacy-account FK: access joins the current BasicInfo row. Historical
    -- actor identifiers survive account changes; verify ID type before install.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cm_items (
    id VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NOT NULL PRIMARY KEY,
    type ENUM('article','hymn') NOT NULL,
    url VARCHAR(2048) NOT NULL,
    url_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    legacy_system ENUM('wa3za','al7an') NOT NULL,
    legacy_id INT NOT NULL,
    version INT NOT NULL DEFAULT 0,
    head_revision_id INT NULL,
    published_revision_id INT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    UNIQUE KEY uq_cm_url (url_hash),
    UNIQUE KEY uq_cm_legacy (legacy_system,legacy_id),
    CHECK (version>=0),
    CHECK (legacy_id>0)
    -- Head/publication pointers are validated under this row's transaction lock.
    -- No circular FK/ALTER against revisions is needed during installation.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cm_revisions (
    id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    item_id VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    title VARCHAR(500) NOT NULL,
    document_json JSON NOT NULL,
    content_hash CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    status ENUM('draft','submitted','approved') NOT NULL DEFAULT 'draft',
    author_id INT NOT NULL,
    submitted_by INT NULL,
    approved_by INT NULL,
    restored_from INT NULL,
    created_at DATETIME NOT NULL,
    submitted_at DATETIME NULL,
    approved_at DATETIME NULL,
    UNIQUE KEY uq_cm_revision_item (item_id,id),
    CONSTRAINT fk_cm_revision_item FOREIGN KEY (item_id) REFERENCES cm_items(id),
    CONSTRAINT fk_cm_restored_revision FOREIGN KEY (item_id,restored_from) REFERENCES cm_revisions(item_id,id)
    -- Document/title/hash/author are immutable through the application.
    -- Status and review timestamps change only through locked workflow actions.
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cm_audit (
    id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    actor_id INT NULL,
    action ENUM('create','save','submit','approve','publish','restore','role_change') NOT NULL,
    item_id VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NULL,
    revision_id INT NULL,
    subject_user_id INT NULL COMMENT 'For separately reviewed offline permission changes',
    details_json JSON NOT NULL,
    created_at DATETIME NOT NULL,
    INDEX idx_cm_audit_item (item_id,id),
    CONSTRAINT fk_cm_audit_item FOREIGN KEY (item_id) REFERENCES cm_items(id),
    CONSTRAINT fk_cm_audit_revision FOREIGN KEY (item_id,revision_id) REFERENCES cm_revisions(item_id,id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cm_publication_events (
    id BIGINT NOT NULL AUTO_INCREMENT PRIMARY KEY,
    item_id VARCHAR(80) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
    revision_id INT NOT NULL,
    generation INT NOT NULL,
    event_type ENUM('publish') NOT NULL,
    created_at DATETIME NOT NULL,
    UNIQUE KEY uq_cm_event_generation (item_id,generation),
    UNIQUE KEY uq_cm_event_revision (item_id,revision_id),
    CONSTRAINT fk_cm_event_revision FOREIGN KEY (item_id,revision_id) REFERENCES cm_revisions(item_id,id),
    CHECK (generation>0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE cm_delivery_work (
    event_id BIGINT NOT NULL,
    destination ENUM('git','algolia','ask_zico') NOT NULL,
    status ENUM('pending','processing','succeeded','failed') NOT NULL DEFAULT 'pending',
    attempts INT NOT NULL DEFAULT 0,
    next_attempt_at DATETIME NOT NULL,
    lease_until DATETIME NULL,
    last_error VARCHAR(1000) NULL,
    PRIMARY KEY (event_id,destination),
    INDEX idx_cm_delivery_pending (status,next_attempt_at,event_id),
    CONSTRAINT fk_cm_delivery_event FOREIGN KEY (event_id) REFERENCES cm_publication_events(id),
    CHECK (attempts>=0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- After all seven CREATEs: bounded marker INSERT (MEDIUM). It must be last;
-- still inspect all tables: a marker does not prove installation correctness.
INSERT INTO cm_schema (id,version) VALUES (1,1);

-- Read-only postflight (LOW). Human compares each definition with this proposal.
SHOW CREATE TABLE cm_schema;
SHOW CREATE TABLE cm_editorial_accounts;
SHOW CREATE TABLE cm_items;
SHOW CREATE TABLE cm_revisions;
SHOW CREATE TABLE cm_audit;
SHOW CREATE TABLE cm_publication_events;
SHOW CREATE TABLE cm_delivery_work;
SELECT COUNT(*) AS content_items FROM cm_items;
SELECT COUNT(*) AS editorial_grants FROM cm_editorial_accounts;
-- Expected: seven new tables.
-- Expected data: one marker; zero grants/items/revisions/events/delivery rows.
-- Rollback: disable feature, revert scoped application files, retain tables/history.
-- Never drop data/tables, truncate, revoke existing website accounts or reset the
-- application database as automatic rollback. DDL is not rolled back by BEGIN.
-- Offline provisioning is a separate reviewed, attributed transaction: lock the
-- account/grant, update grant with reason, append role_change audit with before/
-- after values and human identity. Initial bootstrap must explicitly identify
-- the maintainer (actor_id may be NULL). No executable provisioning is included.
