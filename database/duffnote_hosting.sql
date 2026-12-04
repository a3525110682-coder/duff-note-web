-- Base de datos Duff-Note para HOSTING (InfinityFree u otro hosting compartido)
-- Importar en phpMyAdmin DENTRO de la base que creó el hosting (ej. if0_XXXXXXX_duffnote).
-- No contiene CREATE DATABASE ni USE porque el hosting no permite crear bases por SQL.

DROP TABLE IF EXISTS `detalle_salida`, `movimientos_inventario`, `salidas`, `marca`, `entradas`, `proveedor`, `categorias`, `cliente`, `empresa`, `tipopago`, `usuarios`, `users`, `sessions`, `cache`, `cache_locks`, `jobs`, `job_batches`, `failed_jobs`, `password_reset_tokens`, `migrations`;

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `categorias` (
  `idCategoria` int(11) NOT NULL AUTO_INCREMENT,
  `categoria` varchar(100) NOT NULL,
  `ubicacion` varchar(100) DEFAULT '',
  PRIMARY KEY (`idCategoria`),
  UNIQUE KEY `categoria` (`categoria`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `categorias` (`idCategoria`, `categoria`, `ubicacion`) VALUES
(1, 'Cerveza Artesanal e Industrial', 'Pasillo A - Refrigerador 1'),
(2, 'Destilados y Licores', 'Vitrina Principal'),
(3, 'Refrescos y Mezcladores', 'Pasillo B - Refrigerador 2'),
(4, 'Botanas y Snacks', 'Isla Central'),
(5, 'Vinos de Mesa', 'Cava Norte');

CREATE TABLE `cliente` (
  `idCliente` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) DEFAULT '',
  `documento` varchar(13) DEFAULT '',
  `direccion` varchar(100) DEFAULT '',
  `telefono` varchar(10) NOT NULL,
  `correo` varchar(50) DEFAULT '',
  PRIMARY KEY (`idCliente`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `cliente` (`idCliente`, `nombre`, `apellido`, `documento`, `direccion`, `telefono`, `correo`) VALUES
(1, 'Público', 'General', 'XAXX010101000', 'Mostrador', '0000000000', 'mostrador@duffnote.mx'),
(2, 'Roberto', 'Hernández', '', 'Col. Centro', '2381456789', 'roberto.h@mail.com'),
(3, 'Fernanda', 'Castillo', '', 'Fracc. Reforma', '2381987654', 'fer.castillo@mail.com'),
(4, 'Bar La Terraza', 'SA', 'BLT200202EE5', 'Av. Independencia 410', '2381239876', 'compras@laterraza.mx');

CREATE TABLE `empresa` (
  `idEmpresa` int(11) NOT NULL AUTO_INCREMENT,
  `rfc` varchar(18) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `slogan` varchar(60) NOT NULL,
  `logo` varchar(100) NOT NULL,
  `mensaje` varchar(50) NOT NULL,
  PRIMARY KEY (`idEmpresa`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `empresa` (`idEmpresa`, `rfc`, `nombre`, `slogan`, `logo`, `mensaje`) VALUES
(1, 'DNF260101PUE', 'Duff-Note Depósito', 'Control inteligente de bebidas y abarrotes', 'logo_duffnote.png', '¡Gracias por su preferencia!');

CREATE TABLE `proveedor` (
  `idProveedor` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) DEFAULT '',
  `documento` varchar(13) DEFAULT '',
  `direccion` varchar(100) DEFAULT '',
  `telefono` varchar(10) NOT NULL,
  `correo` varchar(50) DEFAULT '',
  PRIMARY KEY (`idProveedor`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `proveedor` (`idProveedor`, `nombre`, `apellido`, `documento`, `direccion`, `telefono`, `correo`) VALUES
(1, 'Cervecería Minerva', 'SA de CV', 'CMI080512AA1', 'Zapopan, Jalisco', '3312345678', 'ventas@minerva.mx'),
(2, 'Distribuidora del Centro', 'SRL', 'DCE120918BB2', 'Tehuacán, Puebla', '2381122334', 'pedidos@distcentro.mx'),
(3, 'Casa Herradura', 'SA de CV', 'CHE990101CC3', 'Amatitán, Jalisco', '3747480000', 'contacto@herradura.mx'),
(4, 'Embotelladora del Sur', 'SAPI', 'ESU150422DD4', 'Puebla, Puebla', '2229876543', 'surtido@embotelladorasur.mx');

CREATE TABLE `entradas` (
  `idEntrada` int(11) NOT NULL AUTO_INCREMENT,
  `codigo` varchar(20) DEFAULT NULL,
  `nomProd` varchar(100) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `fecha` date NOT NULL,
  `precioEntrada` decimal(10,2) NOT NULL,
  `precioVenta` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `idCategoria` int(11) DEFAULT NULL,
  `idProveedor` int(11) DEFAULT NULL,
  PRIMARY KEY (`idEntrada`),
  UNIQUE KEY `codigo` (`codigo`),
  CONSTRAINT `entradas_ibfk_1` FOREIGN KEY (`idCategoria`) REFERENCES `categorias` (`idCategoria`) ON DELETE SET NULL,
  CONSTRAINT `entradas_ibfk_2` FOREIGN KEY (`idProveedor`) REFERENCES `proveedor` (`idProveedor`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `entradas` (`idEntrada`, `codigo`, `nomProd`, `stock`, `fecha`, `precioEntrada`, `precioVenta`, `total`, `idCategoria`, `idProveedor`) VALUES
(1, 'ART001', 'Minerva Colonial 355ml', 96, '2026-11-30', 26.00, 38.00, 2496.00, 1, 1),
(2, 'ART002', 'Minerva Stout 355ml', 72, '2026-11-30', 28.00, 42.00, 2016.00, 1, 1),
(3, 'CER010', 'Victoria Mega 1.2L', 60, '2026-11-30', 31.00, 44.00, 1860.00, 1, 2),
(4, 'DES001', 'Tequila Herradura Reposado 700ml', 24, '2026-11-30', 540.00, 720.00, 12960.00, 2, 3),
(5, 'DES002', 'Mezcal 400 Conejos 750ml', 18, '2026-11-30', 480.00, 650.00, 8640.00, 2, 3),
(6, 'MEZ001', 'Agua Mineral Topo Chico 600ml', 140, '2026-11-30', 11.50, 18.00, 1610.00, 3, 4),
(7, 'MEZ002', 'Schweppes Agua Quina 330ml', 85, '2026-11-30', 14.00, 22.00, 1190.00, 3, 4),
(8, 'BOT001', 'Cacahuates Japoneses 200g', 65, '2026-11-30', 16.00, 25.00, 1040.00, 4, 2);

CREATE TABLE `movimientos_inventario` (
  `idMovimiento` int(11) NOT NULL AUTO_INCREMENT,
  `idProducto` int(11) NOT NULL,
  `tipo` enum('ENTRADA','SALIDA') NOT NULL,
  `cantidad` int(11) NOT NULL,
  `fecha_movimiento` timestamp NOT NULL DEFAULT current_timestamp(),
  `observacion` varchar(255) DEFAULT '',
  PRIMARY KEY (`idMovimiento`),
  CONSTRAINT `movimientos_inventario_ibfk_1` FOREIGN KEY (`idProducto`) REFERENCES `entradas` (`idEntrada`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `movimientos_inventario` (`idMovimiento`, `idProducto`, `tipo`, `cantidad`, `observacion`) VALUES
(1, 1, 'ENTRADA', 96, 'Carga inicial de inventario artesanal'),
(2, 4, 'ENTRADA', 24, 'Recepción factura #H-904');

CREATE TABLE `salidas` (
  `idSalida` int(11) NOT NULL AUTO_INCREMENT,
  `numero_salida` varchar(20) DEFAULT NULL,
  `fecha` date NOT NULL,
  `idCliente` int(11) DEFAULT NULL,
  `responsable` varchar(100) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `monto_recibido` decimal(10,2) DEFAULT 0.00,
  `cambio` decimal(10,2) DEFAULT 0.00,
  `estado` varchar(20) DEFAULT 'Pagado',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `metodo_pago` varchar(20) DEFAULT 'Efectivo',
  `referencia` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`idSalida`),
  UNIQUE KEY `numero_salida` (`numero_salida`),
  CONSTRAINT `salidas_ibfk_1` FOREIGN KEY (`idCliente`) REFERENCES `cliente` (`idCliente`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `detalle_salida` (
  `idDetalle` int(11) NOT NULL AUTO_INCREMENT,
  `idSalida` int(11) NOT NULL,
  `idProducto` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `importe` decimal(10,2) NOT NULL,
  PRIMARY KEY (`idDetalle`),
  CONSTRAINT `detalle_salida_ibfk_1` FOREIGN KEY (`idSalida`) REFERENCES `salidas` (`idSalida`) ON DELETE CASCADE,
  CONSTRAINT `detalle_salida_ibfk_2` FOREIGN KEY (`idProducto`) REFERENCES `entradas` (`idEntrada`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE `tipopago` (
  `idTipoPago` int(11) NOT NULL AUTO_INCREMENT,
  `clave` varchar(10) NOT NULL,
  `nombre` varchar(20) NOT NULL,
  PRIMARY KEY (`idTipoPago`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `tipopago` (`idTipoPago`, `clave`, `nombre`) VALUES
(1, 'EF', 'Efectivo'),
(2, 'TC', 'Tarjeta Crédito'),
(3, 'TD', 'Tarjeta Débito'),
(4, 'TR', 'Transferencia');

CREATE TABLE `usuarios` (
  `idUsuario` int(11) NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) NOT NULL,
  `apellido` varchar(50) DEFAULT '',
  `correo` varchar(50) DEFAULT '',
  `tipoUsuario` varchar(20) NOT NULL,
  `usuario` varchar(25) NOT NULL,
  `password` varchar(255) NOT NULL,
  `activo` tinyint(1) DEFAULT 1,
  PRIMARY KEY (`idUsuario`),
  UNIQUE KEY `usuario` (`usuario`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Usuarios de prueba (contraseñas cifradas con Bcrypt, compatibles con Laravel Hash::check):
-- Usuario: profesor  | Contraseña: Profesor2026*  | Rol: Administrador  (cuenta para revisión)
-- Usuario: admin     | Contraseña: DuffNote2026*  | Rol: Administrador
-- Usuario: cajero1   | Contraseña: Caja2026*      | Rol: Cajero
-- Usuario: almacen1  | Contraseña: Almacen2026*   | Rol: Almacenista
-- También se puede iniciar sesión con el correo en lugar del usuario.
INSERT INTO `usuarios` (`idUsuario`, `nombre`, `apellido`, `correo`, `tipoUsuario`, `usuario`, `password`, `activo`) VALUES
(1, 'Administrador', 'General', 'admin@duffnote.mx', 'Administrador', 'admin', '$2y$12$AEAIvjNvTjhlz4jtm7sjWe.XmUdx7TF0p9EvYIHF.TtxBjhkVgZP.', 1),
(2, 'Valeria', 'Mendoza', 'caja@duffnote.mx', 'Cajero', 'cajero1', '$2y$12$zXlWnHJsjP/uXwgHk5itqewdF9u3rGc2EG8kOhLhP78bAtR5U9RjS', 1),
(3, 'Diego', 'Navarro', 'almacen@duffnote.mx', 'Almacenista', 'almacen1', '$2y$12$qQiKX/EeQtn8o58XiOfML.pa65ijIydruQvIZ5exe7pOBU2X2Gpky', 1),
(4, 'Profesor', 'Revisor', 'profesor@duffnote.mx', 'Administrador', 'profesor', '$2y$12$w3GNxyVZibf.z3MILdIyuON4bR/laYUiF0oP0Qsa11jesTOIo98E2', 1);
