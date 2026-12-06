-- Remove the legacy bookings feature from upgraded installations.
-- The current base schema does not create a bookings table, so this is safe
-- to run on both older databases (where it may exist) and fresh databases.
DROP TABLE IF EXISTS bookings;
