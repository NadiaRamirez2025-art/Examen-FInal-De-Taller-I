-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 15-12-2026 a las 20:45:57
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
-- Base de datos: `ramirez_nadia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id_categoria` int(11) NOT NULL,
  `descripcion` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `activo` int(2) NOT NULL DEFAULT 1,
  `img` varchar(300) CHARACTER SET utf8 COLLATE utf8_unicode_ci NOT NULL,
  `categoria_eliminada` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id_categoria`, `descripcion`, `activo`, `img`, `categoria_eliminada`) VALUES
(27, 'Cremas', 1, '', 'NO'),
(28, 'Maquillaje', 1, '', 'NO'),
(29, 'Accesorios', 1, '', 'NO'),
(30, 'Set', 1, '', 'NO'),
(31, 'prueba 2', 1, '', 'SI');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `mensajes`
--

CREATE TABLE `mensajes` (
  `id_mensaje` int(11) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `fecha_envio` date NOT NULL DEFAULT current_timestamp(),
  `fuente` varchar(20) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `nombre_emisor` varchar(70) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `apellido` varchar(20) NOT NULL,
  `email` varchar(70) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `mensaje` varchar(1000) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `motivo` varchar(30) NOT NULL,
  `estado` int(4) NOT NULL DEFAULT 1,
  `respondido` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `mensajes`
--

INSERT INTO `mensajes` (`id_mensaje`, `usuario`, `fecha_envio`, `fuente`, `nombre_emisor`, `apellido`, `email`, `mensaje`, `motivo`, `estado`, `respondido`) VALUES
(56, '', '2026-01-20', '', 'Nadia', '', 'nadiarzz2019@gmail.com', 'Información.', 'Quiero info.', 1, 'NO'),
(57, '', '2026-01-20', '', 'Nadia', '', 'nadiarzz2019@gmail.com', 'ayuda', 'ayuda', 1, 'SI'),
(58, '', '2026-01-20', '', 'franco', '', 'fg@gmail.com', 'info', 'ayuda', 1, 'NO'),
(59, 'usuario', '2026-01-20', '', 'usuario', '', 'usuario@gmail.com', 'ver q onda', 'ver q onda', 1, 'NO'),
(60, 'usuario', '2026-11-30', '', 'usuario', '', 'usuario@gmail.com', 'modo prueba', 'ayuda', 1, 'SI'),
(61, 'usuario', '2026-12-14', '', 'usuario', '', 'usuario@gmail.com', 'caso de prueba 26', 'Caso de prueba 26', 1, 'SI');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `perfiles`
--

CREATE TABLE `perfiles` (
  `perfil_id` int(11) NOT NULL,
  `descripcion` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `perfiles`
--

INSERT INTO `perfiles` (`perfil_id`, `descripcion`) VALUES
(1, 'administrador'),
(2, 'cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id_producto` int(11) NOT NULL,
  `nombre_prod` varchar(100) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `imagen` varchar(200) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `categoria_id` int(11) NOT NULL,
  `precio` float(10,2) NOT NULL,
  `precio_vta` float(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `stock_min` int(11) NOT NULL,
  `eliminado` varchar(10) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT 'NO',
  `unidadesVendidas` int(11) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id_producto`, `nombre_prod`, `imagen`, `categoria_id`, `precio`, `precio_vta`, `stock`, `stock_min`, `eliminado`, `unidadesVendidas`) VALUES
(125, 'Globos Helados', '1768931059_56c1db8afec58d470035.jpg', 29, 80582.00, 80582.00, 8, 3, 'NO', 0),
(126, 'Rodillo masejeador de Jade', '1768931516_e0cec12718b8bbfe5a41.jpg', 29, 15094.00, 15094.00, 12, 3, 'NO', 0),
(127, 'Rodillo Masajeador Jade Kit Facial Relajacioón + Piedra Gua Sa', '1768931613_8dec3f9fcb68b3938383.jpg', 30, 45000.00, 45000.00, 13, 3, 'NO', 0),
(128, 'Bean\'sCabin bean water essence  ', '1768931708_64eca23403f33d52dc02.jpg', 27, 67659.00, 67659.00, 17, 3, 'NO', 0),
(129, 'Gel Cream Heimish Watermelon', '1768931779_ee46676a3a0f4c733ed2.jpg', 27, 78900.00, 78900.00, 20, 3, 'NO', 0),
(130, 'Speick Sun Sonnencreme LSF 50', '1768931896_1c4f4604c30b804c0e8f.jpg', 27, 43865.00, 43865.00, 10, 3, 'NO', 0),
(131, 'Sun Scream SPF50', '1768931973_64dc233aca6e126c553e.jpg', 27, 459000.00, 459000.00, 10, 3, 'NO', 0),
(132, 'Tonico Active Pureness Confort Zone', '1768932038_78f36dc9ecf5904960f9.jpg', 27, 48900.00, 48900.00, 8, 3, 'NO', 0),
(133, 'Bioderma Sebium Hydra', '1768932171_ace6d2a0ef73efa59006.jpg', 27, 50000.00, 50000.00, 8, 3, 'NO', 0),
(134, 'GLAMFOX Rosehip Face Cream ', '1768932245_993069142a3646e37a53.jpg', 27, 32897.00, 32897.00, 12, 3, 'NO', 0),
(135, 'Skin By Zaron Exfoliating ', '1768932326_b34ddac19e3766de70be.jpg', 27, 75321.00, 75321.00, 14, 3, 'NO', 0),
(136, 'Hidratante Clinique Moisture Surge Intense', '1768932408_dcfd848994074dd13bf5.jpg', 27, 47629.00, 47629.00, 10, 3, 'NO', 0),
(137, 'Paleta de Sombras LIAC', '1768932456_2d145260f6f37e776977.jpg', 28, 15000.00, 15000.00, 20, 5, 'NO', 0),
(138, 'Glossier Almond Monochrome ', '1768932538_deb7a81714f62a74b111.jpg', 28, 43779.00, 43779.00, 16, 5, 'NO', 0),
(139, 'Paleta de Beauty Creations Guadarrama', '1768932606_93e8c9088f2fac9fb187.jpg', 28, 63755.00, 63755.00, 10, 3, 'NO', 0),
(140, 'Base de Maquillaje en Polvo MAC', '1768932654_654e14cd73c2002ad68f.jpg', 28, 22432.00, 22432.00, 20, 5, 'NO', 0),
(141, 'Polvo Traslucidos Loose Powder Atenea', '1768932718_3295e6ddd5c8cf577a23.jpg', 28, 39245.00, 39245.00, 9, 3, 'NO', 0),
(142, 'Polvo Rosa Mushi Beauty', '1768932779_629625ac4313674b2a56.jpg', 28, 18455.00, 18455.00, 10, 3, 'NO', 0),
(143, 'Maybelline Mascara Sky Hight Black', '1768932839_0d9d5077de2902ae70f6.jpg', 28, 5600.00, 5600.00, 19, 3, 'NO', 0),
(144, 'Maybelline Mascara Lash Sensational', '1768932899_112b171f0924697738bd.jpg', 28, 10000.00, 10000.00, 20, 2, 'NO', 0),
(145, 'Bolsa Sanitaria Portatil ', '1768932992_d66e7e6b99192cd939a0.jpg', 29, 4500.00, 4500.00, 10, 3, 'NO', 0),
(146, 'Faced Mascara Ribbon Wrapped Lash', '1768933070_f4d445e80142ff5b4d3d.jpg', 28, 15200.00, 15200.00, 20, 3, 'NO', 0),
(147, 'Espejo de Maquillaje Portatil', '1768933122_c1743a9df19e359d8380.jpg', 29, 5000.00, 5000.00, 7, 4, 'NO', 0),
(148, 'Set Manicura-Pedicura ', '1768933167_2bf8ec31c9c574754e87.jpg', 30, 34000.00, 34000.00, 12, 4, 'NO', 0),
(149, 'Lip Fenty Glow', '1768933233_9d7a1fdd476c0c8f1a69.jpg', 28, 34900.00, 34900.00, 12, 2, 'NO', 0),
(150, 'Gloss Bomb Fenty Beauty', '1768933300_c70897ca8c84ec836edc.jpg', 28, 34290.00, 34290.00, 12, 2, 'NO', 0),
(151, 'Erez Pera Labial De Mango Natural', '1768933369_93a2716f9e2576ae354c.jpg', 28, 26890.00, 26890.00, 11, 1, 'NO', 0),
(152, 'Base Mate Beauty Creations ', '1768933427_acb92a5bb1296dade2a8.jpg', 28, 48900.00, 48900.00, 7, 4, 'NO', 0),
(153, 'Base Press Sophia Noir', '1768933484_2732b639f16fd99062ad.jpg', 28, 43789.00, 43789.00, 5, 3, 'NO', 0),
(154, 'Set Esmaltes Colores Pastel', '1768933543_3dcb5f6005a09c835e4e.jpg', 30, 20000.00, 20000.00, 6, 1, 'NO', 0),
(155, 'Set de uñas Pink', '1768933592_37d9f369ddf5d757f6a2.jpg', 30, 19254.00, 19254.00, 5, 1, 'NO', 0),
(156, 'Set de Baño', '1768933635_061e6fc474fee53583d1.jpg', 30, 67999.00, 67999.00, 7, 1, 'NO', 0),
(157, 'Cepillo De Bambú Exfoliante Para Cuerpo', '1768933684_58cf4bcdfb6bb0c198ec.jpg', 29, 100000000.00, 2222222.00, 9, 4, 'NO', 0),
(158, 'Rascador De Masa Guasha de Resina', '1768933739_5dfa974e6801208c7688.jpg', 30, 100000.00, 100000.00, 4, 2, 'NO', 0),
(159, 'Set esmalte colores Pasteles', '1768933775_9f736e60e8fce79e4e44.jpg', 30, 35987.00, 35987.00, 3, 1, 'NO', 0),
(160, 'caso prueba', '1797264398_a8bd3ea9cefb2031aeac.jpeg', 31, 666666.00, 66666.00, 66666, 1, 'NO', 0);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id_usuario` int(11) NOT NULL,
  `nombre` varchar(30) NOT NULL,
  `apellido` varchar(30) NOT NULL,
  `email` varchar(50) NOT NULL,
  `usuario` varchar(20) NOT NULL,
  `pass` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
  `perfil_id` int(11) NOT NULL,
  `baja` varchar(2) NOT NULL DEFAULT 'NO'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id_usuario`, `nombre`, `apellido`, `email`, `usuario`, `pass`, `perfil_id`, `baja`) VALUES
(62, 'usuario', 'usuario', 'usuario@gmail.com', 'usuario', '$2y$10$KcCtWVyvCVTrdAnS0AORDu5sxogOoZiI.ooXJfV0YyJPlCGZGMmcy', 2, 'NO'),
(63, 'admin', 'admin', 'admin@gmail.com', 'admin', '$2y$10$6MRAVax/hnWGPm64.AojZOYrqt2wTY3HHQYfhAKI/KdYeYzKKxEi.', 1, 'NO'),
(69, 'Azul', 'Ramirez', 'azul@gmail.com', 'AzulRA', '$2y$10$XhPA8yv2RyLj.TohP8JH1O0ekXXNeXyjCAOcTGAXjYQfcpRV1tDEq', 2, 'NO'),
(70, 'Nadia', 'Ramirez', 'Nadia@gmail.com', 'Nadia', '$2y$10$ay2Iq.WQd3PhXUVhsQNO4e1WCs7bU3FrB3ciNyH9hY5dYThiHEl4u', 2, 'NO'),
(71, 'francisco', 'lopez', 'fl@gmail.com', 'fluser', '$2y$10$uGNfV0./fskJKJWfBFXyteCFlLRltIC/65B6TTU2lHvEN/90z4OZO', 2, 'SI');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_cabecera`
--

CREATE TABLE `ventas_cabecera` (
  `id_cabecera` int(11) NOT NULL,
  `fecha` date NOT NULL DEFAULT current_timestamp(),
  `usuario_id` int(11) NOT NULL,
  `total_venta` float(10,2) NOT NULL,
  `forma_pago` varchar(20) NOT NULL DEFAULT 'efectivo'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas_cabecera`
--

INSERT INTO `ventas_cabecera` (`id_cabecera`, `fecha`, `usuario_id`, `total_venta`, `forma_pago`) VALUES
(61, '2026-11-30', 62, 135987.00, 'efectivo'),
(62, '2026-12-10', 62, 135998.00, 'efectivo'),
(63, '2026-12-10', 62, 124588.00, 'tarjeta_debito'),
(64, '2026-12-10', 62, 38400.00, 'tarjeta_credito'),
(65, '2026-12-10', 62, 87578.00, 'tarjeta_debito'),
(66, '2026-12-10', 62, 25600.00, 'transferencia'),
(67, '2026-12-10', 62, 48900.00, 'transferencia'),
(68, '2026-12-10', 62, 107578.00, 'transferencia'),
(69, '2026-12-10', 62, 135998.00, 'tarjeta_debito'),
(70, '2026-12-10', 62, 75679.00, 'transferencia'),
(71, '2026-12-14', 62, 439663.00, 'transferencia');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas_detalle`
--

CREATE TABLE `ventas_detalle` (
  `id_detalle` int(11) NOT NULL,
  `venta_id` int(11) NOT NULL,
  `producto_id` int(11) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `precio` float(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `ventas_detalle`
--

INSERT INTO `ventas_detalle` (`id_detalle`, `venta_id`, `producto_id`, `cantidad`, `precio`) VALUES
(56, 61, 159, 1, 35987.00),
(57, 61, 158, 1, 100000.00),
(58, 62, 156, 2, 135998.00),
(59, 63, 153, 1, 43789.00),
(60, 63, 157, 1, 12800.00),
(61, 63, 156, 1, 67999.00),
(62, 64, 157, 3, 38400.00),
(63, 65, 153, 2, 87578.00),
(64, 66, 157, 2, 25600.00),
(65, 67, 152, 1, 48900.00),
(66, 68, 154, 1, 20000.00),
(67, 68, 153, 2, 87578.00),
(68, 69, 156, 2, 135998.00),
(69, 70, 151, 1, 26890.00),
(70, 70, 153, 1, 43789.00),
(71, 70, 147, 1, 5000.00),
(72, 71, 147, 2, 10000.00),
(73, 71, 143, 1, 5600.00),
(74, 71, 125, 2, 161164.00),
(75, 71, 135, 1, 75321.00),
(76, 71, 153, 2, 87578.00),
(77, 71, 158, 1, 100000.00);

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  ADD PRIMARY KEY (`id_mensaje`);

--
-- Indices de la tabla `perfiles`
--
ALTER TABLE `perfiles`
  ADD PRIMARY KEY (`perfil_id`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id_producto`),
  ADD KEY `categoria_id` (`categoria_id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `usuario` (`usuario`),
  ADD KEY `perfil_id` (`perfil_id`);
ALTER TABLE `usuarios` ADD FULLTEXT KEY `usuario_2` (`usuario`);

--
-- Indices de la tabla `ventas_cabecera`
--
ALTER TABLE `ventas_cabecera`
  ADD PRIMARY KEY (`id_cabecera`),
  ADD KEY `usuario_id` (`usuario_id`);

--
-- Indices de la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  ADD PRIMARY KEY (`id_detalle`),
  ADD KEY `venta_id` (`venta_id`),
  ADD KEY `producto_id` (`producto_id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT de la tabla `mensajes`
--
ALTER TABLE `mensajes`
  MODIFY `id_mensaje` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT de la tabla `perfiles`
--
ALTER TABLE `perfiles`
  MODIFY `perfil_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id_producto` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=161;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT de la tabla `ventas_cabecera`
--
ALTER TABLE `ventas_cabecera`
  MODIFY `id_cabecera` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=72;

--
-- AUTO_INCREMENT de la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  MODIFY `id_detalle` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=78;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`categoria_id`) REFERENCES `categorias` (`id_categoria`);

--
-- Filtros para la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD CONSTRAINT `usuarios_ibfk_1` FOREIGN KEY (`perfil_id`) REFERENCES `perfiles` (`perfil_id`);

--
-- Filtros para la tabla `ventas_cabecera`
--
ALTER TABLE `ventas_cabecera`
  ADD CONSTRAINT `ventas_cabecera_ibfk_1` FOREIGN KEY (`usuario_id`) REFERENCES `usuarios` (`id_usuario`);

--
-- Filtros para la tabla `ventas_detalle`
--
ALTER TABLE `ventas_detalle`
  ADD CONSTRAINT `ventas_detalle_ibfk_1` FOREIGN KEY (`venta_id`) REFERENCES `ventas_cabecera` (`id_cabecera`),
  ADD CONSTRAINT `ventas_detalle_ibfk_2` FOREIGN KEY (`producto_id`) REFERENCES `productos` (`id_producto`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
