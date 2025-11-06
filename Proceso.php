<?php
// Verificamos si se enviaron datos por POST
if ($_SERVER["REQUEST_METHOD"] == "POST" && !empty($_POST)) {

    // Captura y sanitización de los datos del formulario
    $nombre = htmlspecialchars($_POST['nombre']);
    $descripcion = htmlspecialchars($_POST['descripcion']);
    $provincia = htmlspecialchars($_POST['provincia']);
    $tipo_turismo = htmlspecialchars($_POST['tipo_turismo']);
    $correo = htmlspecialchars($_POST['correo']);
    $fecha = htmlspecialchars($_POST['fecha']);

    // Servicios seleccionados
    $servicios = isset($_POST['servicios']) ? $_POST['servicios'] : [];

    // Procesamiento de la imagen
    $imagen_mostrada = "No se cargó imagen.";
    if (isset($_FILES['imagen']) && $_FILES['imagen']['error'] == 0) {
        $nombre_imagen = basename($_FILES['imagen']['name']);
        $ruta_temporal = $_FILES['imagen']['tmp_name'];
        $directorio_destino = "uploads/";

        // Crear carpeta si no existe
        if (!is_dir($directorio_destino)) {
            mkdir($directorio_destino, 0777, true);
        }

        // Ruta final de la imagen
        $ruta_final = $directorio_destino . $nombre_imagen;

        // Mover imagen a la carpeta del servidor
        if (move_uploaded_file($ruta_temporal, $ruta_final)) {
            $imagen_mostrada = $ruta_final;
        }
    }
} else {
    // Si no se enviaron datos, redirigir al formulario
    header("Location: index.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Datos del Sitio Turístico</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f0f7fa;
            margin: 40px;
        }

        h1 {
            text-align: center;
            color: #004d66;
        }

        table {
            width: 80%;
            margin: 30px auto;
            border-collapse: collapse;
            background-color: #ffffff;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }

        th, td {
            padding: 12px 18px;
            text-align: left;
            border-bottom: 1px solid #ccc;
        }

        th {
            background-color: #004d66;
            color: white;
        }

        tr:hover {
            background-color: #e6f3f7;
        }

        .imagen {
            text-align: center;
            margin-top: 30px;
        }

        .imagen img {
            width: 400px;
            max-width: 90%;
            border-radius: 10px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.2);
        }

        .boton-volver {
            display: block;
            width: fit-content;
            margin: 30px auto;
            padding: 10px 18px;
            background-color: #004d66;
            color: white;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }

        .boton-volver:hover {
            background-color: #007a99;
        }
    </style>
</head>
<body>

    <h1>Datos Enviados del Sitio Turístico </h1>

    <table>
        <tr><th>Campo</th><th>Información</th></tr>
        <tr><td><strong>Nombre del sitio</strong></td><td><?= $nombre ?></td></tr>
        <tr><td><strong>Descripción</strong></td><td><?= nl2br($descripcion) ?></td></tr>
        <tr><td><strong>Provincia</strong></td><td><?= $provincia ?></td></tr>
        <tr><td><strong>Tipo de turismo</strong></td><td><?= $tipo_turismo ?></td></tr>
        <tr><td><strong>Servicios disponibles</strong></td>
            <td><?= !empty($servicios) ? implode(", ", $servicios) : "No seleccionados" ?></td>
        </tr>
        <tr><td><strong>Correo de contacto</strong></td><td><?= $correo ?></td></tr>
        <tr><td><strong>Fecha de registro</strong></td><td><?= $fecha ?></td></tr>
    </table>

    <?php if ($imagen_mostrada != "No se cargó imagen.") : ?>
    <div class="imagen">
        <h2>Imagen Representativa:</h2>
        <img src="<?= $imagen_mostrada ?>" alt="Imagen del sitio turístico">
    </div>
    <?php endif; ?>

    <a href="index.html" class="boton-volver">Regresar</a>

</body>
</html>
