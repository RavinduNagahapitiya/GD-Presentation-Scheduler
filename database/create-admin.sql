USE gd_presentation_scheduler;

-- Creates or updates the requested administrator account.
-- The password is stored as a PHP password_hash() hash, not as plain text.
INSERT INTO admins (name, email, password_hash, created_at)
VALUES (
    'Ravindu',
    'ravindu@123',
    '$2y$12$OZwZfDoXZl447ZnEUoPLy.uA0Y88gGXeDA6KlYd50BwQeaLDO2Kfe',
    NOW()
)
ON DUPLICATE KEY UPDATE
    name = VALUES(name),
    password_hash = VALUES(password_hash);
