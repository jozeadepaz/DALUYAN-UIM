USE daluyan_uim;

-- A released DTN can carry several approval documents.
--
-- The release_file* columns on dtn_requests only held one attached document, so
-- the attachments move to their own table where each row is one file and the
-- download route can address a file directly. Any document already attached is
-- copied across before the old columns are dropped.

CREATE TABLE IF NOT EXISTS dtn_approval_files (
    id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
    request_id BIGINT UNSIGNED NOT NULL,
    file_name VARCHAR(255) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    mime VARCHAR(128) NOT NULL,
    size INT UNSIGNED NOT NULL,
    uploaded_by BIGINT UNSIGNED NOT NULL,
    created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_dtn_approval_request (request_id),
    KEY idx_dtn_approval_uploader (uploaded_by),
    CONSTRAINT fk_dtn_approval_request FOREIGN KEY (request_id) REFERENCES dtn_requests(id) ON DELETE CASCADE,
    CONSTRAINT fk_dtn_approval_uploader FOREIGN KEY (uploaded_by) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO dtn_approval_files (request_id, file_name, original_name, mime, size, uploaded_by, created_at)
SELECT d.id,
       d.release_file,
       COALESCE(NULLIF(d.release_file_name, ''), d.release_file),
       COALESCE(NULLIF(d.release_file_mime, ''), 'application/octet-stream'),
       COALESCE(d.release_file_size, 0),
       COALESCE(d.release_file_uploaded_by, d.submitted_by),
       COALESCE(d.release_file_uploaded_at, d.created_at)
FROM dtn_requests d
WHERE d.release_file IS NOT NULL AND d.release_file <> '';

ALTER TABLE dtn_requests
    DROP COLUMN IF EXISTS release_file,
    DROP COLUMN IF EXISTS release_file_name,
    DROP COLUMN IF EXISTS release_file_mime,
    DROP COLUMN IF EXISTS release_file_size,
    DROP COLUMN IF EXISTS release_file_uploaded_at,
    DROP COLUMN IF EXISTS release_file_uploaded_by;
