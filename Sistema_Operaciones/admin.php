<?php
include 'config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['jerarquia'] != 'admin') {
    header('Location: login.php');
    exit();
}

$companias = [
    'Direccion de Despliegue regional', 'Direccion de Operaciones', 'Tango 1', 
    'Eco2', 'Tango 3', 'Tango 4', 'Eco 5', 'Coca 6', 'Coca 7', 'Tango 9', 
    'Eco 10', 'Nectar 11', 'Coca 12', 'Nectar 14', 'FRET', 
    'Alta montaña y Agreste Valle de Mexico', 'Alta montaña y Agreste Valle Toluca', 
    'Servicios Especiales', 'Unidad canina k9'
];

$planteles = ['nezahualcoyotl', 'Toluca', 'tlanepantla', 'lerma', 'c4'];

// Procesar formulario de capacitación
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['agregar_capacitacion'])) {
    $id_policia = sanitize_input($_POST['id_policia']);
    $compania = sanitize_input($_POST['compania']);
    $plantel = sanitize_input($_POST['plantel']);
    $nombre_capacitacion = sanitize_input($_POST['nombre_capacitacion']);
    $fecha_inicio = sanitize_input($_POST['fecha_inicio']);
    $fecha_fin = sanitize_input($_POST['fecha_fin']);
    $horario = sanitize_input($_POST['horario']);
    $duracion = sanitize_input($_POST['duracion']);
    
    $stmt = $pdo->prepare("INSERT INTO capacitaciones (id_policia, compania, plantel, nombre_capacitacion, fecha_inicio, fecha_fin, horario, duracion) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$id_policia, $compania, $plantel, $nombre_capacitacion, $fecha_inicio, $fecha_fin, $horario, $duracion]);
    
    header('Location: admin.php');
    exit();
}

// Procesar edición
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['editar_capacitacion'])) {
    $id = sanitize_input($_POST['id']);
    $campo = sanitize_input($_POST['campo']);
    $valor = sanitize_input($_POST['valor']);
    
    $stmt = $pdo->prepare("UPDATE capacitaciones SET $campo = ? WHERE id = ?");
    $stmt->execute([$valor, $id]);
    
    header('Location: admin.php');
    exit();
}

// Obtener policías para autocompletar
$policias = $pdo->query("SELECT * FROM policias")->fetchAll();

// Obtener todas las capacitaciones
$capacitaciones = $pdo->query("
    SELECT c.*, p.nombre_completo 
    FROM capacitaciones c 
    JOIN policias p ON c.id_policia = p.id 
    ORDER BY c.fecha_inicio DESC
")->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin - Sistema CGT</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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
        
        /* Header con logos y efecto de luz */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 20px;
            margin-bottom: 30px;
            position: relative;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .logo-left, .logo-right {
            height: 70px;
            width: auto;
            position: relative;
            z-index: 2;
            filter: drop-shadow(0 0 15px rgba(255, 255, 255, 0.7));
            transition: transform 0.3s ease;
        }
        
        .logo-left:hover, .logo-right:hover {
            transform: scale(1.05);
        }
        
        /* Efecto de luz que ilumina los logos */
        .header::before {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            width: 200px;
            height: 100px;
            background: radial-gradient(circle, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0) 70%);
            z-index: 1;
            animation: lightEffect 3s ease-in-out infinite alternate;
        }
        
        @keyframes lightEffect {
            0% {
                opacity: 0.7;
                transform: translate(-50%, -50%) scale(1);
            }
            100% {
                opacity: 1;
                transform: translate(-50%, -50%) scale(1.1);
            }
        }
        
        .header-content {
            text-align: center;
            z-index: 2;
            position: relative;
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
        
        /* Contenedores principales */
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        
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
        h2, h3 {
            color: #1d1d1f;
            margin-bottom: 20px;
            font-weight: 600;
        }
        
        h2 {
            font-size: 22px;
        }
        
        h3 {
            font-size: 18px;
            border-bottom: 1px solid #e5e5e7;
            padding-bottom: 10px;
        }
        
        /* Formularios */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
            margin-bottom: 20px;
        }
        
        .form-group {
            margin-bottom: 15px;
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
            justify-content: center;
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
        
        .btn-danger {
            background: #FF3B30;
            color: white;
        }
        
        .btn-danger:hover {
            background: #D70015;
            transform: translateY(-2px);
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
        
        tr:hover {
            background-color: #f0f0f0;
        }
        
        /* Enlaces */
        a {
            color: #007AFF;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s ease;
        }
        
        a:hover {
            color: #0056CC;
            text-decoration: underline;
        }
        .user-info {
    display: flex;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    justify-content: center;
}

.welcome-text {
    font-size: 16px;
    color: #6e6e73;
}

.username {
    color: #007AFF;
    font-weight: 700;
    background: linear-gradient(135deg, #007AFF 0%, #5856D6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.logout-btn {
    background: linear-gradient(135deg, #FF3B30 0%, #D70015 100%);
    color: white;
    border: none;
    padding: 10px 20px;
    border-radius: 12px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s ease;
    text-decoration: none;
    display: inline-block;
    box-shadow: 0 4px 15px rgba(255, 59, 48, 0.3);
}

.logout-btn:hover {
    background: linear-gradient(135deg, #D70015 0%, #B30012 100%);
    transform: translateY(-2px);
    box-shadow: 0 6px 20px rgba(255, 59, 48, 0.4);
    text-decoration: none;
    color: white;
}
        
        /* Badges para estatus */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }
        
        .badge-success {
            background: #34C759;
            color: white;
        }
        
        .badge-warning {
            background: #FF9500;
            color: white;
        }
        
        .badge-danger {
            background: #FF3B30;
            color: white;
        }
        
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
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .table-container {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px 6px;
            }
        }
        
        /* Animaciones */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }
        
        .card {
            animation: fadeIn 0.5s ease-out;
        }
        
        /* Efectos de vidrio esmerilado mejorados */
        .glass-effect {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-radius: 20px;
            border: 1px solid rgba(255, 255, 255, 0.18);
            box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header glass-effect">
            <img src="img/logo_2.png" alt="Logo CGT" class="logo-left">
            <div class="header-content">
                <h1>Panel de Administración</h1>
                <div class="user-info">
    <span class="welcome-text">Bienvenido <span class="username"><?php echo $_SESSION['username']; ?></span></span>
    <a href="logout.php" class="logout-btn">  Cerrar Sesión</a>
</div>
            </div>
            <img src="img/logo_1.png" alt="Logo Sistema" class="logo-right">
        </div>
        
        <div class="card">
            <h3>Agregar Nueva Capacitación</h3>
            <form method="POST">
                <input type="hidden" name="agregar_capacitacion" value="1">
                
                <div class="form-grid">
                    <div class="form-group">
                        <label>Policía:</label>
                        <input type="text" id="buscar_policia" list="policias_list" name="id_policia" required placeholder="Buscar policía...">
                        <datalist id="policias_list">
                            <?php foreach($policias as $p): ?>
                                <option value="<?php echo $p['id']; ?>"><?php echo $p['nombre_completo']; ?></option>
                            <?php endforeach; ?>
                        </datalist>
                    </div>
                    
                    <div class="form-group">
                        <label>Compañía:</label>
                        <select name="compania" required>
                            <option value="">Seleccionar compañía</option>
                            <?php foreach($companias as $c): ?>
                                <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Plantel:</label>
                        <select name="plantel" required>
                            <option value="">Seleccionar plantel</option>
                            <?php foreach($planteles as $p): ?>
                                <option value="<?php echo $p; ?>"><?php echo ucfirst($p); ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label>Nombre de Capacitación:</label>
                        <input type="text" name="nombre_capacitacion" required placeholder="Ingrese nombre de capacitación">
                    </div>
                    
                    <div class="form-group">
                        <label>Fecha Inicio:</label>
                        <input type="date" name="fecha_inicio" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Fecha Fin:</label>
                        <input type="date" name="fecha_fin" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Horario:</label>
                        <input type="time" name="horario" required>
                    </div>
                    
                    <div class="form-group">
                        <label>Duración (días):</label>
                        <input type="number" name="duracion" min="1" required placeholder="Número de días">
                    </div>
                </div>
                
                <button type="submit" class="btn btn-primary">Agregar Capacitación</button>
            </form>
        </div>
        
        <div class="card">
            <h3>Lista de Capacitaciones</h3>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Policía</th>
                            <th>Compañía</th>
                            <th>Plantel</th>
                            <th>Capacitación</th>
                            <th>Fecha Inicio</th>
                            <th>Fecha Fin</th>
                            <th>Horario</th>
                            <th>Duración</th>
                            <th>Estatus</th>
                            <th>Capturador</th>
                            <th>Fecha Captura</th>
                            <th>Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($capacitaciones as $cap): ?>
                        <tr>
                            <td><?php echo $cap['id']; ?></td>
                            <td><?php echo $cap['nombre_completo']; ?></td>
                            <td><?php echo $cap['compania']; ?></td>
                            <td><?php echo $cap['plantel']; ?></td>
                            <td><?php echo $cap['nombre_capacitacion']; ?></td>
                            <td><?php echo $cap['fecha_inicio']; ?></td>
                            <td><?php echo $cap['fecha_fin']; ?></td>
                            <td><?php echo $cap['horario']; ?></td>
                            <td><?php echo $cap['duracion']; ?> días</td>
                            <td>
                                <?php if($cap['estatus']): ?>
                                    <span class="badge badge-success"><?php echo $cap['estatus']; ?></span>
                                <?php else: ?>
                                    <span class="badge badge-warning">Sin estatus</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $cap['nombre_capturador'] ?: 'No capturado'; ?></td>
                            <td><?php echo $cap['fecha_captura'] ?: 'No capturado'; ?></td>
                            <td>
                                <button class="btn btn-secondary" onclick="editarCampo(<?php echo $cap['id']; ?>, '<?php echo $cap['nombre_completo']; ?>')">Editar</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <div class="card text-center">
            <h3><a href="estadisticas.php">Ver Estadísticas</a></h3>
        </div>
    </div>
    
    <script>
    function editarCampo(id, nombre) {
        const campo = prompt(`¿Qué campo deseas editar para ${nombre}?\nOpciones: compania, plantel, nombre_capacitacion, fecha_inicio, fecha_fin, horario, duracion`);
        if (campo) {
            const valor = prompt(`Nuevo valor para ${campo}:`);
            if (valor !== null) {
                const form = document.createElement('form');
                form.method = 'POST';
                form.innerHTML = `
                    <input type="hidden" name="editar_capacitacion" value="1">
                    <input type="hidden" name="id" value="${id}">
                    <input type="hidden" name="campo" value="${campo}">
                    <input type="hidden" name="valor" value="${valor}">
                `;
                document.body.appendChild(form);
                form.submit();
            }
        }
    }
    
    // Efecto de enfoque en los campos de entrada
    const inputs = document.querySelectorAll('input, select');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('focused');
        });
    });
    </script>
</body>
</html>