USE daluyan_uim;

INSERT INTO committees (committee_key, full_title, tag_color, icon) VALUES
  ('CommCAP', 'Committee on Creative Arts and Publications', 'brandTeal', 'fa-palette'),
  ('CommVIDTO', 'Committee on Video Documentation and Technical Operations', 'brandCyan', 'fa-photo-film'),
  ('CommAACE', 'Committee on Academic Affairs, Culture, and Events', 'brandOrange', 'fa-calendar-days'),
  ('CommSSG', 'Committee on Student Support and Grievances', 'brandAmber', 'fa-hand-holding-heart'),
  ('CommDRRM', 'Committee on Disaster Risk Reduction and Management', 'brandOrange', 'fa-shield-halved'),
  ('CommSDG', 'Committee on Sustainable Development Goals', 'brandTeal', 'fa-seedling')
ON DUPLICATE KEY UPDATE full_title = VALUES(full_title), tag_color = VALUES(tag_color), icon = VALUES(icon);

INSERT INTO permissions (permission_key, description)
VALUES ('dtn.review', 'Review and release document tracking number requests')
ON DUPLICATE KEY UPDATE description = VALUES(description);

INSERT INTO role_permissions (role_key, permission_key) VALUES
  ('adviser', 'dtn.review'),
  ('executive', 'dtn.review')
ON DUPLICATE KEY UPDATE permission_key = VALUES(permission_key);

ALTER TABLE dtn_requests
  ADD COLUMN requestor_name VARCHAR(200) NULL,
  ADD COLUMN requestor_classification VARCHAR(40) NULL,
  ADD COLUMN requestor_position VARCHAR(100) NULL,
  ADD COLUMN document_type VARCHAR(100) NULL,
  ADD COLUMN project_title VARCHAR(255) NULL,
  ADD COLUMN purpose TEXT NULL,
  ADD COLUMN privacy_consent TINYINT(1) NOT NULL DEFAULT 1,
  ADD COLUMN assigned_dtn VARCHAR(32) NULL,
  ADD COLUMN remarks TEXT NULL,
  ADD COLUMN reviewed_by BIGINT UNSIGNED NULL,
  ADD COLUMN reviewed_at DATETIME NULL,
  ADD COLUMN confirmation_sent_at DATETIME NULL,
  ADD COLUMN release_sent_at DATETIME NULL,
  ADD COLUMN rejection_sent_at DATETIME NULL;

UPDATE dtn_requests d
JOIN users u ON u.id = d.requester_id
SET d.requestor_name = u.name,
    d.requestor_classification = IF(d.committee_key = 'Executives', 'Executive Officers', 'Executive Committee'),
    d.requestor_position = u.position,
    d.project_title = d.subject,
    d.purpose = d.description,
    d.assigned_dtn = IF(d.status = 'approved', d.request_code, NULL);

ALTER TABLE dtn_requests
  MODIFY committee_key VARCHAR(32) NULL,
  MODIFY status ENUM('submitted','approved','rejected','pending','released') NOT NULL DEFAULT 'pending',
  ADD UNIQUE KEY uq_dtn_assigned_number (assigned_dtn),
  ADD KEY fk_dtn_reviewer (reviewed_by);

UPDATE dtn_requests SET status = 'pending' WHERE status = 'submitted';
UPDATE dtn_requests SET status = 'released' WHERE status = 'approved';

ALTER TABLE dtn_requests
  MODIFY status ENUM('pending','released','rejected') NOT NULL DEFAULT 'pending',
  ADD CONSTRAINT fk_dtn_reviewer FOREIGN KEY (reviewed_by) REFERENCES users(id);

INSERT INTO dtn_sequences (sequence_year, next_number)
SELECT CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(assigned_dtn, '-', -2), '-', 1) AS UNSIGNED),
       MAX(CAST(SUBSTRING_INDEX(assigned_dtn, '-', -1) AS UNSIGNED)) + 1
FROM dtn_requests
WHERE assigned_dtn REGEXP '^SSC-UIM-[0-9]{4}-[0-9]+$'
GROUP BY CAST(SUBSTRING_INDEX(SUBSTRING_INDEX(assigned_dtn, '-', -2), '-', 1) AS UNSIGNED)
ON DUPLICATE KEY UPDATE next_number = GREATEST(next_number, VALUES(next_number));
