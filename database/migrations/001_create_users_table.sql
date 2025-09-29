-- 001_create_users_table.sql
-- This script is compatible with both PostgreSQL and MySQL.

CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- For PostgreSQL, use: id SERIAL PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    rol VARCHAR(50) NOT NULL DEFAULT 'usuario', -- (admin, editor, usuario)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    -- For PostgreSQL, created_at and updated_at are handled by triggers or default values.
);

-- Note for PostgreSQL:
-- The AUTO_INCREMENT keyword is MySQL-specific.
-- For PostgreSQL, the column definition `id SERIAL PRIMARY KEY` is used instead.
-- Also, `ON UPDATE CURRENT_TIMESTAMP` is not available in PostgreSQL.
-- A trigger would be needed for automatic `updated_at` functionality in PostgreSQL.
/*
-- Example for PostgreSQL to handle updated_at:
CREATE OR REPLACE FUNCTION update_updated_at_column()
RETURNS TRIGGER AS $$
BEGIN
   NEW.updated_at = now();
   RETURN NEW;
END;
$$ language 'plpgsql';

CREATE TRIGGER update_users_updated_at
BEFORE UPDATE ON users
FOR EACH ROW
EXECUTE PROCEDURE update_updated_at_column();
*/
