-- =====================================================
-- SISTEMA DE EVALUACION 180 - UECR
-- Esquema del modulo
-- =====================================================

CREATE TABLE IF NOT EXISTS `eval180_admins` (
    `serial_admin` INT AUTO_INCREMENT PRIMARY KEY,
    `usuario` VARCHAR(50) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `nombre_completo` VARCHAR(200) NOT NULL,
    `email` VARCHAR(120) NOT NULL,
    `rol` ENUM('SUPERADMIN', 'ADMIN', 'REVISOR') NOT NULL DEFAULT 'ADMIN',
    `activo` CHAR(2) NOT NULL DEFAULT 'SI',
    `ultimo_acceso` DATETIME NULL,
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_areas` (
    `codigo_area` VARCHAR(40) PRIMARY KEY,
    `nombre_area` VARCHAR(120) NOT NULL,
    `descripcion_area` TEXT NULL,
    `orden_area` INT NOT NULL DEFAULT 1,
    `activo_area` CHAR(2) NOT NULL DEFAULT 'SI'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_periodos` (
    `serial_cfg` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NOT NULL UNIQUE,
    `fecha_inicio_autoevaluacion` DATETIME NULL,
    `fecha_fin_autoevaluacion` DATETIME NULL,
    `fecha_inicio_supervisor` DATETIME NULL,
    `fecha_fin_supervisor` DATETIME NULL,
    `estado_cfg` ENUM('BORRADOR', 'ACTIVO', 'CERRADO') NOT NULL DEFAULT 'BORRADOR',
    `observacion_cfg` TEXT NULL,
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_eval180_periodo (`serial_per`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_escalas` (
    `serial_esc` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NOT NULL,
    `valor_esc` DECIMAL(10,4) NOT NULL,
    `etiqueta_esc` VARCHAR(120) NOT NULL,
    `descripcion_esc` VARCHAR(255) NULL,
    `orden_esc` INT NOT NULL DEFAULT 1,
    `activo_esc` CHAR(2) NOT NULL DEFAULT 'SI',
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_eval180_escala_periodo_valor (`serial_per`, `valor_esc`),
    UNIQUE KEY uk_eval180_escala_periodo_orden (`serial_per`, `orden_esc`),
    INDEX idx_eval180_escala_periodo (`serial_per`, `activo_esc`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_clasificaciones` (
    `serial_cla` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NOT NULL,
    `serial_epl` INT NOT NULL,
    `codigo_area` VARCHAR(40) NOT NULL,
    `es_docente` CHAR(2) NOT NULL DEFAULT 'NO',
    `fuente_sugerida` VARCHAR(60) NULL,
    `observacion` TEXT NULL,
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_eval180_clasificacion (`serial_per`, `serial_epl`),
    INDEX idx_eval180_clasificacion_area (`serial_per`, `codigo_area`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_asignaciones` (
    `serial_asi` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NOT NULL,
    `serial_epl_superior` INT NOT NULL,
    `serial_epl_subordinado` INT NOT NULL,
    `observacion_asi` TEXT NULL,
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_eval180_supervision (`serial_per`, `serial_epl_subordinado`),
    INDEX idx_eval180_superior (`serial_per`, `serial_epl_superior`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_dimensiones` (
    `serial_dim` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NOT NULL,
    `codigo_area` VARCHAR(40) NOT NULL,
    `nombre_dim` VARCHAR(150) NOT NULL,
    `peso_dim` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `orden_dim` INT NOT NULL DEFAULT 1,
    `activo_dim` CHAR(2) NOT NULL DEFAULT 'SI',
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_eval180_dim_area (`serial_per`, `codigo_area`, `orden_dim`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_preguntas` (
    `serial_pre` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NOT NULL,
    `codigo_area` VARCHAR(40) NOT NULL,
    `serial_dim` INT NOT NULL,
    `enunciado_pre` TEXT NOT NULL,
    `rol_aplica` ENUM('AMBOS', 'AUTO', 'SUPERIOR') NOT NULL DEFAULT 'AMBOS',
    `orden_pre` INT NOT NULL DEFAULT 1,
    `activo_pre` CHAR(2) NOT NULL DEFAULT 'SI',
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_eval180_pregunta_dim (`serial_dim`, `orden_pre`),
    CONSTRAINT fk_eval180_pregunta_dimension
        FOREIGN KEY (`serial_dim`) REFERENCES `eval180_dimensiones`(`serial_dim`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_evaluaciones` (
    `serial_eva` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NOT NULL,
    `serial_epl_evaluado` INT NOT NULL,
    `serial_epl_evaluador` INT NOT NULL,
    `tipo_eva` ENUM('AUTO', 'SUPERIOR') NOT NULL,
    `codigo_area` VARCHAR(40) NOT NULL,
    `estado_eva` ENUM('BORRADOR', 'ENVIADA') NOT NULL DEFAULT 'BORRADOR',
    `puntaje_final` DECIMAL(10,4) NULL,
    `puntaje_normalizado` DECIMAL(7,3) NULL,
    `observacion_general` TEXT NULL,
    `fecha_inicio` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_envio` DATETIME NULL,
    UNIQUE KEY uk_eval180_evaluacion (`serial_per`, `serial_epl_evaluado`, `serial_epl_evaluador`, `tipo_eva`),
    INDEX idx_eval180_eva_tipo (`serial_per`, `tipo_eva`, `estado_eva`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_respuestas` (
    `serial_res` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_eva` INT NOT NULL,
    `serial_pre` INT NOT NULL,
    `puntaje` DECIMAL(10,4) NOT NULL,
    `comentario` TEXT NULL,
    `fecha_creacion` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    `fecha_actualizacion` DATETIME NULL DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uk_eval180_respuesta (`serial_eva`, `serial_pre`),
    CONSTRAINT fk_eval180_respuesta_evaluacion
        FOREIGN KEY (`serial_eva`) REFERENCES `eval180_evaluaciones`(`serial_eva`)
        ON DELETE CASCADE,
    CONSTRAINT fk_eval180_respuesta_pregunta
        FOREIGN KEY (`serial_pre`) REFERENCES `eval180_preguntas`(`serial_pre`)
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE IF NOT EXISTS `eval180_log` (
    `serial_log` INT AUTO_INCREMENT PRIMARY KEY,
    `serial_per` INT NULL,
    `serial_epl` INT NULL,
    `serial_admin` INT NULL,
    `accion` VARCHAR(100) NOT NULL,
    `detalle` TEXT NULL,
    `ip_address` VARCHAR(45) NULL,
    `fecha` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_eval180_log_periodo (`serial_per`),
    INDEX idx_eval180_log_fecha (`fecha`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
