-- 003_create_tickets_table.sql

CREATE TABLE IF NOT EXISTS tickets (
    id INT AUTO_INCREMENT PRIMARY KEY,
    -- For PostgreSQL, use: id SERIAL PRIMARY KEY,
    titulo VARCHAR(255) NOT NULL,
    descripcion TEXT NOT NULL,
    usuario_id INT NOT NULL,
    prioridad VARCHAR(50) NOT NULL DEFAULT 'baja', -- (baja, media, alta)
    estado VARCHAR(50) NOT NULL DEFAULT 'abierto', -- (abierto, en_proceso, cerrado)
    categoria VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    -- For PostgreSQL, a trigger is needed for updated_at

    FOREIGN KEY (usuario_id) REFERENCES users(id) ON DELETE CASCADE
);
