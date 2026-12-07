USE daluyan_uim;

-- Event scheduling is guarded by attendance.manage_events, but that permission
-- never reached the live matrix: daluyan_uim.sql carried no row for it, so every
-- "Create event" save, event edit, and event import was answered with
-- "You do not have permission to perform this action." This restores the
-- permission and the council-wide seats that own event schedules — the Faculty
-- Adviser, the higher executives, and the other executive board officers
-- (Secretary General, Finance, Auditor, Business Manager). Safe to re-run.

INSERT INTO permissions (permission_key, description) VALUES
  ('attendance.manage_events', 'Create and update event schedules and assignments')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO role_permissions (role_key, permission_key) VALUES
  ('adviser', 'attendance.manage_events'),
  ('higher_executive', 'attendance.manage_events'),
  ('executive', 'attendance.manage_events')
ON DUPLICATE KEY UPDATE permission_key = VALUES(permission_key);
