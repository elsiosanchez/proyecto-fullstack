-- 002_create_publicaciones_table.sql

CREATE TABLE IF NOT EXISTS publicaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- For PostgreSQL, use: id SERIAL PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    contenido TEXT,
    autor_id INT NOT NULL,
    imagen_url VARCHAR(255),
    estado VARCHAR(50) NOT NULL DEFAULT 'borrador', -- (borrador, publicado)
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- For PostgreSQL, a trigger is needed for updated_at

    FOREIGN KEY (autor_id) REFERENCES users(id) ON DELETE CASCADE
);
