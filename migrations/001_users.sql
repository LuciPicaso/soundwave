-- Existing accounts have no verified profile. Only new accounts can sign in.
ALTER TABLE users
    ADD COLUMN login VARCHAR(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NULL,
    ADD COLUMN full_name VARCHAR(150) NULL,
    ADD COLUMN email VARCHAR(254) NULL,
    ADD UNIQUE KEY uq_users_login (login),
    ADD CONSTRAINT chk_user_profile CHECK (
        (login IS NULL AND full_name IS NULL AND email IS NULL)
        OR (login IS NOT NULL AND full_name IS NOT NULL AND email IS NOT NULL
            AND CHAR_LENGTH(TRIM(login)) >= 3 AND CHAR_LENGTH(TRIM(full_name)) > 0
            AND CHAR_LENGTH(TRIM(email)) > 0)
    );
