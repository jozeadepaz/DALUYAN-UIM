-- Leave review queue support.
--
-- Leave requests were stored with a status only, so a reviewed request could
-- not say who decided it, when, or why. The archive page reads those columns,
-- and the review queue refuses any request that is no longer pending.

ALTER TABLE leave_requests
  ADD COLUMN reviewed_by BIGINT UNSIGNED NULL AFTER submitted_by,
  ADD COLUMN reviewed_at DATETIME NULL AFTER reviewed_by,
  ADD COLUMN review_remarks TEXT NULL AFTER reviewed_at,
  ADD KEY idx_leave_reviewer (reviewed_by),
  ADD CONSTRAINT fk_leave_reviewer FOREIGN KEY (reviewed_by) REFERENCES users (id) ON DELETE RESTRICT;

-- Advisers and higher executives decide council-wide; executives decide the
-- leave filed under the committees they are assigned to, matching the scope
-- already used for attendance approvals.
INSERT INTO permissions (permission_key, description) VALUES
  ('leave.review', 'Approve or reject leave requests across all committees'),
  ('leave.review_committee', 'Approve or reject leave requests filed under assigned committees');

INSERT INTO role_permissions (role_key, permission_key) VALUES
  ('adviser', 'leave.review'),
  ('higher_executive', 'leave.review'),
  ('executive', 'leave.review_committee');
