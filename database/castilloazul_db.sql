CREATE DATABASE IF NOT EXISTS castilloazul_db
  CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE castilloazul_db;

CREATE TABLE IF NOT EXISTS cotizaciones_visita (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  fecha_visita DATE NOT NULL,
  recorrido ENUM('basico', 'arquitectonico', 'completo') NOT NULL,
  adultos SMALLINT UNSIGNED NOT NULL,
  estudiantes SMALLINT UNSIGNED NOT NULL,
  transporte ENUM('sin', 'compartido', 'privado') NOT NULL,
  guia ENUM('si', 'no') NOT NULL,
  subtotal_adultos DECIMAL(10,2) UNSIGNED NOT NULL,
  subtotal_estudiantes DECIMAL(10,2) UNSIGNED NOT NULL,
  total_visitantes SMALLINT UNSIGNED NOT NULL,
  costo_transporte DECIMAL(10,2) UNSIGNED NOT NULL,
  costo_guia DECIMAL(10,2) UNSIGNED NOT NULL,
  descuento_porcentaje TINYINT UNSIGNED NOT NULL,
  importe_descuento DECIMAL(10,2) UNSIGNED NOT NULL,
  total_final DECIMAL(10,2) UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (adultos + estudiantes BETWEEN 1 AND 100)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS itinerarios_ruta (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  partida ENUM('plaza', 'central', 'campesino', 'exterminal') NOT NULL,
  circuito ENUM('corto', 'intermedio', 'completo') NOT NULL,
  paradas TINYINT UNSIGNED NOT NULL,
  medio ENUM('pie', 'particular', 'publico', 'taxi') NOT NULL,
  distancia_total DECIMAL(6,2) UNSIGNED NOT NULL,
  tiempo_desplazamiento DECIMAL(7,2) UNSIGNED NOT NULL,
  tiempo_permanencia SMALLINT UNSIGNED NOT NULL,
  tiempo_total DECIMAL(7,2) UNSIGNED NOT NULL,
  consumo_combustible DECIMAL(7,3) UNSIGNED NOT NULL,
  costo_traslado DECIMAL(10,2) UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (paradas <= 20)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS evaluaciones_turisticas (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  perfil ENUM('local', 'nacional', 'extranjero') NOT NULL,
  conservacion TINYINT UNSIGNED NOT NULL,
  atencion TINYINT UNSIGNED NOT NULL,
  autenticidad TINYINT UNSIGNED NOT NULL,
  gasto DECIMAL(10,2) UNSIGNED NOT NULL,
  buenas_practicas ENUM('si', 'no') NOT NULL,
  indice_experiencia DECIMAL(3,2) UNSIGNED NOT NULL,
  categoria ENUM('Deficiente', 'Aceptable', 'Muy bueno', 'Destacado') NOT NULL,
  factor_retencion DECIMAL(3,2) UNSIGNED NOT NULL,
  aporte_economico DECIMAL(10,2) UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  CHECK (conservacion BETWEEN 1 AND 5),
  CHECK (atencion BETWEEN 1 AND 5),
  CHECK (autenticidad BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS contactos (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nombre VARCHAR(100) NOT NULL,
  correo VARCHAR(150) NOT NULL,
  telefono VARCHAR(30) NULL,
  motivo VARCHAR(40) NOT NULL,
  tipo_visitante VARCHAR(20) NOT NULL,
  mensaje VARCHAR(1000) NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Aprovisionar castilloazul_app@localhost con la contraseña local
-- y los permisos SELECT e INSERT siguiendo README.md.
