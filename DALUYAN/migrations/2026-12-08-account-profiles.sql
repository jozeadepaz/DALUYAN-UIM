-- Account profiles: a contact number the officer maintains for themselves and
-- the reusable e-signature that fund requests attach instead of asking for a
-- fresh upload on every submission.
--
-- Identity fields (name, position, committees) stay directory-owned, so they are
-- not duplicated here.
ALTER TABLE users
    ADD COLUMN IF NOT EXISTS contact_number VARCHAR(32) NULL AFTER email,
    ADD COLUMN IF NOT EXISTS esignature_file VARCHAR(255) NULL AFTER directory_visible,
    ADD COLUMN IF NOT EXISTS esignature_mime VARCHAR(64) NULL AFTER esignature_file,
    ADD COLUMN IF NOT EXISTS esignature_uploaded_at DATETIME NULL AFTER esignature_mime;
