-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 24-01-2026 a las 19:24:45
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
-- Base de datos: `nomada_travel`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `usuario` varchar(15) NOT NULL,
  `contraseña` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`usuario`, `contraseña`) VALUES
('admin', 'admin123');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `viajes`
--

CREATE TABLE `viajes` (
  `id_viaje` int(5) NOT NULL,
  `titulo` varchar(50) DEFAULT NULL,
  `descripcion` varchar(450) DEFAULT NULL,
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin` date DEFAULT NULL,
  `precio` decimal(10,0) DEFAULT NULL,
  `destacado` tinyint(1) DEFAULT NULL,
  `tipo` varchar(25) DEFAULT NULL,
  `plazas` int(4) DEFAULT NULL,
  `imagen` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `viajes`
--

INSERT INTO `viajes` (`id_viaje`, `titulo`, `descripcion`, `fecha_inicio`, `fecha_fin`, `precio`, `destacado`, `tipo`, `plazas`, `imagen`) VALUES
(1, 'Granada, España', 'Viajar a Granada es perderse entre historia y encanto. La Alhambra vigila la ciudad, las calles del Albaicín cuentan siglos de cultura y las tapas acompañan cada paso. Sierra Nevada al fondo y el flamenco en el aire hacen de Granada una experiencia inolvidable.\"\"\"', '2025-12-08', '2025-12-31', 149, 1, 'Montaña', 12, '../assets/ft_viajes/granada.jpg'),
(2, 'Paris, Francia', 'Francia es un viaje entre elegancia, arte y sabores únicos. Pasear por París, admirar la Torre Eiffel, perderse en pueblos con encanto y disfrutar de su gastronomía hacen que cada rincón del país se sienta romántico, cultural y lleno de historia.', '2025-12-07', '2025-12-30', 299, 0, 'Urbano', 7, '../assets/ft_viajes/paris.jpg'),
(3, 'Tokio, Japon', 'Tokio es un viaje entre tradición y futuro. Templos silenciosos conviven con luces infinitas, trenes veloces y barrios vibrantes. La cultura, la gastronomía y la energía de la ciudad hacen que cada día sea una experiencia única e inolvidable.', '2026-01-14', '2026-01-31', 1099, 1, 'Urbano', 14, '../assets/ft_viajes/tokyo.jpg'),
(4, 'Rio de Janeiro, Brasil', 'Río de Janeiro es pura energía y color. Playas icónicas, el Cristo Redentor vigilando la ciudad, samba en las calles y atardeceres inolvidables crean una mezcla perfecta de naturaleza, alegría y cultura que se siente en cada rincón.', '2026-01-04', '2026-01-13', 749, 1, 'Urbano', 8, '../assets/ft_viajes/rio_janeiro.jpg'),
(5, 'Machu Picchu, Peru', 'Machu Picchu es un viaje al corazón de la historia. Entre montañas y niebla, la antigua ciudad inca transmite misterio, grandeza y conexión con la naturaleza, dejando una sensación única de asombro y respeto por el pasado.', '2026-01-01', '2026-01-19', 649, 0, 'Montaña', 6, '../assets/ft_viajes/machupicchu.jpg'),
(6, 'Ciudad del Cabo, Sudafrica', 'Ciudad del Cabo sorprende con su belleza natural y diversidad. Entre la imponente Montaña de la Mesa, playas espectaculares y una mezcla cultural vibrante, cada rincón ofrece paisajes únicos, aventura y una energía inolvidable.', '2025-12-27', '2026-01-01', 799, 0, 'Playa', 20, '../assets/ft_viajes/ciudad_del_cabo.jpg'),
(7, 'Sevilla, España', 'Sevilla es una ciudad que deja huella, y muchos la definen como especial . Quizás sea por la grandeza de sus monumentos. O quizás por el encanto de zonas como Triana. Quizás sea por el aroma a jazmín en sus plazas o por la música de guitarra española en sus calles.', '2026-01-14', '2026-01-30', 899, 1, 'Urbano', 14, '../assets/ft_viajes/plaza_espana.jpg'),
(8, 'Barcelona, España', 'Barcelona posee una combinación de atributos que la hacen única. La cultura y la gastronomía, la belleza de sus calles y el clima mediterráneo, junto con un carácter cosmopolita y abierto, hacen de Barcelona una ciudad muy atractiva para visitarla y donde vivir.\"', '2026-02-05', '2026-02-11', 1250, 0, 'Urbano', 8, '../assets/ft_viajes/sagrada_familia.jpg');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`usuario`);

--
-- Indices de la tabla `viajes`
--
ALTER TABLE `viajes`
  ADD PRIMARY KEY (`id_viaje`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `viajes`
--
ALTER TABLE `viajes`
  MODIFY `id_viaje` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
