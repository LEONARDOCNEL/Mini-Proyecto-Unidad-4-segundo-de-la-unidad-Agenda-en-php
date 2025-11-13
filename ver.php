<?php
require_once 'includes/db.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$id = $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM contactos WHERE id = ?");
$stmt->execute([$id]);
$contacto = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$contacto) {
    $_SESSION['mensaje'] = "Contacto no encontrado";
    $_SESSION['tipo_mensaje'] = "error";
    header("Location: index.php");
    exit;
}

require_once 'includes/header.php';
?>

<h2>Detalles del Contacto</h2>

<div class="contacto-detail">
    <h3><?php echo htmlspecialchars($contacto['nombre'] . ' ' . $contacto['apellido']); ?></h3>
    
    <p><strong>Teléfono:</strong> <?php echo htmlspecialchars($contacto['telefono']); ?></p>
    
    <?php if ($contacto['email']): ?>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($contacto['email']); ?></p>
    <?php endif; ?>
    
    <?php if ($contacto['direccion']): ?>
        <p><strong>Dirección:</strong> <?php echo htmlspecialchars($contacto['direccion']); ?></p>
    <?php endif; ?>
    
    <?php if ($contacto['notas']): ?>
        <p><strong>Notas:</strong> <?php echo nl2br(htmlspecialchars($contacto['notas'])); ?></p>
    <?php endif; ?>
    
    <p><strong>Fecha de creación:</strong> <?php echo date('d/m/Y H:i', strtotime($contacto['fecha_creacion'])); ?></p>
    <p><strong>Última actualización:</strong> <?php echo date('d/m/Y H:i', strtotime($contacto['fecha_actualizacion'])); ?></p>

    <div style="margin-top: 20px;">
        <a href="editar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-success">Editar</a>
        <a href="eliminar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-danger" 
           onclick="return confirm('¿Estás seguro de eliminar este contacto?')">Eliminar</a>
        <a href="index.php" class="btn">Volver</a>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>