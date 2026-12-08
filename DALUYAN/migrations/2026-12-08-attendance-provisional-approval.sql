USE daluyan_uim;

-- A duty punch is written to the attendance log the moment it is made, but it
-- only becomes an official record once a reviewer approves it. The row carries
-- the approval state and the entry request that has to decide it, so approving
-- flips this row instead of inserting a second one.
--
-- Existing rows were approved before this column existed, so they backfill to
-- 'approved' through the column default.
ALTER TABLE attendance_records
    ADD COLUMN approval_status ENUM('pending','approved','rejected') NOT NULL DEFAULT 'approved' AFTER logged_by,
    ADD COLUMN entry_request_id BIGINT UNSIGNED NULL AFTER approval_status,
    ADD KEY idx_attendance_approval (approval_status, check_in_at),
    ADD KEY idx_attendance_entry_request (entry_request_id);
