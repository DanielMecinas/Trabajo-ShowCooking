-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: localhost
-- Tiempo de generación: 24-04-2026 a las 10:52:52
-- Versión del servidor: 10.4.28-MariaDB
-- Versión de PHP: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `showcooking`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Categoria`
--

CREATE TABLE `Categoria` (
  `id_categoria` int(11) NOT NULL,
  `nombre_categoria` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Categoria`
--

INSERT INTO `Categoria` (`id_categoria`, `nombre_categoria`) VALUES
(1, 'Cocina Tradicional'),
(2, 'Vanguardia'),
(3, 'Arroces'),
(4, 'Mariscos'),
(5, 'Postres Caseros'),
(6, 'Cocina de Autor'),
(7, 'Salsas'),
(8, 'Carnes Rojas'),
(9, 'Cocina Japonesa'),
(10, 'Fusión'),
(11, 'Vegano'),
(12, 'Sin Gluten'),
(13, 'Desayunos'),
(14, 'Pastelería Fina'),
(15, 'Cocina Molecular'),
(16, 'Tapas'),
(17, 'Guisos'),
(18, 'Legumbres'),
(19, 'Ensaladas Gourmet'),
(20, 'Aperitivos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Comenta`
--

CREATE TABLE `Comenta` (
  `id_usuario` int(11) NOT NULL,
  `id_showcooking` int(11) NOT NULL,
  `comentario` text NOT NULL,
  `fecha` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Comenta`
--

INSERT INTO `Comenta` (`id_usuario`, `id_showcooking`, `comentario`, `fecha`) VALUES
(11, 1, 'Impresionante técnica.', '2026-03-13 11:10:55'),
(11, 11, 'Demasiado chocolate para mí.', '2026-03-13 11:10:55'),
(12, 2, 'Me salió deliciosa la paella.', '2026-03-13 11:10:55'),
(12, 12, 'Precioso color rosa.', '2026-03-13 11:10:55'),
(13, 3, '¿Puedo usar azúcar moreno?', '2026-03-13 11:10:55'),
(13, 13, 'La tortilla siempre CON cebolla.', '2026-03-13 11:10:55'),
(14, 4, 'La mejor bechamel que he probado.', '2026-03-13 11:10:55'),
(14, 14, 'Muy ácido, me encanta.', '2026-03-13 11:10:55'),
(15, 5, 'Sabor intenso a mar.', '2026-03-13 11:10:55'),
(15, 15, 'El arroz arborio es clave.', '2026-03-13 11:10:55'),
(16, 6, 'El pil pil es difícil pero merece la pena.', '2026-03-13 11:10:55'),
(16, 16, '¿Dónde consigo el alga kombu?', '2026-03-13 11:10:55'),
(17, 7, 'Muy bien explicado para novatos.', '2026-03-13 11:10:55'),
(17, 17, 'Mi primer pan y ha sido un éxito.', '2026-03-13 11:10:55'),
(18, 8, 'El hojaldre se me quemó un poco.', '2026-03-13 11:10:55'),
(18, 18, 'Ideal para el verano.', '2026-03-13 11:10:55'),
(19, 9, 'Combinación explosiva.', '2026-03-13 11:10:55'),
(19, 19, 'La salsa es espectacular.', '2026-03-13 11:10:55'),
(20, 10, 'Plato reconfortante para el invierno.', '2026-03-13 11:10:55'),
(20, 20, 'Fácil y rápido.', '2026-03-13 11:10:55');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Favoritos`
--

CREATE TABLE `Favoritos` (
  `id_usuario` int(11) NOT NULL,
  `id_showcooking` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Favoritos`
--

INSERT INTO `Favoritos` (`id_usuario`, `id_showcooking`) VALUES
(11, 1),
(11, 2),
(12, 3),
(12, 4),
(13, 5),
(13, 6),
(14, 7),
(14, 8),
(15, 9),
(15, 10),
(16, 11),
(16, 12),
(17, 13),
(17, 14),
(18, 15),
(18, 16),
(19, 17),
(19, 18),
(20, 19),
(20, 20);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Rol`
--

CREATE TABLE `Rol` (
  `id_rol` int(11) NOT NULL,
  `nombre_rol` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Rol`
--

INSERT INTO `Rol` (`id_rol`, `nombre_rol`) VALUES
(1, 'Administrador'),
(2, 'Cocinero'),
(3, 'VisitanteRegistrado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Showcooking`
--

CREATE TABLE `Showcooking` (
  `id_showcooking` int(11) NOT NULL,
  `titulo` varchar(150) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `url_youtube` varchar(255) DEFAULT NULL,
  `fecha_creacion` datetime DEFAULT current_timestamp(),
  `foto_url` varchar(255) DEFAULT NULL,
  `chefs` varchar(255) DEFAULT NULL,
  `id_categoria` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Showcooking`
--

INSERT INTO `Showcooking` (`id_showcooking`, `titulo`, `descripcion`, `url_youtube`, `fecha_creacion`, `foto_url`, `chefs`, `id_categoria`) VALUES
(1, 'Esferificaciones de Aceituna', 'Técnica avanzada de cocina molecular.', 'youtu.be/1', '2026-03-13 11:10:55', 'img1.jpg', 'Ferran Adrià', 15),
(2, 'Paella de Marisco Real', 'Paso a paso para el arroz perfecto.', 'youtu.be/2', '2026-03-13 11:10:55', 'img2.jpg', 'Quique Dacosta', 3),
(3, 'Tarta de Queso Fluida', 'El postre más buscado.', 'youtu.be/3', '2026-03-13 11:10:55', 'img3.jpg', 'Eva Arguiñano', 5),
(4, 'Croquetas de Jamón', 'Trucos para una bechamel cremosa.', 'youtu.be/4', '2026-03-13 11:10:55', 'img4.jpg', 'Pepe Rodríguez', 16),
(5, 'Sopa de Pescado del Estrecho', 'Sabor a mar puro.', 'youtu.be/5', '2026-03-13 11:10:55', 'img5.jpg', 'Ángel León', 4),
(6, 'Bacalao al Pil Pil', 'Técnica de emulsión tradicional.', 'youtu.be/6', '2026-03-13 11:10:55', 'img6.jpg', 'Karlos Arguiñano; Quique Dacosta', 1),
(7, 'Sushi para Principiantes', 'Cómo preparar el arroz de sushi.', 'youtu.be/7', '2026-03-13 11:10:55', 'img7.jpg', 'Ricardo Sanz', 9),
(8, 'Solomillo Wellington', 'Clásico de carne hojaldrada.', 'youtu.be/8', '2026-03-13 11:10:55', 'img8.jpg', 'Gordon Ramsay', 8),
(9, 'Tacos de Fusión Latina', 'Mezcla de sabores méxico-asiáticos.', 'youtu.be/9', '2026-03-13 11:10:55', 'img9.jpg', 'Dabiz Muñoz; Quique Dacosta', 10),
(10, 'Lentejas con Chorizo', 'Receta de la abuela.', 'youtu.be/10', '2026-03-13 11:10:55', 'img10.jpg', 'Susi Díaz', 18),
(11, 'Mousse de Chocolate 70%', 'Postre intenso para chocoadictos.', 'youtu.be/11', '2026-03-13 11:10:55', 'img11.jpg', 'Jordi Cruz', 14),
(12, 'Hummus de Remolacha', 'Color y sabor en tu mesa.', 'youtu.be/12', '2026-03-13 11:10:55', 'img12.jpg', 'Rodrigo de la Calle; Quique Dacosta', 11),
(13, 'Tortilla de Patatas', 'Con cebolla y muy poco cuajada.', 'youtu.be/13', '2026-03-13 11:10:55', 'img13.jpg', 'Dani García', 16),
(14, 'Ceviche de Corvina', 'Frescura peruana.', 'youtu.be/14', '2026-03-13 11:10:55', 'img14.jpg', 'Gastón Acurio', 6),
(15, 'Risotto de Setas', 'Cremosidad italiana.', 'youtu.be/15', '2026-03-13 11:10:55', 'img15.jpg', 'Massimo Bottura', 6),
(16, 'Ramen Shoyu Tradicional', 'Caldo cocinado por 12 horas.', 'youtu.be/16', '2026-03-13 11:10:55', 'img16.jpg', 'Takehiro Ohno', 9),
(17, 'Pan de Masa Madre', 'Fermentación natural en casa.', 'youtu.be/17', '2026-03-13 11:10:55', 'img17.jpg', 'Iban Yarza', 12),
(18, 'Gazpacho Andaluz', 'Refrescante y nutritivo.', 'youtu.be/18', '2026-03-13 11:10:55', 'img18.jpg', 'Dani García', 1),
(19, 'Entrecot a la Pimienta', 'Punto perfecto de la carne.', 'youtu.be/19', '2026-03-13 11:10:55', 'img19.jpg', 'Pepe Rodríguez', 8),
(20, 'Brownie de Nueces', 'Crujiente por fuera, tierno por dentro.', 'youtu.be/20', '2026-03-13 11:10:55', 'img20.jpg', 'Jordi Cruz', 5);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Usuario`
--

CREATE TABLE `Usuario` (
  `id_usuario` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `contrasena` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `id_rol` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Usuario`
--

INSERT INTO `Usuario` (`id_usuario`, `username`, `contrasena`, `email`, `id_rol`) VALUES
(1, 'admin_chef', 'pass123', 'admin@showcooking.com', 1),
(2, 'ferran_adria', 'pass123', 'ferran@chef.com', 2),
(3, 'dabiz_munoz', 'pass123', 'dabiz@diverxo.com', 2),
(4, 'susi_diaz', 'pass123', 'susi@chef.com', 2),
(5, 'pepe_rodriguez', 'pass123', 'pepe@elbohio.com', 2),
(6, 'jordi_cruz', 'pass123', 'jordi@abac.com', 2),
(7, 'martin_berasa', 'pass123', 'martin@chef.com', 2),
(8, 'angel_leon', 'pass123', 'angel@aponiente.com', 2),
(9, 'elena_arkzak', 'pass123', 'elena@arkzak.com', 2),
(10, 'karlos_arg', 'pass123', 'karlos@chef.com', 2),
(11, 'ana_foodie', 'pass123', 'ana@mail.com', 3),
(12, 'carlos_bcn', 'pass123', 'carlos@mail.com', 3),
(13, 'marta_cook', 'pass123', 'marta@mail.com', 3),
(14, 'jose_gourmet', 'pass123', 'jose@mail.com', 3),
(15, 'lucia_healthy', 'pass123', 'lucia@mail.com', 3),
(16, 'pedro_asados', 'pass123', 'pedro@mail.com', 3),
(17, 'sofia_sweet', 'pass123', 'sofia@mail.com', 3),
(18, 'raul_vegan', 'pass123', 'raul@mail.com', 3),
(19, 'elena_wine', 'pass123', 'elena_w@mail.com', 3),
(20, 'pablo_chef_fan', 'pass123', 'pablo@mail.com', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `Valora`
--

CREATE TABLE `Valora` (
  `id_usuario` int(11) NOT NULL,
  `id_showcooking` int(11) NOT NULL,
  `valoracion` int(11) DEFAULT NULL CHECK (`valoracion` between 1 and 5),
  `fecha` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `Valora`
--

INSERT INTO `Valora` (`id_usuario`, `id_showcooking`, `valoracion`, `fecha`) VALUES
(11, 1, 5, '2026-03-13 11:10:55'),
(11, 10, 5, '2026-03-13 11:10:55'),
(12, 1, 4, '2026-03-13 11:10:55'),
(12, 11, 3, '2026-03-13 11:10:55'),
(13, 2, 5, '2026-03-13 11:10:55'),
(13, 12, 4, '2026-03-13 11:10:55'),
(14, 3, 3, '2026-03-13 11:10:55'),
(14, 13, 5, '2026-03-13 11:10:55'),
(15, 4, 5, '2026-03-13 11:10:55'),
(15, 14, 5, '2026-03-13 11:10:55'),
(16, 5, 4, '2026-03-13 11:10:55'),
(16, 15, 4, '2026-03-13 11:10:55'),
(17, 6, 5, '2026-03-13 11:10:55'),
(17, 16, 3, '2026-03-13 11:10:55'),
(18, 7, 2, '2026-03-13 11:10:55'),
(18, 17, 5, '2026-03-13 11:10:55'),
(19, 8, 5, '2026-03-13 11:10:55'),
(19, 18, 4, '2026-03-13 11:10:55'),
(20, 9, 4, '2026-03-13 11:10:55'),
(20, 19, 5, '2026-03-13 11:10:55');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `Categoria`
--
ALTER TABLE `Categoria`
  ADD PRIMARY KEY (`id_categoria`);

--
-- Indices de la tabla `Comenta`
--
ALTER TABLE `Comenta`
  ADD PRIMARY KEY (`id_usuario`,`id_showcooking`,`fecha`),
  ADD KEY `id_showcooking` (`id_showcooking`);

--
-- Indices de la tabla `Favoritos`
--
ALTER TABLE `Favoritos`
  ADD PRIMARY KEY (`id_usuario`,`id_showcooking`),
  ADD KEY `id_showcooking` (`id_showcooking`);

--
-- Indices de la tabla `Rol`
--
ALTER TABLE `Rol`
  ADD PRIMARY KEY (`id_rol`);

--
-- Indices de la tabla `Showcooking`
--
ALTER TABLE `Showcooking`
  ADD PRIMARY KEY (`id_showcooking`),
  ADD KEY `fk_showcooking_categoria` (`id_categoria`);

--
-- Indices de la tabla `Usuario`
--
ALTER TABLE `Usuario`
  ADD PRIMARY KEY (`id_usuario`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `fk_usuario_rol` (`id_rol`);

--
-- Indices de la tabla `Valora`
--
ALTER TABLE `Valora`
  ADD PRIMARY KEY (`id_usuario`,`id_showcooking`),
  ADD KEY `id_showcooking` (`id_showcooking`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `Categoria`
--
ALTER TABLE `Categoria`
  MODIFY `id_categoria` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `Rol`
--
ALTER TABLE `Rol`
  MODIFY `id_rol` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `Showcooking`
--
ALTER TABLE `Showcooking`
  MODIFY `id_showcooking` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT de la tabla `Usuario`
--
ALTER TABLE `Usuario`
  MODIFY `id_usuario` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `Comenta`
--
ALTER TABLE `Comenta`
  ADD CONSTRAINT `comenta_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `Usuario` (`id_usuario`),
  ADD CONSTRAINT `comenta_ibfk_2` FOREIGN KEY (`id_showcooking`) REFERENCES `Showcooking` (`id_showcooking`);

--
-- Filtros para la tabla `Favoritos`
--
ALTER TABLE `Favoritos`
  ADD CONSTRAINT `favoritos_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `Usuario` (`id_usuario`),
  ADD CONSTRAINT `favoritos_ibfk_2` FOREIGN KEY (`id_showcooking`) REFERENCES `Showcooking` (`id_showcooking`);

--
-- Filtros para la tabla `Showcooking`
--
ALTER TABLE `Showcooking`
  ADD CONSTRAINT `fk_showcooking_categoria` FOREIGN KEY (`id_categoria`) REFERENCES `Categoria` (`id_categoria`);

--
-- Filtros para la tabla `Usuario`
--
ALTER TABLE `Usuario`
  ADD CONSTRAINT `fk_usuario_rol` FOREIGN KEY (`id_rol`) REFERENCES `Rol` (`id_rol`);

--
-- Filtros para la tabla `Valora`
--
ALTER TABLE `Valora`
  ADD CONSTRAINT `valora_ibfk_1` FOREIGN KEY (`id_usuario`) REFERENCES `Usuario` (`id_usuario`),
  ADD CONSTRAINT `valora_ibfk_2` FOREIGN KEY (`id_showcooking`) REFERENCES `Showcooking` (`id_showcooking`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
