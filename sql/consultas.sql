SELECT * FROM empleado;
SELECT * FROM habitaciones;

CREATE TABLE huespedes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(255) NOT NULL,
    tipo_documento VARCHAR(50) NOT NULL,
    numero_documento VARCHAR(50) NOT NULL,
    telefono VARCHAR(50) NOT NULL,
    ciudad VARCHAR(100) NOT NULL,
    contacto_emergencia VARCHAR(255),
    telefono_contacto VARCHAR(50),
    observaciones TEXT
);

CREATE TABLE horarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empleado VARCHAR(100),
    dias VARCHAR(255),
    hora_inicio TIME,
    hora_fin TIME,
    observaciones TEXT
);


CREATE TABLE notificaciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    usuario VARCHAR(50),
    mensaje TEXT,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP
);