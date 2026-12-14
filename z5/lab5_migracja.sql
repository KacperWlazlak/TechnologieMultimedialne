USE z5;
ALTER TABLE goscieportalu
    ADD COLUMN event_type ENUM('visit','login_ok','login_failed') NOT NULL DEFAULT 'visit',
    ADD COLUMN login_name VARCHAR(20) NULL DEFAULT NULL;
-- CREATE TABLE LIKE nie kopiuje kluczy obcych:
ALTER TABLE user_avatars ADD CONSTRAINT fk_z5_avatar_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE;
