
CREATE DATABASE upstore2;
USE upstore2;

-- 1. Tabla de Usuarios

CREATE TABLE usuarios(
    id INT PRIMARY KEY AUTO_INCREMENT, 
    nombre_completo VARCHAR(50), 
    email VARCHAR(50) UNIQUE,
    contraseña VARCHAR(255),
    rol VARCHAR(10),
    foto VARCHAR(255) DEFAULT NULL
);



-- 2. Tabla de Proveedores
CREATE TABLE proveedores (
    id INT AUTO_INCREMENT PRIMARY KEY,
    empresa VARCHAR(100) NOT NULL,
    contacto VARCHAR(100),
    telefono VARCHAR(20),
    email VARCHAR(100)
);

INSERT INTO proveedores (empresa, contacto) VALUES ('Proveedor General', 'Sin contacto');

-- 3. Tabla de Productos

CREATE TABLE productos (
    id INT AUTO_INCREMENT PRIMARY KEY,
    codigo VARCHAR(50) NOT NULL UNIQUE,
    nombre VARCHAR(100) NOT NULL,
    descripcion TEXT,
    precio_compra DECIMAL(10, 2) NOT NULL DEFAULT 0.00, 
    precio DECIMAL(10, 2) NOT NULL,
    imagen VARCHAR(255), 
    activo TINYINT(1) DEFAULT 1
);

-- 4. Tabla de Existencias
CREATE TABLE existencias (
    id INT AUTO_INCREMENT PRIMARY KEY,
    producto_id INT NOT NULL,
    cantidad INT DEFAULT 0,
    FOREIGN KEY (producto_id) REFERENCES productos(id) ON DELETE CASCADE
);

-- 5. Tabla de Ventas 

CREATE TABLE ventas (
    id INT AUTO_INCREMENT PRIMARY KEY,
    folio VARCHAR(20) UNIQUE,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    total DECIMAL(10, 2) NOT NULL,
    usuario_id INT NOT NULL,
    estado ENUM('COMPLETADA', 'DEVOLUCION', 'PARCIAL') DEFAULT 'COMPLETADA',
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- 6. Tabla de Detalle de Ventas

CREATE TABLE ventas_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    producto_id INT NOT NULL, 
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10, 2) NOT NULL,
    importe DECIMAL(10, 2) NOT NULL,
    cantidad_devuelta INT DEFAULT 0,
    FOREIGN KEY (venta_id) REFERENCES ventas(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- 7. Tabla de Compras 
CREATE TABLE compras (
    id INT AUTO_INCREMENT PRIMARY KEY,
    folio VARCHAR(20) UNIQUE,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    proveedor_id INT NOT NULL,
    usuario_id INT NOT NULL,
    total_compra DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (proveedor_id) REFERENCES proveedores(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- 8. Tabla de Detalle de Compras
CREATE TABLE compras_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    compra_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    costo_unitario DECIMAL(10, 2) NOT NULL,
    importe DECIMAL(10, 2) NOT NULL,
    FOREIGN KEY (compra_id) REFERENCES compras(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- 9. Tabla de Devoluciones 
CREATE TABLE devoluciones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    venta_id INT NOT NULL,
    fecha DATETIME DEFAULT CURRENT_TIMESTAMP,
    usuario_id INT NOT NULL,
    total_devuelto DECIMAL(10,2),
    FOREIGN KEY (venta_id) REFERENCES ventas(id),
    FOREIGN KEY (usuario_id) REFERENCES usuarios(id)
);

-- 10. Tabla de Detalle de Devoluciones
CREATE TABLE devoluciones_detalle (
    id INT AUTO_INCREMENT PRIMARY KEY,
    devolucion_id INT NOT NULL,
    producto_id INT NOT NULL,
    cantidad INT NOT NULL,
    precio_unitario DECIMAL(10,2) NOT NULL,
    importe DECIMAL(10,2) NOT NULL,
    FOREIGN KEY (devolucion_id) REFERENCES devoluciones(id),
    FOREIGN KEY (producto_id) REFERENCES productos(id)
);

-- Mostrar tablas para verificar
SHOW TABLES;
