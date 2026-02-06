CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    email VARCHAR(100)
);

INSERT INTO contacts (name, phone, email) VALUES
('Alejandro Palomo Espino', '555-0101', 'alejandro.palomo.espino@ieselcalamot.com'),
('Maria Gonzalez', '555-0102', 'maria@example.com'),
('Juan Perez', '555-0103', 'juan@example.com'),
('Lucia Fernandez', '555-0104', 'lucia@example.com'),
('Carlos Ruiz', '555-0105', 'carlos@example.com');
