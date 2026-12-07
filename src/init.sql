CREATE TABLE IF NOT EXISTS alumnos (
    id SERIAL PRIMARY KEY,
    nombre VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL
);

INSERT INTO alumnos (nombre, email) VALUES
('Ana López', 'ana@example.com'),
('Luis García', 'luis@example.com'),
('Marta Ruiz', 'marta@example.com');
