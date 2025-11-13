<?php
require_once 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

// Verificar que el contacto existe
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
    try {
        $stmt = $pdo->prepare("DELETE FROM contactos WHERE id = ?");
        $stmt->execute([$id]);
        
        $_SESSION['mensaje'] = "Contacto eliminado exitosamente";
        $_SESSION['tipo_mensaje'] = "success";
        header("Location: index.php");
        exit;
    } catch (PDOException $e) {
        $_SESSION['mensaje'] = "Error al eliminar el contacto: " . $e->getMessage();
        $_SESSION['tipo_mensaje'] = "error";
        header("Location: index.php");
        exit;
    }
}

require_once 'includes/header.php';
?>

<h2>Eliminar Contacto</h2>

<div class="form-container">
    <div class="mensaje error">
        <p><strong>¿Estás seguro de que quieres eliminar este contacto?</strong></p>
        <p>Esta acción no se puede deshacer.</p>
    </div>

    <div class="contacto-detail">
        <h3><?php echo htmlspecialchars($contacto['nombre'] . ' ' . $contacto['apellido']); ?></h3>
        <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($contacto['telefono']); ?></p>
        <?php if ($contacto['email']): ?>
            <p><strong>Email:</strong> <?php echo htmlspecialchars($contacto['email']); ?></p>
        <?php endif; ?>
    </div>

    <form method="POST" action="" style="margin-top: 20px;">
        <button type="submit" class="btn btn-danger">Sí, eliminar contacto</button>
        <a href="index.php" class="btn">Cancelar</a>
    </form>
</div>

<?php require_once 'includes/footer.php'; ?>