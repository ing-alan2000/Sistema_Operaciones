<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['jerarquia'] != 'admin') {
    header('Location: login.php');
    exit();
}

$fecha_inicio = $_GET['fecha_inicio'] ?? date('Y-m-01');
$fecha_fin = $_GET['fecha_fin'] ?? date('Y-m-t');

// Obtener estadísticas
$stmt = $pdo->prepare("
    SELECT estatus, COUNT(*) as total 
    FROM capacitaciones 
    WHERE fecha_inicio BETWEEN ? AND ? 
    AND estatus IS NOT NULL 
    GROUP BY estatus
");
$stmt->execute([$fecha_inicio, $fecha_fin]);
$estadisticas = $stmt->fetchAll();

$total_capacitaciones = $pdo->prepare("
    SELECT COUNT(*) as total 
    FROM capacitaciones 
    WHERE fecha_inicio BETWEEN ? AND ?
");
$total_capacitaciones->execute([$fecha_inicio, $fecha_fin]);
$total = $total_capacitaciones->fetch()['total'];

// Obtener datos para gráficas adicionales
$stmt_semanal = $pdo->prepare("
    SELECT WEEK(fecha_inicio) as semana, COUNT(*) as total 
    FROM capacitaciones 
    WHERE fecha_inicio BETWEEN ? AND ? 
    GROUP BY WEEK(fecha_inicio) 
    ORDER BY semana
");
$stmt_semanal->execute([$fecha_inicio, $fecha_fin]);
$datos_semanales = $stmt_semanal->fetchAll();

$stmt_mensual = $pdo->prepare("
    SELECT MONTH(fecha_inicio) as mes, COUNT(*) as total 
    FROM capacitaciones 
    WHERE YEAR(fecha_inicio) = YEAR(?) 
    GROUP BY MONTH(fecha_inicio) 
    ORDER BY mes
");
$stmt_mensual->execute([$fecha_inicio]);
$datos_mensuales = $stmt_mensual->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Estadísticas - Sistema CGT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Reset y estilos base iOS */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
        }
        
        body {
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            padding: 20px;
            color: #1d1d1f;
        }
        
        /* Header con logos */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            margin-bottom: 30px;
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .logo-left, .logo-right {
            height: 60px;
            width: auto;
            filter: drop-shadow(0 0 10px rgba(255, 255, 255, 0.7));
        }
        
        .header-content {
            text-align: center;
        }
        
        .header h1 {
            font-size: 24px;
            font-weight: 700;
            color: #1d1d1f;
            margin-bottom: 5px;
        }
        
        .header p {
            font-size: 14px;
            color: #6e6e73;
        }
        
        /* Contenedor principal */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
        /* Cards */
        .card {
            background: rgba(255, 255, 255, 0.9);
            border-radius: 20px;
            padding: 25px;
            margin-bottom: 25px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        /* Títulos */
        h2, h3, h4 {
            color: #1d1d1f;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        h2 {
            font-size: 22px;
        }
        
        h3 {
            font-size: 18px;
        }
        
        h4 {
            font-size: 16px;
            border-bottom: 1px solid #e5e5e7;
            padding-bottom: 10px;
        }
        
        /* Formulario */
        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
            align-items: end;
        }
        
        .form-group {
            margin-bottom: 0;
        }
        
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #1d1d1f;
            font-size: 14px;
        }
        
        input, select {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #d2d2d7;
            border-radius: 12px;
            font-size: 16px;
            background-color: #f5f5f7;
            transition: all 0.3s ease;
        }
        
        input:focus, select:focus {
            outline: none;
            border-color: #007AFF;
            background-color: white;
            box-shadow: 0 0 0 4px rgba(0, 122, 255, 0.1);
        }
        
        /* Botones */
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 12px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007AFF 0%, #0056CC 100%);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056CC 0%, #0040A0 100%);
            transform: translateY(-2px);
            box-shadow: 0 7px 15px rgba(0, 122, 255, 0.3);
        }
        
        .btn-secondary {
            background: #6e6e73;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a5a5e;
            transform: translateY(-2px);
        }
        
        /* Grid de gráficas */
        .charts-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }
        
        .chart-container {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
            height: 300px;
        }
        
        /* Tabla */
        .table-container {
            overflow-x: auto;
            border-radius: 16px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.08);
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
            border-radius: 16px;
            overflow: hidden;
        }
        
        th {
            background: linear-gradient(135deg, #007AFF 0%, #0056CC 100%);
            color: white;
            padding: 15px 12px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
        }
        
        td {
            padding: 12px;
            border-bottom: 1px solid #e5e5e7;
            font-size: 14px;
        }
        
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        
        /* Estadísticas resumen */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: linear-gradient(135deg, #007AFF 0%, #0056CC 100%);
            color: white;
            padding: 20px;
            border-radius: 16px;
            text-align: center;
            box-shadow: 0 4px 20px rgba(0, 122, 255, 0.3);
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .stat-label {
            font-size: 14px;
            opacity: 0.9;
        }
        
        /* Badges */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            color: white;
        }
        
        .badge-success { background: #34C759; }
        .badge-warning { background: #FF9500; }
        .badge-danger { background: #FF3B30; }
        .badge-info { background: #007AFF; }
        .badge-purple { background: #5856D6; }
        
        /* Responsive */
        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                text-align: center;
                gap: 15px;
            }
            
            .logo-left, .logo-right {
                height: 50px;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .charts-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="img/logo_2.png" alt="Logo CGT" class="logo-left">
            <div class="header-content">
                <h1>Estadísticas de Capacitaciones</h1>
                <p>Panel de análisis y reportes</p>
            </div>
            <img src="img/logo_1.png" alt="Logo Sistema" class="logo-right">
        </div>
        
        <div class="card">
            <a href="admin.php" class="btn btn-secondary" style="margin-bottom: 20px;">← Volver al Panel</a>
            
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label>Fecha Inicio:</label>
                    <input type="date" name="fecha_inicio" value="<?php echo $fecha_inicio; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Fecha Fin:</label>
                    <input type="date" name="fecha_fin" value="<?php echo $fecha_fin; ?>" required>
                </div>
                
                <div class="form-group">
                    <button type="submit" class="btn btn-primary">Generar Estadísticas</button>
                </div>
            </form>
            
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total; ?></div>
                    <div class="stat-label">Total Capacitaciones</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo count($estadisticas); ?></div>
                    <div class="stat-label">Estatus Diferentes</div>
                </div>
                <div class="stat-card">
                    <div class="stat-number"><?php echo $total > 0 ? round($total / max(1, (strtotime($fecha_fin) - strtotime($fecha_inicio)) / (60 * 60 * 24)), 2) : 0; ?></div>
                    <div class="stat-label">Promedio por Día</div>
                </div>
            </div>
            
            <h3>Período: <?php echo date('d/m/Y', strtotime($fecha_inicio)); ?> al <?php echo date('d/m/Y', strtotime($fecha_fin)); ?></h3>
        </div>

        <div class="charts-grid">
            <div class="card">
                <h4>Distribución por Estatus</h4>
                <div class="chart-container">
                    <canvas id="pieChart"></canvas>
                </div>
            </div>
            
            <div class="card">
                <h4>Comparativa por Estatus</h4>
                <div class="chart-container">
                    <canvas id="barChart"></canvas>
                </div>
            </div>
            
            <div class="card">
                <h4>Evolución Semanal</h4>
                <div class="chart-container">
                    <canvas id="lineChart"></canvas>
                </div>
            </div>
            
            <div class="card">
                <h4>Distribución Mensual</h4>
                <div class="chart-container">
                    <canvas id="monthlyChart"></canvas>
                </div>
            </div>
        </div>

        <div class="card">
            <h4>Detalle por Estatus</h4>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>Estatus</th>
                            <th>Cantidad</th>
                            <th>Porcentaje</th>
                            <th>Progreso</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($estadisticas as $est): 
                            $porcentaje = $total > 0 ? round(($est['total'] / $total) * 100, 2) : 0;
                        ?>
                        <tr>
                            <td>
                                <span class="badge badge-<?php 
                                    $statusColors = [
                                        'completado' => 'success',
                                        'en_progreso' => 'warning',
                                        'pendiente' => 'danger',
                                        'cancelado' => 'info'
                                    ];
                                    echo $statusColors[strtolower($est['estatus'])] ?? 'purple';
                                ?>">
                                    <?php echo ucfirst($est['estatus']); ?>
                                </span>
                            </td>
                            <td><?php echo $est['total']; ?></td>
                            <td><?php echo $porcentaje; ?>%</td>
                            <td>
                                <div style="background:#e5e5e7; height:8px; border-radius:10px; width:100%;">
                                    <div style="background:#007AFF; height:8px; border-radius:10px; width:<?php echo $porcentaje; ?>%;"></div>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Colores para las gráficas
        const colors = [
            '#007AFF', '#34C759', '#FF9500', '#FF3B30', '#5856D6', 
            '#FF2D55', '#AF52DE', '#FFCC00', '#32D74B', '#64D2FF'
        ];

        // Datos para las gráficas
        const estadisticas = <?php echo json_encode($estadisticas); ?>;
        const datosSemanales = <?php echo json_encode($datos_semanales); ?>;
        const datosMensuales = <?php echo json_encode($datos_mensuales); ?>;
        const total = <?php echo $total; ?>;

        // Gráfica de Pastel
        const pieCtx = document.getElementById('pieChart').getContext('2d');
        new Chart(pieCtx, {
            type: 'doughnut',
            data: {
                labels: estadisticas.map(e => e.estatus.charAt(0).toUpperCase() + e.estatus.slice(1)),
                datasets: [{
                    data: estadisticas.map(e => e.total),
                    backgroundColor: colors,
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            usePointStyle: true
                        }
                    }
                }
            }
        });

        // Gráfica de Barras
        const barCtx = document.getElementById('barChart').getContext('2d');
        new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: estadisticas.map(e => e.estatus.charAt(0).toUpperCase() + e.estatus.slice(1)),
                datasets: [{
                    label: 'Cantidad',
                    data: estadisticas.map(e => e.total),
                    backgroundColor: colors,
                    borderWidth: 0,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Gráfica de Línea (Semanal)
        const lineCtx = document.getElementById('lineChart').getContext('2d');
        new Chart(lineCtx, {
            type: 'line',
            data: {
                labels: datosSemanales.map(d => `Sem ${d.semana}`),
                datasets: [{
                    label: 'Capacitaciones por Semana',
                    data: datosSemanales.map(d => d.total),
                    borderColor: '#007AFF',
                    backgroundColor: 'rgba(0, 122, 255, 0.1)',
                    borderWidth: 3,
                    fill: true,
                    tension: 0.4
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });

        // Gráfica Mensual
        const monthlyCtx = document.getElementById('monthlyChart').getContext('2d');
        const meses = ['Ene', 'Feb', 'Mar', 'Abr', 'May', 'Jun', 'Jul', 'Ago', 'Sep', 'Oct', 'Nov', 'Dic'];
        
        new Chart(monthlyCtx, {
            type: 'bar',
            data: {
                labels: datosMensuales.map(d => meses[d.mes - 1]),
                datasets: [{
                    label: 'Capacitaciones por Mes',
                    data: datosMensuales.map(d => d.total),
                    backgroundColor: '#34C759',
                    borderWidth: 0,
                    borderRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(0,0,0,0.1)'
                        }
                    },
                    x: {
                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    </script>
</body>
</html>