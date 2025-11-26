-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1
-- Tiempo de generación: 27-11-2025 a las 00:38:30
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
-- Base de datos: `iaulanova`
--
CREATE DATABASE IF NOT EXISTS `iaulanova` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `iaulanova`;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `administrador`
--

CREATE TABLE `administrador` (
  `Id` int(11) NOT NULL,
  `Nombre` varchar(50) NOT NULL,
  `Apellido` varchar(50) NOT NULL,
  `Matricula` varchar(20) NOT NULL,
  `Correo` varchar(50) NOT NULL,
  `Contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `administrador`
--

INSERT INTO `administrador` (`Id`, `Nombre`, `Apellido`, `Matricula`, `Correo`, `Contrasena`) VALUES
(6, 'Arturo', 'Hernandez', 'HMAO230294', 'hmao230294@upemor.edu.mx', '$2y$10$KvtrL8BrIOa8WW0d/Q8fQueu9O1QiV2ZH9pjj6k.tLJBZkpCFYv7O');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `alumnos`
--

CREATE TABLE `alumnos` (
  `Id` int(11) NOT NULL,
  `Nombre` varchar(20) NOT NULL,
  `Apellido` varchar(20) NOT NULL,
  `Matricula` varchar(20) NOT NULL,
  `Carrera` varchar(20) NOT NULL,
  `Correo` varchar(50) NOT NULL,
  `Contrasena` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `alumnos`
--

INSERT INTO `alumnos` (`Id`, `Nombre`, `Apellido`, `Matricula`, `Carrera`, `Correo`, `Contrasena`) VALUES
(12, 'Arturo', 'Hernández Martínez', 'MRAO230798', 'ITI', 'hrzarturo9@gmail.com', '$2y$10$2zpD4xYiePMPvl9otXcY4uyjFsUDELZVscFhUlzLUkCatdSQdczQC'),
(13, 'Angel', 'Mendoza Rodrigues', 'HRMO230287', 'ITI', 'angel.a@mail.com', '$2y$10$7soahJr7ow0FWPgoEmql4ONEEVbuf3OZKfoW7mO9fWLjeET98WRtC'),
(14, 'Audrey', 'Arrioja Arizpe ', 'AAAO230233', 'ITI', 'a.c.audrey1@mail.com', '$2y$10$n3IM/p43HIs3fUIZEiXftO0N56V.Sk9sbHFM5SWPkEzUYQAygK6nC'),
(15, 'Catherine Aylin', 'Ochoa Rabadan', 'ORCO230678', 'ITI', 'catherine.ocha12@gmail.com', '$2y$10$duRdR680spiWiOP6hlZJp.7qLuPFaasAO/hLvripxBhvfvusj7sTm'),
(18, 'Santiago', 'Millán Martinez', 'MSAO230987', 'ITI', 'MillanSAGT89@gmail.com', '$2y$10$KQLpnWWZtpkDqa3ma1BdOuDk3UR0MweyUbbcFlRlRdU1vjysk10cu'),
(19, 'Rafael', ' Gil Cano', 'RGCO230654', 'ITI', 'r.gil.cano1@gmail.com', '$2y$10$qeJ5Y9.d8ghGqgo5MFxa2eVBSFjYMu03vAPy5KlLHQhMx1uM.TGVi');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `archivos`
--

CREATE TABLE `archivos` (
  `Id` int(11) NOT NULL,
  `Publicacion_Id` int(11) NOT NULL,
  `Nombre_original` varchar(255) NOT NULL,
  `Ruta` varchar(255) NOT NULL,
  `Tamano_kb` int(11) DEFAULT NULL,
  `Tipo_mime` varchar(100) DEFAULT NULL,
  `Fecha_subida` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `archivos`
--

INSERT INTO `archivos` (`Id`, `Publicacion_Id`, `Nombre_original`, `Ruta`, `Tamano_kb`, `Tipo_mime`, `Fecha_subida`) VALUES
(7, 22, 'EP1. Introducción a los sistemas web.pdf', 'uploads/trabajos/trabajo_6917ae3d82c2d8.89394196.pdf', 148, 'application/pdf', '2025-11-14 16:33:33'),
(8, 23, 'AF.Ejercicios.pdf', 'uploads/trabajos/trabajo_6917aeb35435a8.76413032.pdf', 52, 'application/pdf', '2025-11-14 16:35:31'),
(9, 25, 'ANÁLISIS DE DATOS_ArturoHernandez_AngelMendoza.pdf', 'uploads/trabajos/trabajo_6921eb14c20f56.29157931.pdf', 441, 'application/pdf', '2025-11-22 10:55:48');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `calificaciones_forms`
--

CREATE TABLE `calificaciones_forms` (
  `id` int(11) NOT NULL,
  `nombre` varchar(255) NOT NULL,
  `rol` varchar(100) DEFAULT NULL,
  `herramienta` varchar(255) NOT NULL,
  `frecuencia` varchar(100) DEFAULT NULL,
  `puntuacion` int(1) NOT NULL,
  `destacar_ia` text DEFAULT NULL,
  `comentario_herramienta` text DEFAULT NULL,
  `comentario_sistema` text DEFAULT NULL,
  `recomendar_uso` varchar(100) DEFAULT NULL,
  `fecha_registro` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `calificaciones_forms`
--

INSERT INTO `calificaciones_forms` (`id`, `nombre`, `rol`, `herramienta`, `frecuencia`, `puntuacion`, `destacar_ia`, `comentario_herramienta`, `comentario_sistema`, `recomendar_uso`, `fecha_registro`) VALUES
(3, 'Valeria Campos Rivera', 'Docente', 'ChatGPT', '4', 5, 'Es rápida y da explicaciones claras.', 'A veces tarda en cargar.', 'Más tutoriales interactivos.', 'Sí, totalmente', '2025-11-15 15:14:48'),
(4, 'Diego Alvarado Torres', 'Estudiante', 'Gemini', '3', 4, 'Tiene buena precisión en respuestas.', 'Interfaz más intuitiva.', 'Integrar ejemplos prácticos por materia.', 'Sí, totalmente', '2025-11-15 15:18:32'),
(5, 'Mariana Solís Hernández', 'Docente', 'ChatGPT', '2', 4, 'Ayuda a generar materiales para clase.', 'Mejor detección de errores en textos largos.', 'Añadir módulo para rubricas automatizadas.', 'Tal vez', '2025-11-15 15:19:10'),
(6, 'Luis Fernando Cabrera Soto', 'Estudiante', 'Copilot', '5', 5, 'Excelente para programar.', 'Que reconozca mejor errores de sintaxis compleja.', 'Más integración con GitHub.', 'Sí, totalmente', '2025-11-15 15:20:18'),
(7, 'Camila Rojas Varela', 'Estudiante', 'ChatGPT', '4', 4, 'Respuestas muy completas.', 'Que sea más breve cuando se necesita.', 'Una versión offline.', 'Sí, totalmente', '2025-11-15 15:20:52'),
(8, 'Javier Méndez Pacheco', 'Administrador', 'Bard', '3', 3, 'Muy útil para generar reportes.', 'Mejor precisión en datos cuantitativos.', 'Panel de control más visual.', 'Tal vez', '2025-11-15 15:22:20'),
(9, 'Sofía Luna Escamilla', 'Estudiante', 'ChatGPT', '5', 5, 'Es muy práctica para estudiar.', 'Resúmenes más cortos.', 'Guías de estudio personalizadas.', 'Sí, totalmente', '2025-11-15 15:22:59'),
(10, 'Carlos Iván Beltrán Reyes', 'Docente', 'Perplexity', '2', 4, 'Muy buena para buscar referencias.', 'Más variedad de fuentes.', 'Más herramientas para docentes.', 'Sí, totalmente', '2025-11-15 15:23:45'),
(11, 'Paola Aguirre Montoya', 'Estudiante', 'ChatGPT', '3', 4, 'Ayuda a explicar temas difíciles.', 'A veces es repetitiva.', 'Más simulaciones interactivas.', 'Sí, totalmente', '2025-11-15 15:24:30'),
(12, 'Emilio Vargas Quintana', 'Estudiante', 'Gemini', '4', 5, 'Respuestas rápidas y precisas.', 'Mejor organización de información larga.', 'Más opciones de personalización.', 'Sí, totalmente', '2025-11-15 15:25:08'),
(15, 'Arturo Hernandez', 'Estudiante', 'Gemini', '5', 5, 'nada', 'nada', 'nada', 'Tal vez', '2025-11-26 16:38:13');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `categorias_ia`
--

CREATE TABLE `categorias_ia` (
  `Id` int(11) NOT NULL,
  `Nombre` varchar(100) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `Creado_por` varchar(50) DEFAULT NULL COMMENT 'Usuario que creó el registro (Admin)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `categorias_ia`
--

INSERT INTO `categorias_ia` (`Id`, `Nombre`, `Descripcion`, `Creado_por`) VALUES
(1, 'APIs de IA', 'Interfaces de programación para integrar servicios avanzados de inteligencia artificial en aplicaciones.', 'AdminSistema'),
(2, 'Extensiones de navegador de IA', 'Herramientas de IA que se ejecutan directamente en el navegador para aumentar la productividad y automatizar tareas web.', 'AdminSistema'),
(3, 'Herramientas de diseño de IA', 'Software que utiliza IA para generar, optimizar y asistir en el proceso de diseño gráfico, web y de UX.', 'AdminSistema'),
(4, 'Herramientas de desarrollo de IA', 'Utilidades y marcos de trabajo asistidos por IA para escribir, depurar y optimizar código más rápidamente.', 'AdminSistema'),
(5, 'IA para Android', 'Aplicaciones y herramientas de inteligencia artificial diseñadas específicamente para el ecosistema móvil de Android.', 'AdminSistema'),
(6, 'Herramientas IA MCP', 'Herramientas de IA especializadas para fines específicos dentro de la plataforma MCP (asumiendo que es una plataforma interna).', 'AdminSistema'),
(7, 'Herramientas de notas de IA', 'Sistemas que transcriben, resumen y organizan notas de forma automática utilizando algoritmos de IA.', 'AdminSistema'),
(8, 'Código abierto de IA', 'Proyectos y modelos de inteligencia artificial con código fuente accesible para la comunidad y desarrollo libre.', 'AdminSistema'),
(9, 'Guías de prompts de IA', 'Recursos educativos y plantillas para aprender a formular instrucciones efectivas (prompts) para modelos de lenguaje y generadores de imágenes.', 'AdminSistema'),
(10, 'IA para avatares', 'Herramientas que crean, personalizan y animan avatares digitales utilizando tecnología de inteligencia artificial.', 'AdminSistema'),
(11, 'IA para análisis', 'Plataformas que procesan grandes volúmenes de datos para detectar patrones, tendencias y generar informes predictivos.', 'AdminSistema'),
(12, 'IA para Apple iOS y Mac', 'Aplicaciones y servicios de inteligencia artificial optimizados o exclusivos para dispositivos Apple (iOS y macOS).', 'AdminSistema'),
(13, 'IA para chat', 'Modelos de lenguaje y chatbots avanzados utilizados para generar conversaciones, dar soporte o automatizar interacciones.', 'AdminSistema'),
(14, 'IA para codificación', 'Asistentes y herramientas que sugieren código, completan funciones o refactorizan código existente usando IA.', 'AdminSistema'),
(15, 'IA para redacción', 'Generadores de texto que asisten en la creación de artículos, correos electrónicos, y contenido de marketing.', 'AdminSistema'),
(16, 'IA para creativos', 'Herramientas de IA enfocadas en la generación de ideas y la creación de contenido artístico, multimedia y de entretenimiento.', 'AdminSistema'),
(17, 'IA para atención al cliente', 'Sistemas automatizados (bots, IVR) que gestionan consultas, quejas y soporte al cliente mediante IA conversacional.', 'AdminSistema'),
(18, 'IA para agregación de datos', 'Plataformas que recolectan, filtran y consolidan información de múltiples fuentes automáticamente.', 'AdminSistema'),
(19, 'IA para detección de datos', 'Tecnologías enfocadas en identificar anomalías, fraudes o patrones ocultos dentro de grandes conjuntos de datos.', 'AdminSistema'),
(20, 'IA para educación', 'Herramientas diseñadas para personalizar el aprendizaje, calificar tareas y ofrecer tutoría virtual a estudiantes.', 'AdminSistema'),
(21, 'IA para correo electrónico', 'Asistentes que redactan, priorizan, responden y organizan la bandeja de entrada de correos electrónicos.', 'AdminSistema'),
(22, 'IA para ejecutivos y estrategia', 'Herramientas de inteligencia de negocios que asisten en la toma de decisiones de alto nivel y la planificación estratégica.', 'AdminSistema'),
(23, 'IA para finanzas', 'Aplicaciones de IA para modelado predictivo, gestión de riesgos, detección de fraudes y análisis de mercado.', 'AdminSistema'),
(24, 'IA para videojuegos', 'Herramientas utilizadas para generar mundos, crear NPC inteligentes y optimizar el desarrollo de juegos.', 'AdminSistema'),
(25, 'IA para arte generativo', 'Modelos de difusión y redes neuronales que crean imágenes, ilustraciones y obras de arte a partir de texto.', 'AdminSistema'),
(26, 'IA para código generativo', 'Sistemas de IA que escriben bloques de código funcionales o proyectos enteros a partir de una descripción en lenguaje natural.', 'AdminSistema'),
(27, 'IA para video generativo', 'Herramientas que crean o modifican videos (deepfakes, animaciones) a partir de descripciones de texto o imágenes.', 'AdminSistema'),
(28, 'IA para gobierno', 'Aplicaciones de IA utilizadas en la administración pública para mejorar la eficiencia y los servicios ciudadanos.', 'AdminSistema'),
(29, 'IA para el cuidado de la salud', 'Herramientas de diagnóstico asistido, descubrimiento de fármacos y gestión de historiales médicos.', 'AdminSistema'),
(30, 'IA para hostelería y eventos', 'Software de IA para optimizar reservas, gestionar experiencias de huéspedes y planificar logística de eventos.', 'AdminSistema'),
(31, 'IA para recursos humanos', 'Plataformas que automatizan la contratación, evaluación de desempeño y capacitación de personal.', 'AdminSistema'),
(32, 'IA para mejora de imágenes', 'Software que utiliza IA para restaurar fotos antiguas, mejorar la resolución o eliminar ruido en imágenes.', 'AdminSistema'),
(33, 'IA para escaneo de imágenes', 'Sistemas de visión por computadora para clasificar, etiquetar y extraer información de colecciones masivas de imágenes.', 'AdminSistema'),
(34, 'IA para inspiración', 'Herramientas creativas que ofrecen ideas, conceptos o puntos de partida para proyectos artísticos o de negocios.', 'AdminSistema'),
(35, 'IA para seguros', 'Aplicaciones de IA para evaluar primas, procesar reclamaciones y detectar fraudes en el sector asegurador.', 'AdminSistema'),
(36, 'IA para TI y desarrollo', 'Herramientas específicas para la gestión de infraestructura de TI, DevOps y automatización de procesos de software.', 'AdminSistema'),
(37, 'IA para asuntos legales', 'Software que asiste en la investigación legal, revisión de documentos y predicción de resultados judiciales.', 'AdminSistema'),
(38, 'IA para gestión', 'Herramientas de IA para la administración y planificación de proyectos, recursos y equipos de trabajo.', 'AdminSistema'),
(39, 'IA para marketing', 'Plataformas de IA para personalización de campañas, análisis de audiencia y optimización de contenido publicitario.', 'AdminSistema'),
(40, 'IA para reuniones', 'Asistentes virtuales que transcriben, resumen y capturan elementos de acción (action items) durante las reuniones.', 'AdminSistema'),
(41, 'IA para captura de movimiento', 'Tecnología que utiliza IA para registrar y replicar movimientos humanos en modelos 3D o animación.', 'AdminSistema'),
(42, 'IA para música', 'Generadores de música, acompañamiento musical y herramientas de masterización asistidas por inteligencia artificial.', 'AdminSistema'),
(43, 'IA para operaciones', 'Herramientas de optimización de procesos de negocio, logística y cadena de suministro.', 'AdminSistema'),
(44, 'IA para podcasting', 'Software de IA para edición de audio, eliminación de ruido y transcripción de episodios de podcast.', 'AdminSistema'),
(45, 'IA para relaciones públicas', 'Plataformas que monitorean medios, identifican influencers y automatizan la comunicación con la prensa.', 'AdminSistema'),
(46, 'IA para privacidad', 'Herramientas de IA enfocadas en la anonimización de datos y el cumplimiento de normativas de privacidad (GDPR, etc.).', 'AdminSistema'),
(47, 'IA para desarrollo de productos', 'Asistentes de IA para ideación, prototipado rápido y análisis de feedback de usuarios en el desarrollo de nuevos productos.', 'AdminSistema'),
(48, 'IA para productividad', 'Herramientas multifuncionales diseñadas para automatizar tareas rutinarias y aumentar la eficiencia personal y laboral.', 'AdminSistema'),
(49, 'IA para bienes raíces', 'Plataformas de IA para valoración de propiedades, análisis de mercado y gestión de clientes (CRM).', 'AdminSistema'),
(50, 'IA para investigación', 'Herramientas que aceleran la revisión bibliográfica, el análisis de datos científicos y la generación de hipótesis.', 'AdminSistema'),
(51, 'IA para ventas', 'Software de IA para pronóstico de ventas, gestión de leads, calificación y personalización de interacciones.', 'AdminSistema'),
(52, 'IA para ciencia', 'Herramientas de IA utilizadas en laboratorios y centros de investigación para modelado molecular, simulación física y más.', 'AdminSistema'),
(53, 'IA para seguridad', 'Sistemas de detección de amenazas, análisis de vulnerabilidades y respuesta automatizada a incidentes de ciberseguridad.', 'AdminSistema'),
(54, 'IA para superación personal', 'Aplicaciones de IA para coaching, seguimiento de hábitos y mejora del bienestar mental.', 'AdminSistema'),
(55, 'IA para redes sociales', 'Herramientas de IA para la gestión de contenido, análisis de tendencias y optimización de la publicación en plataformas sociales.', 'AdminSistema'),
(56, 'IA para voz a texto', 'Sistemas de reconocimiento automático de voz (ASR) que transcriben el lenguaje hablado a texto escrito.', 'AdminSistema'),
(57, 'IA para texto a voz', 'Motores de síntesis de voz (TTS) que convierten texto escrito en audio con voces naturales.', 'AdminSistema'),
(58, 'IA para texto a video', 'Herramientas que crean clips o videos completos a partir de un simple guion o descripción textual.', 'AdminSistema'),
(59, 'IA para traducción', 'Servicios avanzados de traducción automática que mantienen el contexto y el tono del texto original.', 'AdminSistema'),
(60, 'IA para Vibe-Coding', 'Herramientas de codificación asistidas por IA que priorizan la experiencia del desarrollador y la ergonomía del entorno (término nicho).', 'AdminSistema'),
(61, 'IA para edición de video', 'Software que automatiza tareas de corte, colorización, subtitulado y montaje de videos.', 'AdminSistema'),
(62, 'IA para modulación de voz', 'Tecnología para clonar, transformar o generar voces con diferentes emociones y tonos.', 'AdminSistema'),
(63, 'IA para escritores', 'Asistentes de IA para superar el bloqueo del escritor, estructurar narrativas y refinar el estilo de escritura.', 'AdminSistema'),
(64, 'IA en GitHub', 'Herramientas de IA que se integran con GitHub para asistencia de código, revisión de Pull Requests y gestión de repositorios.', 'AdminSistema');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `clases`
--

CREATE TABLE `clases` (
  `Id` int(11) NOT NULL,
  `Maestro_id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Codigo_clase` varchar(50) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `Fecha_creacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `clases`
--

INSERT INTO `clases` (`Id`, `Maestro_id`, `Nombre`, `Codigo_clase`, `Descripcion`, `Fecha_creacion`) VALUES
(24, 23, 'Desarrollo Web', 'AFK23ER', 'El desarrollo web es el proceso de crear páginas y aplicaciones que funcionan en internet. Incluye todo lo que el usuario ve y todo lo que ocurre “por detrás”.', '2025-11-14 14:06:57'),
(25, 23, 'Algrebra Lineal ', 'FJOS23R', 'El álgebra lineal es una rama de las matemáticas que estudia vectores, matrices y espacios vectoriales, así como las transformaciones entre ellos.\\r\\nSe usa para resolver problemas donde hay muchas variables al mismo tiempo.', '2025-11-14 14:08:01'),
(26, 24, 'Conceptos básicos de Ciberseguridad', 'KRTCB54', 'La ciberseguridad es el conjunto de técnicas y prácticas que protegen computadoras, redes, sistemas y datos contra accesos no autorizados, ataques y daños.', '2025-11-14 14:13:01'),
(27, 24, 'Seguridad en Redes y Dispositivos', 'CVMLP34', 'Una red segura controla quién se conecta y cómo se maneja el tráfico para evitar ataques como:\\r\\n\\r\\n-intercepción de datos\\r\\n\\r\\n-conexiones no autorizadas\\r\\n\\r\\n-ataques de denegación de servicio (DDoS)', '2025-11-14 14:14:12'),
(34, 25, 'Servicios clave en AWS', 'DPSOEG6', 'Bases de Datos\\r\\n\\r\\nRDS: bases de datos relacionales\\r\\n\\r\\nDynamoDB: base NoSQL\\r\\n\\r\\nRedes\\r\\n\\r\\nVPC: red privada en la nube\\r\\n\\r\\nRoute 53: DNS global', '2025-11-14 14:18:34'),
(35, 25, 'Introducción al Cloud Computing', 'PRTDSA5', 'El Cloud Computing o computación en la nube es el uso de servidores remotos disponibles a través de internet para almacenar datos, ejecutar aplicaciones y procesar información, sin necesidad de tener infraestructura física propia.', '2025-11-14 14:19:19'),
(36, 24, 'LEGUNJES Y AUTOMATAS ', 'MLPAOA', 'clase de programacion', '2025-11-22 10:51:38'),
(38, 23, 'ESTANCIA ll', '1420030', 'estancia', '2025-11-26 10:48:38');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `comentarios_publicacion`
--

CREATE TABLE `comentarios_publicacion` (
  `Id` int(11) NOT NULL,
  `Publicacion_Id` int(11) NOT NULL,
  `Contenido` text NOT NULL,
  `Fecha_Comentario` datetime NOT NULL DEFAULT current_timestamp(),
  `Autor_Tipo` enum('Alumno','Maestro') NOT NULL,
  `Autor_Id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `entregas_tareas`
--

CREATE TABLE `entregas_tareas` (
  `Id` int(11) NOT NULL,
  `Publicacion_Id` int(11) NOT NULL COMMENT 'ID de la tarea o publicación de la clase',
  `Alumno_Id` int(11) NOT NULL,
  `Nombre_Archivo` varchar(255) NOT NULL COMMENT 'Nombre original del archivo subido',
  `Ruta_Archivo` varchar(255) NOT NULL COMMENT 'Ruta física donde se guarda el archivo',
  `Fecha_Entrega` datetime NOT NULL DEFAULT current_timestamp(),
  `Calificacion` decimal(5,2) DEFAULT NULL,
  `Comentarios_Maestro` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `entregas_tareas`
--

INSERT INTO `entregas_tareas` (`Id`, `Publicacion_Id`, `Alumno_Id`, `Nombre_Archivo`, `Ruta_Archivo`, `Fecha_Entrega`, `Calificacion`, `Comentarios_Maestro`) VALUES
(13, 25, 13, 'AF.Ejercicios.pdf', 'tareas/entrega_25_13_6921ed0a805ab.pdf', '2025-11-22 11:04:10', NULL, NULL),
(14, 27, 13, 'Documento sin título.pdf', 'tareas/entrega_27_13_692730f359dc3.pdf', '2025-11-26 10:55:15', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `foro_comentarios`
--

CREATE TABLE `foro_comentarios` (
  `Id` int(11) NOT NULL,
  `Publicacion_Id` int(11) NOT NULL,
  `Comentario_Padre_Id` int(11) DEFAULT NULL,
  `Contenido` text NOT NULL,
  `Imagen_Ruta` varchar(255) DEFAULT NULL,
  `Fecha_comentario` datetime NOT NULL DEFAULT current_timestamp(),
  `Autor_Tipo` enum('Alumno','Maestro','Admin') NOT NULL,
  `Autor_Id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `foro_comentarios`
--

INSERT INTO `foro_comentarios` (`Id`, `Publicacion_Id`, `Comentario_Padre_Id`, `Contenido`, `Imagen_Ruta`, `Fecha_comentario`, `Autor_Tipo`, `Autor_Id`) VALUES
(36, 18, NULL, 'Una IA no analiza el trafico de red de la misma forma que un humano o un firewall tradicional basado en firmas. En su lugar, utiliza modelos avanzados para establecer una linea de base de comportamiento normal y busca desviaciones estadisticas significativas.', NULL, '2025-11-15 09:52:15', 'Alumno', 14),
(38, 18, 36, 'Tiens razon , pero te puede ayudar a darte una guia    \\r\\n   \\r\\n', NULL, '2025-11-15 09:56:29', 'Alumno', 18),
(39, 18, NULL, 'La verdadera fortaleza de la IA es su capacidad para diferenciar un pico legitimo (como una promocion de ventas o trafico de noticias) de un ataque malicioso. Esto se logra mediante algoritmos de Aprendizaje Automatico.', NULL, '2025-11-15 10:03:29', 'Maestro', 23),
(40, 18, NULL, 'mira ', 'imagenes/foro/com_6918a4de7cd718.47538104.png', '2025-11-15 10:05:50', 'Maestro', 23),
(41, 19, NULL, 'ASD', NULL, '2025-11-18 11:03:28', 'Maestro', 24),
(42, 19, 41, 'asd', NULL, '2025-11-18 11:03:34', 'Maestro', 24),
(43, 19, 42, 'asd', NULL, '2025-11-20 23:04:09', 'Maestro', 24),
(44, 21, NULL, 'yo tampoco', NULL, '2025-11-22 10:21:51', 'Alumno', 13),
(45, 22, NULL, 'Noasd', NULL, '2025-11-26 10:42:54', 'Alumno', 13),
(46, 22, 45, 'asdf', NULL, '2025-11-26 10:43:24', 'Maestro', 23);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `foro_publicaciones`
--

CREATE TABLE `foro_publicaciones` (
  `Id` int(11) NOT NULL,
  `Titulo` varchar(255) NOT NULL,
  `Contenido` text NOT NULL,
  `Fecha_publicacion` datetime NOT NULL DEFAULT current_timestamp(),
  `Autor_Tipo` enum('Alumno','Maestro','Admin') NOT NULL COMMENT 'Tipo de usuario que publicó',
  `Autor_Id` int(11) NOT NULL COMMENT 'ID del usuario en su respectiva tabla',
  `Imagen_Ruta` varchar(255) DEFAULT NULL,
  `Visitas` int(11) NOT NULL DEFAULT 0,
  `Estado` enum('Abierto','Cerrado','Archivado') NOT NULL DEFAULT 'Abierto'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `foro_publicaciones`
--

INSERT INTO `foro_publicaciones` (`Id`, `Titulo`, `Contenido`, `Fecha_publicacion`, `Autor_Tipo`, `Autor_Id`, `Imagen_Ruta`, `Visitas`, `Estado`) VALUES
(16, 'ANALISIS DE DATOS ', '¿cuál sería el mejor método para pedir a una IA que lo analices e identifiques los componentes clave, y cómo me ayudaría esa información a construir o reparar el circuito?', '2025-11-15 09:36:56', 'Alumno', 12, '/Proyecto_Estancia_ll/imagenes/foro/foro_69189e18c22403.64890848.png', 3, 'Abierto'),
(17, 'APIs y la IA', 'Cuando una IA utiliza una API (como la de un buscador de vuelos o un gestor de calendarios), ¿cómo garantiza que la información que recibe y procesa es precisa y está actualizada, y cuál es el protocolo de seguridad que sigue para proteger mis datos durante esa interacción?', '2025-11-15 09:42:08', 'Alumno', 13, '/Proyecto_Estancia_ll/imagenes/foro/foro_69189f50e047e2.58660399.png', 2, 'Abierto'),
(18, 'Redes y Seguridad', 'Si te pido (como IA) que analices el tráfico de una red local, ¿qué protocolos y métricas utilizarías para identificar anomalías o posibles ataques de denegación de servicio (DDoS), y cómo podrías diferenciar una actividad maliciosa de un simple pico de tráfico legítimo?', '2025-11-15 09:46:59', 'Maestro', 24, '/Proyecto_Estancia_ll/imagenes/foro/foro_6918a073eba142.50796470.png', 23, 'Abierto'),
(19, 'REDES', 'ASD', '2025-11-18 11:03:18', 'Maestro', 24, NULL, 10, 'Abierto'),
(20, 'ACTUALIZACION', '...', '2025-11-20 11:57:46', 'Admin', 1, NULL, 6, 'Abierto'),
(21, 'como usar gemini', 'no se usar gemini , ayuda', '2025-11-22 10:20:23', 'Alumno', 13, NULL, 3, 'Abierto'),
(22, 'TAREA.12', 'as', '2025-11-26 10:41:43', 'Maestro', 23, '/Proyecto_Estancia_ll/imagenes/foro/foro_69272dc7515818.76410088.png', 10, 'Abierto');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `herramientas_ia`
--

CREATE TABLE `herramientas_ia` (
  `Id` int(11) NOT NULL,
  `Categoria_Id` int(11) NOT NULL,
  `Nombre` varchar(255) NOT NULL,
  `Descripcion` text DEFAULT NULL,
  `URL` varchar(255) NOT NULL,
  `Costo` enum('Gratuita','Pago','Mixta') DEFAULT 'Gratuita',
  `Logo_URL` varchar(255) DEFAULT NULL,
  `Fecha_adicion` datetime DEFAULT current_timestamp(),
  `Creado_por` varchar(50) DEFAULT NULL COMMENT 'Usuario que creó el registro (Admin)'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `herramientas_ia`
--

INSERT INTO `herramientas_ia` (`Id`, `Categoria_Id`, `Nombre`, `Descripcion`, `URL`, `Costo`, `Logo_URL`, `Fecha_adicion`, `Creado_por`) VALUES
(37, 1, 'OpenAI API', 'Permite usar modelos avanzados de lenguaje, visión e inteligencia general (GPT-5, GPT-4o, embeddings, moderación).\\r\\nSirve para:\\r\\n\\r\\n-chatbots\\r\\n\\r\\n-análisis de texto\\r\\n\\r\\n-generación de contenido\\r\\n\\r\\n-clasificación y búsqueda semántica\\r\\n\\r\\n-visión e imagen', 'https://openai.com/api/?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179a8d67edc3.95725198.png', '2025-11-14 15:09:33', 'Admin_Sistema'),
(38, 1, 'Google Cloud Vertex AI', 'Plataforma completa de IA de Google.\\r\\nOfrece:\\r\\n\\r\\n-modelos de texto, visión y audio\\r\\n\\r\\n-clasificación de imágenes\\r\\n\\r\\n-entrenamiento de modelos personalizados\\r\\n\\r\\n-acceso a Gemini mediante API', 'https://docs.cloud.google.com/vertex-ai/docs/reference/rest?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179b00b99766.48301107.jpg', '2025-11-14 15:11:28', 'Admin_Sistema'),
(39, 1, 'AWS AI Services', 'Amazon ofrece varias APIs de IA listas para usar:\\r\\n\\r\\nAmazon Rekognition → análisis de imágenes y video\\r\\n\\r\\nAmazon Comprehend → análisis de texto\\r\\n\\r\\nAmazon Polly → texto a voz\\r\\n\\r\\nLex → chatbots\\r\\n\\r\\nTranscribe → reconocimiento de voz', 'https://aws.amazon.com/ai/services/?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179ba6dcea95.89258898.jpg', '2025-11-14 15:14:14', 'Admin_Sistema'),
(40, 1, 'Azure Cognitive Services', 'Servicios de IA de Microsoft.\\r\\nIncluye APIs para:\\r\\n\\r\\n-visión computacional\\r\\n\\r\\n-NLP (lenguaje natural)\\r\\n\\r\\n-traducción\\r\\n\\r\\n-análisis de sentimientos\\r\\n\\r\\n-voz a texto y texto a voz\\r\\n\\r\\n-acceso a modelos de OpenAI (Azure OpenAI)', 'https://azure.microsoft.com/es-mx/pricing/details/cognitive-services/?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179c097995d7.75162063.jpg', '2025-11-14 15:15:53', 'Admin_Sistema'),
(41, 1, 'Hugging Face Inference API', 'Permite usar miles de modelos de IA de la comunidad:\\r\\n\\r\\n-Transformers\\r\\n\\r\\n-visión\\r\\n\\r\\n-audio\\r\\n\\r\\n-generación de texto\\r\\n\\r\\n-modelos especializados (traducción, resumen, embeddings)\\r\\n\\r\\n-Ideal para proyectos rápidos o para probar modelos específicos.', 'https://huggingface.co/pricing?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179c67db3184.90541213.jpg', '2025-11-14 15:17:27', 'Admin_Sistema'),
(42, 8, 'LLaMA 3 (Meta – variante open source)', '¿Qué puede hacer?\\r\\n\\r\\n-Mantener conversaciones tipo chatbot.\\r\\n\\r\\n-Generar contenido (textos, explicaciones, historias).\\r\\n\\r\\n-Resolver problemas matemáticos y de programación.\\r\\n\\r\\n-Resumir, traducir y analizar textos.\\r\\n\\r\\n-Crear agentes locales en tu PC.', 'https://ai.meta.com/llama/', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_69179d3aadea46.37334034.png', '2025-11-14 15:20:58', 'Admin_Sistema'),
(43, 8, 'Mistral 7B / Mixtral 8x7B', '¿Qué puede hacer?\\r\\n\\r\\n-Chat avanzado con alto rendimiento.\\r\\n\\r\\n-Programación (explicar código, generar funciones).\\r\\n\\r\\n-Análisis de datos y documentos.\\r\\n\\r\\n-Sistemas RAG (IA con base de datos propia).\\r\\n\\r\\n-Ideal para correr en GPU pequeñas por su eficiencia.', 'https://mistral.ai/models/', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179daf4c6ca8.68650202.jpg', '2025-11-14 15:22:55', 'Admin_Sistema'),
(44, 8, 'GPT-J / GPT-NeoX (EleutherAI)', '¿Qué pueden hacer?\\r\\n\\r\\n-Generar textos largos y coherentes.\\r\\n\\r\\n-Escribir código simple.\\r\\n\\r\\n-Crear bots personalizados con alta personalización.\\r\\n\\r\\n-Perfectos para investigación y experimentación.\\r\\n\\r\\n-No requieren tanta potencia como modelos más recientes.', 'https://www.eleuther.ai/artifacts/gpt-j', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_69179e1e588d88.97626245.png', '2025-11-14 15:24:46', 'Admin_Sistema'),
(45, 8, 'BLOOM (BigScience / Hugging Face)', '¿Qué puede hacer?\\r\\n\\r\\n-Generación de texto en más de 40 idiomas.\\r\\n\\r\\n-Traducción entre varios idiomas.\\r\\n\\r\\n-Escritura creativa o técnica.\\r\\n\\r\\n-Chat básico y tareas NLP.\\r\\n\\r\\n-Ideal para proyectos educativos y de investigación.', 'https://huggingface.co/bigscience/bloom?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179e6fa21981.31801463.png', '2025-11-14 15:26:07', 'Admin_Sistema'),
(46, 8, 'Stable Diffusion (Stability AI)', '¿Qué puede hacer?\\r\\n\\r\\n-Generar imágenes a partir de texto (“prompt to image”).\\r\\n\\r\\n-Crear arte, logos, ilustraciones, fondos, personajes.\\r\\n\\r\\n-Editar imágenes (inpainting y outpainting).\\r\\n\\r\\n-Crear modelos personalizados (personas, estilos).\\r\\n\\r\\n-Funciona muy bien en PC normales con GPU.', 'https://chatgpt.com/c/69178ba8-d528-832e-b399-78de95267ae0', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_69179eb5cc1ff4.08087426.jpg', '2025-11-14 15:27:17', 'Admin_Sistema'),
(47, 2, 'ChatGPT for Chrome / Firefox (Extensión oficial)', '¿Qué hace?\\r\\n\\r\\n-Permite usar ChatGPT desde cualquier página.\\r\\n\\r\\n-Resúmenes de sitios web.\\r\\n\\r\\n-Explicaciones, traducciones y ayuda rápida.', 'https://addons.mozilla.org/es-MX/firefox/addon/chatgpt-for-google', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_69179fb123e5c5.81738245.png', '2025-11-14 15:31:29', 'Admin_Sistema'),
(48, 2, 'GrammarlyGO (IA para escribir mejor)', '¿Qué hace?\\r\\n\\r\\n-Corrige ortografía y gramática automáticamente.\\r\\n\\r\\n-Reescribe textos a estilos diferentes.\\r\\n\\r\\n-Ayuda a redactar correos y mensajes.', 'https://www-grammarly-com.translate.goog/?_x_tr_sl=en&amp;_x_tr_tl=es&amp;_x_tr_hl=es&amp;_x_tr_pto=tc&amp;_x_tr_hist=true', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a0028fc4b2.84883474.png', '2025-11-14 15:32:50', 'Admin_Sistema'),
(49, 2, 'Perplexity AI Extension', '¿Qué hace?\\r\\n\\r\\n-Respuestas tipo buscador de IA.\\r\\n\\r\\n-Analiza páginas web y genera resúmenes.\\r\\n\\r\\n-Busca información con fuentes verificadas.', 'https://chromewebstore.google.com/detail/perplexity-ai-companion/hlgbcneanomplepojfcnclggenpcoldo?pli=1', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a043f17456.47451242.jpg', '2025-11-14 15:33:55', 'Admin_Sistema'),
(50, 2, 'Merlin AI', '¿Qué hace?\\r\\n\\r\\n-Transforma cualquier página en un asistente interactivo.\\r\\n\\r\\n-Genera texto, responde preguntas y resume contenido.\\r\\n\\r\\n-Funciona con atajo Ctrl + M.', 'https://www.getmerlin.in/es', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a0d2cb9ac4.35774007.png', '2025-11-14 15:36:18', 'Admin_Sistema'),
(51, 2, 'YouTube Summary with ChatGPT', '¿Qué hace?\\r\\n\\r\\n-Resume videos de YouTube automáticamente.\\r\\n\\r\\n-Genera transcripciones.\\r\\n\\r\\n-Permite pasar el contenido del video a ChatGPT para explicarlo.', 'https://chromewebstore.google.com/detail/youtube-summary-with-chat/nmmicjeknamkfloonkhhcjmomieiodli', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a1256f9b84.00613371.jpg', '2025-11-14 15:37:41', 'Admin_Sistema'),
(52, 9, 'OpenAI – “Guía de Prompting&quot;', 'La guía oficial de OpenAI explica cómo interactuar con modelos de lenguaje (como GPT-4 y GPT-5), mostrando técnicas para escribir prompts claros, estructurados y efectivos.\\r\\nIncluye ejemplos de:\\r\\n\\r\\nCómo dar instrucciones directas.\\r\\n\\r\\nCómo usar roles, formatos esperados, restricciones y contexto.\\r\\n\\r\\nBuenas prácticas para obtener respuestas más precisas, creativas o controladas.\\r\\n\\r\\nTécnicas como Chain of Thought, ejemplos en pocas tomas (few-shot) y desambiguación.\\r\\n\\r\\nEs una guía perfecta para principiantes y desarrolladores que quieren mejorar sus resultados con GPT.', 'https://platform.openai.com/docs/guides/prompting', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a284444404.99421182.png', '2025-11-14 15:43:32', 'Admin_Sistema'),
(53, 9, 'Prompt Engineering Guide (DAIR.AI)', 'Una de las guías más completas a nivel mundial. No solo enseña a escribir prompts, sino cómo funciona un LLM por dentro para que entiendas por qué ciertas técnicas funcionan.\\r\\nIncluye:\\r\\n\\r\\nTécnicas básicas y avanzadas de prompting.\\r\\n\\r\\nEstructuras como Zero-shot, Few-shot, Self-consistency, ReAct, Tree-of-Thoughts, etc.\\r\\n\\r\\nPrompting para programación, análisis de datos, visión artificial y más.\\r\\n\\r\\nEjemplos prácticos con múltiples modelos (OpenAI, Claude, Llama, Gemini).\\r\\n\\r\\nEs ideal para estudiantes, ingenieros y creadores que buscan llevar el prompting a nivel profesional.', 'https://www.promptingguide.ai/', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a2c91e3c65.22655139.jpg', '2025-11-14 15:44:41', 'Admin_Sistema'),
(54, 9, 'Anthropic – “Prompt Engineering Best Practices”', 'Guía oficial para trabajar con Claude (todo el ecosistema de Anthropic). Está centrada en crear prompts seguros, claros y de alta calidad.\\r\\nIncluye técnicas como:\\r\\n\\r\\nCómo estructurar prompts largos.\\r\\n\\r\\nCómo dividir tareas en pasos para mejorar la precisión.\\r\\n\\r\\nCómo manejar formatos como JSON, XML, markdown, etc.\\r\\n\\r\\nEjemplos de prompts útiles para programación, redacción y análisis.\\r\\n\\r\\nEs muy útil para quienes trabajan en empresas o desarrollan aplicaciones con Claude.', 'https://docs.anthropic.com/en/docs/prompt-engineering', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a33a0ce431.57332211.jpg', '2025-11-14 15:46:34', 'Admin_Sistema'),
(55, 9, 'Learn Prompting', 'Un curso en línea totalmente gratuito que enseña desde lo más básico hasta técnicas avanzadas de prompting. Está diseñado para aprender de forma progresiva.\\r\\nIncluye:\\r\\n\\r\\nFundamentos del prompting.\\r\\n\\r\\nPrompting creativo, técnico y científico.\\r\\n\\r\\nPrompting para imágenes (Midjourney, Stable Diffusion, DALL·E).\\r\\n\\r\\nPrompting para chatbots y agentes IA.\\r\\n\\r\\nEstrategias de optimización y errores comunes.\\r\\n\\r\\nPerfecto como recurso educativo para clases, talleres o autoaprendizaje.', 'https://learnprompting.org/', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a37c8bbe46.46811136.png', '2025-11-14 15:47:40', 'Admin_Sistema'),
(56, 9, 'GitHub – “Awesome Prompt Engineering”', 'Un repositorio comunitario que compila docenas de recursos, incluyendo:\\r\\n\\r\\nEjemplos de prompts para todo tipo de tareas.\\r\\n\\r\\nLibros, artículos y papers sobre prompting.\\r\\n\\r\\nRepositorios para practicar prompt engineering.\\r\\n\\r\\nPlantillas listas para usar con diferentes modelos.\\r\\n\\r\\nTécnicas avanzadas de razonamiento y automatización.\\r\\n\\r\\nEs un excelente lugar para encontrar material actualizado y aprender a través de ejemplos reales.', 'https://github.com/promptslab/Awesome-Prompt-Engineering', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a3f9c16a83.74125142.jpg', '2025-11-14 15:49:45', 'Admin_Sistema'),
(57, 4, 'TensorFlow', 'Framework de Google para crear, entrenar y desplegar modelos de inteligencia artificial. Se usa mucho en redes neuronales, visión computacional y procesamiento de lenguaje.\\r\\nIncluye herramientas como Keras para facilitar la creación de modelos con pocas líneas de código.\\r\\nIdeal para: investigación, educación, proyectos avanzados.', 'https://www.tensorflow.org/?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a47d7fb0c7.87033630.png', '2025-11-14 15:51:57', 'Admin_Sistema'),
(58, 4, 'PyTorch', 'Framework de IA creado por Meta (Facebook). Es el favorito en investigación porque es muy flexible, fácil de depurar y rápido.\\r\\nPermite construir modelos complejos, redes neuronales profundas, visión e IA generativa.\\r\\nIdeal para: proyectos modernos y prototipos ágiles.', 'https://pytorch.org/?utm_source=chatgpt.com', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a4f7af6dd1.04193363.jpg', '2025-11-14 15:53:59', 'Admin_Sistema'),
(59, 4, 'Hugging Face Transformers', 'Tipo: Código abierto – Gratis (con opciones de pago para infraestructura)\\r\\nDescripción:\\r\\nLibrería con cientos de modelos preentrenados como GPT, Llama, BERT, Stable Diffusion, CLIP, etc.\\r\\nIncluye pipelines listos para usar, solo con unas pocas líneas de código.\\r\\nIdeal para: NLP, generación de texto, modelos de lenguaje, IA generativa.', 'https://huggingface.co/docs/transformers/en/index?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a5443cafa0.68099809.png', '2025-11-14 15:55:16', 'Admin_Sistema'),
(60, 4, 'LangChain', 'Framework para crear aplicaciones basadas en modelos de lenguaje (LLMs), como agentes inteligentes, cadenas de razonamiento y recuperación de información (RAG).\\r\\nPermite conectar IA con bases de datos, APIs, archivos y más.\\r\\nIdeal para: construir chatbots, asistentes, agentes autónomos.', 'https://www.langchain.com/?utm_source=chatgpt.com', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a59a30daa4.44920540.png', '2025-11-14 15:56:42', 'Admin_Sistema'),
(61, 4, 'MLflow', 'Plataforma para gestionar todo el ciclo de vida del Machine Learning: experimentos, métricas, versiones de modelos y despliegue.\\r\\nUsada en empresas y proyectos grandes para mantener orden en el proceso de IA.\\r\\nIdeal para: equipos de IA, proyectos profesionales y producción.', 'https://mlflow.org/', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a5c7547aa2.61516181.png', '2025-11-14 15:57:27', 'Admin_Sistema'),
(62, 3, 'Canva AI', 'Canva integra varias funciones de IA: generación de imágenes, edición automática, borrado mágico, redimensionado inteligente y creación de presentaciones con IA.\\r\\nIdeal para diseño rápido y profesional sin conocimientos avanzados.', 'https://www.canva.com/', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a706a64367.68799951.png', '2025-11-14 16:02:46', 'Admin_Sistema'),
(63, 3, 'Adobe Firefly', 'Plataforma de IA creativa de Adobe. Permite generar imágenes, estilos, efectos de texto, edición con IA y expandir fondos.\\r\\nMuy usada por diseñadores profesionales y compatible con Photoshop e Illustrator.', 'https://www.adobe.com/sensei/generative-ai/firefly.html', 'Mixta', 'uploads/logos/logo_6917a7981aefd8.32000920.png', '2025-11-14 16:04:09', 'Admin_Sistema'),
(64, 3, 'Figma con IA (Figma AI)', 'Figma incorporó IA para acelerar tareas de diseño: generar interfaces, crear componentes, corregir diseño, crear contenido y generar prototipos.\\r\\nIdeal para UX/UI designers.', 'https://www.figma.com/', 'Gratuita', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a804956347.52593208.jpg', '2025-11-14 16:07:00', 'Admin_Sistema'),
(65, 3, 'Midjourney', 'Generador de imágenes avanzado basado en IA. Produce arte hiperrealista, ilustraciones, logos y diseños conceptuales.\\r\\nFunciona vía Discord y es la herramienta favorita de artistas digitales.', 'https://www.midjourney.com/', 'Pago', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a87c343765.91431699.png', '2025-11-14 16:09:00', 'Admin_Sistema'),
(66, 3, 'Runway ML', 'Herramienta de video e imagen con IA: generación de video, edición inteligente, rotoscopio, remover fondos, animación y efectos visuales.\\r\\nUsada en cine, marketing y contenido profesional.', 'https://runwayml.com/', 'Mixta', '/Proyecto_Estancia_ll/uploads/logos/logo_6917a8c15c7919.08424847.png', '2025-11-14 16:10:09', 'Admin_Sistema');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `inscripciones`
--

CREATE TABLE `inscripciones` (
  `Id` int(11) NOT NULL,
  `Alumno_id` int(11) NOT NULL,
  `Clase_id` int(11) NOT NULL,
  `Fecha_inscripcion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `inscripciones`
--

INSERT INTO `inscripciones` (`Id`, `Alumno_id`, `Clase_id`, `Fecha_inscripcion`) VALUES
(4, 13, 25, '2025-11-14 14:23:22'),
(5, 13, 24, '2025-11-14 14:23:43'),
(6, 13, 26, '2025-11-14 14:24:16'),
(7, 14, 34, '2025-11-14 14:25:03'),
(8, 14, 27, '2025-11-14 14:25:15'),
(9, 14, 24, '2025-11-14 14:26:03'),
(10, 15, 35, '2025-11-14 14:26:59'),
(11, 15, 25, '2025-11-14 14:27:53'),
(12, 12, 25, '2025-11-14 14:29:46'),
(13, 12, 34, '2025-11-14 14:29:53'),
(14, 12, 27, '2025-11-14 14:30:04'),
(15, 18, 26, '2025-11-14 14:30:52'),
(16, 18, 24, '2025-11-14 14:31:05'),
(17, 18, 35, '2025-11-14 14:31:12'),
(18, 13, 36, '2025-11-22 11:02:04'),
(19, 13, 38, '2025-11-26 10:52:37');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `maestros`
--

CREATE TABLE `maestros` (
  `Id` int(11) NOT NULL,
  `Nombre` varchar(20) NOT NULL,
  `Apellido` varchar(20) NOT NULL,
  `Matricula` varchar(50) NOT NULL,
  `Correo` varchar(50) NOT NULL,
  `Contrasena` varchar(255) NOT NULL,
  `Ing/Lic` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `maestros`
--

INSERT INTO `maestros` (`Id`, `Nombre`, `Apellido`, `Matricula`, `Correo`, `Contrasena`, `Ing/Lic`) VALUES
(23, 'Javier', 'Ríos Montes', 'JRM0230286', 'javier.riosM@webmail.org', '$2y$10$ZQbcsbMYuxTqGIBkYcJ9/euGeCf8mkpqVF45jCLDHlVJIHG8sIhD2', 'Desarrollo Web (Full Stack)'),
(24, 'Lina', 'Soto Cruz', 'LSCO231294', 'Lina.Soto.C@corp.net', '$2y$10$ww3w6lBrfH7prCsELwCzxO030krtp/q7hpedbTsgyquUZw7B5mDPW', 'Ciberseguridad (Hacker Ético)'),
(25, 'Emilio', 'Vega Díaz', 'EVDO230123', 'e.vega.diaz@mailpro.es', '$2y$10$7.1esd5Z0VTtsZg6xO4s9OwcMARNz6.WECFhU4vXnihnG6EvxNFgi', 'Cloud Computing (AWS/Azure)');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `publicaciones`
--

CREATE TABLE `publicaciones` (
  `Id` int(11) NOT NULL,
  `Clase_Id` int(11) NOT NULL,
  `Titulo` varchar(255) NOT NULL,
  `Contenido` text DEFAULT NULL,
  `Fecha_publicacion` datetime DEFAULT current_timestamp(),
  `Fecha_entrega` datetime DEFAULT NULL,
  `IA_Recomendada` varchar(255) DEFAULT NULL,
  `Usuario_Id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `publicaciones`
--

INSERT INTO `publicaciones` (`Id`, `Clase_Id`, `Titulo`, `Contenido`, `Fecha_publicacion`, `Fecha_entrega`, `IA_Recomendada`, `Usuario_Id`) VALUES
(22, 24, 'EP1. INTRODUCCIÓN A LOS SISTEMAS WEB', 'La evidencia abarca los siguientes puntos:\\r\\n- Creación de mapa mental sobre conceptos de HTTP y HTTPS. \\r\\n- Tabla comparativa de HTTP y HTTPS. \\r\\n- Cuestionario sobre la investigación de 3 sitios web. \\r\\n- Investigación de tecnologías del lado del cliente y del lado del servidor. \\r\\n- Investigación sobre la seguridad web. \\r\\n\\r\\nNomenclatura:\\r\\nEP1_<ApellidoPaterno>_<Nombre>.pdf\\r\\n\\r\\nNOTA:\\r\\nCualquiera día de atraso en la entrega es un descuento del 10% del total de la evidencia. \\r\\n\\r\\n', '2025-11-14 16:33:33', '2025-12-04 16:40:00', '37', 23),
(23, 25, 'AF.ECUACIONES LINEALES', 'Resolver los ejercicios del pdf.', '2025-11-14 16:35:31', '2025-11-27 22:30:00', '', 23),
(24, 26, 'TAREA1', 'Hola , que tal , investigen sobre la clase ', '2025-11-20 23:03:44', '0000-00-00 00:00:00', '51', 24),
(25, 36, 'TAREA1', 'Realiza los ejercios del pdf', '2025-11-22 10:55:48', '2025-11-22 23:59:00', '37', 24),
(27, 38, 'TAREA11', 'asdf', '2025-11-26 10:53:17', '2025-11-26 03:53:00', '57', 23);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `puntuaciones`
--

CREATE TABLE `puntuaciones` (
  `Id` int(11) NOT NULL,
  `Herramienta_Id` int(11) NOT NULL,
  `Alumno_Id` int(11) DEFAULT NULL,
  `Maestro_Id` int(11) DEFAULT NULL,
  `Puntuacion` int(11) NOT NULL COMMENT 'Valor de 1 a 5',
  `Comentario` text DEFAULT NULL,
  `Fecha_puntuacion` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Volcado de datos para la tabla `puntuaciones`
--

INSERT INTO `puntuaciones` (`Id`, `Herramienta_Id`, `Alumno_Id`, `Maestro_Id`, `Puntuacion`, `Comentario`, `Fecha_puntuacion`) VALUES
(16, 37, NULL, 23, 2, '', '2025-11-14 17:00:31'),
(17, 39, NULL, 23, 3, '', '2025-11-14 16:44:04'),
(18, 40, NULL, 23, 1, '', '2025-11-26 10:40:16'),
(19, 38, NULL, 23, 5, '', '2025-11-14 16:44:14'),
(20, 41, NULL, 23, 1, '', '2025-11-26 10:39:58'),
(21, 39, 12, NULL, 5, '', '2025-11-14 21:29:39'),
(22, 40, 12, NULL, 4, '', '2025-11-14 21:29:43'),
(23, 44, 12, NULL, 5, '', '2025-11-14 21:30:48'),
(24, 40, 13, NULL, 5, '', '2025-11-15 09:42:35'),
(25, 39, 13, NULL, 5, '', '2025-11-26 11:03:32'),
(26, 44, NULL, 24, 5, '', '2025-11-15 09:47:17'),
(27, 45, NULL, 24, 5, '', '2025-11-18 11:07:22'),
(28, 42, NULL, 24, 3, '', '2025-11-15 09:47:25'),
(29, 37, NULL, 24, 3, '', '2025-11-18 10:56:48'),
(30, 40, NULL, 24, 1, '', '2025-11-18 11:08:17'),
(32, 37, 13, NULL, 4, '', '2025-11-20 22:27:48'),
(33, 45, NULL, 23, 3, '', '2025-11-26 10:33:47'),
(34, 46, NULL, 23, 4, '', '2025-11-26 10:34:00');

--
-- Índices para tablas volcadas
--

--
-- Indices de la tabla `administrador`
--
ALTER TABLE `administrador`
  ADD PRIMARY KEY (`Id`);

--
-- Indices de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `uq_estudiantes_matricula` (`Matricula`),
  ADD UNIQUE KEY `uq_estudiantes_correo` (`Correo`);

--
-- Indices de la tabla `archivos`
--
ALTER TABLE `archivos`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `Publicacion_Id` (`Publicacion_Id`);

--
-- Indices de la tabla `calificaciones_forms`
--
ALTER TABLE `calificaciones_forms`
  ADD PRIMARY KEY (`id`);

--
-- Indices de la tabla `categorias_ia`
--
ALTER TABLE `categorias_ia`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `uq_categoria_nombre` (`Nombre`);

--
-- Indices de la tabla `clases`
--
ALTER TABLE `clases`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Codigo_clase` (`Codigo_clase`),
  ADD UNIQUE KEY `UQ_codigo` (`Codigo_clase`),
  ADD KEY `Maestro_id` (`Maestro_id`);

--
-- Indices de la tabla `comentarios_publicacion`
--
ALTER TABLE `comentarios_publicacion`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `fk_comentario_tarea` (`Publicacion_Id`);

--
-- Indices de la tabla `entregas_tareas`
--
ALTER TABLE `entregas_tareas`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `uq_entrega_unica` (`Publicacion_Id`,`Alumno_Id`),
  ADD KEY `fk_entrega_alumno` (`Alumno_Id`);

--
-- Indices de la tabla `foro_comentarios`
--
ALTER TABLE `foro_comentarios`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `fk_comentario_publicacion` (`Publicacion_Id`),
  ADD KEY `fk_comentario_padre` (`Comentario_Padre_Id`),
  ADD KEY `idx_comentador` (`Autor_Tipo`,`Autor_Id`);

--
-- Indices de la tabla `foro_publicaciones`
--
ALTER TABLE `foro_publicaciones`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `idx_autor` (`Autor_Tipo`,`Autor_Id`);

--
-- Indices de la tabla `herramientas_ia`
--
ALTER TABLE `herramientas_ia`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `uq_herramienta_nombre` (`Nombre`),
  ADD KEY `fk_herramientas_categoria` (`Categoria_Id`);

--
-- Indices de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `Alumno_id` (`Alumno_id`,`Clase_id`),
  ADD KEY `Clase_id` (`Clase_id`);

--
-- Indices de la tabla `maestros`
--
ALTER TABLE `maestros`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `uq_maestros_matricula` (`Correo`);

--
-- Indices de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD PRIMARY KEY (`Id`),
  ADD KEY `Clase_Id` (`Clase_Id`);

--
-- Indices de la tabla `puntuaciones`
--
ALTER TABLE `puntuaciones`
  ADD PRIMARY KEY (`Id`),
  ADD UNIQUE KEY `uq_usuario_herramienta` (`Herramienta_Id`,`Alumno_Id`,`Maestro_Id`);

--
-- AUTO_INCREMENT de las tablas volcadas
--

--
-- AUTO_INCREMENT de la tabla `administrador`
--
ALTER TABLE `administrador`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT de la tabla `alumnos`
--
ALTER TABLE `alumnos`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT de la tabla `archivos`
--
ALTER TABLE `archivos`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT de la tabla `calificaciones_forms`
--
ALTER TABLE `calificaciones_forms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT de la tabla `categorias_ia`
--
ALTER TABLE `categorias_ia`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- AUTO_INCREMENT de la tabla `clases`
--
ALTER TABLE `clases`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT de la tabla `comentarios_publicacion`
--
ALTER TABLE `comentarios_publicacion`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT de la tabla `entregas_tareas`
--
ALTER TABLE `entregas_tareas`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT de la tabla `foro_comentarios`
--
ALTER TABLE `foro_comentarios`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT de la tabla `foro_publicaciones`
--
ALTER TABLE `foro_publicaciones`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT de la tabla `herramientas_ia`
--
ALTER TABLE `herramientas_ia`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT de la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT de la tabla `maestros`
--
ALTER TABLE `maestros`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT de la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT de la tabla `puntuaciones`
--
ALTER TABLE `puntuaciones`
  MODIFY `Id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `archivos`
--
ALTER TABLE `archivos`
  ADD CONSTRAINT `archivos_ibfk_1` FOREIGN KEY (`Publicacion_Id`) REFERENCES `publicaciones` (`Id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `clases`
--
ALTER TABLE `clases`
  ADD CONSTRAINT `clases_ibfk_1` FOREIGN KEY (`Maestro_id`) REFERENCES `maestros` (`Id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `comentarios_publicacion`
--
ALTER TABLE `comentarios_publicacion`
  ADD CONSTRAINT `fk_comentario_tarea` FOREIGN KEY (`Publicacion_Id`) REFERENCES `publicaciones` (`Id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `entregas_tareas`
--
ALTER TABLE `entregas_tareas`
  ADD CONSTRAINT `fk_entrega_alumno` FOREIGN KEY (`Alumno_Id`) REFERENCES `alumnos` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_entrega_publicacion` FOREIGN KEY (`Publicacion_Id`) REFERENCES `publicaciones` (`Id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `foro_comentarios`
--
ALTER TABLE `foro_comentarios`
  ADD CONSTRAINT `fk_comentario_padre` FOREIGN KEY (`Comentario_Padre_Id`) REFERENCES `foro_comentarios` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_comentario_publicacion` FOREIGN KEY (`Publicacion_Id`) REFERENCES `foro_publicaciones` (`Id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `herramientas_ia`
--
ALTER TABLE `herramientas_ia`
  ADD CONSTRAINT `fk_herramientas_categoria` FOREIGN KEY (`Categoria_Id`) REFERENCES `categorias_ia` (`Id`);

--
-- Filtros para la tabla `inscripciones`
--
ALTER TABLE `inscripciones`
  ADD CONSTRAINT `inscripciones_ibfk_1` FOREIGN KEY (`Alumno_id`) REFERENCES `alumnos` (`Id`) ON DELETE CASCADE,
  ADD CONSTRAINT `inscripciones_ibfk_2` FOREIGN KEY (`Clase_id`) REFERENCES `clases` (`Id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `publicaciones`
--
ALTER TABLE `publicaciones`
  ADD CONSTRAINT `publicaciones_ibfk_1` FOREIGN KEY (`Clase_Id`) REFERENCES `clases` (`Id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `puntuaciones`
--
ALTER TABLE `puntuaciones`
  ADD CONSTRAINT `fk_puntuacion_herramienta` FOREIGN KEY (`Herramienta_Id`) REFERENCES `herramientas_ia` (`Id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
