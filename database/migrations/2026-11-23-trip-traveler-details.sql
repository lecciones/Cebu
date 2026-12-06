-- Run once in phpMyAdmin after selecting smart_tourist_navigator.
-- Adds traveler and preference fields to existing trip plans without deleting data.
ALTER TABLE trip_plans
    ADD COLUMN traveler_name VARCHAR(120) NULL AFTER description,
    ADD COLUMN traveler_email VARCHAR(190) NULL AFTER traveler_name,
    ADD COLUMN traveler_phone VARCHAR(40) NULL AFTER traveler_email,
    ADD COLUMN home_city VARCHAR(150) NULL AFTER traveler_phone,
    ADD COLUMN starting_point VARCHAR(255) NULL AFTER home_city,
    ADD COLUMN special_requests TEXT NULL AFTER starting_point,
    ADD COLUMN traveler_count TINYINT UNSIGNED NOT NULL DEFAULT 1 AFTER special_requests,
    ADD COLUMN budget_per_person VARCHAR(60) NULL AFTER traveler_count,
    ADD COLUMN travel_style VARCHAR(100) NULL AFTER budget_per_person,
    ADD COLUMN transport_preference VARCHAR(100) NULL AFTER travel_style,
    ADD COLUMN travel_pace VARCHAR(50) NULL AFTER transport_preference,
    ADD COLUMN interests VARCHAR(500) NULL AFTER travel_pace;
