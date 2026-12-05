-- ============================================================================
-- 2026-2027 SSC directory reconciliation
-- ----------------------------------------------------------------------------
-- Source of truth : files/01. SSC 26-27 Directory Profile.xlsx
--                   sheet "SSC Directory", officer rows 4-97, numbers 1-74
-- Target           : daluyan_uim.users, daluyan_uim.user_committees
-- Checked          : every stored field already matched the workbook
--                    (name, mailbox, position, section, order, role, committee)
--                    so this file carries only corrections plus an idempotent
--                    re-assertion that keeps any install reproducible.
-- Safe to re-run on the live database.
--
-- The workbook also holds SR code, nickname, year level, program, college,
-- GWA, birthday, home address, contact number, and Facebook link. The schema
-- deliberately stores only name, mailbox, position, committee, and order
-- (see README, "Database and local setup"), so those columns are not migrated.
-- ============================================================================

START TRANSACTION;

-- ----------------------------------------------------------------------------
-- 1. Mailbox typo, officer 41 (sheet row 53, SR 26-75991)
--    The workbook writes @g.batstat-u.edu.ph, but column E of the same row
--    holds SR code 26-75991 and all 72 SR-style mailboxes use
--    @g.batstate-u.edu.ph. The misspelled account could not sign in.
-- ----------------------------------------------------------------------------
UPDATE users
   SET email = '26-75991@g.batstate-u.edu.ph'
 WHERE email = '26-75991@g.batstat-u.edu.ph'
   AND NOT EXISTS (SELECT 1 FROM (SELECT id FROM users WHERE email = '26-75991@g.batstate-u.edu.ph') AS mailbox_taken);

-- ----------------------------------------------------------------------------
-- 2. Canonical seed keys
--    27 accounts still carry the hand-written keys from the first import
--    (exec_*, off_*, airs_*, crel_*, prol_*, fima_*), so the directory lists
--    two different id schemes for one roster. The workbook numbering, which
--    data/seed.json already uses, is authoritative: profile-2026-27-001..074.
-- ----------------------------------------------------------------------------
UPDATE users
   SET seed_key = CASE email
  WHEN '24-71097@g.batstate-u.edu.ph' THEN 'profile-2026-27-001'
  WHEN '23-70259@g.batstate-u.edu.ph' THEN 'profile-2026-27-002'
  WHEN '23-74736@g.batstate-u.edu.ph' THEN 'profile-2026-27-003'
  WHEN '24-79599@g.batstate-u.edu.ph' THEN 'profile-2026-27-004'
  WHEN '25-79132@g.batstate-u.edu.ph' THEN 'profile-2026-27-005'
  WHEN '24-73629@g.batstate-u.edu.ph' THEN 'profile-2026-27-006'
  WHEN '25-70913@g.batstate-u.edu.ph' THEN 'profile-2026-27-007'
  WHEN '24-74935@g.batstate-u.edu.ph' THEN 'profile-2026-27-008'
  WHEN '25-76272@g.batstate-u.edu.ph' THEN 'profile-2026-27-009'
  WHEN '23-79698@g.batstate-u.edu.ph' THEN 'profile-2026-27-010'
  WHEN '25-73244@g.batstate-u.edu.ph' THEN 'profile-2026-27-011'
  WHEN '23-77088@g.batstate-u.edu.ph' THEN 'profile-2026-27-012'
  WHEN '23-77556@g.batstate-u.edu.ph' THEN 'profile-2026-27-013'
  WHEN '23-74803@g.batstate-u.edu.ph' THEN 'profile-2026-27-014'
  WHEN '24-78437@g.batstate-u.edu.ph' THEN 'profile-2026-27-015'
  WHEN '24-79473@g.batstate-u.edu.ph' THEN 'profile-2026-27-016'
  WHEN 'eunice.vidal@g.batstate-u.edu.ph' THEN 'profile-2026-27-017'
  WHEN '24-78776@g.batstate-u.edu.ph' THEN 'profile-2026-27-018'
  WHEN '23-76101@g.batstate-u.edu.ph' THEN 'profile-2026-27-019'
  WHEN '24-70557@g.batstate-u.edu.ph' THEN 'profile-2026-27-020'
  WHEN '24-78036@g.batstate-u.edu.ph' THEN 'profile-2026-27-021'
  WHEN '26-73836@g.batstate-u.edu.ph' THEN 'profile-2026-27-022'
  WHEN '24-77840@g.batstate-u.edu.ph' THEN 'profile-2026-27-023'
  WHEN '26-77449@g.batstate-u.edu.ph' THEN 'profile-2026-27-024'
  WHEN '24-77076@g.batstate-u.edu.ph' THEN 'profile-2026-27-025'
  WHEN '26-77103@g.batstate-u.edu.ph' THEN 'profile-2026-27-026'
  WHEN '24-73616@g.batstate-u.edu.ph' THEN 'profile-2026-27-027'
  WHEN '23-76133@g.batstate-u.edu.ph' THEN 'profile-2026-27-028'
  WHEN '23-72780@g.batstate-u.edu.ph' THEN 'profile-2026-27-029'
  WHEN '23-72777@g.batstate-u.edu.ph' THEN 'profile-2026-27-030'
  WHEN '25-75295@g.batstate-u.edu.ph' THEN 'profile-2026-27-031'
  WHEN '23-74163@g.batstate-u.edu.ph' THEN 'profile-2026-27-032'
  WHEN '24-70272@g.batstate-u.edu.ph' THEN 'profile-2026-27-033'
  WHEN '24-71936@g.batstate-u.edu.ph' THEN 'profile-2026-27-034'
  WHEN '24-77395@g.batstate-u.edu.ph' THEN 'profile-2026-27-035'
  WHEN '23-73314@g.batstate-u.edu.ph' THEN 'profile-2026-27-036'
  WHEN '24-77122@g.batstate-u.edu.ph' THEN 'profile-2026-27-037'
  WHEN '25-79153@g.batstate-u.edu.ph' THEN 'profile-2026-27-038'
  WHEN '24-76970@g.batstate-u.edu.ph' THEN 'profile-2026-27-039'
  WHEN '24-77841@g.batstate-u.edu.ph' THEN 'profile-2026-27-040'
  WHEN '26-75991@g.batstate-u.edu.ph' THEN 'profile-2026-27-041'
  WHEN '26-75987@g.batstate-u.edu.ph' THEN 'profile-2026-27-042'
  WHEN '24-76491@g.batstate-u.edu.ph' THEN 'profile-2026-27-043'
  WHEN '25-76248@g.batstate-u.edu.ph' THEN 'profile-2026-27-044'
  WHEN '23-73079@g.batstate-u.edu.ph' THEN 'profile-2026-27-045'
  WHEN '26-72633@g.batstate-u.edu.ph' THEN 'profile-2026-27-046'
  WHEN '24-76154@g.batstate-u.edu.ph' THEN 'profile-2026-27-047'
  WHEN '24-73957@g.batstate-u.edu.ph' THEN 'profile-2026-27-048'
  WHEN '23-78402@g.batstate-u.edu.ph' THEN 'profile-2026-27-049'
  WHEN '23-79590@g.batstate-u.edu.ph' THEN 'profile-2026-27-050'
  WHEN '23-78913@g.batstate-u.edu.ph' THEN 'profile-2026-27-051'
  WHEN '23-73217@g.batstate-u.edu.ph' THEN 'profile-2026-27-052'
  WHEN '25-70745@g.batstate-u.edu.ph' THEN 'profile-2026-27-053'
  WHEN '23-77983@g.batstate-u.edu.ph' THEN 'profile-2026-27-054'
  WHEN '25-76881@g.batstate-u.edu.ph' THEN 'profile-2026-27-055'
  WHEN '25-79279@g.batstate-u.edu.ph' THEN 'profile-2026-27-056'
  WHEN '25-79659@g.batstate-u.edu.ph' THEN 'profile-2026-27-057'
  WHEN '23-77063@g.batstate-u.edu.ph' THEN 'profile-2026-27-058'
  WHEN '23-74670@g.batstate-u.edu.ph' THEN 'profile-2026-27-059'
  WHEN '23-79903@g.batstate-u.edu.ph' THEN 'profile-2026-27-060'
  WHEN '26-74396@g.batstate-u.edu.ph' THEN 'profile-2026-27-061'
  WHEN '23-71670@g.batstate-u.edu.ph' THEN 'profile-2026-27-062'
  WHEN '23-71012@g.batstate-u.edu.ph' THEN 'profile-2026-27-063'
  WHEN '24-74254@g.batstate-u.edu.ph' THEN 'profile-2026-27-064'
  WHEN '24-71480@g.batstate-u.edu.ph' THEN 'profile-2026-27-065'
  WHEN '25-77092@g.batstate-u.edu.ph' THEN 'profile-2026-27-066'
  WHEN '24-71161@g.batstate-u.edu.ph' THEN 'profile-2026-27-067'
  WHEN '25-73335@g.batstate-u.edu.ph' THEN 'profile-2026-27-068'
  WHEN 'myckajulia.corpuz@g.batstate-u.edu.ph' THEN 'profile-2026-27-069'
  WHEN '24-71384@g.batstate-u.edu.ph' THEN 'profile-2026-27-070'
  WHEN '25-78436@g.batstate-u.edu.ph' THEN 'profile-2026-27-071'
  WHEN '25-70362@g.batstate-u.edu.ph' THEN 'profile-2026-27-072'
  WHEN '23-74553@g.batstate-u.edu.ph' THEN 'profile-2026-27-073'
  WHEN '25-73464@g.batstate-u.edu.ph' THEN 'profile-2026-27-074'
     ELSE seed_key
   END
 WHERE email IN ('24-71097@g.batstate-u.edu.ph', '23-70259@g.batstate-u.edu.ph', '23-74736@g.batstate-u.edu.ph', '24-79599@g.batstate-u.edu.ph', '25-79132@g.batstate-u.edu.ph', '24-73629@g.batstate-u.edu.ph', '25-70913@g.batstate-u.edu.ph', '24-74935@g.batstate-u.edu.ph', '25-76272@g.batstate-u.edu.ph', '23-79698@g.batstate-u.edu.ph', '25-73244@g.batstate-u.edu.ph', '23-77088@g.batstate-u.edu.ph', '23-77556@g.batstate-u.edu.ph', '23-74803@g.batstate-u.edu.ph', '24-78437@g.batstate-u.edu.ph', '24-79473@g.batstate-u.edu.ph', 'eunice.vidal@g.batstate-u.edu.ph', '24-78776@g.batstate-u.edu.ph', '23-76101@g.batstate-u.edu.ph', '24-70557@g.batstate-u.edu.ph', '24-78036@g.batstate-u.edu.ph', '26-73836@g.batstate-u.edu.ph', '24-77840@g.batstate-u.edu.ph', '26-77449@g.batstate-u.edu.ph', '24-77076@g.batstate-u.edu.ph', '26-77103@g.batstate-u.edu.ph', '24-73616@g.batstate-u.edu.ph', '23-76133@g.batstate-u.edu.ph', '23-72780@g.batstate-u.edu.ph', '23-72777@g.batstate-u.edu.ph', '25-75295@g.batstate-u.edu.ph', '23-74163@g.batstate-u.edu.ph', '24-70272@g.batstate-u.edu.ph', '24-71936@g.batstate-u.edu.ph', '24-77395@g.batstate-u.edu.ph', '23-73314@g.batstate-u.edu.ph', '24-77122@g.batstate-u.edu.ph', '25-79153@g.batstate-u.edu.ph', '24-76970@g.batstate-u.edu.ph', '24-77841@g.batstate-u.edu.ph', '26-75991@g.batstate-u.edu.ph', '26-75987@g.batstate-u.edu.ph', '24-76491@g.batstate-u.edu.ph', '25-76248@g.batstate-u.edu.ph', '23-73079@g.batstate-u.edu.ph', '26-72633@g.batstate-u.edu.ph', '24-76154@g.batstate-u.edu.ph', '24-73957@g.batstate-u.edu.ph', '23-78402@g.batstate-u.edu.ph', '23-79590@g.batstate-u.edu.ph', '23-78913@g.batstate-u.edu.ph', '23-73217@g.batstate-u.edu.ph', '25-70745@g.batstate-u.edu.ph', '23-77983@g.batstate-u.edu.ph', '25-76881@g.batstate-u.edu.ph', '25-79279@g.batstate-u.edu.ph', '25-79659@g.batstate-u.edu.ph', '23-77063@g.batstate-u.edu.ph', '23-74670@g.batstate-u.edu.ph', '23-79903@g.batstate-u.edu.ph', '26-74396@g.batstate-u.edu.ph', '23-71670@g.batstate-u.edu.ph', '23-71012@g.batstate-u.edu.ph', '24-74254@g.batstate-u.edu.ph', '24-71480@g.batstate-u.edu.ph', '25-77092@g.batstate-u.edu.ph', '24-71161@g.batstate-u.edu.ph', '25-73335@g.batstate-u.edu.ph', 'myckajulia.corpuz@g.batstate-u.edu.ph', '24-71384@g.batstate-u.edu.ph', '25-78436@g.batstate-u.edu.ph', '25-70362@g.batstate-u.edu.ph', '23-74553@g.batstate-u.edu.ph', '25-73464@g.batstate-u.edu.ph');

-- ----------------------------------------------------------------------------
-- 3. Co-head seat label
--    The workbook spells one seat three ways: "Co Head" (officers 19, 63, 69),
--    "Co-head" (officer 26) and "Co-Head" (officers 37, 48). roles.label uses
--    "Committee Co-Head", so the roster label is normalised to match. The
--    label is display text only; daluyan_dtn_position_options() already
--    matches any of the spellings.
-- ----------------------------------------------------------------------------
UPDATE users
   SET position = 'Co-Head'
 WHERE role_key = 'committee_co_head'
   AND position IN ('Co Head', 'Co-head');

-- ----------------------------------------------------------------------------
-- 4. Roster re-assertion, 74 officers in workbook order
--    Inserts any missing officer and re-aligns name, position, section,
--    order, and theme for the rest. Password hashes and account state are
--    never touched here.
-- ----------------------------------------------------------------------------
INSERT INTO users (seed_key, name, email, role_key, position, directory_category, directory_order, tag_color, icon, directory_visible) VALUES
  ('profile-2026-27-001', 'JC Zylene Castillo Villacrusis', '24-71097@g.batstate-u.edu.ph', 'higher_executive', 'President', 'Executives', 1, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-002', 'Mark Regan Carandang Derain', '23-70259@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for Internal Affairs', 'Executives', 2, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-003', 'Saverah Jhoy H. Villafranca', '23-74736@g.batstate-u.edu.ph', 'higher_executive', 'Vice President for External Affairs', 'Executives', 3, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-004', 'Carl Steven Tengco Pepino', '24-79599@g.batstate-u.edu.ph', 'executive', 'Secretary General', 'Executives', 4, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-005', 'Lhenjamin Pangindian Binauhan', '25-79132@g.batstate-u.edu.ph', 'executive', 'Deputy Secretary General', 'Executives', 5, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-006', 'Lance Josef Carumba Balondo', '24-73629@g.batstate-u.edu.ph', 'executive', 'Finance Officer', 'Executives', 6, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-007', 'Juliana Marie Cabasis Salanguit', '25-70913@g.batstate-u.edu.ph', 'executive', 'Deputy Finance Officer', 'Executives', 7, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-008', 'Carla Jane Ramos Ferrer', '24-74935@g.batstate-u.edu.ph', 'executive', 'Auditor', 'Executives', 8, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-009', 'Zedrick Aquitania Comia', '25-76272@g.batstate-u.edu.ph', 'executive', 'Public Relations Officer', 'Executives', 9, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-010', 'Jescelle Mae Sanchez Soriano', '23-79698@g.batstate-u.edu.ph', 'executive', 'Business Manager', 'Executives', 10, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-011', 'Immanuel Arman Lagrisola Aguinaldo', '25-73244@g.batstate-u.edu.ph', 'governor', 'CABEIHM Governor', 'Executives', 11, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-012', 'Angel Mikaila De Villa Alvizo', '23-77088@g.batstate-u.edu.ph', 'governor', 'CAS Governor', 'Executives', 12, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-013', 'Randen Granados Lundag', '23-77556@g.batstate-u.edu.ph', 'governor', 'CCJE Governor', 'Executives', 13, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-014', 'Robbie Andrei Del Valle Falces', '23-74803@g.batstate-u.edu.ph', 'governor', 'CHS Governor', 'Executives', 14, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-015', 'Pzyrell Shayne Bautista Pulido', '24-78437@g.batstate-u.edu.ph', 'governor', 'CICS Governor', 'Executives', 15, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-016', 'Prince Eljohn Lelis Ayo', '24-79473@g.batstate-u.edu.ph', 'governor', 'CTE Governor', 'Executives', 16, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-017', 'Eunice Villanueva Vidal', 'eunice.vidal@g.batstate-u.edu.ph', 'governor', 'Laboratory School Governor', 'Executives', 17, 'brandCyan', 'fa-crown', 1),
  ('profile-2026-27-018', 'Alfea Bernadette Servandil Bulasag', '24-78776@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommCAP', 18, 'brandTeal', 'fa-palette', 1),
  ('profile-2026-27-019', 'Stephanie Rivera Beltran', '23-76101@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommCAP', 19, 'brandTeal', 'fa-palette', 1),
  ('profile-2026-27-020', 'Kate Gabrielle Landicho Ferrer', '24-70557@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 20, 'brandTeal', 'fa-palette', 1),
  ('profile-2026-27-021', 'Karyl Faye Espiritu Bragado', '24-78036@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 21, 'brandTeal', 'fa-palette', 1),
  ('profile-2026-27-022', 'Thea Ysabel Cabog Manaog', '26-73836@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 22, 'brandTeal', 'fa-palette', 1),
  ('profile-2026-27-023', 'Faris Sarmiento Ramos', '24-77840@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 23, 'brandTeal', 'fa-palette', 1),
  ('profile-2026-27-024', 'Nataniel Mutas Mendoza', '26-77449@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCAP', 24, 'brandTeal', 'fa-palette', 1),
  ('profile-2026-27-025', 'Daniella Emmanuelle Dela Rama Javierto', '24-77076@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommVIDTO', 25, 'brandCyan', 'fa-photo-film', 1),
  ('profile-2026-27-026', 'Lorenzo Jarhed Santos Catapang', '26-77103@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommVIDTO', 26, 'brandCyan', 'fa-photo-film', 1),
  ('profile-2026-27-027', 'Aven Luke Kelly Inumerable Salas', '24-73616@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 27, 'brandCyan', 'fa-photo-film', 1),
  ('profile-2026-27-028', 'Annielou S. Albento', '23-76133@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 28, 'brandCyan', 'fa-photo-film', 1),
  ('profile-2026-27-029', 'Vivian Joy Gomez Zambal', '23-72780@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 29, 'brandCyan', 'fa-photo-film', 1),
  ('profile-2026-27-030', 'Joana Marie S. Hernandez', '23-72777@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 30, 'brandCyan', 'fa-photo-film', 1),
  ('profile-2026-27-031', 'Baby James Masangkay Aquino', '25-75295@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommVIDTO', 31, 'brandCyan', 'fa-photo-film', 1),
  ('profile-2026-27-032', 'Kristine Panaligan De Torres', '23-74163@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommCREL', 32, 'brandTeal', 'fa-handshake', 1),
  ('profile-2026-27-033', 'Mica Grace L. Rivera', '24-70272@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 33, 'brandTeal', 'fa-handshake', 1),
  ('profile-2026-27-034', 'Alyssa Marie Barrera Collarin', '24-71936@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 34, 'brandTeal', 'fa-handshake', 1),
  ('profile-2026-27-035', 'Ma. Katrina Angeline Bautista Arada', '24-77395@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommCREL', 35, 'brandTeal', 'fa-handshake', 1),
  ('profile-2026-27-036', 'Zeus Andrei Ferma Dalisay', '23-73314@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommAACE', 36, 'brandOrange', 'fa-calendar-days', 1),
  ('profile-2026-27-037', 'Alwin B. Macalalad', '24-77122@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommAACE', 37, 'brandOrange', 'fa-calendar-days', 1),
  ('profile-2026-27-038', 'Xyris Andrea Alicante Cudiamat', '25-79153@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 38, 'brandOrange', 'fa-calendar-days', 1),
  ('profile-2026-27-039', 'Charlie Ogerio Zafra', '24-76970@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 39, 'brandOrange', 'fa-calendar-days', 1),
  ('profile-2026-27-040', 'Faith B. Bacus', '24-77841@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 40, 'brandOrange', 'fa-calendar-days', 1),
  ('profile-2026-27-041', 'Alexander B. Lasin', '26-75991@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 41, 'brandOrange', 'fa-calendar-days', 1),
  ('profile-2026-27-042', 'Carl David Magsino Bachillar', '26-75987@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAACE', 42, 'brandOrange', 'fa-calendar-days', 1),
  ('profile-2026-27-043', 'Jean Clouie Mendoza Tabiolo', '24-76491@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommPROL', 43, 'brandAmber', 'fa-boxes-packing', 1),
  ('profile-2026-27-044', 'Jilleana Gonzaga Cabadin', '25-76248@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 44, 'brandAmber', 'fa-boxes-packing', 1),
  ('profile-2026-27-045', 'Dorina Reyes Cables', '23-73079@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 45, 'brandAmber', 'fa-boxes-packing', 1),
  ('profile-2026-27-046', 'Aldrin Tabuena De Verla', '26-72633@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommPROL', 46, 'brandAmber', 'fa-boxes-packing', 1),
  ('profile-2026-27-047', 'Aleah Kyle Gomez Delos Santos', '24-76154@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommFIMA', 47, 'brandOrange', 'fa-chart-pie', 1),
  ('profile-2026-27-048', 'Julie Anne Gumela Esteron', '24-73957@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommFIMA', 48, 'brandOrange', 'fa-chart-pie', 1),
  ('profile-2026-27-049', 'Ann Marielle Cabingan De Roxas', '23-78402@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 49, 'brandOrange', 'fa-chart-pie', 1),
  ('profile-2026-27-050', 'Dame Andrei Garcia Panoy', '23-79590@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 50, 'brandOrange', 'fa-chart-pie', 1),
  ('profile-2026-27-051', 'Zeth Ramzy Anchorez Pagcaliwagan', '23-78913@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 51, 'brandOrange', 'fa-chart-pie', 1),
  ('profile-2026-27-052', 'Roland Flores Rivera', '23-73217@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommFIMA', 52, 'brandOrange', 'fa-chart-pie', 1),
  ('profile-2026-27-053', 'Matt Jezrel Pabiran Magno', '25-70745@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommAIRS', 53, 'brandCyan', 'fa-folder-tree', 1),
  ('profile-2026-27-054', 'Cyrene Mae Cabasis Salanguit', '23-77983@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 54, 'brandCyan', 'fa-folder-tree', 1),
  ('profile-2026-27-055', 'Mira Kristen Mendoza Tams', '25-76881@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 55, 'brandCyan', 'fa-folder-tree', 1),
  ('profile-2026-27-056', 'Ara Kyla Masongsong Locion', '25-79279@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommAIRS', 56, 'brandCyan', 'fa-folder-tree', 1),
  ('profile-2026-27-057', 'Erich Juvelie Baral Adiz', '25-79659@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommSSG', 57, 'brandAmber', 'fa-hand-holding-heart', 1),
  ('profile-2026-27-058', 'Angel Mae Ramirez Cortino', '23-77063@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 58, 'brandAmber', 'fa-hand-holding-heart', 1),
  ('profile-2026-27-059', 'Kim Nazaren Peru Mendoza', '23-74670@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 59, 'brandAmber', 'fa-hand-holding-heart', 1),
  ('profile-2026-27-060', 'Jaydric M. Bituin', '23-79903@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 60, 'brandAmber', 'fa-hand-holding-heart', 1),
  ('profile-2026-27-061', 'Shanaiah Stephanie B. Hernandez', '26-74396@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSSG', 61, 'brandAmber', 'fa-hand-holding-heart', 1),
  ('profile-2026-27-062', 'Jan Gabriel Ilao Cargado', '23-71670@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommDRRM', 62, 'brandOrange', 'fa-shield-halved', 1),
  ('profile-2026-27-063', 'Yam Ysabelle Manuel', '23-71012@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommDRRM', 63, 'brandOrange', 'fa-shield-halved', 1),
  ('profile-2026-27-064', 'Niña Patricia Holgado Pareja', '24-74254@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 64, 'brandOrange', 'fa-shield-halved', 1),
  ('profile-2026-27-065', 'Lovely Jewel Periodico Civil', '24-71480@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 65, 'brandOrange', 'fa-shield-halved', 1),
  ('profile-2026-27-066', 'Jonathan Edgar Alvarez Rillo', '25-77092@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 66, 'brandOrange', 'fa-shield-halved', 1),
  ('profile-2026-27-067', 'John Arvin Bayungam Perez', '24-71161@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommDRRM', 67, 'brandOrange', 'fa-shield-halved', 1),
  ('profile-2026-27-068', 'Jozea Joy Angeli Salanatin De Paz', '25-73335@g.batstate-u.edu.ph', 'committee_head', 'Head', 'CommSDG', 68, 'brandTeal', 'fa-seedling', 1),
  ('profile-2026-27-069', 'Mycka Julia Bendicio Corpuz', 'myckajulia.corpuz@g.batstate-u.edu.ph', 'committee_co_head', 'Co-Head', 'CommSDG', 69, 'brandTeal', 'fa-seedling', 1),
  ('profile-2026-27-070', 'Kianna Jane Ramos Aquino', '24-71384@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 70, 'brandTeal', 'fa-seedling', 1),
  ('profile-2026-27-071', 'Borromeo Villanueva Jedrick', '25-78436@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 71, 'brandTeal', 'fa-seedling', 1),
  ('profile-2026-27-072', 'Danica Serafica Banoy', '25-70362@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 72, 'brandTeal', 'fa-seedling', 1),
  ('profile-2026-27-073', 'Jhon Ernest Radiosa Bituin', '23-74553@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 73, 'brandTeal', 'fa-seedling', 1),
  ('profile-2026-27-074', 'Tristan Jaicel S. Garcia', '25-73464@g.batstate-u.edu.ph', 'committee_member', 'Member', 'CommSDG', 74, 'brandTeal', 'fa-seedling', 1)
ON DUPLICATE KEY UPDATE
  name = VALUES(name),
  position = VALUES(position),
  directory_category = VALUES(directory_category),
  directory_order = VALUES(directory_order),
  tag_color = VALUES(tag_color),
  icon = VALUES(icon),
  directory_visible = 1;

-- ----------------------------------------------------------------------------
-- 5. Primary committee repair
--    Only the section the officer appears under is asserted; the executive
--    cross-committee assignments stay untouched.
-- ----------------------------------------------------------------------------
INSERT INTO user_committees (user_id, committee_key, is_primary)
SELECT u.id, roster.committee_key, 1
  FROM (
  SELECT '24-71097@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '23-70259@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '23-74736@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '24-79599@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '25-79132@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '24-73629@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '25-70913@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '24-74935@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '25-76272@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '23-79698@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '25-73244@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '23-77088@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '23-77556@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '23-74803@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '24-78437@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '24-79473@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT 'eunice.vidal@g.batstate-u.edu.ph' AS email, 'Executives' AS committee_key
  UNION ALL
  SELECT '24-78776@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key
  UNION ALL
  SELECT '23-76101@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key
  UNION ALL
  SELECT '24-70557@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key
  UNION ALL
  SELECT '24-78036@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key
  UNION ALL
  SELECT '26-73836@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key
  UNION ALL
  SELECT '24-77840@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key
  UNION ALL
  SELECT '26-77449@g.batstate-u.edu.ph' AS email, 'CommCAP' AS committee_key
  UNION ALL
  SELECT '24-77076@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key
  UNION ALL
  SELECT '26-77103@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key
  UNION ALL
  SELECT '24-73616@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key
  UNION ALL
  SELECT '23-76133@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key
  UNION ALL
  SELECT '23-72780@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key
  UNION ALL
  SELECT '23-72777@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key
  UNION ALL
  SELECT '25-75295@g.batstate-u.edu.ph' AS email, 'CommVIDTO' AS committee_key
  UNION ALL
  SELECT '23-74163@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key
  UNION ALL
  SELECT '24-70272@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key
  UNION ALL
  SELECT '24-71936@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key
  UNION ALL
  SELECT '24-77395@g.batstate-u.edu.ph' AS email, 'CommCREL' AS committee_key
  UNION ALL
  SELECT '23-73314@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key
  UNION ALL
  SELECT '24-77122@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key
  UNION ALL
  SELECT '25-79153@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key
  UNION ALL
  SELECT '24-76970@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key
  UNION ALL
  SELECT '24-77841@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key
  UNION ALL
  SELECT '26-75991@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key
  UNION ALL
  SELECT '26-75987@g.batstate-u.edu.ph' AS email, 'CommAACE' AS committee_key
  UNION ALL
  SELECT '24-76491@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key
  UNION ALL
  SELECT '25-76248@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key
  UNION ALL
  SELECT '23-73079@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key
  UNION ALL
  SELECT '26-72633@g.batstate-u.edu.ph' AS email, 'CommPROL' AS committee_key
  UNION ALL
  SELECT '24-76154@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key
  UNION ALL
  SELECT '24-73957@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key
  UNION ALL
  SELECT '23-78402@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key
  UNION ALL
  SELECT '23-79590@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key
  UNION ALL
  SELECT '23-78913@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key
  UNION ALL
  SELECT '23-73217@g.batstate-u.edu.ph' AS email, 'CommFIMA' AS committee_key
  UNION ALL
  SELECT '25-70745@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key
  UNION ALL
  SELECT '23-77983@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key
  UNION ALL
  SELECT '25-76881@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key
  UNION ALL
  SELECT '25-79279@g.batstate-u.edu.ph' AS email, 'CommAIRS' AS committee_key
  UNION ALL
  SELECT '25-79659@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key
  UNION ALL
  SELECT '23-77063@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key
  UNION ALL
  SELECT '23-74670@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key
  UNION ALL
  SELECT '23-79903@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key
  UNION ALL
  SELECT '26-74396@g.batstate-u.edu.ph' AS email, 'CommSSG' AS committee_key
  UNION ALL
  SELECT '23-71670@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key
  UNION ALL
  SELECT '23-71012@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key
  UNION ALL
  SELECT '24-74254@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key
  UNION ALL
  SELECT '24-71480@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key
  UNION ALL
  SELECT '25-77092@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key
  UNION ALL
  SELECT '24-71161@g.batstate-u.edu.ph' AS email, 'CommDRRM' AS committee_key
  UNION ALL
  SELECT '25-73335@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key
  UNION ALL
  SELECT 'myckajulia.corpuz@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key
  UNION ALL
  SELECT '24-71384@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key
  UNION ALL
  SELECT '25-78436@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key
  UNION ALL
  SELECT '25-70362@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key
  UNION ALL
  SELECT '23-74553@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key
  UNION ALL
  SELECT '25-73464@g.batstate-u.edu.ph' AS email, 'CommSDG' AS committee_key
  ) AS roster
  JOIN users u ON u.email = roster.email
ON DUPLICATE KEY UPDATE is_primary = 1;

COMMIT;
