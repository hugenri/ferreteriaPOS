-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jun 27, 2026 at 11:06 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `hugronmi_tlapaleriaescobedo`
--

-- --------------------------------------------------------

--
-- Table structure for table `cajas`
--

CREATE TABLE `cajas` (
  `id_caja` int NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `ubicacion` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci,
  `estado` enum('activa','inactiva','mantenimiento') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'activa',
  `fecha_registro` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `ultima_modificacion` datetime DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `cajas`
--

INSERT INTO `cajas` (`id_caja`, `nombre`, `ubicacion`, `descripcion`, `estado`, `fecha_registro`, `ultima_modificacion`) VALUES
(1, 'Caja 01', 'Mostrador principal', 'Caja asignada para ventas diarias', 'activa', '2025-02-12 17:15:12', '2026-02-07 20:16:45'),
(2, 'Caja 2', 'Mostrador', 'Caja de ventas en tlapalería', 'activa', '2025-02-12 17:27:57', '2026-01-15 13:22:13'),
(218, 'Caja principal', 'Mostrador de ventas', 'Caja destinada a la atención de clientes, cobro de productos, facturación y manejo de efectivo', 'inactiva', '2026-02-06 13:20:24', '2026-04-20 18:53:33');

-- --------------------------------------------------------

--
-- Table structure for table `caja_control`
--

CREATE TABLE `caja_control` (
  `id_control` int NOT NULL,
  `id_caja` int DEFAULT NULL,
  `id_usuario` int DEFAULT NULL,
  `fecha_apertura` datetime NOT NULL,
  `monto_apertura` decimal(10,2) NOT NULL,
  `fecha_cierre` datetime DEFAULT NULL,
  `monto_cierre` decimal(10,2) DEFAULT NULL,
  `monto_sistema` decimal(10,2) DEFAULT NULL,
  `diferencia` decimal(10,2) DEFAULT NULL,
  `estado` enum('abierta','cerrada') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'abierta',
  `observaciones` text CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `caja_control`
--

INSERT INTO `caja_control` (`id_control`, `id_caja`, `id_usuario`, `fecha_apertura`, `monto_apertura`, `fecha_cierre`, `monto_cierre`, `monto_sistema`, `diferencia`, `estado`, `observaciones`) VALUES
(50, 1, 2, '2026-01-15 15:58:00', '4000.00', '2026-01-17 12:17:06', '5102.00', '5102.00', '0.00', 'cerrada', 'Caja cerrada por administrador'),
(51, 1, 2, '2026-02-06 17:03:45', '1000.00', '2026-02-06 17:04:16', '1000.00', '1000.00', '0.00', 'cerrada', 'Caja cerrada por administrador'),
(52, 1, 2, '2026-02-06 17:07:34', '2000.00', '2026-02-07 13:46:27', '2195.50', '2195.50', '0.00', 'cerrada', 'Cierre sin incidencias'),
(53, 1, 2, '2026-02-09 13:59:14', '3000.00', '2026-02-09 14:12:27', '3502.00', '3502.00', '0.00', 'cerrada', 'Caja cerrada por ventas'),
(54, 1, 2, '2026-02-09 14:23:29', '2000.00', '2026-02-09 14:27:48', '2522.00', '2522.00', '0.00', 'cerrada', 'Cierre sin incidencias'),
(55, 1, 2, '2026-03-26 20:04:01', '6000.00', '2026-03-27 14:57:45', '6000.00', '6000.00', '0.00', 'cerrada', 'Caja cerrada por administrador'),
(56, 1, 2, '2026-03-31 12:35:16', '6000.00', '2026-03-31 12:38:23', '6000.00', '6000.00', '0.00', 'cerrada', 'Caja cerrada por administrador'),
(57, 1, 2, '2026-04-20 16:31:39', '5000.00', '2026-04-20 18:52:18', '5916.00', '5916.00', '0.00', 'cerrada', 'Caja cerrada por ventas');

-- --------------------------------------------------------

--
-- Table structure for table `caja_movimientos`
--

CREATE TABLE `caja_movimientos` (
  `id_movimiento` int NOT NULL,
  `id_control` int NOT NULL,
  `id_usuario` int NOT NULL,
  `tipo_movimiento` enum('ingreso','egreso') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `monto` decimal(10,2) NOT NULL,
  `concepto` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha_movimiento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_venta` int DEFAULT NULL,
  `referencia` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `caja_movimientos`
--

INSERT INTO `caja_movimientos` (`id_movimiento`, `id_control`, `id_usuario`, `tipo_movimiento`, `monto`, `concepto`, `fecha_movimiento`, `id_venta`, `referencia`) VALUES
(216, 50, 2, 'ingreso', '464.00', 'Venta de productos', '2026-01-07 16:00:40', 373, 'Pago en efectivo'),
(217, 50, 2, 'ingreso', '638.00', 'Venta de productos', '2026-01-07 16:01:45', 374, 'Pago en efectivo'),
(218, 52, 2, 'egreso', '500.50', 'Pago de servicios', '2026-02-06 17:51:46', NULL, 'Factura No 123987'),
(222, 52, 2, 'ingreso', '232.00', 'Venta de productos', '2026-02-07 12:11:34', 378, 'Pago en efectivo'),
(223, 52, 2, 'ingreso', '464.00', 'Venta de productos', '2026-02-07 12:20:04', 379, 'Pago en efectivo'),
(224, 53, 2, 'egreso', '600.00', 'Pago de servicio de energía eléctrica', '2026-02-09 14:05:01', NULL, 'Recibo CFE Febrero'),
(225, 53, 2, 'ingreso', '464.00', 'Venta de productos', '2026-02-09 14:06:43', 380, 'Pago en efectivo'),
(226, 53, 2, 'ingreso', '638.00', 'Venta de productos', '2026-02-09 14:07:42', 381, 'Pago en efectivo'),
(227, 54, 2, 'ingreso', '232.00', 'Venta de productos', '2026-02-09 14:24:29', 382, 'Pago en efectivo'),
(228, 54, 2, 'ingreso', '290.00', 'Venta de productos', '2026-02-09 14:25:03', 383, 'Pago en efectivo'),
(229, 57, 2, 'ingreso', '313.00', 'Venta de productos', '2026-04-20 16:33:36', 384, 'Pago en efectivo'),
(230, 57, 2, 'ingreso', '603.00', 'Venta de productos', '2026-04-20 17:54:01', 385, 'Pago en efectivo');

-- --------------------------------------------------------

--
-- Table structure for table `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int NOT NULL,
  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci,
  `imagen` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `nombre`, `descripcion`, `imagen`) VALUES
(1, 'Herramientas Manuales', 'Una amplia gama de herramientas manuales para proyectos de bricolaje y trabajos profesionales, incluyendo martillos, destornilladores y alicates.', 'imagen_1725312152.jpg'),
(2, 'Plomería', 'Artículos y suministros variados para el mantenimiento y reparación de sistemas de plomería, incluyendo tubos, mangueras,  grifos, conexiones y accesorios para baño. ', 'imagen_1725312052.jpg'),
(3, 'Pinturas y Recubrimientos', 'Productos para la pintura y el acabado de superficies, incluyendo pinturas, barnices y recubrimientos protectores.', 'imagen_1725312379.jpg'),
(4, 'Electricidad', 'Amplia variedad de productos  para la instalación, mantenimiento y reparación de sistemas eléctricos e iluminación. Esto abarca desde cables y conectores.', 'imagen_1725312552.jpg'),
(5, 'Seguridad y Protección', 'Equipos y productos diseñados para garantizar la seguridad y protección, como alarmas, cámaras de seguridad y equipos de protección personal.', 'imagen_1725312300.jpg'),
(6, 'Herramientas Eléctricas', 'Herramientas que funcionan con electricidad para facilitar tareas y trabajos, como taladros, sierras y lijadoras eléctricas.', 'imagen_1728742352.jpg'),
(7, 'Adhesivos y Selladores', 'Productos para pegar, unir y sellar materiales, incluyendo pegamentos, masillas y cintas adhesivas.', 'imagen_1725312336.jpg'),
(8, 'Accesorios para Herramientas', 'Complementos y partes adicionales para herramientas, como brocas, discos de corte y baterías de repuesto.', 'imagen_1729312352.jpg'),
(9, 'Iluminación', 'Productos para la iluminación de interiores y exteriores, como bombillas, lámparas y focos.', 'imagen_1525312352.jpg'),
(11, 'Construcción', 'Materiales y herramientas para la construcción, incluyendo cemento, ladrillos, varilla y mezcladoras.', 'imagen_1725315010.jpg'),
(56, 'Herramientas y materiales para pintar', 'Todos los suministros necesarios para pintar, desde pinceles y rodillos hasta bandejas y cintas de pintor.', 'imagen_1770321240.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `clientes`
--

CREATE TABLE `clientes` (
  `idCliente` int NOT NULL,
  `nombre` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `apellidoPaterno` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `apellidoMaterno` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `rfc` varchar(13) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `calle` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `numero` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `colonia` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `municipio` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `estado` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `cp` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `telefono` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `perfil` varchar(8) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT 'cliente',
  `activo` tinyint(1) NOT NULL DEFAULT '0'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `clientes`
--

INSERT INTO `clientes` (`idCliente`, `nombre`, `apellidoPaterno`, `apellidoMaterno`, `rfc`, `calle`, `numero`, `colonia`, `municipio`, `estado`, `cp`, `telefono`, `email`, `created_at`, `perfil`, `activo`) VALUES
(1, 'Público', 'General', '', '', '', '', '', '', '', '', '', '', '2026-01-15 19:11:31', 'cliente', 0),
(2, 'Carlos', 'García', 'Hernández', 'GAHC750303ZZZ', 'Av. insurgentes', '300', 'Condesa', 'Ciudad de méxico', 'Ciudad de méxico', '06100', '5598348767', 'carl892@hotmail.com', '2026-01-15 19:11:31', 'cliente', 0),
(3, 'Ana', 'Martínez', 'Sánchez', 'MASA930404AAA', 'Calle morelos', '400', 'Santa fe', 'Ciudad de méxico', 'Ciudad de méxico', '05300', '5578459834', 'martinez.ana@gmail.com', '2026-01-15 19:11:31', 'cliente', 0),
(4, 'Luis', 'Torres', 'Vázquez', 'TOVL920505BBB', 'Blvd. Ávila Camacho', '500', 'Las Águilas', 'Ciudad de México', 'Ciudad de México', '01700', '555-6789', 'luis.torres@outlook.com', '2026-01-15 19:11:31', 'cliente', 0),
(5, 'Laura', 'Gómez', 'Paredes', 'GOPL800606CCC', 'Calle Hidalgo', '600', 'La Villa', 'Ciudad de México', 'Ciudad de México', '07300', '555-9876', 'laura.gomez@hotmail.com', '2026-01-15 19:11:31', 'cliente', 0),
(6, 'Pedro', 'Ramírez', 'Reyes', 'RARP860707DDD', 'Av. Chapultepec', '700', 'Nápoles', 'Ciudad de México', 'Ciudad de México', '03800', '555-5432', 'pedro.ramirez@gmail.com', '2026-01-15 19:11:31', 'cliente', 0),
(7, 'Isabel', 'Vázquez', 'Flores', 'VAFI870808EEE', 'Calle 16 de Septiembre', '800', 'San Ángel', 'Ciudad de México', 'Ciudad de México', '01010', '555-6543', 'isabelvazquez@outlook.com', '2026-01-15 19:11:31', 'cliente', 0),
(8, 'Ricardo', 'Hernández', 'Mendoza', 'HEMR920909FFF', 'Av. Universidad', '900', 'Del Valle', 'Ciudad de México', 'Ciudad de México', '03100', '555-3210', 'ricardo.hernandez@hotmail.com', '2026-01-15 19:11:31', 'cliente', 0),
(9, 'Gabriela', 'Márquez', 'Salinas', 'MASG890101GGG', 'Calle 5 de Febrero', '1000', 'Tlalpan', 'Ciudad de México', 'Ciudad de México', '14000', '555-4321', 'gabriela.marquez@gmail.com', '2026-01-15 19:11:31', 'cliente', 0),
(10, 'Jorge', 'Gómez', 'Vargas', 'MAGO760606BBB', 'Calle del valle', '1100', 'Las lomas', 'Ciudad de méxico', 'Ciudad de méxico', '07310', '5647863456', 'jorge.martinez@outlook.com', '2026-01-15 19:11:31', NULL, 0),
(11, 'Mariana', 'Salazar', 'Romero', 'SARM820707CCC', 'Calle del Carmen', '1200', 'Coyoacán', 'Ciudad de México', 'Ciudad de México', '04310', '555-8765', 'mariana.salazar@hotmail.com', '2026-01-15 19:11:31', NULL, 0),
(12, 'Felipe', 'García', 'Mendoza', 'GAFM790808DDD', 'Blvd. Constitución', '1300', 'Iztapalapa', 'Ciudad de México', 'Ciudad de México', '09000', '555-9876', 'felipe.garcia@gmail.com', '2026-01-15 19:11:31', NULL, 0),
(13, 'Elena', 'Hernández', 'González', 'HEGE850909EEE', 'Calle Guerrero', '1400', 'Azcapotzalco', 'Ciudad de México', 'Ciudad de México', '02000', '555-1234', 'elena.hernandez@outlook.com', '2026-01-15 19:11:31', NULL, 0),
(14, 'Miguel', 'López', 'Vega', 'LOMV930101FFF', 'Avenida Juárez', '1500', 'Benito Juárez', 'Ciudad de México', 'Ciudad de México', '03300', '555-2345', 'miguel.lopez@hotmail.com', '2026-01-15 19:11:31', NULL, 0),
(15, 'Laura', 'Sánchez', 'Cruz', 'SACL820202GGG', 'Calle de la Rosa', '1600', 'La Magdalena Contreras', 'Ciudad de México', 'Ciudad de México', '06400', '555-3456', 'laura.sanchez@gmail.com', '2026-01-15 19:11:31', NULL, 0),
(16, 'Oscar', 'Ríos', 'Márquez', 'RIMO790303HHH', 'Calle de la Palma', '1700', 'Xochimilco', 'Ciudad de México', 'Ciudad de México', '16000', '555-4567', 'oscar.rios@outlook.com', '2026-01-15 19:11:31', NULL, 0),
(17, 'Natalia', 'Cervantes', 'González', 'CEGO860404III', 'Calle San Juan', '1800', 'Gustavo A. Madero', 'Ciudad de México', 'Ciudad de México', '07000', '555-5678', 'natalia.cervantes@hotmail.com', '2026-01-15 19:11:31', NULL, 0),
(18, 'Fernando', 'Pérez', 'Sánchez', 'PESA930505JJJ', 'Calle de la Reforma', '1900', 'Tlalpan', 'Ciudad de México', 'Ciudad de México', '14000', '555-6789', 'fernando.perez@gmail.com', '2026-01-15 19:11:31', NULL, 0),
(19, 'Paola', 'Mendoza', 'Ramos', 'MERA780606KKK', 'Calle de las Flores', '2000', 'Cuauhtémoc', 'Ciudad de México', 'Ciudad de México', '06000', '555-7890', 'paola.mendoza@outlook.com', '2026-01-15 19:11:31', NULL, 0),
(20, 'Luis', 'Alvarado', 'Múñoz', 'ALMU750707LLL', 'Calle del Carmen', '2100', 'Coyoacán', 'Ciudad de México', 'Ciudad de México', '04300', '555-8901', 'luis.alvarado@hotmail.com', '2026-01-15 19:11:31', NULL, 0),
(21, 'Marcela', 'Martínez', 'Vargas', 'MAVA800808MMM', 'Blvd. Ávila Camacho', '2200', 'Las Águilas', 'Ciudad de México', 'Ciudad de México', '01700', '555-9012', 'marcela.martinez@gmail.com', '2026-01-15 19:11:31', NULL, 0),
(22, 'Raúl', 'Vargas', 'Paredes', 'VAPA820909NNN', 'Calle morelos', '564', 'Benito juárez', 'Ciudad de méxico', 'Ciudad de méxico', '05300', '5593879687', 'raul.hernandez@outlook.com', '2026-01-15 19:11:31', NULL, 0),
(23, 'Teresa', 'Flores', 'Jiménez', 'FLOJ930101OOO', 'Av. Insurgentes', '2400', 'Condesa', 'Ciudad de México', 'Ciudad de México', '06100', '555-1234', 'teresa.flores@hotmail.com', '2026-01-15 19:11:31', NULL, 0),
(24, 'Javier', 'Hernández', 'Vázquez', 'HEVA760606PPP', 'Calle Juárez', '2500', 'Roma Norte', 'Ciudad de México', 'Ciudad de México', '06700', '555-2345', 'javier.hernandez@gmail.com', '2026-01-15 19:11:31', NULL, 0),
(25, 'Natalia', 'Rodríguez', 'Morales', 'ROMA820707QQQ', 'Calle Guerrero', '2600', 'Azcapotzalco', 'Ciudad de México', 'Ciudad de México', '02000', '555-3456', 'natalia.rodriguez@outlook.com', '2026-01-15 19:11:31', NULL, 0),
(70, 'Eduardo', 'Jiménez', 'Ríos', 'JIRI930808RRR', 'Blvd. Constitución', '2700', 'Iztapalapa', 'Ciudad de México', 'Ciudad de México', '09000', '555-4567', 'eduardo.jimenez@outlook.com', '2026-01-15 19:11:31', NULL, 0),
(71, 'Sofía', 'Vargas', 'López', 'VALO860909SSS', 'Calle Hidalgo', '2800', 'La Villa', 'Ciudad de México', 'Ciudad de México', '07300', '555-5678', 'sofia.vargas@hotmail.com', '2026-01-15 19:11:31', NULL, 0),
(72, 'Adriana', 'Gómez', 'Hernández', 'GOHE750202TTT', 'Calle del Valle', '2900', 'Las Lomas', 'Ciudad de México', 'Ciudad de México', '07310', '555-6789', 'adriana.gomez@gmail.com', '2026-01-15 19:11:31', 'cliente', 0),
(73, 'Jorge', 'García', 'Ramírez', 'GARA820303UUU', 'Avenida Juárez', '3000', 'Benito Juárez', 'Ciudad de México', 'Ciudad de México', '03300', '555-7890', 'jorge.garcia@outlook.com', '2026-01-15 19:11:31', 'cliente', 0),
(74, 'Susana', 'Ramos', 'González', 'GODE561231GR8', 'Calle 5 de febrero', '567', 'Benito juárez', 'Gustavo a madero', 'Cdmx', '44100', '5578545693', 'ramos@email.com', '2026-02-05 23:04:42', 'cliente', 0);

-- --------------------------------------------------------

--
-- Table structure for table `codigos`
--

CREATE TABLE `codigos` (
  `idCodigo` int NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `codigo` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `tipo` enum('activacion','recuperacion') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `fecha_expiracion` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `compras`
--

CREATE TABLE `compras` (
  `id_compra` int NOT NULL,
  `id_proveedor` int NOT NULL,
  `id_usuario` int NOT NULL,
  `fecha_compra` date NOT NULL,
  `numero_factura` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `total` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `compras`
--

INSERT INTO `compras` (`id_compra`, `id_proveedor`, `id_usuario`, `fecha_compra`, `numero_factura`, `total`) VALUES
(113, 1, 3, '2026-01-05', '678453456', '2400.00'),
(114, 4, 3, '2026-01-06', '9845367', '6210.00'),
(115, 4, 3, '2026-02-07', '78568478', '2500.00'),
(116, 9, 3, '2026-02-07', '67568409', '2200.00'),
(117, 5, 1, '2026-03-26', '7898989', '678.00'),
(118, 65, 1, '2026-04-20', '78678945', '1890.00'),
(119, 3, 1, '2026-04-21', '67466774', '678.00');

-- --------------------------------------------------------

--
-- Table structure for table `detalles_compras`
--

CREATE TABLE `detalles_compras` (
  `id_detalle_compra` int NOT NULL,
  `id_compra` int NOT NULL,
  `id_producto` int DEFAULT NULL,
  `cantidad` int NOT NULL,
  `precio_compra` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `detalles_compras`
--

INSERT INTO `detalles_compras` (`id_detalle_compra`, `id_compra`, `id_producto`, `cantidad`, `precio_compra`, `subtotal`) VALUES
(140, 113, 1, 7, '150.00', NULL),
(141, 113, 2, 9, '150.00', NULL),
(142, 114, 8, 8, '400.00', NULL),
(143, 114, 9, 7, '430.00', NULL),
(144, 115, 10, 10, '250.00', NULL),
(145, 116, 6, 11, '200.00', NULL),
(146, 117, 3, 1, '678.00', NULL),
(147, 118, 216, 9, '210.00', NULL),
(148, 119, 11, 1, '678.00', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `detalle_ventas`
--

CREATE TABLE `detalle_ventas` (
  `id_detalle_Venta` int NOT NULL,
  `id_venta` int DEFAULT NULL,
  `id_producto` int DEFAULT NULL,
  `cantidad` int DEFAULT NULL,
  `precio_Unitario` decimal(10,2) DEFAULT NULL,
  `porcentaje_descuento` int DEFAULT NULL COMMENT 'Porcentaje de descuento aplicado',
  `precio_unitario_descuento` decimal(10,2) DEFAULT NULL COMMENT 'Precio unitario con descuento aplicado'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `detalle_ventas`
--

INSERT INTO `detalle_ventas` (`id_detalle_Venta`, `id_venta`, `id_producto`, `cantidad`, `precio_Unitario`, `porcentaje_descuento`, `precio_unitario_descuento`) VALUES
(398, 373, 1, 2, '200.00', 0, '0.00'),
(399, 374, 8, 1, '550.00', 0, '0.00'),
(403, 378, 2, 1, '200.00', 0, '0.00'),
(404, 379, 1, 2, '200.00', 0, '0.00'),
(405, 380, 2, 2, '200.00', 0, '0.00'),
(406, 381, 6, 1, '250.00', 0, '0.00'),
(407, 381, 10, 1, '300.00', 0, '0.00'),
(408, 382, 2, 1, '200.00', 0, '0.00'),
(409, 383, 6, 1, '250.00', 0, '0.00'),
(410, 384, 216, 1, '270.00', 0, '0.00'),
(411, 385, 6, 1, '250.00', 0, '0.00'),
(412, 385, 216, 1, '270.00', 0, '0.00');

-- --------------------------------------------------------

--
-- Table structure for table `login_intentos`
--

CREATE TABLE `login_intentos` (
  `id` int NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `ip` varchar(45) NOT NULL,
  `intentos` int DEFAULT '0',
  `bloqueadoHasta` datetime DEFAULT NULL,
  `ultimoIntento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `login_intentos`
--

INSERT INTO `login_intentos` (`id`, `email`, `ip`, `intentos`, `bloqueadoHasta`, `ultimoIntento`) VALUES
(35, 'ventas@gmail.com', '201.102.151.193', 0, '2026-04-18 12:35:44', '2026-04-18 12:32:44'),
(36, 'hugron09@gmail.com', '201.102.151.193', 0, '2026-04-18 12:35:00', '2026-04-18 12:32:00'),
(38, 'ventas@tlaperiaesbedo.com.mx', '201.102.151.193', 1, NULL, '2026-04-20 17:21:55'),
(39, 'ventas@tlaperiaescobedo.com.mx', '201.102.151.193', 2, NULL, '2026-04-20 17:22:20');

-- --------------------------------------------------------

--
-- Table structure for table `presentaciones`
--

CREATE TABLE `presentaciones` (
  `id_presentacion` int NOT NULL,
  `nombre` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `nombre_corto` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `presentaciones`
--

INSERT INTO `presentaciones` (`id_presentacion`, `nombre`, `nombre_corto`, `descripcion`) VALUES
(1, 'Pieza', 'Pz', 'Unidad individual del producto'),
(2, 'Kilogramo', 'Kg', 'Presentación en kilogramo (kg), donde el precio se calcula según el peso del producto vendido.'),
(3, 'Caja', 'Cj', 'Empaque con varias unidades'),
(4, 'Litro', 'L', 'Medida en volumen de un litro'),
(5, 'Metro', 'M', 'Medida en longitud de un metro'),
(6, 'Bolsa', 'Bls', 'Empaque en bolsa con varias unidades'),
(7, 'Galón', 'Gl', 'Medida en volumen de un galón'),
(8, 'Paquete', 'Pqt', 'Conjunto de productos empaquetados juntos'),
(9, 'Rollo', 'Rl', 'Producto presentado en forma de rollo'),
(10, 'Saco', 'Sc', 'Bolsa grande con contenido a granel'),
(12, 'Tubo', 'Tb', 'Presentación en forma de tubo'),
(13, 'Juego', 'Jg', 'Conjunto de piezas vendidas en un solo paquete'),
(14, 'Sobre', 'Sbr', 'Presentación en forma de sobre'),
(17, 'Bote', 'Bt', 'Envase que contiene producto líquido o sólido');

-- --------------------------------------------------------

--
-- Table structure for table `productos`
--

CREATE TABLE `productos` (
  `id_producto` int NOT NULL,
  `id_subcategoria` int DEFAULT NULL,
  `codigo_producto` int NOT NULL,
  `nombre_producto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `costo` decimal(10,2) DEFAULT '0.00',
  `precio_venta` decimal(10,2) DEFAULT '0.00',
  `imageName` varchar(29) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `descripcion` tinytext CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci,
  `stock` int DEFAULT NULL,
  `estado` enum('activo','inactivo') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'activo' COMMENT 'Estado del producto',
  `descuento` int DEFAULT '0' COMMENT 'Porcentaje de descuento',
  `idPresentacion` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `productos`
--

INSERT INTO `productos` (`id_producto`, `id_subcategoria`, `codigo_producto`, `nombre_producto`, `costo`, `precio_venta`, `imageName`, `descripcion`, `stock`, `estado`, `descuento`, `idPresentacion`) VALUES
(1, 1, 67843, 'Destornillador phillips  de  acero', '150.00', '200.00', 'imagen_1770086762.png', 'Destornillador Phillips Husky 20.3 x 2 x 2 cm, fabricado en acero de alta resistencia. Su mango ergonómico de 10.8 cm mejora el agarre.', 3, 'activo', 30, 1),
(2, 1, 674323456, 'Desarmador punta plana acero', '150.00', '200.00', 'imagen_1770087170.png', 'Desarmador  de cabeza plana y acabado en acero, mango con forma de hexágono que proporciona comodidad en el mango.', 5, 'activo', 10, 1),
(3, 1, 786545342, 'Puntas para desarmador acero', '678.00', '700.00', 'imagen_1770087317.png', 'Puntas para desarmador  son aptas para que al momento de desatornillar, puedan amoldarse a la entrada del tornillo.', 1, 'activo', 0, 8),
(4, 1, 347656453, 'Juego de desarmadores cinco piezas', '0.00', '0.00', 'imagen_1770158033.png', 'Estos destornilladores ofrecen 10 veces más resistencia a la corrosión en comparación con los niveles estándar.', 0, 'activo', 0, 1),
(6, 2, 987654567, 'Martillo de uña curva 16 onzas acero', '200.00', '250.00', 'imagen_1770158758.png', 'Martillo de 16 onzas (453.5 g) de acero, útil para trabajos de carpintería en el hogar o el taller. Cuenta con una cara lisa.', 8, 'activo', 0, 1),
(7, 2, 456287456, 'Martillo de tubo 20 onzas', '0.00', '0.00', 'imagen_1770159440.png', 'Martillo de Tubo de 20 onzas, cuenta con cabeza pulida forjada en acero al alto carbono, material que brinda mayor dureza.', 0, 'inactivo', 0, 1),
(8, 6, 324567123, 'Alambre thwls/thhw-ls calibre 12 erde 100 m', '400.00', '550.00', 'imagen_1770159915.png', 'Alambre THWLS/THHW-LS, útil en la instalación de circuitos residenciales y comerciales. Está hecho con cordón de cobre calibre 12.', 7, 'activo', 0, 1),
(9, 6, 387659167, 'Alambre thw-ls/thhw-ls 12 awg blanco 100 m', '430.00', '570.00', 'imagen_1770160063.png', 'Alambre THW-LS/THHW-LS deslizable 12 AWG blanco, 100 m. Cuenta con aislamiento de PVC autoextinguible.', 7, 'activo', 0, 1),
(10, 3, 174398121, 'Llave inglesa ajustable', '250.00', '300.00', 'imagen_1770160149.png', 'Llave inglesa ajustable para uso en tuberías.', 9, 'activo', 0, 1),
(11, 3, 197473422, 'Juego de llaves combinadas', '678.00', '800.00', 'imagen_1770161102.png', 'Incluye llaves combinadas de varios tamaños.', 1, 'activo', 0, 1),
(12, 3, 118453423, 'Dado hexagonal 1/2 pulgadas', '0.00', '0.00', 'imagen_1770580764.png', 'Dado hexagonal utilizado para el ajuste de tornillos y tuercas.', 0, 'activo', 0, 1),
(14, 3, 154398625, 'Llave hexagonal larga', '0.00', '0.00', 'imagen_1770762728.png', 'Llave hexagonal 3/8 para espacios reducidos.', 0, 'activo', 0, 1),
(15, 3, 118767426, 'Llaves allen  allx-13p  set de 13 piezas', '0.00', '0.00', 'imagen_1770763449.png', 'Llaves largas de doble posición, que permiten mayor torque y alcanzar lugares de difícil acceso', 0, 'activo', 0, 8),
(16, 3, 194327627, 'Torquímetro de trueno cuadro 1/2', '0.00', '0.00', 'imagen_1770764701.png', 'Herramienta de precisión con dos lecturas para medir el torque con exactitud. Equipado con un cuadro de 1/2 pulgadas', 0, 'activo', 0, 1),
(17, 3, 138765728, 'Dado 12 puntas 36 mm x 1/2', '0.00', '0.00', 'imagen_1770764948.png', 'Dado multipunto de acero resistente.', 0, 'activo', 0, 1),
(18, 3, 128769429, 'Llave para tuerca hexagonal', '0.00', '0.00', 'imagen_1770765130.png', 'Llave especial para tuercas grandes.', 0, 'activo', 0, 1),
(19, 3, 128756730, 'Llave carraca reversible 1/4-3/8', '0.00', '0.00', 'imagen_1770765407.png', 'Llave con carraca reversible para fácil uso  1/4-3/8', 0, 'activo', 0, 1),
(20, 4, 123456543, 'Tubería pvc 1/2 6m', '0.00', '0.00', 'imagen_1770765569.png', 'Tubería PVC de 1/2 para agua potable', 0, 'activo', 0, 5),
(21, 4, 234845567, 'Tubería de cobre 3/4  5m', '0.00', '0.00', 'imagen_1770765687.png', 'Tubería de cobre 3/4 para agua potable', 0, 'activo', 0, 5),
(22, 4, 345234678, 'Tubería flexible de cobre 3/8', '0.00', '0.00', 'imagen_1771011266.png', 'Tubo de Cobre Flexible 3/8 Uso General. Instalaciones de gas LP y natural. Aire acondicionado', 0, 'activo', 0, 1),
(23, 4, 456545789, 'Tubería galvanizada 1/2 pulgada', '0.00', '0.00', 'imagen_1771011696.png', 'El tubo  de acero galvanizado, está diseñado para la conducción de fluidos a media y baja presión, agua y vapor.', 0, 'activo', 0, 1),
(24, 6, 987610001, 'Cable thw-ls calibre 10 rojo 100m', '0.00', '0.00', 'imagen_1771012002.png', 'Cable THW-LS calibre 10, resistente y seguro para instalaciones en casas y oficinas.', 0, 'activo', 0, 9),
(25, 6, 987610002, 'Cable thw-ls calibre 12 negro 100m', '0.00', '0.00', 'imagen_1771012098.png', 'Cable calibre 12 para instalaciones eléctricas en hogares, ideal para circuitos de luz.', 0, 'activo', 0, 9),
(26, 6, 987610003, 'Cable thw-ls calibre 14 blanco 100m', '0.00', '0.00', 'imagen_1771012240.png', 'Cable calibre 14 blanco de 100 metros, adecuado para instalación de tomas de corriente.', 0, 'activo', 0, 9),
(27, 6, 987610004, 'Cable thw-ls calibre 16 azul 100m', '0.00', '0.00', 'imagen_1771012341.png', 'Cable calibre 16 azul, perfecto para instalaciones de iluminación en interiores y exteriores.', 0, 'activo', 0, 9),
(28, 6, 987610005, 'Cable  thw-ls calibre 12 azul 100m', '0.00', '0.00', 'imagen_1771012847.png', 'Cable calibre 12 para uso en instalaciones eléctricas residenciales y comerciales.', 0, 'activo', 0, 9),
(32, 6, 987610009, 'Cable thhn calibre 12 negro 100m', '0.00', '0.00', 'imagen_1771013111.png', 'Cable THHN de alta calidad, adecuado para uso en sistemas eléctricos comerciales e industriales.', 0, 'activo', 0, 9),
(33, 6, 987610010, 'Cable tw calibre 10 verde 100m', '0.00', '0.00', 'imagen_1771013249.png', 'Cable TW calibre 10, resistente a la humedad, adecuado para instalaciones exteriores.', 0, 'activo', 0, 9),
(34, 1, 67845, 'Destornillador plano 6mm', '0.00', '0.00', 'imagen_1771013409.png', 'Destornillador plano de 6 mm con mango de goma ergonómico para un agarre firme.', 0, 'activo', 0, 1),
(35, 1, 674323457, 'Destornillador phillips 2 pulgadas largo', '0.00', '0.00', 'imagen_1771013722.png', 'Destornillador Phillips de 2 pulgadas, con punta resistente y mango antideslizante para mayor control.', 0, 'activo', 0, 1),
(36, 1, 786545343, 'Destornillador torx t15', '0.00', '0.00', 'imagen_1772907979.png', 'Destornillador Torx T15, ideal para trabajos de precisión. Acero de alta calidad.', 0, 'activo', 0, 1),
(37, 1, 347656454, 'Destornillador plano 10mm', '0.00', '0.00', 'imagen_1772910956.png', 'Destornillador plano de 10 mm para uso general en trabajos de reparación y montaje.', 0, 'activo', 0, 1),
(38, 1, 347656455, 'Set de desarmadores 7 piezas', '0.00', '0.00', 'imagen_1772909359.png', 'Set completo de desarmadores en varias medidas, con mango ergonómico y resistente.', 0, 'activo', 0, 1),
(39, 1, 768234567, 'Destornillador con punta intercambiable', '0.00', '0.00', 'imagen_1772910454.png', 'Destornillador con 5 puntas intercambiables de alta precisión. Ideal para múltiples tareas.', 0, 'activo', 0, 1),
(40, 1, 478623412, 'Desarmador plano antichispa 1/4', '0.00', '0.00', 'imagen_1772914031.png', 'Destornillador de seguridad antichispa, ideal para trabajos en ambientes eléctricos.', 0, 'activo', 0, 1),
(41, 1, 768432109, 'Destornillador de cruz 1.5mm  precisión', '0.00', '0.00', 'imagen_1772913092.png', 'Destornillador de precisión para dispositivos electrónicos, con punta magnética.', 0, 'activo', 0, 1),
(42, 1, 345678903, 'Desarmador plano de golpe 1/4x4', '0.00', '0.00', 'imagen_1772912213.png', 'Destornillador de impacto para trabajos pesados. Mango ergonómico con amortiguación.', 0, 'activo', 0, 1),
(43, 1, 347654987, 'Destornillador flexible  para puntas 1/4', '0.00', '0.00', 'imagen_1772912787.png', 'Destornillador con extensión para tornillos largos, ideal para espacios reducidos.', 0, 'activo', 0, 1),
(44, 7, 987620001, 'Apagador sencillo blanco', '0.00', '0.00', 'imagen_1772913317.png', 'Apagador sencillo de alta resistencia, color blanco, compatible con caja estándar.', 0, 'activo', 0, 1),
(45, 7, 987620002, 'Apagador doble blanco', '0.00', '0.00', 'imagen_1772924246.png', 'Apagador doble, diseño elegante y seguro, ideal para uso residencial.', 0, 'activo', 0, 1),
(46, 7, 987620003, 'Apagador con luz piloto', '0.00', '0.00', 'imagen_1772924876.png', 'Apagador con luz piloto, facilita la ubicación en la oscuridad, diseño ergonómico.', 0, 'activo', 0, 1),
(47, 7, 987620004, 'Apagador de 3 vías blanco', '0.00', '0.00', 'imagen_1772925014.png', 'Apagador de 3 vías, permite controlar una luz desde dos puntos distintos.', 0, 'activo', 0, 1),
(48, 7, 987620005, 'Apagador táctil inteligente', '0.00', '0.00', 'imagen_1772925522.png', 'Apagador táctil con conexión Wi-Fi, Compatible App Móvil y Asistentes de Voz.', 0, 'activo', 0, 1),
(49, 7, 987620006, 'Apagador sencillo metálico', '0.00', '0.00', 'imagen_1772926136.png', 'Apagador metálico resistente a impactos, diseño moderno, color gris.', 0, 'activo', 0, 1),
(50, 7, 987620007, 'Apagador doble negro', '0.00', '0.00', 'imagen_1772926266.png', 'Apagador doble color negro, diseño contemporáneo para ambientes modernos.', 0, 'activo', 0, 1),
(51, 7, 987620008, 'Apagador con temporizador', '0.00', '0.00', 'imagen_1772926606.png', 'Apagador con temporizador ajustable, ideal para ahorro de energía en el hogar.', 0, 'activo', 0, 1),
(52, 7, 987620009, 'Apagador inteligente wi-fi', '0.00', '0.00', 'imagen_1772925952.png', 'Apagador Wi-Fi, control remoto desde smartphone, compatible con sistemas de domótica.', 0, 'activo', 0, 1),
(53, 7, 987620010, 'Apagador de pared led', '0.00', '0.00', 'imagen_1772926755.png', 'Apagador con luz LED, permite fácil visualización en la oscuridad, diseño duradero.', 0, 'activo', 0, 1),
(54, 2, 687543, 'Martillo de carpintero 16 oz', '0.00', '0.00', 'imagen_1772926876.png', 'Martillo de 16 oz con cara lisa, ideal para trabajos de carpintería.', 0, 'activo', 0, 1),
(55, 2, 674565, 'Martillo de bola 40 oz', '0.00', '0.00', 'imagen_1772997028.png', 'Martillo de bola de 40 oz, cabeza forjada en acero de alta resistencia para trabajos duros.', 0, 'activo', 0, 1),
(56, 2, 235876, 'Martillo de uña 20 oz', '0.00', '0.00', 'imagen_1772997264.png', 'Martillo de uña de 20 oz, ideal para clavar y extraer clavos en madera.', 0, 'activo', 0, 1),
(57, 2, 347659, 'Martillo de goma 32 oz', '0.00', '0.00', 'imagen_1772997474.png', 'Martillo de goma de 32 oz para trabajos delicados que requieren una herramienta no abrasiva.', 0, 'activo', 0, 1),
(58, 2, 456798, 'Martillo combinado 24 oz', '0.00', '0.00', 'imagen_1772997836.png', 'Martillo combinado con una cara plana y una bola, ideal para trabajos versátiles.', 0, 'activo', 0, 1),
(59, 2, 674323, 'Martillo bola 16oz con mango de fibra', '0.00', '0.00', 'imagen_1772998057.png', 'Martillo con mango de fibra, ligero pero resistente, para trabajos de gran duración.', 0, 'activo', 0, 1),
(60, 2, 567873, 'Martillo de hojalatero recto 14 pulgadas', '0.00', '0.00', 'imagen_1772998919.png', 'Martillo de punta roma y cara redonda para suavizar abolladuras en láminas de metal y áreas profundas', 0, 'activo', 0, 1),
(61, 2, 234987, 'Martillo de perforación de mano 3 lb. 10 pulgadas', '0.00', '0.00', 'imagen_1772999295.png', 'Martillo de perforación de 3 lb, ideal para romper materiales duros como concreto.', 0, 'activo', 0, 1),
(62, 2, 764532, 'Martillo de demolición 60 oz', '0.00', '0.00', 'imagen_1772999872.png', 'Martillo de demolición de 60 oz, con mango de madera y gran capacidad de impacto.', 0, 'activo', 0, 1),
(63, 2, 345678, 'Martillo antivibración 18 oz', '0.00', '0.00', 'imagen_1773000217.png', 'Martillo antivibración de 18 oz para evitar el cansancio en trabajos largos y exigentes.', 0, 'activo', 0, 1),
(64, 1, 545454546, 'Destornillador golpe barra cuadrada punta plana', '0.00', '0.00', 'imagen_1773000445.png', 'Destornillador de golpe barra cuadrada punta plana 1/4&quot; x 4&quot; Punta negra evita desprendimiento de cromo Barra cuadrada permite el uso de', 0, 'activo', 0, 1),
(65, 4, 6655654, 'Tubo de cobre 1/2', '0.00', '0.00', 'imagen_1772927022.png', 'El cobre es uno de los materiales más utilizados en plomería para la instalación de diversas tuberías, debido a su gran versatilidad', 0, 'activo', 0, 1),
(216, 10, 895645345, 'Pinza multiuso 8-pul electricista comfort grip', '210.00', '270.00', 'imagen_1770317622.png', 'Una pinza multiuso de 8 pulgadas diseñada especialmente para trabajos de electricidad. Cuenta con mango ergonómico Comfort Grip que ofrece agarre', 7, 'activo', 0, 1),
(220, 27, 787878, 'Brocha de cerdas naturales de 6 pulgadas', '0.00', '0.00', 'imagen_1776829343.png', 'brocha de cerdas naturales', 0, 'activo', 0, 1);

-- --------------------------------------------------------

--
-- Table structure for table `proveedores`
--

CREATE TABLE `proveedores` (
  `id_proveedor` int NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `apellidoPaterno` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `apellidoMaterno` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `email` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `telefono` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `nombre_empresa` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `estado` enum('activo','inactivo') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT 'activo',
  `fecha_registro` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci ROW_FORMAT=COMPACT;

--
-- Dumping data for table `proveedores`
--

INSERT INTO `proveedores` (`id_proveedor`, `nombre`, `apellidoPaterno`, `apellidoMaterno`, `email`, `telefono`, `nombre_empresa`, `estado`, `fecha_registro`) VALUES
(1, 'Juan', 'Gómez', 'Pérez', 'ventas@distribuidoragomez.com.mx', '1234567646', 'Distribuidora gómez herramientas', 'activo', '2025-07-23'),
(2, 'Susana', 'López', 'Fernández', 'info@suferrelopez.mx', '9876543210', 'Suferre López Mayoreo', 'activo', '2025-07-23'),
(3, 'Carlos', 'Rodríguez', 'García', 'contacto@pimsarodriquez.com.mx', '5551234567', 'PIMSA Rodríguez', 'activo', '2025-07-23'),
(4, 'Laura', 'Hernández', 'Sánchez', 'cotizaciones@herramientashernandez.mx', '7890123456', 'Herramientas Hernández CDMX', 'inactivo', '2025-07-23'),
(5, 'Pedro', 'García', 'Ramírez', 'ventas@materialesgarcia.com.mx', '1237894560', 'Materiales García Mayorista', 'activo', '2025-07-23'),
(6, 'Ana', 'Martínez', 'Pérez', 'info@martinezmayoreo.mx', '9876543210', 'Distribuidora Martínez Surtek', 'activo', '2025-07-23'),
(7, 'José', 'Fernández', 'López', 'fernandez@mayoreoferre.mx', '5559876543', 'Mayoreo Fernández Herramientas', 'activo', '2025-07-23'),
(9, 'Miguel', 'Sánchez', 'Gómez', 'sanchez@fegusaferre.com.mx', '1234567890', 'Distribuidora Sánchez Ferre', 'activo', '2025-07-23'),
(10, 'Raquel', 'Duran', 'Fernández', 'durán@ferremayoreo.mx', '5551234567', 'Durán Surtek Mayoreo', 'activo', '2025-07-23'),
(11, 'Raúl', 'Ramírez', 'Martínez', 'raul@ramirezdistribuciones.com.mx', '1237894560', 'Ramírez Distribuciones Herramientas', 'activo', '2025-07-23'),
(12, 'Elena', 'Hernández', 'García', 'elena@hernandezherramientas.mx', '9876543210', 'Herramientas Eléctricas Hernández', 'activo', '2025-07-23'),
(13, 'Roberto', 'García', 'Pérez', 'roberto@garciaferre.com.mx', '7894561230', 'Herramientas y Materiales García', 'activo', '2025-07-23'),
(14, 'Luisa', 'Martínez', 'Sánchez', 'luisa@martinezmayoreo.mx', '5559876543', 'Martínez Mayorista Herramientas', 'activo', '2025-07-23'),
(15, 'Antonio', 'Fernández', 'López', 'antonio@fernandezcentral.mx', '1234567890', 'Fernández Distribuidora Central', 'activo', '2025-07-23'),
(16, 'Sara', 'Ramírez', 'Gómez', 'sara@ramirezferre.mx', '5557890123', 'Ramírez Mayoreo Herramientas', 'activo', '2025-07-23'),
(17, 'Francisco', 'Sánchez', 'Hernández', 'francisco@sanchezdist.mx', '7890123456', 'Sánchez Herramientas CDMX', 'activo', '2025-07-23'),
(18, 'Beatriz', 'Pérez', 'Rodríguez', 'beatriz@perezmayoreo.com.mx', '5551234567', 'Pérez Distribuidora Surtek', 'activo', '2025-07-23'),
(19, 'Adrián', 'López', 'Martínez', 'adrian@lopezherramientas.mx', '7894561230', 'López Herramientas Mayorista', 'activo', '2025-07-23'),
(20, 'Alberto', 'Martínez', 'Ramírez', 'alberto@martinezferre.com.mx', '5559876543', 'Martínez Ferre Mayoreo', 'activo', '2025-07-23'),
(21, 'Natalia', 'Hernández', 'Pérez', 'natalia@hernandezmateriales.mx', '7890123456', 'Hernández Herramientas y Materiales', 'activo', '2025-07-23'),
(22, 'Diego', 'Ramírez', 'García', 'diego@ramirezlogistica.mx', '5557890123', 'Ramírez Logística Ferretera', 'activo', '2025-07-23'),
(23, 'Monica', 'Sánchez', 'López', 'monica@sanchezhmayoreo.com.mx', '1234567890', 'Sánchez Materiales Mayoreo', 'activo', '2025-07-23'),
(24, 'Manuel', 'Gómez', 'Fernández', 'manuel@gomezdistribuidora.mx', '5551234567', 'Gómez Distribuidora Herramientas', 'activo', '2025-07-23'),
(25, 'Alicia', 'López', 'Martínez', 'alicia@lopezmayoreo.mx', '7890123456', 'López Mayoreo Ferretero', 'activo', '2025-07-23'),
(26, 'Gabriel', 'Martínez', 'Pérez', 'gabriel@martinezsurtek.mx', '5559876543', 'Martínez Distribuciones Surtek', 'activo', '2025-07-23'),
(27, 'Sofía', 'Pérez', 'Martínez', 'sofia@perezherramientas.com.mx', '5551234567', 'Pérez Herramientas CDMX', 'activo', '2025-07-23'),
(28, 'Eduardo', 'Gómez', 'Hernández', 'eduardo@gomezferre.mx', '1234567890', 'Gómez Materiales Mayorista', 'activo', '2025-07-23'),
(29, 'Ricardo', 'López', 'Ramírez', 'ricardo@lopezdist.mx', '7894561230', 'López Herramientas Mayoreo', 'activo', '2025-07-23'),
(30, 'María', 'Ramírez', 'Gómez', 'maria@ramirezmayoreo.com.mx', '5559876543', 'Ramírez Distribuidora Nacional', 'activo', '2025-07-23'),
(31, 'Carmen', 'Martínez', 'Hernández', 'carmen@martinezcdmx.mx', '1237894560', 'Martínez Mayoreo CDMX', 'activo', '2025-07-23'),
(32, 'Tomás', 'Sánchez', 'Rodríguez', 'tomas@sanchezferre.mx', '7890123456', 'Sánchez Ferre Herramientas', 'activo', '2025-07-23'),
(33, 'Paola', 'González', 'Fernández', 'paola@gonzaleztool.mx', '5551234567', 'González Herramientas CDMX', 'activo', '2025-07-23'),
(34, 'Roberto', 'Rodríguez', 'Martínez', 'roberto@rodriguezmateriales.mx', '9876543210', 'Rodríguez Materiales Ferretero', 'activo', '2025-07-23'),
(35, 'Marta', 'Ramírez', 'Sánchez', 'marta@ramirezkarrasa.mx', '5559876543', 'Ramírez Distribuidora Mayoreo', 'activo', '2025-07-23'),
(36, 'Victor', 'Sánchez', 'González', 'victor@sanchezdist.mx', '1234567890', 'Sánchez Herramientas Central', 'activo', '2025-07-23'),
(37, 'Javier', 'Fernández', 'Martínez', 'javier@fernandezsurtek.com.mx', '7890123456', 'Fernández Mayoreo Surtek', 'activo', '2025-07-23'),
(38, 'Lucía', 'García', 'Hernández', 'lucia@garciapimsa.mx', '5551234567', 'García Distribuidora Herramientas', 'activo', '2025-07-23'),
(39, 'Óscar', 'Hernández', 'Pérez', 'oscar@hernandezherramientas.mx', '9876543210', 'Hernández Herramientas Mayorista', 'activo', '2025-07-23'),
(40, 'Vanessa', 'López', 'Rodríguez', 'vanessa@lopezferre.com.mx', '1237894560', 'López Materiales CDMX', 'activo', '2025-07-23'),
(41, 'Francisco', 'Martínez', 'Fernández', 'francisco@martinezdistribuidora.mx', '5559876543', 'Martínez Distribuidora Ferretera', 'activo', '2025-07-23'),
(42, 'José', 'González', 'Pérez', 'jose@gonzalezmayoreo.mx', '7894561230', 'González Mayoreo Herramientas', 'activo', '2025-07-23'),
(43, 'Alfredo', 'Rodríguez', 'Sánchez', 'alfredo@rodriguezferre.com.mx', '5551234567', 'Rodríguez Herramientas y Materiales', 'activo', '2025-07-23'),
(44, 'Claudia', 'Ramírez', 'González', 'claudia@ramirezsurtek.mx', '9876543210', 'Ramírez Ferre Mayoreo', 'activo', '2025-07-23'),
(45, 'Daniela', 'Sánchez', 'Rodríguez', 'daniela@sanchezcdmx.mx', '7890123456', 'Sánchez Distribuidora CDMX', 'activo', '2025-07-23'),
(46, 'Luis', 'Gómez', 'Martínez', 'luis@gomezmateriales.mx', '5559876543', 'Gómez Materiales Mayorista', 'activo', '2025-07-23'),
(47, 'Antonio', 'López', 'Fernández', 'antonio@lopezherramientas.com.mx', '1234567890', 'López Herramientas Nacional', 'activo', '2025-07-23'),
(48, 'Margarita', 'Rodríguez', 'González', 'margarita@rodrigueztool.mx', '5551234567', 'Rodríguez Herramientas CDMX', 'activo', '2025-07-23'),
(49, 'Federico', 'Martínez', 'Hernández', 'federico@martinezmayoreo.mx', '7894561230', 'Martínez Mayoreo Ferretero', 'activo', '2025-07-23'),
(50, 'Silvia', 'González', 'Pérez', 'silvia@gonzalezfegusa.mx', '1237894560', 'González Distribuidora Central', 'activo', '2025-07-23'),
(51, 'Adriana', 'Ramírez', 'Sánchez', 'adriana@ramirezmateriales.com.mx', '5559876543', 'Ramírez Materiales Mayorista', 'activo', '2025-07-23'),
(52, 'Eduardo', 'Fernández', 'Rodríguez', 'eduardo@fernandezferre.mx', '7890123456', 'Fernández Ferre Distribuciones', 'activo', '2025-07-23'),
(53, 'Rocío', 'Hernández', 'Martínez', 'rocio@hernandezmayoreo.mx', '5551234567', 'Hernández Mayoreo CDMX', 'activo', '2025-07-23'),
(54, 'César', 'Rodríguez', 'López', 'cesar@rodriguezherramientas.com.mx', '1234567890', 'Rodríguez Herramientas Mayorista', 'activo', '2025-07-23'),
(55, 'Esteban', 'Gómez', 'Fernández', 'esteban@gomezsurttek.mx', '9876543210', 'Gómez Distribuidora Surtek', 'activo', '2025-07-23'),
(56, 'Patricia', 'López', 'Ramírez', 'patricia@lopezmayoreo.mx', '5559876543', 'López Herramientas Mayoreo', 'activo', '2025-07-23'),
(57, 'Ramón', 'Rodríguez', 'Sánchez', 'ramon@rodriguezmateriales.mx', '7890123456', 'Rodríguez Materiales CDMX', 'activo', '2025-07-23'),
(58, 'Karina', 'Sánchez', 'Pérez', 'karina@sanchezferre.com.mx', '1237894560', 'Sánchez Mayoreo Ferretero', 'activo', '2025-07-23'),
(59, 'Teresa', 'González', 'Martínez', 'teresa@gonzalezdist.mx', '5551234567', 'González Herramientas Distribuidora', 'activo', '2025-07-23'),
(60, 'Felipe', 'López', 'González', 'felipe@lopezvaqueiros.mx', '9876543210', 'López Ferre Mayoreo', 'activo', '2025-07-23'),
(61, 'Antonio', 'Hernández', 'Rodríguez', 'antonio@hernandezmateriales.com.mx', '1234567890', 'Hernández Materiales Nacional', 'activo', '2025-07-23'),
(62, 'Luisa', 'Ramírez', 'Sánchez', 'luisa@ramirezkarrasa.mx', '5559876543', 'Ramírez Distribuidora CDMX', 'activo', '2025-07-23'),
(63, 'Samuel', 'Martínez', 'González', 'samuel@martinezherramientas.mx', '7894561230', 'Martínez Herramientas Mayorista', 'activo', '2025-07-23'),
(64, 'César', 'Sánchez', 'Rodríguez', 'cesar@sanchezhmayoreo.com.mx', '1237894560', 'Sánchez Mayoreo Herramientas', 'activo', '2025-07-23'),
(65, 'Liliana', 'Rodríguez', 'González', 'liliana@rodriguezcentral.mx', '5559876543', 'Rodríguez Ferre Central', 'activo', '2025-07-23'),
(66, 'Cristina', 'Fernández', 'Pérez', 'cristina@fernandezdistribuidora.mx', '7890123456', 'Fernández Distribuidora Mayoreo', 'activo', '2025-07-23'),
(67, 'Guillermo', 'Hernández', 'Sánchez', 'guillermo@hernandezferretero.mx', '5551234567', 'Hernández Materiales Ferretero', 'activo', '2025-07-23'),
(68, 'Laura', 'González', 'Rodríguez', 'laura@gonzaleztool.mx', '1234567890', 'González Herramientas CDMX', 'activo', '2025-07-23'),
(69, 'Eugenia', 'Rodríguez', 'Pérez', 'eugenia@rodriguezsurtek.com.mx', '9876543210', 'Rodríguez Mayoreo Surtek', 'activo', '2025-07-23'),
(70, 'Alfonso', 'Ramírez', 'Martínez', 'alfonso@ramirezherramientas.mx', '5559876543', 'Ramírez Herramientas Mayorista', 'activo', '2025-07-23'),
(71, 'Leticia', 'Sánchez', 'González', 'leticia@sancheznacional.mx', '7894561230', 'Sánchez Distribuidora Nacional', 'activo', '2025-07-23'),
(72, 'Fernando', 'Martínez', 'Rodríguez', 'fernando@martinezmateriales.com.mx', '1234567890', 'Martínez Materiales CDMX', 'activo', '2025-07-23'),
(73, 'Pablo', 'Gómez', 'Sánchez', 'pablo@gomezferrecentral.mx', '5551234567', 'Gómez Mayoreo Ferretero', 'activo', '2025-07-23'),
(74, 'Iván', 'González', 'Ramírez', 'ivan@gonzalezpimsa.mx', '1237894560', 'González Distribuidora Central', 'activo', '2025-07-23'),
(75, 'Fabiola', 'Martínez', 'Sánchez', 'fabiola@martinezherramientas.mx', '5559876543', 'Martínez Herramientas Mayoreo', 'activo', '2025-07-23'),
(76, 'Ricardo', 'López', 'Rodríguez', 'ricardo@lopezdistribuidora.com.mx', '7894561230', 'López Herramientas CDMX', 'activo', '2025-07-23'),
(77, 'Nicolás', 'Sánchez', 'Pérez', 'nicolas@sanchezferre.mx', '5551234567', 'Sánchez Ferre Distribuciones', 'activo', '2025-07-23'),
(78, 'Liliana', 'Gómez', 'Rodríguez', 'liliana@gomezmateriales.mx', '1234567890', 'Gómez Materiales Mayorista', 'activo', '2025-07-23'),
(79, 'Héctor', 'Martínez', 'Pérez', 'hector@martinezmayoreo.mx', '5559876543', 'Martínez Mayoreo Nacional', 'activo', '2025-07-23'),
(80, 'Manuela', 'Rodríguez', 'Hernández', 'manuela@rodriguezferre.com.mx', '7890123456', 'Rodríguez Distribuidora Ferre', 'activo', '2025-07-23'),
(81, 'Martín', 'González', 'Sánchez', 'martin@gonzaleztool.mx', '5551234567', 'González Herramientas CDMX', 'activo', '2025-07-23'),
(82, 'David', 'Sánchez', 'González', 'david@sanchezhmayoreo.mx', '1237894560', 'Sánchez Mayoreo Herramientas', 'activo', '2025-07-23'),
(83, 'Raúl', 'Martínez', 'Rodríguez', 'raul@martinezferre.mx', '9876543210', 'Martínez Ferre Mayorista', 'activo', '2025-07-23'),
(84, 'Esther', 'Ramírez', 'Gómez', 'esther@ramirezmateriales.com.mx', '5559876543', 'Ramírez Materiales Central', 'activo', '2025-07-23'),
(85, 'Juan', 'Fernández', 'Rodríguez', 'juan@fernandezkarrasa.mx', '1234567890', 'Fernández Distribuidora CDMX', 'activo', '2025-07-23'),
(86, 'Sofía', 'Sánchez', 'Pérez', 'sofia@sanchezherramientas.mx', '7894561230', 'Sánchez Herramientas Mayoreo', 'activo', '2025-07-23'),
(87, 'Alejandro', 'Gómez', 'Rodríguez', 'alejandro@gomezsurttek.com.mx', '5551234567', 'Gómez Herramientas Mayorista', 'activo', '2025-07-23'),
(88, 'Carlos', 'Rodríguez', 'Pérez', 'carlos@rodriguezmayoreo.mx', '1237894560', 'Rodríguez Mayoreo Ferretero', 'activo', '2025-07-23'),
(89, 'Adriana', 'Ramírez', 'López', 'adriana@ramirezvaqueiros.mx', '7890123456', 'Ramírez Distribuidora Nacional', 'activo', '2025-07-23'),
(90, 'José', 'González', 'Sánchez', 'jose@gonzalezmateriales.com.mx', '5559876543', 'González Materiales CDMX', 'activo', '2025-07-23'),
(91, 'Alba', 'Martínez', 'Rodríguez', 'alba@martinezferre.mx', '1234567890', 'Martínez Ferre Mayoreo', 'activo', '2025-07-23'),
(92, 'Luis', 'López', 'Martínez', 'luis@lopezherramientas.mx', '5551234567', 'López Herramientas Distribuidora', 'activo', '2025-07-23'),
(93, 'Mónica', 'Gómez', 'Rodríguez', 'monica@gomezhmayoreo.com.mx', '7894561230', 'Gómez Mayoreo Herramientas', 'activo', '2025-07-23'),
(94, 'José', 'Sánchez', 'González', 'jose@sanchezferrecentral.mx', '5559876543', 'Sánchez Ferre Central', 'activo', '2025-07-23'),
(95, 'Beatriz', 'Fernández', 'Martínez', 'beatriz@fernandezmateriales.mx', '1237894560', 'Fernández Materiales Mayorista', 'activo', '2025-07-23'),
(96, 'Daniel', 'Ramírez', 'González', 'daniel@ramirezmayoreo.mx', '5551234567', 'Ramírez Mayoreo CDMX', 'activo', '2025-07-23'),
(97, 'Lucía', 'González', 'Martínez', 'lucia@gonzalezsurttek.com.mx', '7890123456', 'González Distribuidora Surtek', 'activo', '2025-07-23'),
(98, 'Ricardo', 'Hernández', 'Sánchez', 'ricardo@hernandezherramientas.mx', '1234567890', 'Hernández Herramientas Nacional', 'activo', '2025-07-23'),
(99, 'Javier', 'López', 'Rodríguez', 'javier@lopezmayoreo.mx', '5559876543', 'López Mayoreo Ferretero', 'activo', '2025-07-23'),
(100, 'Prueba', 'Jueves', 'Viernes', 'ventas@distribuidoracentral.com.mx', '6646635665', 'Distribuidora Central Herramientas', 'activo', '2026-01-21'),
(103, 'Enrique', 'Duran', 'Pérez', 'enrique@distribuidoraduran.com.mx', '5512345678', 'Distribuidora Durán Mayoreo CDMX', 'activo', '2026-02-05'),
(109, 'Prueba', 'Prueba', 'Mrt', 'a@hola.com', '5555555555', 'Patito', 'activo', '2026-04-21'),
(110, 'Enrique', 'Nava', 'Ruiz', 'riuz@empresa.com', '5589789895', 'Distribuidora de herramientas', 'activo', '2026-04-21');

-- --------------------------------------------------------

--
-- Table structure for table `subcategorias`
--

CREATE TABLE `subcategorias` (
  `id_subcategoria` int NOT NULL,
  `nombre` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `id_categoria` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `subcategorias`
--

INSERT INTO `subcategorias` (`id_subcategoria`, `nombre`, `id_categoria`) VALUES
(1, 'Desarmadores', 5),
(2, 'Martillos', 1),
(3, 'Llaves y dados', 1),
(4, 'Tubería', 2),
(5, 'Conexiones', 2),
(6, 'Cables eléctricos', 4),
(7, 'Apagadores', 4),
(8, 'Conexiones conduit', 4),
(9, 'Destornilladores', 1),
(10, 'Alicates', 1),
(11, 'Cinceles', 1),
(12, 'Cinta métrica', 1),
(13, 'Llaves Allen', 1),
(14, 'Serruchos', 1),
(15, 'Tijeras', 1),
(19, 'Mangueras', 2),
(20, 'Válvulas', 2),
(21, 'Bombas de agua', 2),
(22, 'Llaves de paso', 2),
(24, 'Interruptores', 4),
(25, 'Tomas de corriente', 4),
(26, 'Fusibles', 4),
(27, 'Brochas', 56),
(28, 'Pinturas anticorrosivas', 3);

-- --------------------------------------------------------

--
-- Table structure for table `usuarios`
--

CREATE TABLE `usuarios` (
  `idUsuario` int NOT NULL,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `apellidoPaterno` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `apellidoMaterno` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `email` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `password` varchar(69) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `perfil` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `foto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `estatus` varchar(9) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `ultimoLogin` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `usuarios`
--

INSERT INTO `usuarios` (`idUsuario`, `nombre`, `apellidoPaterno`, `apellidoMaterno`, `email`, `password`, `perfil`, `foto`, `estatus`, `ultimoLogin`) VALUES
(1, 'Enrique', 'Miranda', 'Nava', 'admin@gmail.com', '$2y$10$SvSj6sB2lgEEvsmJGsRHTeOrz53eEEHM5xgG0e//VuXbK1eOBSRtS', 'administrador', NULL, 'activo', '2026-06-27 16:31:06'),
(2, 'Pedro', 'Torres', 'Pérez', 'ventas@gmail.com', '$2y$10$zBdnKPa9VaOLX4O.0PkfautO6qXy980imUlhQamI9i0X19bfWlOGi', 'ventas', 'pedro_torres.png', 'activo', '2026-06-23 20:49:47'),
(3, 'Jorge', 'González', 'Alvarado', 'compras@gmail.com', '$2y$10$3aNcqW0yxJ7wHdnZMpN7t.Cw08KPM/OsiVf2A/AhdxSfajRa6UOVO', 'compras', 'lnmb.png', 'activo', '2026-06-24 11:24:42'),
(5, 'Gabriela', 'Márquez', 'Vega', 'vega@mail.com', '$2y$10$fVTagsfp/h51nonLYqD5QOD6aRWELI06AzJkggffdMTNlWXSssiOe', 'ventas', 'lnmb.png', 'inactivo', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `ventas`
--

CREATE TABLE `ventas` (
  `id_venta` int NOT NULL,
  `codigo_venta` varchar(14) CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL,
  `id_cliente` int NOT NULL,
  `fecha_venta` date DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `iva` decimal(10,2) DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `estado` enum('Pendiente','Pagado','Enviado','Entregado') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `tipo_comprobante` enum('factura','nota','ticket') CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci NOT NULL DEFAULT 'ticket',
  `hora_venta` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;

--
-- Dumping data for table `ventas`
--

INSERT INTO `ventas` (`id_venta`, `codigo_venta`, `id_cliente`, `fecha_venta`, `subtotal`, `iva`, `total`, `estado`, `tipo_comprobante`, `hora_venta`) VALUES
(373, '1501202628393', 2, '2026-01-07', '400.00', '64.00', '464.00', 'Pagado', 'factura', '16:00:40'),
(374, '1501202699413', 1, '2026-01-07', '550.00', '88.00', '638.00', 'Pagado', 'ticket', '16:01:45'),
(378, '0702202685437', 1, '2026-02-07', '200.00', '32.00', '232.00', 'Pagado', 'ticket', '12:11:34'),
(379, '0702202620820', 1, '2026-02-07', '400.00', '64.00', '464.00', 'Pagado', 'ticket', '12:20:04'),
(380, '0902202612551', 1, '2026-02-09', '400.00', '64.00', '464.00', 'Pagado', 'ticket', '14:06:43'),
(381, '0902202690901', 8, '2026-02-09', '550.00', '88.00', '638.00', 'Pagado', 'factura', '14:07:42'),
(382, '0902202644378', 1, '2026-02-09', '200.00', '32.00', '232.00', 'Pagado', 'ticket', '14:24:29'),
(383, '0902202660761', 1, '2026-02-09', '250.00', '40.00', '290.00', 'Pagado', 'ticket', '14:25:03'),
(384, '2004202622695', 1, '2026-04-20', '270.00', '43.20', '313.00', 'Pagado', 'ticket', '16:33:36'),
(385, '2004202669768', 22, '2026-04-20', '520.00', '83.20', '603.00', 'Pagado', 'factura', '17:54:01');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cajas`
--
ALTER TABLE `cajas`
  ADD PRIMARY KEY (`id_caja`);

--
-- Indexes for table `caja_control`
--
ALTER TABLE `caja_control`
  ADD PRIMARY KEY (`id_control`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_caja` (`id_caja`);

--
-- Indexes for table `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  ADD PRIMARY KEY (`id_movimiento`),
  ADD KEY `id_control` (`id_control`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_venta` (`id_venta`);

--
-- Indexes for table `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indexes for table `clientes`
--
ALTER TABLE `clientes`
  ADD PRIMARY KEY (`idCliente`);

--
-- Indexes for table `codigos`
--
ALTER TABLE `codigos`
  ADD PRIMARY KEY (`idCodigo`),
  ADD KEY `idCliente` (`email`);

--
-- Indexes for table `compras`
--
ALTER TABLE `compras`
  ADD PRIMARY KEY (`id_compra`),
  ADD KEY `fk_compra_proveedor` (`id_proveedor`),
  ADD KEY `fk_compras_usuario` (`id_usuario`);

--
-- Indexes for table `detalles_compras`
--
ALTER TABLE `detalles_compras`
  ADD PRIMARY KEY (`id_detalle_compra`),
  ADD KEY `fk_detalle_compra` (`id_compra`),
  ADD KEY `fk_detalle_producto` (`id_producto`);

--
-- Indexes for table `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD PRIMARY KEY (`id_detalle_Venta`),
  ADD KEY `id_venta` (`id_venta`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indexes for table `login_intentos`
--
ALTER TABLE `login_intentos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `email` (`email`),
  ADD KEY `ip` (`ip`);

--
-- Indexes for table `presentaciones`
--
ALTER TABLE `presentaciones`
  ADD PRIMARY KEY (`id_presentacion`),
  ADD UNIQUE KEY `nombre` (`nombre`),
  ADD UNIQUE KEY `nombre_corto` (`nombre_corto`);

--
-- Indexes for table `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`) USING BTREE,
  ADD KEY `fk_subcategoria` (`id_subcategoria`),
  ADD KEY `fk_presentacion_producto` (`idPresentacion`);

--
-- Indexes for table `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id_proveedor`) USING BTREE;

--
-- Indexes for table `subcategorias`
--
ALTER TABLE `subcategorias`
  ADD PRIMARY KEY (`id_subcategoria`),
  ADD KEY `id_categoria` (`id_categoria`);

--
-- Indexes for table `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`idUsuario`);

--
-- Indexes for table `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id_venta`) USING BTREE,
  ADD UNIQUE KEY `codigo_Venta` (`codigo_venta`) USING BTREE,
  ADD KEY `id_cliente` (`id_cliente`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cajas`
--
ALTER TABLE `cajas`
  MODIFY `id_caja` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=219;

--
-- AUTO_INCREMENT for table `caja_control`
--
ALTER TABLE `caja_control`
  MODIFY `id_control` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  MODIFY `id_movimiento` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=231;

--
-- AUTO_INCREMENT for table `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=57;

--
-- AUTO_INCREMENT for table `clientes`
--
ALTER TABLE `clientes`
  MODIFY `idCliente` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- AUTO_INCREMENT for table `codigos`
--
ALTER TABLE `codigos`
  MODIFY `idCodigo` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `compras`
--
ALTER TABLE `compras`
  MODIFY `id_compra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=121;

--
-- AUTO_INCREMENT for table `detalles_compras`
--
ALTER TABLE `detalles_compras`
  MODIFY `id_detalle_compra` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=149;

--
-- AUTO_INCREMENT for table `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  MODIFY `id_detalle_Venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=413;

--
-- AUTO_INCREMENT for table `login_intentos`
--
ALTER TABLE `login_intentos`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `presentaciones`
--
ALTER TABLE `presentaciones`
  MODIFY `id_presentacion` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=221;

--
-- AUTO_INCREMENT for table `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id_proveedor` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=111;

--
-- AUTO_INCREMENT for table `subcategorias`
--
ALTER TABLE `subcategorias`
  MODIFY `id_subcategoria` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `idUsuario` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id_venta` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=386;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `caja_control`
--
ALTER TABLE `caja_control`
  ADD CONSTRAINT `caja_control_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `caja_control_ibfk_2` FOREIGN KEY (`id_caja`) REFERENCES `cajas` (`id_caja`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `caja_movimientos`
--
ALTER TABLE `caja_movimientos`
  ADD CONSTRAINT `caja_movimientos_ibfk_1` FOREIGN KEY (`id_control`) REFERENCES `caja_control` (`id_control`),
  ADD CONSTRAINT `caja_movimientos_ibfk_2` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`idUsuario`),
  ADD CONSTRAINT `caja_movimientos_ibfk_3` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`);

--
-- Constraints for table `compras`
--
ALTER TABLE `compras`
  ADD CONSTRAINT `fk_compra_proveedor` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id_proveedor`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_compras_usuario` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`idUsuario`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `detalles_compras`
--
ALTER TABLE `detalles_compras`
  ADD CONSTRAINT `fk_detalle_compras` FOREIGN KEY (`id_compra`) REFERENCES `compras` (`id_compra`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_detalle_producto` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `detalle_ventas`
--
ALTER TABLE `detalle_ventas`
  ADD CONSTRAINT `detalle_ventas_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id_venta`),
  ADD CONSTRAINT `detalle_ventas_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id_producto`);

--
-- Constraints for table `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_presentacion_producto` FOREIGN KEY (`idPresentacion`) REFERENCES `presentaciones` (`id_presentacion`) ON DELETE RESTRICT ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_subcategoria_producto` FOREIGN KEY (`id_subcategoria`) REFERENCES `subcategorias` (`id_subcategoria`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `subcategorias`
--
ALTER TABLE `subcategorias`
  ADD CONSTRAINT `fk_categoria_sub` FOREIGN KEY (`id_categoria`) REFERENCES `categorias` (`id_categoria`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Constraints for table `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_cliente`) REFERENCES `clientes` (`idCliente`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
