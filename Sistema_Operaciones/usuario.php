<?php
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit();
}

// Obtener la compañía del usuario logueado
$stmt_user = $pdo->prepare("SELECT compania FROM usuarios WHERE id = ?");
$stmt_user->execute([$_SESSION['user_id']]);
$user_data = $stmt_user->fetch();
$compania_usuario = $user_data['compania'];

// Procesar actualización de estatus
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['actualizar_estatus'])) {
    $id_capacitacion = sanitize_input($_POST['id_capacitacion']);
    $estatus = sanitize_input($_POST['estatus']);
    $nombre_capturador = sanitize_input($_POST['nombre_capturador']);
    
    // Verificar si ya tiene estatus
    $stmt_check = $pdo->prepare("SELECT estatus FROM capacitaciones WHERE id = ? AND compania = ?");
    $stmt_check->execute([$id_capacitacion, $compania_usuario]);
    $current_status = $stmt_check->fetch()['estatus'];
    
    if ($current_status) {
        // Ya tiene estatus, no permitir cambiar
        $error = "Esta capacitación ya tiene un estatus asignado y no puede ser modificado.";
    } else {
        // No tiene estatus, permitir asignación
        $stmt = $pdo->prepare("UPDATE capacitaciones SET estatus = ?, nombre_capturador = ?, fecha_captura = NOW() WHERE id = ? AND compania = ?");
        $stmt->execute([$estatus, $nombre_capturador, $id_capacitacion, $compania_usuario]);
        
        header('Location: usuario.php');
        exit();
    }
}

$estatus_opciones = ['presente', 'falto', 'incidencia', 'incapacidad', 'permiso', 'audiencia', 'vacaciones', 'control de confianza', 'loc'];

// Obtener capacitaciones SOLO de la compañía del usuario
$stmt_capacitaciones = $pdo->prepare("
    SELECT c.*, p.nombre_completo 
    FROM capacitaciones c 
    JOIN policias p ON c.id_policia = p.id 
    WHERE c.compania = ?
    ORDER BY c.id DESC
");
$stmt_capacitaciones->execute([$compania_usuario]);
$capacitaciones = $stmt_capacitaciones->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Usuario - Sistema CGT</title>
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
        
        /* Botones */
        .btn {
            padding: 8px 16px;
            border: none;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
        }
        
        .btn-primary {
            background: linear-gradient(135deg, #007AFF 0%, #0056CC 100%);
            color: white;
        }
        
        .btn-primary:hover {
            background: linear-gradient(135deg, #0056CC 0%, #0040A0 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 122, 255, 0.3);
        }
        
        .btn-primary:disabled {
            background: #d2d2d7;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }
        
        /* Modal */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            align-items: center;
            justify-content: center;
        }
        
        .modal-content {
            background: white;
            border-radius: 20px;
            padding: 25px;
            width: 90%;
            max-width: 400px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
            animation: modalAppear 0.3s ease-out;
        }
        
        @keyframes modalAppear {
            from {
                opacity: 0;
                transform: scale(0.9) translateY(-20px);
            }
            to {
                opacity: 1;
                transform: scale(1) translateY(0);
            }
        }
        
        .modal-header {
            margin-bottom: 20px;
        }
        
        .modal-title {
            font-size: 18px;
            font-weight: 600;
            color: #1d1d1f;
        }
        
        .modal-body {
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
        
        .status-options {
            display: grid;
            grid-template-columns: 1fr;
            gap: 8px;
            max-height: 200px;
            overflow-y: auto;
        }
        
        .status-option {
            padding: 12px 15px;
            background: #f5f5f7;
            border: 1px solid #d2d2d7;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.2s ease;
            text-align: center;
        }
        
        .status-option:hover {
            background: #007AFF;
            color: white;
            border-color: #007AFF;
        }
        
        .modal-footer {
            display: flex;
            gap: 10px;
            justify-content: flex-end;
        }
        
        .btn-secondary {
            background: #6e6e73;
            color: white;
        }
        
        .btn-secondary:hover {
            background: #5a5a5e;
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
        .badge-gray { background: #8e8e93; }
        
        /* Mensaje de error */
        .error-message {
            background-color: rgba(255, 59, 48, 0.1);
            color: #FF3B30;
            padding: 12px;
            border-radius: 12px;
            margin-bottom: 20px;
            font-size: 14px;
            border: 1px solid rgba(255, 59, 48, 0.2);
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
            
            .table-container {
                font-size: 12px;
            }
            
            th, td {
                padding: 8px 6px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <img src="img/logo_2.png" alt="Logo CGT" class="logo-left">
            <div class="header-content">
                <h1>Panel de Usuario - <?php echo $compania_usuario; ?></h1>
                <div class="user-info">
                    <span class="welcome-text">Bienvenido, <span class="username"><?php echo $_SESSION['username']; ?></span></span>
                    <span class="welcome-text">Compañía: <span class="username"><?php echo $compania_usuario; ?></span></span>
                    <a href="logout.php" class="logout-btn">Cerrar Sesión</a>
                </div>
            </div>
            <img src="img/logo_1.png" alt="Logo Sistema" class="logo-right">
        </div>
        
        <?php if (isset($error)): ?>
            <div class="error-message"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h3>Lista de Capacitaciones - <?php echo $compania_usuario; ?></h3>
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
                                    <span class="badge badge-<?php 
                                        $statusColors = [
                                            'presente' => 'success',
                                            'falto' => 'danger',
                                            'incidencia' => 'warning',
                                            'incapacidad' => 'info',
                                            'permiso' => 'purple',
                                            'audiencia' => 'info',
                                            'vacaciones' => 'purple',
                                            'control de confianza' => 'warning',
                                            'loc' => 'gray'
                                        ];
                                        echo $statusColors[strtolower($cap['estatus'])] ?? 'gray';
                                    ?>">
                                        <?php echo ucfirst($cap['estatus']); ?>
                                    </span>
                                <?php else: ?>
                                    <span class="badge badge-gray">Sin estatus</span>
                                <?php endif; ?>
                            </td>
                            <td><?php echo $cap['nombre_capturador'] ?: 'No capturado'; ?></td>
                            <td><?php echo $cap['fecha_captura'] ?: 'No capturado'; ?></td>
                            <td>
                                <button 
                                    class="btn btn-primary" 
                                    onclick="openStatusModal(<?php echo $cap['id']; ?>, '<?php echo $cap['nombre_completo']; ?>', <?php echo $cap['estatus'] ? 'true' : 'false'; ?>)"
                                    <?php echo $cap['estatus'] ? 'disabled' : ''; ?>
                                >
                                    <?php echo $cap['estatus'] ? 'Estatus Asignado' : 'Actualizar Estatus'; ?>
                                </button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    
    <!-- Modal para actualizar estatus -->
    <div class="modal" id="statusModal">
        <div class="modal-content">
            <div class="modal-header">
                <h3 class="modal-title" id="modalTitle">Actualizar Estatus</h3>
            </div>
            <div class="modal-body">
                <form id="statusForm" method="POST">
                    <input type="hidden" name="actualizar_estatus" value="1">
                    <input type="hidden" name="id_capacitacion" id="idCapacitacion">
                    
                    <div class="form-group">
                        <label>Seleccione el estatus:</label>
                        <div class="status-options">
                            <?php foreach($estatus_opciones as $estatus): ?>
                                <div class="status-option" onclick="selectStatus('<?php echo $estatus; ?>')">
                                    <?php echo ucfirst($estatus); ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <input type="hidden" name="estatus" id="selectedStatus" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="nombreCapturador">Su nombre completo:</label>
                        <input type="text" id="nombreCapturador" name="nombre_capturador" required placeholder="Ingrese su nombre completo">
                    </div>
                </form>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeStatusModal()">Cancelar</button>
                <button type="button" class="btn btn-primary" onclick="submitStatusForm()">Guardar Estatus</button>
            </div>
        </div>
    </div>
    
    <script>
    let currentCapacitacionId = null;
    let currentCapacitacionName = null;
    
    function openStatusModal(id, nombre, hasStatus) {
        if (hasStatus) {
            alert('Esta capacitación ya tiene un estatus asignado y no puede ser modificado.');
            return;
        }
        
        currentCapacitacionId = id;
        currentCapacitacionName = nombre;
        
        document.getElementById('modalTitle').textContent = `Actualizar Estatus para ${nombre}`;
        document.getElementById('idCapacitacion').value = id;
        document.getElementById('selectedStatus').value = '';
        document.getElementById('nombreCapturador').value = '';
        
        // Resetear selección de estatus
        document.querySelectorAll('.status-option').forEach(option => {
            option.style.background = '#f5f5f7';
            option.style.color = '#1d1d1f';
            option.style.borderColor = '#d2d2d7';
        });
        
        document.getElementById('statusModal').style.display = 'flex';
    }
    
    function closeStatusModal() {
        document.getElementById('statusModal').style.display = 'none';
    }
    
    function selectStatus(status) {
        document.getElementById('selectedStatus').value = status;
        
        // Actualizar apariencia de opciones
        document.querySelectorAll('.status-option').forEach(option => {
            if (option.textContent.trim().toLowerCase() === status) {
                option.style.background = '#007AFF';
                option.style.color = 'white';
                option.style.borderColor = '#007AFF';
            } else {
                option.style.background = '#f5f5f7';
                option.style.color = '#1d1d1f';
                option.style.borderColor = '#d2d2d7';
            }
        });
    }
    
    function submitStatusForm() {
        const form = document.getElementById('statusForm');
        const status = document.getElementById('selectedStatus').value;
        const nombre = document.getElementById('nombreCapturador').value;
        
        if (!status) {
            alert('Por favor seleccione un estatus.');
            return;
        }
        
        if (!nombre) {
            alert('Por favor ingrese su nombre completo.');
            return;
        }
        
        form.submit();
    }
    
    // Cerrar modal al hacer clic fuera
    document.getElementById('statusModal').addEventListener('click', function(e) {
        if (e.target === this) {
            closeStatusModal();
        }
    });
    </script>
</body>
</html>