<?php
session_start();

// mensajes de éxito o error
if (isset($_SESSION['mensaje'])) {
    $tipo = $_SESSION['tipo_mensaje'] ?? 'success';
    $mensaje = $_SESSION['mensaje'];
    unset($_SESSION['mensaje']);
    unset($_SESSION['tipo_mensaje']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agenda Telefónica</title>
    <link rel="stylesheet" href="css/estilo.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>Agenda Telefónica</h1>
            <nav>
                <a href="index.php">Inicio</a>
                <a href="crear.php">Nuevo Contacto</a>
                <a href="buscar.php">Buscar</a>
            </nav>
        </header>

        <?php if (isset($mensaje)): ?>
            <div class="mensaje <?php echo $tipo; ?>">
                <?php echo htmlspecialchars($mensaje); ?>
            </div>
        <?php endif; ?>

        <main>