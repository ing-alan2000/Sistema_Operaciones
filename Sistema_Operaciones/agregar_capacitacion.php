<?php
// Archivo: agregar_capacitacion.php

include_once 'config/database.php';
include_once 'includes/auth.php';
verificarAutenticacion();
if (!esAdministrador()) {
    header("Location: dashboard_user.php");
    exit();
}

$database = new Database();
$db = $database->getConnection();

// Obtener lista de policías para autocompletar
$query = "SELECT id, nombre_completo FROM policias ORDER BY nombre_completo";
$stmt = $db->prepare($query);
$stmt->execute();
$policias = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_policia = sanitizarEntrada($_POST['id_policia']);
    $compania = sanitizarEntrada($_POST['compania']);
    $plantel = sanitizarEntrada($_POST['plantel']);
    $nombre_capacitacion = sanitizarEntrada($_POST['nombre_capacitacion']);
    $fecha_inicio = sanitizarEntrada($_POST['fecha_inicio']);
    $fecha_fin = sanitizarEntrada($_POST['fecha_fin']);
    $horario = sanitizarEntrada($_POST['horario']);
    $duracion_dias = sanitizarEntrada($_POST['duracion_dias']);
    
    $query = "INSERT INTO capacitaciones (id_policia, compania, plantel, nombre_capacitacion, fecha_inicio, fecha_fin, horario, duracion_dias) 
              VALUES (:id_policia, :compania, :plantel, :nombre_capacitacion, :fecha_inicio, :fecha_fin, :horario, :duracion_dias)";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':id_policia', $id_policia);
    $stmt->bindParam(':compania', $compania);
    $stmt->bindParam(':plantel', $plantel);
    $stmt->bindParam(':nombre_capacitacion', $nombre_capacitacion);
    $stmt->bindParam(':fecha_inicio', $fecha_inicio);
    $stmt->bindParam(':fecha_fin', $fecha_fin);
    $stmt->bindParam(':horario', $horario);
    $stmt->bindParam(':duracion_dias', $duracion_dias);
    
    if ($stmt->execute()) {
        header("Location: dashboard_admin.php?success=1");
        exit();
    } else {
        $error = "Error al guardar la capacitación";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agregar Capacitación - Sistema CGT</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Agregar Nueva Capacitación</h1>
        
        <?php if (isset($error)): ?>
            <div class="error"><?php echo $error; ?></div>
        <?php endif; ?>
        
        <form method="POST" action="">
            <div class="form-group">
                <label for="nombre_policia">Nombre del Policía:</label>
                <input type="text" id="nombre_policia" list="policias" required>
                <datalist id="policias">
                    <?php foreach ($policias as $policia): ?>
                        <option value="<?php echo htmlspecialchars($policia['nombre_completo']); ?>" data-id="<?php echo $policia['id']; ?>">
                    <?php endforeach; ?>
                </datalist>
                <input type="hidden" id="id_policia" name="id_policia" required>
            </div>
            
            <div class="form-group">
                <label for="compania">Compañía:</label>
                <select id="compania" name="compania" required>
                    <option value="">Seleccionar compañía</option>
                    <option value="Direccion de Despliegue regional">Dirección de Despliegue regional</option>
                    <option value="Direccion de Operaciones">Dirección de Operaciones</option>
                    <option value="Tango 1">Tango 1</option>
                    <option value="Eco2">Eco2</option>
                    <option value="Tango 3">Tango 3</option>
                    <option value="Tango 4">Tango 4</option>
                    <option value="Eco 5">Eco 5</option>
                    <option value="Coca 6">Coca 6</option>
                    <option value="Coca 7">Coca 7</option>
                    <option value="Tango 9">Tango 9</option>
                    <option value="Eco 10">Eco 10</option>
                    <option value="Nectar 11">Nectar 11</option>
                    <option value="Coca 12">Coca 12</option>
                    <option value="Nectar 14">Nectar 14</option>
                    <option value="FRET">FRET</option>
                    <option value="Alta montaña y Agreste Valle de Mexico">Alta montaña y Agreste Valle de Mexico</option>
                    <option value="Alta montaña y Agreste Valle Toluca">Alta montaña y Agreste Valle Toluca</option>
                    <option value="Servicios Especiales">Servicios Especiales</option>
                    <option value="Unidad canina k9">Unidad canina k9</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="plantel">Plantel:</label>
                <select id="plantel" name="plantel" required>
                    <option value="">Seleccionar plantel</option>
                    <option value="nezahualcoyotl">Nezahualcoyotl</option>
                    <option value="toluca">Toluca</option>
                    <option value="tlanepantla">Tlanepantla</option>
                    <option value="lerma">Lerma</option>
                    <option value="c4">C4</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="nombre_capacitacion">Nombre de la Capacitación:</label>
                <input type="text" id="nombre_capacitacion" name="nombre_capacitacion" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="fecha_inicio">Fecha Inicio:</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" required>
                </div>
                
                <div class="form-group">
                    <label for="fecha_fin">Fecha Fin:</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" required>
                </div>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label for="horario">Horario:</label>
                    <input type="time" id="horario" name="horario" required>
                </div>
                
                <div class="form-group">
                    <label for="duracion_dias">Duración (días):</label>
                    <input type="number" id="duracion_dias" name="duracion_dias" min="1" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary">Guardar Capacitación</button>
            <a href="dashboard_admin.php" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>

    <?php include 'includes/footer.php'; ?>
    
    <script>
    document.getElementById('nombre_policia').addEventListener('input', function() {
        const input = this.value;
        const datalist = document.getElementById('policias');
        const options = datalist.getElementsByTagName('option');
        
        for (let option of options) {
            if (option.value === input) {
                document.getElementById('id_policia').value = option.getAttribute('data-id');
                break;
            }
        }
    });
    </script>
</body>
</html>