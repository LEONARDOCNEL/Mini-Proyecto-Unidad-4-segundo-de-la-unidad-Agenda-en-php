<?php
require_once 'includes/db.php';
require_once 'includes/header.php';

$resultados = [];
$termino = '';

if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q'])) {
    $termino = trim($_GET['q']);
    
    if (!empty($termino)) {
        $stmt = $pdo->prepare("SELECT * FROM contactos 
                              WHERE nombre LIKE ? OR apellido LIKE ? OR telefono LIKE ?
                              ORDER BY nombre, apellido");
        $likeTermino = "%$termino%";
        $stmt->execute([$likeTermino, $likeTermino, $likeTermino]);
        $resultados = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}
?>

<h2>Buscar Contactos</h2>

<div class="search-form">
    <form method="GET" action="">
        <div class="form-group">
            <label for="q">Buscar por nombre, apellido o teléfono:</label>
            <input type="text" id="q" name="q" 
                   value="<?php echo htmlspecialchars($termino); ?>" 
                   placeholder="Ingrese término de búsqueda...">
        </div>
        <button type="submit" class="btn">Buscar</button>
    </form>
</div>

<?php if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['q'])): ?>
    <div class="table-container">
        <?php if (!empty($resultados)): ?>
            <h3>Resultados de la búsqueda (<?php echo count($resultados); ?> encontrados)</h3>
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
                    <?php foreach ($resultados as $contacto): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($contacto['nombre']); ?></td>
                            <td><?php echo htmlspecialchars($contacto['apellido']); ?></td>
                            <td><?php echo htmlspecialchars($contacto['telefono']); ?></td>
                            <td><?php echo htmlspecialchars($contacto['email'] ?? '-'); ?></td>
                            <td class="acciones">
                                <a href="ver.php?id=<?php echo $contacto['id']; ?>" class="btn">Ver</a>
                                <a href="editar.php?id=<?php echo $contacto['id']; ?>" class="btn btn-success">Editar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php elseif (!empty($termino)): ?>
            <div class="no-results">
                <p>No se encontraron contactos que coincidan con "<?php echo htmlspecialchars($termino); ?>"</p>
            </div>
        <?php endif; ?>
    </div>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>