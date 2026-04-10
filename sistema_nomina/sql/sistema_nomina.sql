CREATE DATABASE sistema_nomina;
USE sistema_nomina;

CREATE TABLE empleados (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nombre VARCHAR(50) NOT NULL,
    apellido VARCHAR(50) NOT NULL,
    fecha_ingreso DATE NOT NULL,
    departamento VARCHAR(50) NOT NULL
);

CREATE TABLE salarios (
    id INT AUTO_INCREMENT PRIMARY KEY,
    anio INT NOT NULL,
    mes INT NOT NULL,
    id_empleado INT NOT NULL,
    salario_reportado DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (id_empleado) REFERENCES empleados(id)
);

INSERT INTO empleados (nombre, apellido, fecha_ingreso, departamento) VALUES
('Carlos', 'Ramirez', '2024-01-15', 'Recursos Humanos'),
('Ana', 'Lopez', '2023-06-10', 'Finanzas'),
('Luis', 'Mora', '2022-03-20', 'Tecnologia'),
('Mariana', 'Vargas', '2021-11-05', 'Ventas'),
('Jorge', 'Castro', '2020-08-12', 'Mercadeo'),
('Sofia', 'Hernandez', '2024-05-01', 'Contabilidad'),
('Daniel', 'Rojas', '2023-09-18', 'Soporte'),
('Valeria', 'Jimenez', '2022-07-22', 'Gerencia'),
('Andres', 'Salas', '2021-02-14', 'Operaciones'),
('Fernanda', 'Cruz', '2024-02-28', 'Logistica');

INSERT INTO salarios (anio, mes, id_empleado, salario_reportado) VALUES
(2025, 1, 1, 550000),
(2025, 2, 1, 550000),
(2025, 3, 1, 550000),
(2025, 4, 1, 550000),
(2025, 5, 1, 550000),
(2025, 6, 1, 550000),

(2025, 1, 2, 650000),
(2025, 2, 2, 650000),
(2025, 3, 2, 650000),
(2025, 4, 2, 650000),
(2025, 5, 2, 650000),
(2025, 6, 2, 650000),

(2025, 1, 3, 700000),
(2025, 2, 3, 700000),
(2025, 3, 3, 700000),
(2025, 4, 3, 700000),
(2025, 5, 3, 700000),
(2025, 6, 3, 700000),

(2025, 1, 4, 600000),
(2025, 2, 4, 600000),
(2025, 3, 4, 600000),
(2025, 4, 4, 600000),
(2025, 5, 4, 600000),
(2025, 6, 4, 600000),

(2025, 1, 5, 720000),
(2025, 2, 5, 720000),
(2025, 3, 5, 720000),
(2025, 4, 5, 720000),
(2025, 5, 5, 720000),
(2025, 6, 5, 720000),

(2025, 1, 6, 500000),
(2025, 2, 6, 500000),
(2025, 3, 6, 500000),
(2025, 4, 6, 500000),
(2025, 5, 6, 500000),
(2025, 6, 6, 500000),

(2025, 1, 7, 580000),
(2025, 2, 7, 580000),
(2025, 3, 7, 580000),
(2025, 4, 7, 580000),
(2025, 5, 7, 580000),
(2025, 6, 7, 580000),

(2025, 1, 8, 800000),
(2025, 2, 8, 800000),
(2025, 3, 8, 800000),
(2025, 4, 8, 800000),
(2025, 5, 8, 800000),
(2025, 6, 8, 800000),

(2025, 1, 9, 620000),
(2025, 2, 9, 620000),
(2025, 3, 9, 620000),
(2025, 4, 9, 620000),
(2025, 5, 9, 620000),
(2025, 6, 9, 620000),

(2025, 1, 10, 540000),
(2025, 2, 10, 540000),
(2025, 3, 10, 540000),
(2025, 4, 10, 540000),
(2025, 5, 10, 540000),
(2025, 6, 10, 540000);