<?php
require_once 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Obtener contacto actual
$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = ?");
$stmt->execute([$id]);
$contacto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contacto) {
    $_SESSION['mensaje'] = "Contacto no encontrado";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: index.php");
    exit;
}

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
            $stmt = $pdo->prepare("UPDATE contactos SET nombre = ?, apellido = ?, telefono = ?, 
                                  email = ?, direccion = ?, notas = ? WHERE id = ?");
            $stmt->execute([$nombre, $apellido, $telefono, $email, $direccion, $notas, $id]);
            
            $_SESSION['mensaje'] = "Contacto actualizado exitosamente";
            $_SESSION['tipo_mensaje'] = "success";
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            $errores[] = "Error al actualizar el contacto: " . $e->getMessage();
        }
    }
}

require_once 'includes/header.php';
?>

<h2>Editar Contacto</h2>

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
                   value="<?php echo htmlspecialchars($contacto['nombre']); ?>">
        </div>

        <div class="form-group">
            <label for="apellido">Apellido *</label>
            <input type="text" id="apellido" name="apellido" required
                   value="<?php echo htmlspecialchars($contacto['apellido']); ?>">
        </div>

        <div class="form-group">
            <label for="telefono">Teléfono *</label>
            <input type="tel" id="telefono" name="telefono" required
                   value="<?php echo htmlspecialchars($contacto['telefono']); ?>">
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                   value="<?php echo htmlspecialchars($contacto['email'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="direccion">Dirección</label>
            <input type="text" id="direccion" name="direccion"
                   value="<?php echo htmlspecialchars($contacto['direccion'] ?? ''); ?>">
        </div>

        <div class="form-group">
            <label for="notas">Notas</label>
            <textarea id="notas" name="notas" rows="4"><?php echo htmlspecialchars($contacto['notas'] ?? ''); ?></textarea>
        </div>

        <button type="submit" class="btn">Actualizar Contacto</button>
        <a href="index.php" class="btn btn-danger">Cancelar</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>