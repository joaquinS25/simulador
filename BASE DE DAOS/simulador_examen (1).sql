-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 03-06-2026 a las 21:35:19
-- Versión del servidor: 10.4.32-MariaDB
-- Versión de PHP: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `simulador_examen`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cuestionarios`
--

CREATE TABLE `cuestionarios` (
  `id` int(11) NOT NULL,
  `nombre` varchar(100) NOT NULL,
  `descripcion` text DEFAULT NULL,
  `fecha_creacion` timestamp NOT NULL DEFAULT current_timestamp(),
  `imagen` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `cuestionarios`
--

INSERT INTO `cuestionarios` (`id`, `nombre`, `descripcion`, `fecha_creacion`, `imagen`) VALUES
(1, 'ESTAFADO POR EL ESTOFADO', NULL, '2026-03-26 23:08:47', 'estafadoporElestofado.jpeg'),
(2, 'Pioneros Adventistas', NULL, '2026-03-26 23:09:08', 'Pioneros Adventistas.png');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `preguntas`
--

CREATE TABLE `preguntas` (
  `id` int(11) NOT NULL,
  `pregunta` text DEFAULT NULL,
  `opcion_a` varchar(255) DEFAULT NULL,
  `opcion_b` varchar(255) DEFAULT NULL,
  `opcion_c` varchar(255) DEFAULT NULL,
  `opcion_d` varchar(255) DEFAULT NULL,
  `respuesta_correcta` char(1) DEFAULT NULL,
  `explicacion` text DEFAULT NULL,
  `capitulo` int(11) DEFAULT NULL,
  `id_cuestionario` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `preguntas`
--

INSERT INTO `preguntas` (`id`, `pregunta`, `opcion_a`, `opcion_b`, `opcion_c`, `opcion_d`, `respuesta_correcta`, `explicacion`, `capitulo`, `id_cuestionario`) VALUES
(2, '¿Cuál es el mensaje principal del libro?', 'La comida es importante', 'La obediencia a Dios', 'La riqueza', 'El éxito', 'B', NULL, 1, 1),
(3, '¿Qué representa el estofado?', 'Una bendición', 'Una tentación', 'Un castigo', 'Un premio', 'B', NULL, 1, 1),
(4, '¿Quién toma una decisión impulsiva?', 'El protagonista', 'Un amigo', 'Un rey', 'Un profeta', 'A', NULL, 1, 1),
(5, '¿Qué enseñanza deja la historia?', 'Valorar lo espiritual', 'Buscar riqueza', 'Ser impulsivo', 'Ignorar consejos', 'A', NULL, 1, 1),
(6, '¿Qué simboliza la pérdida?', 'Fracaso', 'Consecuencia de malas decisiones', 'Mala suerte', 'Destino', 'B', NULL, 1, 1),
(7, '¿Qué valor se resalta?', 'Paciencia', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 1, 1),
(8, '¿Qué actitud evita errores?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Desobediencia', 'A', NULL, 1, 1),
(9, '¿Qué enseñanza bíblica se refleja?', 'Obediencia', 'Desorden', 'Pereza', 'Orgullo', 'A', NULL, 1, 1),
(10, '¿Qué representa la decisión final?', 'Victoria', 'Pérdida', 'Éxito', 'Suerte', 'B', NULL, 1, 1),
(11, '¿Qué error se comete?', 'Impulsividad', 'Paciencia', 'Sabiduría', 'Amor', 'A', NULL, 1, 1),
(12, '¿Qué se prioriza incorrectamente?', 'Espiritual', 'Material', 'Emocional', 'Social', 'B', NULL, 1, 1),
(13, '¿Qué se aprende del error?', 'No pensar', 'Pensar antes de actuar', 'Actuar rápido', 'Ignorar', 'B', NULL, 1, 1),
(14, '¿Qué actitud faltó?', 'Sabiduría', 'Orgullo', 'Envidia', 'Miedo', 'A', NULL, 1, 1),
(15, '¿Qué simboliza el hambre?', 'Necesidad', 'Debilidad', 'Fuerza', 'Éxito', 'B', NULL, 1, 1),
(16, '¿Qué consecuencia hay?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 1, 1),
(17, '¿Qué enseñanza se repite?', 'Reflexión', 'Impulsividad', 'Desobediencia', 'Pereza', 'A', NULL, 1, 1),
(18, '¿Qué valor es importante?', 'Control', 'Orgullo', 'Envidia', 'Egoísmo', 'A', NULL, 1, 1),
(19, '¿Qué acción fue incorrecta?', 'Decidir rápido', 'Esperar', 'Orar', 'Pensar', 'A', NULL, 1, 1),
(20, '¿Qué simboliza el acto?', 'Error', 'Victoria', 'Sabiduría', 'Fuerza', 'A', NULL, 1, 1),
(21, '¿Qué enseñanza queda?', 'Ser sabio', 'Ser impulsivo', 'Ignorar', 'Correr', 'A', NULL, 1, 1),
(22, '¿Qué actitud se critica?', 'Impulsividad', 'Paciencia', 'Sabiduría', 'Fe', 'A', NULL, 1, 1),
(23, '¿Qué se pierde?', 'Algo valioso', 'Nada', 'Tiempo', 'Amigos', 'A', NULL, 1, 1),
(24, '¿Qué representa el intercambio?', 'Error grave', 'Éxito', 'Suerte', 'Juego', 'A', NULL, 1, 1),
(25, '¿Qué valor falta?', 'Dominio propio', 'Orgullo', 'Egoísmo', 'Ambición', 'A', NULL, 1, 1),
(26, '¿Qué enseñanza deja?', 'Pensar', 'Actuar rápido', 'Ignorar', 'Evitar', 'A', NULL, 1, 1),
(27, '¿Qué actitud mejora decisiones?', 'Reflexión', 'Impulsividad', 'Miedo', 'Orgullo', 'A', NULL, 1, 1),
(28, '¿Qué error se evita?', 'Apresurarse', 'Esperar', 'Pensar', 'Reflexionar', 'A', NULL, 1, 1),
(29, '¿Qué representa el deseo?', 'Debilidad', 'Fuerza', 'Victoria', 'Logro', 'A', NULL, 1, 1),
(30, '¿Qué enseñanza es clave?', 'Control', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 1, 1),
(31, '¿Qué se necesita?', 'Paciencia', 'Rapidez', 'Orgullo', 'Impulsividad', 'A', NULL, 1, 1),
(32, '¿Qué actitud genera errores?', 'Impulsividad', 'Paciencia', 'Sabiduría', 'Amor', 'A', NULL, 1, 1),
(33, '¿Qué enseñanza espiritual hay?', 'Obedecer', 'Ignorar', 'Desobedecer', 'Olvidar', 'A', NULL, 1, 1),
(34, '¿Qué representa la historia?', 'Lección', 'Juego', 'Historia', 'Cuento', 'A', NULL, 1, 1),
(35, '¿Qué valor se promueve?', 'Sabiduría', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 1, 1),
(36, '¿Qué actitud es correcta?', 'Pensar', 'Actuar rápido', 'Ignorar', 'Evitar', 'A', NULL, 1, 1),
(37, '¿Qué consecuencia trae el error?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 1, 1),
(38, '¿Qué simboliza el acto?', 'Debilidad', 'Fuerza', 'Victoria', 'Logro', 'A', NULL, 1, 1),
(39, '¿Qué enseñanza queda?', 'Reflexionar', 'Ignorar', 'Evitar', 'Correr', 'A', NULL, 1, 1),
(40, '¿Qué valor falta?', 'Control', 'Orgullo', 'Envidia', 'Egoísmo', 'A', NULL, 1, 1),
(41, '¿Qué actitud es mejor?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 1, 1),
(42, '¿Qué decisión fue mala?', 'Apresurada', 'Pensada', 'Reflexiva', 'Sabia', 'A', NULL, 1, 1),
(43, '¿Qué aprendizaje queda?', 'Pensar antes', 'Actuar rápido', 'Ignorar', 'Evitar', 'A', NULL, 1, 1),
(44, '¿Qué simboliza el error?', 'Debilidad', 'Fuerza', 'Éxito', 'Logro', 'A', NULL, 1, 1),
(45, '¿Qué enseñanza es clave?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 1, 1),
(46, '¿Qué valor es importante?', 'Dominio propio', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 1, 1),
(47, '¿Qué enseña el capítulo 2?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 2, 1),
(48, '¿Qué valor se destaca?', 'Sabiduría', 'Impulsividad', 'Orgullo', 'Ambición', 'A', NULL, 2, 1),
(49, '¿Qué se debe evitar?', 'Apresurarse', 'Pensar', 'Reflexionar', 'Esperar', 'A', NULL, 2, 1),
(50, '¿Qué actitud es correcta?', 'Reflexión', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 2, 1),
(51, '¿Qué consecuencia hay por malas decisiones?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 2, 1),
(52, '¿Qué valor se promueve?', 'Dominio propio', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 2, 1),
(53, '¿Qué enseñanza deja?', 'Pensar antes de actuar', 'Actuar rápido', 'Ignorar', 'Evitar', 'A', NULL, 2, 1),
(54, '¿Qué simboliza la historia?', 'Lección', 'Juego', 'Suerte', 'Destino', 'A', NULL, 2, 1),
(55, '¿Qué actitud mejora decisiones?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 2, 1),
(56, '¿Qué valor espiritual se enseña?', 'Obediencia', 'Desobediencia', 'Olvido', 'Desorden', 'A', NULL, 2, 1),
(57, '¿Qué enseña el capítulo 3?', 'Reflexión', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 3, 1),
(58, '¿Qué valor es importante?', 'Sabiduría', 'Impulsividad', 'Orgullo', 'Ambición', 'A', NULL, 3, 1),
(59, '¿Qué se debe evitar?', 'Actuar sin pensar', 'Reflexionar', 'Esperar', 'Analizar', 'A', NULL, 3, 1),
(60, '¿Qué actitud es correcta?', 'Pensar', 'Apresurarse', 'Ignorar', 'Evitar', 'A', NULL, 3, 1),
(61, '¿Qué consecuencia hay?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 3, 1),
(62, '¿Qué valor se resalta?', 'Paciencia', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 3, 1),
(63, '¿Qué enseñanza queda?', 'Reflexionar', 'Ignorar', 'Evitar', 'Correr', 'A', NULL, 3, 1),
(64, '¿Qué simboliza la historia?', 'Lección', 'Juego', 'Destino', 'Suerte', 'A', NULL, 3, 1),
(65, '¿Qué actitud evita errores?', 'Pensar', 'Apresurarse', 'Ignorar', 'Evitar', 'A', NULL, 3, 1),
(66, '¿Qué valor espiritual hay?', 'Obediencia', 'Desobediencia', 'Olvido', 'Desorden', 'A', NULL, 3, 1),
(67, '¿Qué enseña el capítulo 4?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 4, 1),
(68, '¿Qué valor destaca?', 'Sabiduría', 'Impulsividad', 'Orgullo', 'Ambición', 'A', NULL, 4, 1),
(69, '¿Qué se debe evitar?', 'Apresurarse', 'Pensar', 'Reflexionar', 'Esperar', 'A', NULL, 4, 1),
(70, '¿Qué actitud es correcta?', 'Reflexión', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 4, 1),
(71, '¿Qué consecuencia hay?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 4, 1),
(72, '¿Qué valor se promueve?', 'Dominio propio', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 4, 1),
(73, '¿Qué enseñanza deja?', 'Pensar antes', 'Actuar rápido', 'Ignorar', 'Evitar', 'A', NULL, 4, 1),
(74, '¿Qué simboliza la historia?', 'Lección', 'Juego', 'Suerte', 'Destino', 'A', NULL, 4, 1),
(75, '¿Qué actitud mejora decisiones?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 4, 1),
(76, '¿Qué valor espiritual se enseña?', 'Obediencia', 'Desobediencia', 'Olvido', 'Desorden', 'A', NULL, 4, 1),
(77, '¿Qué enseña el capítulo 5?', 'Reflexión', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 5, 1),
(78, '¿Qué valor es importante?', 'Sabiduría', 'Impulsividad', 'Orgullo', 'Ambición', 'A', NULL, 5, 1),
(79, '¿Qué se debe evitar?', 'Actuar sin pensar', 'Reflexionar', 'Esperar', 'Analizar', 'A', NULL, 5, 1),
(80, '¿Qué actitud es correcta?', 'Pensar', 'Apresurarse', 'Ignorar', 'Evitar', 'A', NULL, 5, 1),
(81, '¿Qué consecuencia hay?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 5, 1),
(82, '¿Qué valor se resalta?', 'Paciencia', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 5, 1),
(83, '¿Qué enseñanza queda?', 'Reflexionar', 'Ignorar', 'Evitar', 'Correr', 'A', NULL, 5, 1),
(84, '¿Qué simboliza la historia?', 'Lección', 'Juego', 'Destino', 'Suerte', 'A', NULL, 5, 1),
(85, '¿Qué actitud evita errores?', 'Pensar', 'Apresurarse', 'Ignorar', 'Evitar', 'A', NULL, 5, 1),
(86, '¿Qué valor espiritual hay?', 'Obediencia', 'Desobediencia', 'Olvido', 'Desorden', 'A', NULL, 5, 1),
(87, '¿Qué enseña el capítulo 6?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 6, 1),
(88, '¿Qué valor destaca?', 'Sabiduría', 'Impulsividad', 'Orgullo', 'Ambición', 'A', NULL, 6, 1),
(89, '¿Qué se debe evitar?', 'Apresurarse', 'Pensar', 'Reflexionar', 'Esperar', 'A', NULL, 6, 1),
(90, '¿Qué actitud es correcta?', 'Reflexión', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 6, 1),
(91, '¿Qué consecuencia hay?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 6, 1),
(92, '¿Qué valor se promueve?', 'Dominio propio', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 6, 1),
(93, '¿Qué enseñanza deja?', 'Pensar antes', 'Actuar rápido', 'Ignorar', 'Evitar', 'A', NULL, 6, 1),
(94, '¿Qué simboliza la historia?', 'Lección', 'Juego', 'Suerte', 'Destino', 'A', NULL, 6, 1),
(95, '¿Qué actitud mejora decisiones?', 'Paciencia', 'Impulsividad', 'Orgullo', 'Envidia', 'A', NULL, 6, 1),
(96, '¿Qué valor espiritual se enseña?', 'Obediencia', 'Desobediencia', 'Olvido', 'Desorden', 'A', NULL, 6, 1),
(97, '¿Qué enseña el capítulo 7?', 'Reflexión', 'Impulsividad', 'Orgullo', 'Egoísmo', 'A', NULL, 7, 1),
(98, '¿Qué valor es importante?', 'Sabiduría', 'Impulsividad', 'Orgullo', 'Ambición', 'A', NULL, 7, 1),
(99, '¿Qué se debe evitar?', 'Actuar sin pensar', 'Reflexionar', 'Esperar', 'Analizar', 'A', NULL, 7, 1),
(100, '¿Qué actitud es correcta?', 'Pensar', 'Apresurarse', 'Ignorar', 'Evitar', 'A', NULL, 7, 1),
(101, '¿Qué consecuencia hay?', 'Pérdida', 'Ganancia', 'Felicidad', 'Premio', 'A', NULL, 7, 1),
(102, '¿Qué valor se resalta?', 'Paciencia', 'Orgullo', 'Envidia', 'Ambición', 'A', NULL, 7, 1),
(103, '¿Qué enseñanza queda?', 'Reflexionar', 'Ignorar', 'Evitar', 'Correr', 'A', NULL, 7, 1),
(104, '¿Qué simboliza la historia?', 'Lección', 'Juego', 'Destino', 'Suerte', 'A', NULL, 7, 1),
(105, '¿Qué actitud evita errores?', 'Pensar', 'Apresurarse', 'Ignorar', 'Evitar', 'A', NULL, 7, 1),
(106, '¿Qué valor espiritual hay?', 'Obediencia', 'Desobediencia', 'Olvido', 'Desorden', 'A', NULL, 7, 1),
(107, 'fff', '1', '2', '3', '4', 'B', NULL, 0, 2),
(108, 'ftgf', 'erf', 'ert', 'erty', 'ertyui', 'A', NULL, 0, 2);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `ranking`
--

CREATE TABLE `ranking` (
  `id` int(11) NOT NULL,
  `usuario` varchar(100) DEFAULT NULL,
  `puntaje` int(11) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `resultados`
--

CREATE TABLE `resultados` (
  `id` int(11) NOT NULL,
  `id_usuario` int(11) DEFAULT NULL,
  `puntaje` int(11) DEFAULT NULL,
  `total` int(11) DEFAULT NULL,
  `porcentaje` int(11) DEFAULT NULL,
  `fecha` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `resultados`
--

INSERT INTO `resultados` (`id`, `id_usuario`, `puntaje`, `total`, `porcentaje`, `fecha`) VALUES
(1, 2, 3, 10, 30, '2026-03-26 20:29:01'),
(2, 2, 8, 10, 80, '2026-03-26 20:44:05'),
(3, 2, 6, 10, 60, '2026-03-26 21:15:17');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `usuarios`
--

CREATE TABLE `usuarios` (
  `id` int(11) NOT NULL,
  `usuario` varchar(50) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `rol` enum('admin','usuario') DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `usuarios`
--

INSERT INTO `usuarios` (`id`, `usuario`, `password`, `rol`) VALUES
(1, 'Enrique', 'e10adc3949ba59abbe56e057f20f883e', 'admin'),
(2, 'joaquin', 'e10adc3949ba59abbe56e057f20f883e', 'usuario');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `cuestionarios`
--
ALTER TABLE `cuestionarios`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `ranking`
--
ALTER TABLE `ranking`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `resultados`
--
ALTER TABLE `resultados`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `cuestionarios`
--
ALTER TABLE `cuestionarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT de la tabla `preguntas`
--
ALTER TABLE `preguntas`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT de la tabla `ranking`
--
ALTER TABLE `ranking`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `resultados`
--
ALTER TABLE `resultados`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT de la tabla `usuarios`
--
ALTER TABLE `usuarios`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
