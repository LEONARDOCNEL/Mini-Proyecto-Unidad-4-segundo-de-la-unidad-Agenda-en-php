<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

// Paginación
$contactosPorPagina = 10;
$pagina = isset($_GET['pagina']) ? (int)$_GET['pagina'] : 1;
$offset = ($pagina - 1) * $contactosPorPagina;

// Obtener total de contactos
$stmtTotal = $pdo->query("SELECT COUNT(*) FROM contactos");
$totalContactos = $stmtTotal->fetchColumn();
$totalPaginas = ceil($totalContactos / $contactosPorPagina);

// Obtener contactos para la página actual
$stmt = $pdo->prepare("SELECT * FROM contactos ORDER BY nombre, apellido LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $contactosPorPagina, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$contactos = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Lista de Contactos</h2>

<div class="table-container">
    <?php if ($contactos): ?>
        <table>
            <thead>
                <tr>
                    <th>Nombre</th>
                    <th>Apellido</th>
                    <th>Teléfono</th>
                    <th>Email</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($contactos as $contacto): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($contacto['nombre']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['apellido']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['telefono']); ?></td>
                        <td><?php echo htmlspecialchars($contacto['email'] ?? '-'); ?></td>
                        <td class="acciones">
                            <a href="ver.php?id=<?php echo $contacto['id']; ?>" class="btn">Ver</a>
                            <a href="editar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-success">Editar</a>
                            <a href="eliminar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-danger" 
                               onclick="return confirm('¿Estás seguro de eliminar este contacto?')">Eliminar</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- Paginación -->
        <?php if ($totalPaginas > 1): ?>
            <div style="text-align: center; margin-top: 20px;">
                <?php for ($i = 1; $i <= $totalPaginas; $i++): ?>
                    <a href="index.php?pagina=<?php echo $i; ?>" 
                       class="btn <?php echo $i === $pagina ? '' : 'btn-outline'; ?>" 
                       style="margin: 0 2px; padding: 5px 10px;">
                        <?php echo $i; ?>
                    </a>
                <?php endfor; ?>
            </div>
        <?php endif; ?>

    <?php else: ?>
        <div class="no-results">
            <p>No hay contactos registrados.</p>
            <a href="crear.php" class="btn">Agregar primer contacto</a>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>