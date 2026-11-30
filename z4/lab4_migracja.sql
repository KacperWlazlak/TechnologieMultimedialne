-- Wykonaj RAZ w istniejącej bazie z4. Nie usuwa danych.
USE z4;
ALTER TABLE domeny
    ADD COLUMN last_checked BIGINT NOT NULL DEFAULT 0,
    ADD COLUMN last_status TINYINT NULL DEFAULT NULL,
    ADD COLUMN last_error VARCHAR(255) NOT NULL DEFAULT '';
ALTER TABLE users ADD COLUMN worker BOOLEAN NOT NULL DEFAULT FALSE;
