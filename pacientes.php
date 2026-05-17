<?php
// pacientes.php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$error = '';
$success = '';

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_patient'])) {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $document_id = $_POST['document_id'];
        $phone = $_POST['phone'];
        $email = $_POST['email'];
        $medical_history = $_POST['medical_history'];

        try {
            $stmt = $pdo->prepare("INSERT INTO patients (first_name, last_name, document_id, phone, email, medical_history) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$first_name, $last_name, $document_id, $phone, $email, $medical_history]);
            $success = "Paciente registrado correctamente.";
            $action = 'list';
        } catch (\PDOException $e) {
            $error = "Error al registrar: " . $e->getMessage();
        }
    }
}

include 'views/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Gestión de Pacientes</h1>
    <?php if ($action === 'list'): ?>
        <a href="?action=new" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Paciente</a>
    <?php else: ?>
        <a href="pacientes.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver a la Lista</a>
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
    $stmt = $pdo->query("SELECT * FROM patients ORDER BY last_name ASC");
    $pacientes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>DNI/Doc</th>
                        <th>Nombre Completo</th>
                        <th>Teléfono</th>
                        <th>Email</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($pacientes) > 0): ?>
                        <?php foreach ($pacientes as $paciente): ?>
                            <tr>
                                <td><?= htmlspecialchars($paciente['document_id']) ?></td>
                                <td><?= htmlspecialchars($paciente['last_name'] . ', ' . $paciente['first_name']) ?></td>
                                <td><?= htmlspecialchars($paciente['phone']) ?></td>
                                <td><?= htmlspecialchars($paciente['email']) ?></td>
                                <td>
                                    <a href="historia_clinica.php?patient_id=<?= $paciente['id'] ?>" class="btn btn-secondary" style="padding: 5px 10px; font-size: 0.85rem;" title="Historia Clínica"><i class="fas fa-notes-medical"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No hay pacientes registrados.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'new'): ?>
    <div class="card">
        <form method="POST" action="pacientes.php?action=new">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group">
                    <label>Nombres</label>
                    <input type="text" name="first_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Apellidos</label>
                    <input type="text" name="last_name" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>DNI / Documento</label>
                    <input type="text" name="document_id" class="form-control" required>
                </div>
                <div class="form-group">
                    <label>Teléfono</label>
                    <input type="text" name="phone" class="form-control">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control">
                </div>
                <div class="form-group" style="grid-column: span 2;">
                    <label>Antecedentes Médicos (Alergias, Diabetes, etc.)</label>
                    <textarea name="medical_history" class="form-control" rows="4"></textarea>
                </div>
            </div>
            <button type="submit" name="add_patient" class="btn btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Guardar Paciente</button>
        </form>
    </div>
<?php endif; ?>

<?php include 'views/footer.php'; ?>
