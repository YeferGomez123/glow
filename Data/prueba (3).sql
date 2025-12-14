-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 06-12-2025 a las 02:02:55
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `prueba`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `carritos`
--

CREATE TABLE `carritos` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `fecha_modificacion` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `carritos`
--

INSERT INTO `carritos` (`id`, `session_id`, `producto_id`, `cantidad`, `fecha_modificacion`) VALUES
(285, '180hegbphd9jr22acn67i311gk', 1, 2, '2025-10-28 19:55:42');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `catalogo_principal`
--

CREATE TABLE `catalogo_principal` (
  `id_producto` int(11) NOT NULL COMMENT 'Clave primaria del artículo',
  `nombre` varchar(100) NOT NULL COMMENT 'Nombre del producto',
  `talla` varchar(50) DEFAULT NULL COMMENT 'Talla o tallas disponibles (ej: S, M, L)',
  `color` varchar(50) DEFAULT NULL COMMENT 'Color o colores del producto',
  `precio` decimal(10,2) NOT NULL COMMENT 'Precio de venta unitario',
  `stock` int(11) NOT NULL DEFAULT 0 COMMENT 'Cantidad disponible en inventario',
  `imagen_url` varchar(255) DEFAULT NULL COMMENT 'Ruta de la imagen principal',
  `descripcion` text DEFAULT NULL COMMENT 'Descripción detallada del producto',
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `catalogo_principal`
--

INSERT INTO `catalogo_principal` (`id_producto`, `nombre`, `talla`, `color`, `precio`, `stock`, `imagen_url`, `descripcion`, `fecha_creacion`) VALUES
(15, 'Casco Ls2 Ff805 Thunder Carbon Racing ', 'S,M,L', 'Amarillo', 2500000.00, 20, 'https://http2.mlstatic.com/D_NQ_NP_791434-MLU70271939294_072023-O.webp', NULL, '2025-11-26 00:38:25'),
(17, 'Casco Arai Quantum-x - Wave - Xl Xl Xlrg', 'S,M,L', 'Multicolor', 5000000.00, 10, 'https://http2.mlstatic.com/D_NQ_NP_2X_931898-MCO89012095895_072025-F.webp', NULL, '2025-11-26 00:49:36'),
(18, 'Casco de Moto AGV Pista GP', 'S,M,L', 'Negro', 4600000.00, 20, 'https://tse2.mm.bing.net/th/id/OIP.OVeS2x78LqCKD2IU6aBYUgHaHa?rs=1&pid=ImgDetMain&o=7&rm=3', NULL, '2025-11-26 00:56:05'),
(19, ' Casco Ruroc | ATLAS 4.0', 'S,M,L', 'Negro', 4500000.00, 20, 'https://www.ruroc.com/media/catalog/product/c/o/core_carbon.png?optimize=high&fit=bounds&height=&width=&canvas=:&format=jpeg', NULL, '2025-11-26 01:00:26');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `contacto`
--

CREATE TABLE `contacto` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `mensaje` text NOT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pagos`
--

CREATE TABLE `pagos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `numero_tarjeta` varchar(20) NOT NULL,
  `fecha_expiracion` varchar(5) NOT NULL,
  `cvv` varchar(4) NOT NULL,
  `fecha_pago` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `pagos`
--

INSERT INTO `pagos` (`id`, `nombre`, `email`, `total`, `numero_tarjeta`, `fecha_expiracion`, `cvv`, `fecha_pago`) VALUES
(8, 'sadasdadsasda', 'astadani1004@gmail.com', 445000.00, '8764643614313131', '02/26', '222', '2025-09-19 18:47:17'),
(9, 'sadasdadsasda', 'astadani1004@gmail.com', 415000.00, '8764643614313131', '02/26', '123', '2025-09-30 15:38:14'),
(10, 'sadasdadsasda', 'astadani1004@gmail.com', 140000.00, '8764643614313131', '02/26', '123', '2025-09-30 15:49:25'),
(11, 'sadasdadsasda', 'astadani1004@gmail.com', 480000.00, '8764643614313131', '02/26', '412', '2025-09-30 15:55:46'),
(12, 'sadasdadsasda', 'astadani1004@gmail.com', 75000.00, '8764643614313131', '02/26', '133', '2025-10-02 15:52:46'),
(13, 'sadasdadsasda', 'astadani1004@gmail.com', 75000.00, '8764643613131314', '02/26', '123', '2025-10-02 15:59:28'),
(14, 'juan', 'af@gmail.com', 4500000.00, '1234567891022023', '21/02', '6666', '2025-11-29 00:42:04'),
(15, 'juan', 'luneto2005a@gmail.com', 15000.00, '1234567891022023', '21/02', '777', '2025-11-29 00:46:06'),
(16, 'juan', 'luneto2005a@gmail.com', 21200000.00, '1234567891022023', '21/02', '202', '2025-12-04 04:43:38'),
(17, 'juan', 'luneto2005a@gmail.com', 9100000.00, '1234567891022023', '21/02', '547', '2025-12-04 04:44:52'),
(18, 'juan', 'luneto2005a@gmail.com', 9200000.00, '1234567891022023', '21/02', '545', '2025-12-04 04:47:18'),
(19, 'a', 'luneto2005c@gmail.com', 24100000.00, '1111111111111111', '11/11', '123', '2025-12-04 16:08:21'),
(20, 'lorena', 'luneto2005c@gmail.com', 23600000.00, '4444444444444444', '12/12', '123', '2025-12-04 16:36:54'),
(21, 'yefer', 'yefer@gmail.com', 24600000.00, '6666666666666666', '33/33', '2222', '2025-12-06 00:18:22');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `precio` decimal(10,2) NOT NULL,
  `en_oferta` tinyint(1) NOT NULL DEFAULT 0,
  `precio_oferta` decimal(10,2) DEFAULT NULL,
  `stock` int(11) NOT NULL,
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `precio`, `en_oferta`, `precio_oferta`, `stock`, `imagen`) VALUES
(2, 'HOLAaaa', 200000.00, 1, 10000.00, 27, 'https://tse1.explicit.bing.net/th/id/OIP.dJ4CaN6ZoiBungcBejF59wHaIZ?rs=1&pid=ImgDetMain&o=7&rm=3'),
(3, 'Pantalón Jean', 19000.00, 1, 15000.00, 10, 'https://tse3.mm.bing.net/th/id/OIP.krKKlvmJ-n_DFPxP3bQ5ZQHaHa?rs=1&pid=ImgDetMain&o=7&rm=3'),
(5, 'Camiseta blanca', 110000.00, 0, 100000.00, 10, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resenas`
--

CREATE TABLE `resenas` (
  `id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `nombre_usuario` varchar(100) NOT NULL,
  `calificacion` int(1) NOT NULL,
  `comentario` text DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resenas`
--

INSERT INTO `resenas` (`id`, `producto_id`, `nombre_usuario`, `calificacion`, `comentario`, `fecha`) VALUES
(1, 1, 'FEF', 5, 'FEFE', '2025-12-05 23:46:00');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `apellidos` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `rol` varchar(50) NOT NULL DEFAULT 'cliente',
  `telefono` varchar(20) DEFAULT NULL,
  `novedades` tinyint(1) NOT NULL DEFAULT 0,
  `reset_token` varchar(10) DEFAULT NULL,
  `reset_token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellidos`, `email`, `password`, `rol`, `telefono`, `novedades`, `reset_token`, `reset_token_expiry`) VALUES
(1, 'Dino', 'Dain', 'dino1234@gmail.com', 'Dino123', 'cliente', '+573108546784', 1, NULL, NULL),
(2, 'Admin', 'Glow', 'admin@glowshowup.com', '$2y$10$RckPqaWBYxkxuynVSEB3eu2o05S9tu.TRe/bddBWQqWPjt14fv3gK', 'admin', NULL, 0, NULL, NULL),
(4, 'loren', 'castro arias', 'afiliacionestructuras.25@gmail.com', '111111111111', 'cliente', '+577415263', 0, NULL, NULL),
(5, 'loren', 'castro arias', 'afiliacionestructuras.2@gmail.com', '55555555555', 'cliente', '+577415263', 0, NULL, NULL),
(6, 'loren', 'castro arias', 'afiliacionestructurs.2@gmail.com', '555', 'cliente', '+577415263', 0, NULL, NULL),
(7, 'loren', 'castro arias', 'af@gmail.com', '666666666', 'cliente', '+577415263', 0, NULL, NULL),
(8, 'loren', 'juan araña', 'prueba@gmail.com', '123456789', 'cliente', '+577415263', 0, NULL, NULL),
(9, 'lorena', 'juan arañaaaa', 'pruebas@gmail.com', '111111111111111111', 'cliente', '+577415263', 0, NULL, NULL),
(10, 'lorena', 'juan arañaaaa', 'prueba20@gmail.com', '123456789', 'cliente', '+577415263', 0, NULL, NULL),
(11, 'lorena', 'juan arañaaaa', 'luneto2005c@gmail.com', '123456789', 'cliente', '+577415263', 0, '208712', '2025-12-04 22:05:29'),
(12, 'juan', 'juan arañaaaa', 'lunetobruce1210@gmail.com', '123456', 'cliente', '+577415263', 0, NULL, NULL),
(13, 'Yeferr', 'Gomez', 'gomezyefer947@gmail.com', '$2y$10$RckPqaWBYxkxuynVSEB3eu2o05S9tu.TRe/bddBWQqWPjt14fv3gK', 'cliente', '+573124404035', 1, NULL, NULL),
(14, 'Andres', 'Gomez', 'yefer@gmail.com', '$2y$10$VAPTWkFHleJxpXZQWNKNhuji7dqAr2PfDxL1Z9Recdu9BOontwzMi', 'cliente', '+573208100668', 1, NULL, NULL),
(15, 'Yefer', 'Gomez', 'andresgomez@gmail.com', '$2y$10$Wg1UsBhA.Z./CBmBxGIgbez1xzBW6VDztIbkWdQ04/m4ZHIMftBxe', 'cliente', '+573124404036', 1, NULL, NULL);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `carritos`
--
ALTER TABLE `carritos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `catalogo_principal`
--
ALTER TABLE `catalogo_principal`
  ADD PRIMARY KEY (`id_producto`);

--
-- Indices de la tabla `contacto`
--
ALTER TABLE `contacto`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `pagos`
--
ALTER TABLE `pagos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `resenas`
--
ALTER TABLE `resenas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `carritos`
--
ALTER TABLE `carritos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=287;

--
-- AUTO_INCREMENT de la tabla `catalogo_principal`
--
ALTER TABLE `catalogo_principal`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT COMMENT 'Clave primaria del artículo', AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `contacto`
--
ALTER TABLE `contacto`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `pagos`
--
ALTER TABLE `pagos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT de la tabla `resenas`
--
ALTER TABLE `resenas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
