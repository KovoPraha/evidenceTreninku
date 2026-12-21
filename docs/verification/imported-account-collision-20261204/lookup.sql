-- MariaDB. Set @case_email privately in this connection before running the file.
-- Set @case_account to the reported public account ID. Both inputs are required.
-- Run on a fresh connection to the intended KIS database.
START TRANSACTION WITH CONSISTENT SNAPSHOT, READ ONLY;
SET @lookup = NULLIF(LOWER(TRIM(@case_email)), '');

SELECT u.id AS reported_account_id,
       LOWER(TRIM(u.email)) = @lookup AS matches_reported_address
FROM verejni_uzivatele u WHERE u.id = @case_account;

SELECT u.id AS public_id, u.aktivni, u.email_overeno, u.trener_id, u.registrovan,
       LOWER(u.email) = @lookup AS matches_original_invite_check,
       et.state AS trust_state, et.source AS trust_source,
       BINARY et.email_hash = BINARY SHA2(LOWER(TRIM(u.email)), 256) AS trust_matches_current_email,
       EXISTS (SELECT 1 FROM kis_person_contacts c WHERE c.account_id = u.id
               AND c.account_state = 'disabled_reset_required') AS original_disabled_import,
       EXISTS (SELECT 1 FROM public_account_activation_events e WHERE e.account_id = u.id
               AND e.action IN ('email_verified_password_set','legacy_first_password','password_reset')) AS prior_password_event,
       r.sportovec_id, s.jmeno, s.prijmeni, r.relation_role, r.status, r.source,
       r.valid_from, r.valid_to
FROM verejni_uzivatele u
LEFT JOIN existing_email_trust et ON et.account_id = u.id
LEFT JOIN account_person_roles r ON r.account_id = u.id
LEFT JOIN sportovci s ON s.id = r.sportovec_id
WHERE LOWER(TRIM(u.email)) = @lookup AND @case_account > 0
ORDER BY u.id, r.sportovec_id, r.id;

SELECT t.id AS staff_id, t.jmeno AS staff_name, t.aktivni, t.technical_email,
       LOWER(t.email) = @lookup AS matches_original_invite_check,
       u.id AS explicitly_linked_public_id, u.aktivni AS linked_public_active,
       u.email_overeno AS linked_public_email_verified, r.sportovec_id,
       s.jmeno, s.prijmeni, r.relation_role, r.status, r.valid_from, r.valid_to
FROM treneri t
LEFT JOIN verejni_uzivatele u ON u.trener_id = t.id
LEFT JOIN account_person_roles r ON r.account_id = u.id
LEFT JOIN sportovci s ON s.id = r.sportovec_id
WHERE LOWER(TRIM(t.email)) = @lookup AND @case_account > 0
ORDER BY t.id, u.id, r.id;

SELECT s.id AS person_id, s.jmeno, s.prijmeni, ca.id AS athlete_access_id, ca.active,
       atc.state AS athlete_email_trust,
       BINARY atc.email_hash = BINARY SHA2(LOWER(TRIM(s.email)), 256) AS trust_matches_current_email
FROM sportovci s
LEFT JOIN child_access_accounts ca ON ca.sportovec_id = s.id
LEFT JOIN athlete_email_trust atc ON atc.sportovec_id = s.id AND atc.access_account_id = ca.id
WHERE LOWER(TRIM(s.email)) = @lookup AND @case_account > 0
ORDER BY s.id, ca.id;
ROLLBACK;
