USE daluyan_uim;

-- The 2026-2027 officer directory introduced six committees that the earlier DTN
-- workflow migration seeded with their keys as titles. The directory, the committee
-- overview, and the DTN/leave pickers all read `committees`, so restore the official
-- names, tag colours, and icons from the SSC directory profile. Safe to re-run.

INSERT INTO committees (committee_key, full_title, tag_color, icon) VALUES
  ('Executives', 'Higher Executive', 'brandCyan', 'fa-crown'),
  ('CommCAP', 'Committee on Creative Arts and Publications', 'brandTeal', 'fa-palette'),
  ('CommVIDTO', 'Committee on Video Documentation and Technical Operations', 'brandCyan', 'fa-photo-film'),
  ('CommCREL', 'Committee on Community Relations and External Linkages', 'brandTeal', 'fa-handshake'),
  ('CommAACE', 'Committee on Academic Affairs, Culture, and Events', 'brandOrange', 'fa-calendar-days'),
  ('CommPROL', 'Committee on Procurement and Logistics', 'brandAmber', 'fa-boxes-packing'),
  ('CommFIMA', 'Committee on Financial Management and Audit', 'brandOrange', 'fa-chart-pie'),
  ('CommAIRS', 'Committee on Archival Information and Records Security', 'brandCyan', 'fa-folder-tree'),
  ('CommSSG', 'Committee on Student Support and Grievances', 'brandAmber', 'fa-hand-holding-heart'),
  ('CommDRRM', 'Committee on Disaster Risk Reduction and Management', 'brandOrange', 'fa-shield-halved'),
  ('CommSDG', 'Committee on Sustainable Development Goals', 'brandTeal', 'fa-seedling'),
  ('Adviser', 'SSC Faculty Adviser', 'brandAmber', 'fa-user-tie')
ON DUPLICATE KEY UPDATE
  full_title = VALUES(full_title),
  tag_color = VALUES(tag_color),
  icon = VALUES(icon);
