<?php


ini_set('session.cookie_path', '/');
session_start();


require_once '../vendor/autoload.php'; 
use Dompdf\Dompdf;
use Dompdf\Options;

require_once '../Configuracion/conexion.php'; 
require_once '../modelo/alumno.php';
require_once '../modelo/maestro.php';
require_once '../modelo/Administrador.php'; 
require_once '../modelo/PublicacionModelo.php'; 
require_once '../modelo/Calificaciones.php'; 


function generateColors($num) {
  
    $colors = ['#4299e1', '#38b2ac', '#ecc94b', '#e53e3e', '#805ad5', '#00e0ff', '#ffc470'];
    $result = [];
    for ($i = 0; $i < $num; $i++) {
        $result[] = $colors[$i % count($colors)];
    }
    return $result;
}


function renderReportTableHTML_Pdf(array $reportData): string {
    $tableHtml = '<table class="report-data-table">
        <thead>
            <tr>
                <th>#</th>
                <th>Publicación</th>
                <th>Autor</th>
                <th style="text-align:center;">Vistas</th>
                <th style="text-align:center;">Respuestas</th>
            </tr>
        </thead>
        <tbody>';
    
    foreach ($reportData as $index => $item) {
        $titulo = $item->Titulo ?? $item->titulo ?? 'Título Desconocido';
        $autor = $item->Autor_Nombre ?? $item->autor_nombre ?? 'Desconocido';
        $vistas = number_format(intval($item->Vistas ?? $item->vistas ?? 0), 0, '', '.');
        $respuestas = number_format(intval($item->Respuestas ?? $item->respuestas ?? 0), 0, '', '.');
        
        $tableHtml .= "
            <tr>
                <td>" . ($index + 1) . "</td>
                <td class='col-titulo'>" . htmlspecialchars($titulo) . "</td>
                <td>" . htmlspecialchars($autor) . "</td>
                <td class='col-vistas' style='text-align:center;'>{$vistas}</td>
                <td class='col-respuestas' style='text-align:center;'>{$respuestas}</td>
            </tr>
        ";
    }

    $tableHtml .= '</tbody></table>';
    return $tableHtml;
}



$reportType = $_GET['reporte'] ?? '';

if (empty($reportType)) {
    exit("Error: Tipo de reporte no especificado.");
}

try {
    $db = conectar(); 
} catch (PDOException $e) {
    exit("Error: No se pudo conectar a la base de datos."); 
}

$html = '';
$fileName = "Reporte_" . ucfirst($reportType) . "_" . date('Ymd_His');
$tituloReporte = '';


$modeloPublicacion = new PublicacionModelo(); 
$modeloCalificaciones = new Calificaciones($db); 


switch ($reportType) {
    case 'users':
        $tituloReporte = 'Estadísticas Globales de Usuarios';
        
        $modeloAlumno = new Alumno($db);
        $modeloMaestro = new Maestro($db);
        $modeloAdministrador = new Administrador($db);

        $totalAlumnos = $modeloAlumno->totalAlumnos();
        $totalMaestros = $modeloMaestro->totalMaestros();
        $totalAdministradores = $modeloAdministrador->totalAdministradores();
        $totalUsuarios = $totalAlumnos + $totalMaestros + $totalAdministradores;
        
        $total = $totalUsuarios > 0 ? $totalUsuarios : 1;
        // Se usa number_format para asegurar el formato de 1 decimal y evitar números largos
        $percA = number_format(($totalAlumnos / $total) * 100, 1);
        $percM = number_format(($totalMaestros / $total) * 100, 1);
        $percAd = number_format(($totalAdministradores / $total) * 100, 1);
        
        $html = '
        <h1>REPORTE: ' . strtoupper($tituloReporte) . '</h1>
        <p class="fecha-generacion">Fecha de Generación: ' . date('d/m/Y H:i:s') . '</p>
        
        <div class="total-box">
            Total Global de Usuarios: 
            <div class="total-value">' . number_format($totalUsuarios, 0, '', '.') . '</div>
        </div>

        <h2>Distribución de Usuarios por Rol</h2>
        <div class="bar-chart-container">
            <div class="chart-bar-item">
                <span class="bar-label">Alumnos (' . number_format($totalAlumnos, 0, '', '.') . ')</span>
                <div class="bar-wrap"><div class="bar" data-role="alumno" style="width: ' . $percA . '%;">' . $percA . '%</div></div>
            </div>

            <div class="chart-bar-item">
                <span class="bar-label">Maestros (' . number_format($totalMaestros, 0, '', '.') . ')</span>
                <div class="bar-wrap"><div class="bar" data-role="maestro" style="width: ' . $percM . '%;">' . $percM . '%</div></div>
            </div>

            <div class="chart-bar-item">
                <span class="bar-label">Administradores (' . number_format($totalAdministradores, 0, '', '.') . ')</span>
                <div class="bar-wrap"><div class="bar" data-role="admin" style="width: ' . $percAd . '%;">' . $percAd . '%</div></div>
            </div>
        </div>
        
        <p class="conclusion"><strong>Conclusión:</strong> La base de usuarios está fuertemente dominada por el segmento de alumnos, lo cual es normal para una plataforma educativa.</p>';
        
        
        break;

    case 'reviews':
    case 'publicaciones':  
        $tituloReporte = 'Reporte de Publicaciones Más Vistas';
        
        // Usamos TOP 5 para el gráfico estático de barras
        $dataPublicaciones = $modeloPublicacion->obtenerPublicacionesMasVistas(5); 
        $dataTabla = $modeloPublicacion->obtenerPublicacionesMasVistas(50); 

        if (empty($dataPublicaciones)) {
            exit("No hay publicaciones disponibles para generar el reporte.");
        }

        $vistas = array_map(fn($p) => intval($p->Vistas ?? 0), $dataPublicaciones);
        $colors = generateColors(count($vistas));
        $totalVistasReporte = array_sum($vistas);
        $totalVistasGlobal = array_sum(array_map(fn($p) => intval($p->Vistas ?? 0), $dataTabla));
        
        $tableHtml = renderReportTableHTML_Pdf($dataTabla);


        $barChartHtml = '<div class="bar-chart-container">';
        foreach ($dataPublicaciones as $index => $pub) {
            $vistasPub = intval($pub->Vistas ?? 0);
            
            $percVistas = ($totalVistasReporte > 0) ? number_format(($vistasPub / $totalVistasReporte) * 100, 1) : 0;
            $color = $colors[$index];
            $barChartHtml .= '
            <div class="chart-bar-item">
                <span class="bar-label">' . htmlspecialchars($pub->Titulo) . ' (' . number_format($vistasPub, 0, '', '.') . ' Vistas)</span>
                <div class="bar-wrap">
                    <div class="bar" style="width: ' . $percVistas . '%; background-color: ' . $color . ';">' . $percVistas . '%</div>
                </div>
            </div>';
        }
        $barChartHtml .= '</div>';
        // ----------------------------------------------------------------------------------

        $html = "
        <h1>REPORTE: PUBLICACIONES MÁS VISTAS (TOP " . count($dataPublicaciones) . ")</h1>
        <p class='fecha-generacion'>Fecha de Generación: " . date('d/m/Y H:i:s') . "</p>

        <div class='total-box'>
            Visitas Totales de las Publicaciones en Reporte (Top 5): 
            <div class='total-value'>" . number_format($totalVistasReporte, 0, '', '.') . "</div>
        </div>
        <div class='total-box'>
            Total de Vistas Globales (Tabla Detalle): 
            <div class='total-value'>" . number_format($totalVistasGlobal, 0, '', '.') . "</div>
        </div>
        
        <h2>Distribución de Vistas (TOP " . count($dataPublicaciones) . ")</h2>
        {$barChartHtml}

        <h2 style='margin-top: 40px;'>Detalle de Publicaciones (TOP " . count($dataTabla) . ")</h2>
        {$tableHtml}

        <p class='conclusion'><strong>Conclusión:</strong> Distribución estática generada con barras de progreso para compatibilidad con PDF.</p>
        ";
        break;

    case 'top-ias':
        $tituloReporte = 'Top Herramientas IA (Popularidad)';
        
        $topIAs = $modeloCalificaciones->obtenerTopIAs(4); 

        if (empty($topIAs) || (isset($topIAs['error']) && !is_array($topIAs))) {
            exit("Error: No se pudo obtener el Top IAs o no hay reseñas suficientes.");
        }

        $rankingHtml = '';
        foreach ($topIAs as $index => $ia) {
            
            $promedio = number_format($ia['promedio'] ?? 0, 1);
            $nombre = $ia['Nombre'] ?? 'Herramienta Desconocida';
            $totalResenas = number_format($ia['total_resenas'] ?? 0, 0, '', '.');
            
            $rankColor = match ($index) {
                0 => '#ecc94b', 
                1 => '#aab8d0', 
                2 => '#ffc470', 
                default => '#aab8d0',
            };
            
            // Genera estrellas para el PDF
            $stars = str_repeat('★', floor($promedio)) . (fmod($promedio, 1) > 0.3 ? '½' : '');

            $rankingHtml .= "
                <div class='ranking-item' style='border-left-color: $rankColor;'>
                    <div class='ranking-number' style='color: $rankColor;'>" . ($index + 1) . "</div>
                    <div class='ranking-details'>
                        <h4>" . htmlspecialchars($nombre) . "</h4>
                        <p>Puntuación: {$promedio} {$stars} | Reseñas: {$totalResenas}</p>
                    </div>
                    <div class='ranking-stats'>
                        <div class='stat-value'>{$promedio} ★</div>
                        <div class='stat-label'>Promedio</div>
                    </div>
                </div>";
        }

        $html = "
        <h1>REPORTE: TOP HERRAMIENTAS IA (Popularidad)</h1>
        <p class='fecha-generacion'>[Periodo: Último Año | PDF Generado: " . date('d/m/Y H:i:s') . "]</p>
        <hr style='border-color: #ecf0f1;'>
        {$rankingHtml}
        <p class='conclusion'><strong>Conclusión:</strong> El Top 3 de herramientas se basa en la puntuación promedio, priorizando aquellas con mayor número de reseñas en caso de empate.</p>";
        break;

    default:
        exit("Error: Tipo de reporte no reconocido.");
}


$fullHtml = '
<html><head>
    <style>
        /* VARIABLES DE COLOR (Adaptadas para PDF) */
        :root {
            --bg-primary: #080f1e;
            --bg-secondary: #0f192b;
            --text-light: #e0e7ff;
            --text-muted: #aab8d0;
            --accent-green: #38b2ac;
            --accent-blue: #4299e1;
            --accent-purple: #805ad5;
            --accent-red: #e53e3e;
            --accent-yellow: #ecc94b;
            --accent-highlight: #ffc470;
        }

        /* 1. Estilos Globales y Tipografía */
        body { 
            font-family: DejaVu Sans, sans-serif; 
            margin: 40px; 
            color: #34495e; /* Texto principal oscuro */
        }
        p {
            margin: 5px 0;
        }

        /* Encabezados y Banner */
        h1 { 
            color: #0d162a; /* Color oscuro similar a var(--bg-primary) */
            border-bottom: 4px solid var(--accent-yellow); 
            padding-bottom: 15px; 
            margin-bottom: 25px;
            font-weight: 800;
            text-transform: uppercase;
        }
        h2 { 
            color: var(--accent-blue); 
            margin-top: 25px; 
            border-bottom: 1px dashed #bdc3c7; 
            padding-bottom: 5px;
            font-weight: 600;
        }
        .fecha-generacion {
             color: var(--accent-green); 
             font-weight: bold;
             margin-top: -15px;
             margin-bottom: 15px;
        }
        .conclusion {
            margin-top: 25px;
            padding: 10px;
            background: #f7f9fa;
            border-left: 5px solid var(--accent-green);
        }

        /* 2. Estilos para Total Box */
        .total-box {
            background-color: #ecf0f1; 
            border-left: 5px solid var(--accent-yellow); 
            padding: 15px;
            margin-bottom: 15px;
            font-size: 1.1em;
            font-weight: 500;
            display: block; 
            width: 100%;
        }
        .total-box:nth-child(even) {
            border-left: 5px solid var(--accent-green); 
        }
        .total-value {
            font-size: 1.5em;
            font-weight: 700;
            color: var(--accent-blue);
            margin-top: 5px;
        }

        /* 3. Estilos de Tabla (Detalle de Publicaciones) */
        .report-data-table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 15px; 
            font-size: 0.9em;
        }
        .report-data-table th, .report-data-table td { 
            padding: 12px 10px; 
            border: 1px solid #ecf0f1; 
            text-align: left; 
        }
        .report-data-table th { 
            background-color: #0d162a; /* Color oscuro similar a var(--bg-primary) */
            color: white; 
            font-weight: 600;
            text-transform: uppercase;
        }
        .report-data-table tbody tr {
            background-color: white;
        }
        .report-data-table .col-titulo { 
            color: #2980b9; 
            font-weight: 600;
        }
        .report-data-table .col-vistas { 
            font-weight: bold;
            color: var(--accent-blue);
        }
        .report-data-table .col-respuestas { 
            color: var(--accent-green);
        }

        /* 4. Estilos para Gráfico de Barras (Usuarios y Publicaciones) */
        .bar-chart-container {
            width: 100%; 
            margin: 10px 0;
            padding: 10px;
            background: #fcfcfc;
            border: 1px solid #ddd;
            border-radius: 5px;
        }
        .chart-bar-item {
            display: block; 
            margin-bottom: 15px; 
            font-size: 0.9em;
            padding-left: 10px;
        }
        .bar-label {
            display: block; 
            font-weight: 600;
            color: #0d162a; 
            margin-bottom: 5px;
        }
        .bar-wrap {
            display: block; 
            width: 100%; 
            height: 18px; 
            background: #ecf0f1;
            border-radius: 4px;
            overflow: hidden;
        }
        .bar { 
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: flex-end;
            padding-right: 5px;
            color: white; 
            font-size: 0.7em;
            font-weight: 700;
        }
        /* Colores específicos para reporte de usuarios, los de publicaciones se asignan inline */
        .bar[data-role="maestro"] { background: var(--accent-green); }
        .bar[data-role="alumno"] { background: var(--accent-blue); }
        .bar[data-role="admin"] { background: var(--accent-red); }
        
        /* 5. Estilos para Top IAs (Ranking) */
        .ranking-item {
            border: 1px solid #ddd;
            border-left: 5px solid #ffc470; 
            border-radius: 4px;
            padding: 15px;
            margin-bottom: 15px;
            background-color: #fcfcfc;
            /* Usa table/table-cell para emular flexbox en Dompdf */
            display: table;
            width: 100%;
        }
        .ranking-number, .ranking-details, .ranking-stats {
            display: table-cell;
            vertical-align: middle;
        }
        .ranking-number {
            font-size: 2.0em;
            font-weight: 900;
            color: var(--accent-yellow);
            width: 10%;
            text-align: center;
            padding-right: 10px;
        }
        .ranking-details {
            width: 65%;
        }
        .ranking-details h4 {
            margin: 0 0 5px;
            color: var(--accent-green);
            font-size: 1.2em;
            border: none;
        }
        .ranking-details p {
            margin: 0;
            color: #7f8c8d;
            font-size: 0.8em;
        }
        .ranking-stats {
            width: 25%;
            text-align: right;
        }
        .ranking-stats .stat-value {
            font-size: 1.2em;
            font-weight: 700;
            color: var(--accent-blue);
        }
        .ranking-stats .stat-label {
            font-size: 0.8em;
            color: #7f8c8d;
        }

        /* 6. Estilos obsoletos de simulación de pastel eliminados. */

</style></head><body>' . $html . '</body></html>';

$options = new Options();

$options->set('defaultFont', 'DejaVu Sans'); 
$options->set('isHtml5ParserEnabled', true);
$options->set('isRemoteEnabled', false); 

$dompdf = new Dompdf($options);
$dompdf->loadHtml($fullHtml);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();

$dompdf->stream($fileName . ".pdf", ["Attachment" => true]);
?>