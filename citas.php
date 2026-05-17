<?php
// citas.php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$action = isset($_GET['action']) ? $_GET['action'] : 'list';
$error = '';
$success = '';

// Procesar formularios
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_appointment'])) {
        $patient_id = $_POST['patient_id'];
        $service_id = $_POST['service_id'];
        $appointment_date = $_POST['appointment_date'] . ' ' . $_POST['appointment_time'];
        $notes = $_POST['notes'];

        try {
            $stmt = $pdo->prepare("INSERT INTO appointments (patient_id, service_id, appointment_date, notes) VALUES (?, ?, ?, ?)");
            $stmt->execute([$patient_id, $service_id, $appointment_date, $notes]);
            $success = "Cita programada correctamente.";
            $action = 'list';
        } catch (\PDOException $e) {
            $error = "Error al programar: " . $e->getMessage();
        }
    }
}

// Marcar como completada o cancelada
if (isset($_GET['status_change']) && isset($_GET['id'])) {
    $new_status = $_GET['status_change'];
    $id = $_GET['id'];
    if (in_array($new_status, ['Completada', 'Cancelada'])) {
        $pdo->prepare("UPDATE appointments SET status = ? WHERE id = ?")->execute([$new_status, $id]);
        $success = "Estado de la cita actualizado.";
        // Si se completa, redirigir a crear historia clínica
        if ($new_status == 'Completada') {
            $stmt_pat = $pdo->prepare("SELECT patient_id FROM appointments WHERE id = ?");
            $stmt_pat->execute([$id]);
            $pid = $stmt_pat->fetchColumn();
            header("Location: historia_clinica.php?patient_id=$pid&appointment_id=$id&action=new");
            exit;
        }
    }
}

include 'views/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Gestión de Citas</h1>
    <?php if ($action === 'list'): ?>
        <a href="?action=new" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva Cita</a>
    <?php else: ?>
        <a href="citas.php" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver a la Lista</a>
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
    $stmt = $pdo->query("SELECT a.*, p.first_name, p.last_name, s.name as service_name 
                         FROM appointments a 
                         JOIN patients p ON a.patient_id = p.id 
                         JOIN services s ON a.service_id = s.id 
                         ORDER BY a.appointment_date DESC");
    $citas = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="card">
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>Fecha y Hora</th>
                        <th>Paciente</th>
                        <th>Servicio</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($citas) > 0): ?>
                        <?php foreach ($citas as $cita): ?>
                            <tr>
                                <td><?= date('d/m/Y H:i', strtotime($cita['appointment_date'])) ?></td>
                                <td><?= htmlspecialchars($cita['last_name'] . ', ' . $cita['first_name']) ?></td>
                                <td><?= htmlspecialchars($cita['service_name']) ?></td>
                                <td>
                                    <?php 
                                        $badge_class = 'warning';
                                        if ($cita['status'] == 'Completada') $badge_class = 'success';
                                        if ($cita['status'] == 'Cancelada') $badge_class = 'danger';
                                    ?>
                                    <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($cita['status']) ?></span>
                                </td>
                                <td>
                                    <?php if ($cita['status'] == 'Pendiente'): ?>
                                        <a href="?status_change=Completada&id=<?= $cita['id'] ?>" class="btn btn-primary" style="padding: 5px 10px; font-size: 0.85rem;" title="Completar y crear Historia"><i class="fas fa-check"></i></a>
                                        <a href="?status_change=Cancelada&id=<?= $cita['id'] ?>" class="btn btn-danger" style="padding: 5px 10px; font-size: 0.85rem;" title="Cancelar"><i class="fas fa-times"></i></a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">No hay citas registradas.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

<?php elseif ($action === 'new'): ?>
    <?php
    $pacientes = $pdo->query("SELECT id, first_name, last_name, document_id FROM patients ORDER BY last_name")->fetchAll(PDO::FETCH_ASSOC);
    $servicios = $pdo->query("SELECT id, name, duration_minutes FROM services WHERE status = 1")->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="card">
        <form method="POST" action="citas.php?action=new">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
                <div class="form-group" style="grid-column: span 2;">
                    <label>Paciente</label>
                    <select name="patient_id" class="form-control" required>
                        <option value="">-- Seleccionar Paciente --</option>
                        <?php foreach ($pacientes as $p): ?>
                            <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['last_name'] . ', ' . $p['first_name'] . ' (' . $p['document_id'] . ')') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                
                <div class="form-group" style="grid-column: span 2;">
                    <label>Servicio</label>
                    <select name="service_id" class="form-control" required>
                        <option value="">-- Seleccionar Servicio --</option>
                        <?php foreach ($servicios as $s): ?>
                            <option value="<?= $s['id'] ?>"><?= htmlspecialchars($s['name'] . ' (' . $s['duration_minutes'] . ' min)') ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label>Fecha</label>
                    <input type="date" name="appointment_date" class="form-control" required min="<?= date('Y-m-d') ?>">
                </div>
                
                <div class="form-group">
                    <label>Hora</label>
                    <input type="time" name="appointment_time" class="form-control" required>
                </div>

                <div class="form-group" style="grid-column: span 2;">
                    <label>Notas Adicionales</label>
                    <textarea name="notes" class="form-control" rows="3"></textarea>
                </div>
            </div>
            <button type="submit" name="add_appointment" class="btn btn-primary" style="margin-top: 15px;"><i class="fas fa-calendar-check"></i> Programar Cita</button>
        </form>
    </div>
<?php endif; ?>

<?php include 'views/footer.php'; ?>
