-- DTN approvals carry the documents the Secretariat releases.
--
-- One tracking number may cover several document types, so the single
-- document_type column is widened to hold them as one comma-separated label.
-- The attached files themselves live in dtn_approval_files (see
-- 2026-12-09-dtn-approval-files.sql).

ALTER TABLE dtn_requests
    MODIFY COLUMN document_type VARCHAR(600) NOT NULL;
