<?php
// servicios.php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$error = '';
$success = '';

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_service'])) {
        $name = $_POST['name'];
        $description = $_POST['description'];
        $price = floatval($_POST['price']);
        $duration_minutes = intval($_POST['duration_minutes']);

        try {
            $stmt = $pdo->prepare("INSERT INTO services (name, description, price, duration_minutes) VALUES (?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $duration_minutes]);
            $success = "Servicio registrado correctamente.";
            $action = 'list';
        } catch (\PDOException $e) {
            $error = "Error al registrar: " . $e->getMessage();
        }
    }
}

include 'views/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Catálogo de Servicios</h1>
    <?php if ($action === 'list'): ?>
        <a href="?action=new" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Servicio</a>
    <?php else: ?>
        <a href="servicios.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver a la Lista</a>
    <?php endif; ?>
</div>

<?php if ($error): ?>
    <div style="background: #fed7d7; color: #9b2c2c; padding: 15px; border-radius: var(--radius-md); margin-bottom: 20px;">
        <?= htmlspecialchars($error) ?>
    </div>
<?php endif; ?>

<?php if ($success): ?>
    <div style="background: #c6f6d5; color: #276749; padding: 15px; border-radius: var(--radius-md); margin-bottom: 20px;">
        <?= htmlspecialchars($success) ?>
    </div>
<?php endif; ?>

<?php if ($action === 'list'): ?>
    <?php
    $stmt = $pdo->query("SELECT * FROM services ORDER BY name ASC");
    $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Servicio</th>
                        <th>Descripción</th>
                        <th>Duración</th>
                        <th>Precio</th>
                        <th>Estado</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($servicios) > 0): ?>
                        <?php foreach ($servicios as $servicio): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($servicio['name']) ?></strong></td>
                                <td style="color: var(--text-muted); font-size: 0.9rem;"><?= htmlspecialchars($servicio['description']) ?></td>
                                <td><?= htmlspecialchars($servicio['duration_minutes']) ?> min</td>
                                <td>$<?= number_format($servicio['price'], 2) ?></td>
                                <td>
                                    <?php if($servicio['status'] == 1): ?>
                                        <span class="badge success">Activo</span>
                                    <?php else: ?>
                                        <span class="badge danger">Inactivo</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No hay servicios registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'new'): ?>
    <div class="card">
        <form method="POST" action="servicios.php?action=new">
            <div class="form-group">
                <label>Nombre del Servicio</label>
                <input type="text" name="name" class="form-control" required placeholder="Ej. Quiropodia Básica">
            </div>
            <div class="form-group">
                <label>Descripción</label>
                <textarea name="description" class="form-control" rows="3"></textarea>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Precio ($)</label>
                    <input type="number" step="0.01" name="price" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Duración Estimada (minutos)</label>
                    <input type="number" name="duration_minutes" class="form-control" value="30" required>
                </div>
            </div>
            <button type="submit" name="add_service" class="btn btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Guardar Servicio</button>
        </form>
    </div>
<?php endif; ?>

<?php include 'views/footer.php'; ?>
