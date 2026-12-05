USE daluyan_uim;

-- The SSC Faculty Adviser and the higher executives approve across the whole
-- council, so both roles hold every review permission. database.php also grants
-- approval permissions at runtime for these two roles, so this keeps the
-- matrix in step for the dashboards and navigation that read it.
INSERT INTO role_permissions (role_key, permission_key) VALUES
  ('adviser', 'dtn.review'),
  ('higher_executive', 'dtn.review')
ON DUPLICATE KEY UPDATE permission_key = VALUES(permission_key);
