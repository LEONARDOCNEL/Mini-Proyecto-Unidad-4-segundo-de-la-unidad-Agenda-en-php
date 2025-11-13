<?php
require_once 'includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nombre = trim($_POST['nombre']);
    $apellido = trim($_POST['apellido']);
    $telefono = trim($_POST['telefono']);
    $email = trim($_POST['email']);
    $direccion = trim($_POST['direccion']);
    $notas = trim($_POST['notas']);

    // Validaciones
    $errores = [];
    
    if (empty($nombre)) {
        $errores[] = "El nombre es obligatorio";
    }
    
    if (empty($apellido)) {
        $errores[] = "El apellido es obligatorio";
    }
    
    if (empty($telefono)) {
        $errores[] = "El teléfono es obligatorio";
    }
    
    if ($email && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errores[] = "El email no es válido";
    }

    if (empty($errores)) {
        try {
            $stmt = $pdo->prepare("INSERT INTO contactos (nombre, apellido, telefono, email, direccion, notas) 
                                  VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$nombre, $apellido, $telefono, $email, $direccion, $notas]);
            
            $_SESSION['mensaje'] = "Contacto creado exitosamente";
            $_SESSION['tipo_mensaje'] = "success";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errores[] = "Error al crear el contacto: " . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>

<h2>Crear Nuevo Contacto</h2>

<div class="form-container">
    <?php if (!empty($errores)): ?>
        <div class="mensaje error">
            <?php foreach ($errores as $error): ?>
                <p><?php echo htmlspecialchars($error); ?></p>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">
        <div class="form-group">
            <label for="nombre">Nombre *</label>
            <input type="text" id="nombre" name="nombre" required 
                   value="<?php echo htmlspecialchars($_POST['nombre'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="apellido">Apellido *</label>
            <input type="text" id="apellido" name="apellido" required
                   value="<?php echo htmlspecialchars($_POST['apellido'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono *</label>
            <input type="tel" id="telefono" name="telefono" required
                   value="<?php echo htmlspecialchars($_POST['telefono'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion"
                   value="<?php echo htmlspecialchars($_POST['direccion'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="notas">Notas</label>
            <textarea id="notas" name="notas" rows="4"><?php echo htmlspecialchars($_POST['notas'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn">Crear Contacto</button>
        <a href="index.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>