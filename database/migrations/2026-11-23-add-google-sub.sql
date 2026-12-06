-- Run this once in phpMyAdmin after selecting smart_tourist_navigator.
-- Adds the Google account identifier required by pages/google-login.php.
ALTER TABLE users
    ADD COLUMN google_sub VARCHAR(255) NULL,
    ADD UNIQUE KEY uq_users_google_sub (google_sub);
