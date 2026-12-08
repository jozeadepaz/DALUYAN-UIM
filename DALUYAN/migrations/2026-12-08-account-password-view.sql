-- The activation tab shows each account's current password back to the
-- adviser or executive who issued it. Sign-in keeps verifying the one-way
-- bcrypt hash; this column holds an AES-256-GCM copy of the last password set
-- from the workspace or the CLI, sealed with DALUYAN_PASSWORD_KEY, so the
-- credential can be re-shared without resetting it.
--
-- A NULL column means the password predates this view (or was seeded), and the
-- dialog asks the operator to set a new one before it can be shown.

ALTER TABLE users
  ADD COLUMN password_issued VARCHAR(255) NULL AFTER password_hash;
