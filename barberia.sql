-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 16-08-2025 a las 12:05:25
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
-- Base de datos: `barberia`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias`
--

CREATE TABLE `categorias` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `categorias`
--

INSERT INTO `categorias` (`id`, `nombre`) VALUES
(1, 'Geles'),
(2, 'Tijeras'),
(5, 'Afeitadoras'),
(6, 'Patilleras');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios`
--

CREATE TABLE `comentarios` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `comentario` text DEFAULT NULL,
  `estrellas` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `comentarios`
--

INSERT INTO `comentarios` (`id`, `id_usuario`, `comentario`, `estrellas`, `fecha`, `hora`) VALUES
(3, 2, 'aceptable', 3, '2025-07-27', '23:54:13'),
(4, 2, 'los productos llegaron bien, son de buena calidad', 4, '2025-07-27', '23:57:09'),
(5, 2, 'me llego tarde', 2, '2025-07-27', '23:57:22'),
(6, 2, 'buena calidad de productos y excelente atenciÃ³n al cliente. El local esta en buen estado e higiene', 5, '2025-07-27', '23:58:03'),
(7, 3, 'Los productos son de buena calidad', 4, '2025-07-28', '00:22:18');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_pedido`
--

CREATE TABLE `detalle_pedido` (
  `id` int(11) NOT NULL,
  `id_pedido` int(11) DEFAULT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `cantidad` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `detalle_pedido`
--

INSERT INTO `detalle_pedido` (`id`, `id_pedido`, `id_producto`, `precio`, `cantidad`) VALUES
(1, 1, 3, 1000.00, 3),
(2, 1, 5, 2343.00, 3),
(3, 2, 3, 1000.00, 5),
(4, 2, 5, 2343.00, 5),
(5, 3, 3, 1000.00, 2),
(6, 3, 5, 2343.00, 4),
(7, 4, 3, 1000.00, 4),
(8, 4, 5, 2343.00, 7),
(9, 5, 3, 1000.00, 2),
(10, 5, 5, 2500.00, 3),
(11, 5, 7, 1200.00, 2),
(12, 6, 5, 2500.00, 9),
(13, 7, 3, 1000.00, 2),
(14, 7, 7, 1200.00, 2),
(15, 8, 3, 1000.00, 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `detalle_venta`
--

CREATE TABLE `detalle_venta` (
  `id` int(11) NOT NULL,
  `id_venta` int(11) NOT NULL,
  `nombre_producto` varchar(255) NOT NULL,
  `id_producto` int(11) DEFAULT NULL,
  `precio_unitario` decimal(10,2) NOT NULL,
  `cantidad` int(11) NOT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `detalle_venta`
--

INSERT INTO `detalle_venta` (`id`, `id_venta`, `nombre_producto`, `id_producto`, `precio_unitario`, `cantidad`, `subtotal`) VALUES
(1, 11, 'Tijeras', 5, 2343.00, 2, 4686.00),
(2, 11, 'Cera para cabello', 3, 1000.00, 1, 1000.00),
(3, 12, 'Cera para cabello', 3, 1000.00, 2, 2000.00),
(4, 13, 'Tijeras', 5, 2343.00, 2, 4686.00),
(5, 13, 'Cera para cabello', 3, 1000.00, 3, 3000.00),
(6, 14, 'Cera para cabello', 3, 1000.00, 2, 2000.00),
(7, 14, 'Tijeras', 5, 2500.00, 1, 2500.00),
(8, 15, 'Cera para cabello', 3, 1000.00, 2, 2000.00),
(9, 15, 'Tijeras', 5, 2500.00, 1, 2500.00),
(10, 15, 'Gel para el cabello', 7, 1200.00, 3, 3600.00),
(11, 16, 'Gel para el cabello', 7, 1200.00, 5, 6000.00),
(12, 16, 'Tijeras', 5, 2500.00, 2, 5000.00),
(13, 16, 'Cera para cabello', 3, 1000.00, 4, 4000.00),
(14, 17, 'Cera para cabello', 3, 1000.00, 5, 5000.00),
(15, 17, 'Gel para el cabello', 7, 1200.00, 5, 6000.00),
(16, 17, 'Tijeras', 5, 2500.00, 1, 2500.00),
(17, 17, 'Patillera', 18, 2000.00, 1, 2000.00),
(18, 18, 'Cera para cabello', 3, 1000.00, 5, 5000.00),
(19, 18, 'Gel para el cabello', 7, 1200.00, 5, 6000.00),
(20, 18, 'Tijeras', 5, 2500.00, 1, 2500.00),
(21, 18, 'Patillera', 18, 2000.00, 1, 2000.00);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pedidos`
--

CREATE TABLE `pedidos` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `id_proveedor` int(11) DEFAULT NULL,
  `fecha` date DEFAULT NULL,
  `hora` time DEFAULT NULL,
  `total` decimal(10,2) DEFAULT NULL,
  `metodo_pago` varchar(50) DEFAULT NULL,
  `estado` varchar(50) DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `pedidos`
--

INSERT INTO `pedidos` (`id`, `id_usuario`, `id_proveedor`, `fecha`, `hora`, `total`, `metodo_pago`, `estado`) VALUES
(1, 1, 1, '2025-07-22', '13:52:29', 10029.00, 'efectivo', 'entregado'),
(2, 1, 1, '2025-07-22', '13:53:55', 16715.00, 'efectivo', 'cancelado'),
(3, 1, 1, '2025-07-22', '14:23:28', 11372.00, 'efectivo', 'entregado'),
(4, 1, 1, '2025-07-22', '17:08:00', 20401.00, 'efectivo', 'cancelado'),
(5, 1, 1, '2025-07-27', '21:45:24', 11900.00, 'efectivo', 'cancelado'),
(6, 1, 2, '2025-07-27', '21:57:40', 22500.00, 'transferencia', 'entregado'),
(7, 1, 1, '2025-07-27', '22:01:43', 4400.00, 'transferencia', 'entregado'),
(8, 1, 1, '2025-08-11', '20:09:56', 5000.00, 'transferencia', 'cancelado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `productos`
--

CREATE TABLE `productos` (
  `id` int(11) NOT NULL,
  `nombre` varchar(50) DEFAULT NULL,
  `descripcion` text DEFAULT NULL,
  `precio` decimal(10,2) DEFAULT NULL,
  `stock` int(11) DEFAULT NULL,
  `categoria` int(11) DEFAULT NULL,
  `imagen` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `productos`
--

INSERT INTO `productos` (`id`, `nombre`, `descripcion`, `precio`, `stock`, `categoria`, `imagen`) VALUES
(3, 'Cera para cabello', 'profesional', 1000.00, 43, 1, 'imagenes/images (1).jpeg'),
(5, 'Tijeras', 'Multifuncion', 2500.00, 39, 2, 'imagenes/images.jpeg'),
(7, 'Gel para el cabello', 'MÃ¡xima duraciÃ³n', 1200.00, 12, 1, 'imagenes/images (2).jpeg'),
(18, 'Patillera', 'uso profesional para barberÃ­as', 2000.00, 24, 6, 'imagenes/images (3).jpeg');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `proveedores`
--

CREATE TABLE `proveedores` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `direccion` text DEFAULT NULL,
  `telefono` int(11) DEFAULT NULL,
  `pagina_web` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `proveedores`
--

INSERT INTO `proveedores` (`id`, `nombre`, `direccion`, `telefono`, `pagina_web`) VALUES
(1, 'Mayorista S.R.L', 'Av. Nestor Kirchner 1450', 324325443, 'mayoristasrl.com'),
(2, 'Proveedor 2 ', 'xxxxxx', 5436576, 'proveedor2.com');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) DEFAULT NULL,
  `apellido` varchar(100) DEFAULT NULL,
  `correo` varchar(250) DEFAULT NULL,
  `pass` varchar(250) DEFAULT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `rol` varchar(15) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `nombre`, `apellido`, `correo`, `pass`, `telefono`, `rol`) VALUES
(1, 'Cristian', 'Barrios', 'admin@gmail.com', '$2y$10$TnazvELwY8NFB2TdsFAWNuagUn7w4E01Jo0outyLhAd.1cv0H60Oq', '3704823807', 'admin'),
(2, 'Patricia', 'Gomez', 'patricia@gmail.com', '$2y$10$2vu1YT7KzlHbrakJsDMBJu796d0hHrnx5Fqzlw6eq8.b4RNmqZIVG', '543543545', 'cliente'),
(3, 'Kevin', 'Gonzalez', 'kevin@gmail.com', '$2y$10$GjDp3dApgzbBnYkc9mYt2.26ia1tnk.NagdsXYf4DtKmnNio7usUi', '098203432', 'cliente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ventas`
--

CREATE TABLE `ventas` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) NOT NULL,
  `fecha` date NOT NULL,
  `hora` time NOT NULL,
  `metodo_pago` varchar(50) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `nombre_receptor` varchar(100) NOT NULL,
  `telefono` varchar(20) DEFAULT NULL,
  `direccion` text NOT NULL,
  `ciudad` varchar(100) DEFAULT NULL,
  `provincia` varchar(100) DEFAULT NULL,
  `pais` varchar(100) DEFAULT NULL,
  `codigo_postal` varchar(10) DEFAULT NULL,
  `notas_envio` text DEFAULT NULL,
  `tipo_envio` varchar(50) NOT NULL,
  `estado_envio` varchar(50) DEFAULT 'pendiente'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Volcado de datos para la tabla `ventas`
--

INSERT INTO `ventas` (`id`, `id_usuario`, `fecha`, `hora`, `metodo_pago`, `total`, `nombre_receptor`, `telefono`, `direccion`, `ciudad`, `provincia`, `pais`, `codigo_postal`, `notas_envio`, `tipo_envio`, `estado_envio`) VALUES
(11, 2, '2025-07-26', '21:32:50', 'efectivo', 5686.00, 'Cristian', '5436576', 'ijfriejojgeorr', 'Formosa', 'Formosa', 'Argentina', '3600', '', 'retiro_local', 'entregado'),
(12, 2, '2025-07-26', '22:01:24', 'mercado_pago', 2000.00, 'Cristian', '3534252', 't43t43tt', 'Formosa', 'Formosa', 'Argentina', '3600', 'hola', 'envio_domicilio', 'entregado'),
(13, 2, '2025-07-27', '14:49:42', 'efectivo', 7686.00, 'Cristian', '3534252', 'ijfriejojgeorr', 'Formosa', 'Formosa', 'Argentina', '3600', 'ferifoer', 'retiro_local', 'entregado'),
(14, 2, '2025-08-01', '16:02:29', 'efectivo', 4500.00, 'Cristian', '3534252', 'rthyjkytktyktkujkujkszf6yjte57jyn', 'Formosa', 'Formosa', 'Argentina', '3600', 'Quiero que me llegue en buen estado', 'retiro_local', 'entregado'),
(15, 2, '2025-08-01', '18:00:02', 'tarjeta', 8100.00, 'David', '1000', 'Farol10casa9Barrionuevaformosa', 'ciudad de buenos aires', 'Formosa', 'Argentina', '3600', 'que mi paquete llege en buenas condiciones\n', 'moto', 'cancelado'),
(16, 3, '2025-07-28', '00:15:27', 'mercado_pago', 15000.00, 'Kevin Ezequiel Gonzalez', '2350932095', 'bla bla bla', 'Ciudad de Buenos Aires', 'Buenos Aires', 'Argentina', 'C8934', 'Nada', 'envio_domicilio', 'entregado'),
(17, 3, '2025-08-11', '20:14:13', 'transferencia', 15500.00, 'Cristian', 'Rodriguez', 'jytkyukyylyrl', 'Ciudad de Buenos Aires', 'Buenos Aires', 'Argentina', '324324', '', 'correo', 'cancelado'),
(18, 3, '2025-08-11', '20:14:19', 'transferencia', 15500.00, 'Cristian', 'Rodriguez', 'jytkyukyylyrl', 'Ciudad de Buenos Aires', 'Buenos Aires', 'Argentina', '324324', '', 'correo', 'entregado');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `categorias`
--
ALTER TABLE `categorias`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_pedido` (`id_pedido`),
  ADD KEY `id_producto` (`id_producto`);

--
-- Indices de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_venta` (`id_venta`);

--
-- Indices de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`),
  ADD KEY `id_proveedor` (`id_proveedor`);

--
-- Indices de la tabla `productos`
--
ALTER TABLE `productos`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_categoria` (`categoria`);

--
-- Indices de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_usuario` (`id_usuario`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `categorias`
--
ALTER TABLE `categorias`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `comentarios`
--
ALTER TABLE `comentarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT de la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `pedidos`
--
ALTER TABLE `pedidos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT de la tabla `productos`
--
ALTER TABLE `productos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT de la tabla `proveedores`
--
ALTER TABLE `proveedores`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `ventas`
--
ALTER TABLE `ventas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `detalle_pedido`
--
ALTER TABLE `detalle_pedido`
  ADD CONSTRAINT `detalle_pedido_ibfk_1` FOREIGN KEY (`id_pedido`) REFERENCES `pedidos` (`id`),
  ADD CONSTRAINT `detalle_pedido_ibfk_2` FOREIGN KEY (`id_producto`) REFERENCES `productos` (`id`);

--
-- Filtros para la tabla `detalle_venta`
--
ALTER TABLE `detalle_venta`
  ADD CONSTRAINT `detalle_venta_ibfk_1` FOREIGN KEY (`id_venta`) REFERENCES `ventas` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pedidos`
--
ALTER TABLE `pedidos`
  ADD CONSTRAINT `pedidos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`),
  ADD CONSTRAINT `pedidos_ibfk_2` FOREIGN KEY (`id_proveedor`) REFERENCES `proveedores` (`id`);

--
-- Filtros para la tabla `productos`
--
ALTER TABLE `productos`
  ADD CONSTRAINT `fk_categoria` FOREIGN KEY (`categoria`) REFERENCES `categorias` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `ventas`
--
ALTER TABLE `ventas`
  ADD CONSTRAINT `ventas_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `usuarios` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
