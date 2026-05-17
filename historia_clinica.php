<?php
// historia_clinica.php
require_once 'includes/auth.php';
require_once 'includes/db.php';

$patient_id = isset($_GET['patient_id']) ? intval($_GET['patient_id']) : 0;
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($patient_id == 0) {
    header("Location: pacientes.php");
    exit;
}

// Obtener datos del paciente
$stmt_pat = $pdo->prepare("SELECT * FROM patients WHERE id = ?");
$stmt_pat->execute([$patient_id]);
$paciente = $stmt_pat->fetch(PDO::FETCH_ASSOC);

if (!$paciente) {
    die("Paciente no encontrado.");
}

$error = '';
$success = '';

// Procesar formulario de nueva historia
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['add_record'])) {
        $appointment_id = !empty($_POST['appointment_id']) ? $_POST['appointment_id'] : null;
        $diagnosis = $_POST['diagnosis'];
        $treatment = $_POST['treatment'];
        $recommendations = $_POST['recommendations'];
        $notes = $_POST['notes'];

        try {
            $stmt = $pdo->prepare("INSERT INTO clinical_records (patient_id, appointment_id, diagnosis, treatment, recommendations, notes) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$patient_id, $appointment_id, $diagnosis, $treatment, $recommendations, $notes]);
            $success = "Registro clínico guardado correctamente.";
            $action = 'list';
        } catch (\PDOException $e) {
            $error = "Error al guardar: " . $e->getMessage();
        }
    }
}

include 'views/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Historia Clínica: <?= htmlspecialchars($paciente['first_name'] . ' ' . $paciente['last_name']) ?></h1>
    <div>
        <?php if ($action === 'list'): ?>
            <a href="?patient_id=<?= $patient_id ?>&action=new" class="btn btn-primary"><i class="fas fa-plus"></i> Nuevo Registro</a>
        <?php else: ?>
            <a href="?patient_id=<?= $patient_id ?>" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Volver</a>
        <?php endif; ?>
        <a href="pacientes.php" class="btn btn-secondary"><i class="fas fa-users"></i> Volver a Pacientes</a>
    </div>
</div>

<div class="card" style="background-color: var(--bg-light); border-left: 4px solid var(--primary-color);">
    <h3><i class="fas fa-info-circle"></i> Datos del Paciente</h3>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; margin-top: 10px;">
        <p><strong>DNI/Documento:</strong> <?= htmlspecialchars($paciente['document_id']) ?></p>
        <p><strong>Teléfono:</strong> <?= htmlspecialchars($paciente['phone']) ?></p>
        <p style="grid-column: span 2;"><strong>Antecedentes:</strong> <span style="color: var(--danger); font-weight: 500;"><?= htmlspecialchars($paciente['medical_history'] ?: 'Ninguno registrado') ?></span></p>
    </div>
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
    $stmt = $pdo->prepare("SELECT c.*, a.appointment_date, s.name as service_name 
                           FROM clinical_records c 
                           LEFT JOIN appointments a ON c.appointment_id = a.id
                           LEFT JOIN services s ON a.service_id = s.id
                           WHERE c.patient_id = ? ORDER BY c.created_at DESC");
    $stmt->execute([$patient_id]);
    $registros = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>
    <div class="card">
        <h2 style="font-size: 1.2rem; margin-bottom: 20px;">Registros Clínicos (<?= count($registros) ?>)</h2>
        <?php if (count($registros) > 0): ?>
            <?php foreach ($registros as $reg): ?>
                <div style="border-bottom: 1px solid var(--border-color); padding-bottom: 20px; margin-bottom: 20px;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px;">
                        <span style="font-size: 0.9rem; color: var(--text-muted);"><i class="far fa-calendar-alt"></i> <?= date('d/m/Y H:i', strtotime($reg['created_at'])) ?></span>
                        <?php if($reg['service_name']): ?>
                            <span class="badge success">Cita: <?= htmlspecialchars($reg['service_name']) ?></span>
                        <?php endif; ?>
                    </div>
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div>
                            <h4 style="color: var(--primary-dark); font-size: 0.95rem; margin-bottom: 5px;">Diagnóstico</h4>
                            <p style="font-size: 0.9rem; background: #f8fafc; padding: 10px; border-radius: 5px;"><?= nl2br(htmlspecialchars($reg['diagnosis'])) ?></p>
                        </div>
                        <div>
                            <h4 style="color: var(--primary-dark); font-size: 0.95rem; margin-bottom: 5px;">Tratamiento</h4>
                            <p style="font-size: 0.9rem; background: #f8fafc; padding: 10px; border-radius: 5px;"><?= nl2br(htmlspecialchars($reg['treatment'])) ?></p>
                        </div>
                        <?php if($reg['recommendations']): ?>
                        <div style="grid-column: span 2;">
                            <h4 style="color: var(--primary-dark); font-size: 0.95rem; margin-bottom: 5px;">Recomendaciones</h4>
                            <p style="font-size: 0.9rem;"><i class="fas fa-hand-holding-medical" style="color: var(--secondary-color);"></i> <?= nl2br(htmlspecialchars($reg['recommendations'])) ?></p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php else: ?>
            <p style="text-align: center; color: var(--text-muted);">No hay registros clínicos para este paciente.</p>
        <?php endif; ?>
    </div>

<?php elseif ($action === 'new'): ?>
    <?php
    $app_id = isset($_GET['appointment_id']) ? $_GET['appointment_id'] : '';
    ?>
    <div class="card">
        <h2 style="font-size: 1.2rem; margin-bottom: 20px;">Añadir Nuevo Registro</h2>
        <form method="POST" action="historia_clinica.php?patient_id=<?= $patient_id ?>&action=new">
            <input type="hidden" name="appointment_id" value="<?= htmlspecialchars($app_id) ?>">
            
            <div class="form-group">
                <label>Diagnóstico Evaluativo <span style="color:red;">*</span></label>
                <textarea name="diagnosis" class="form-control" rows="3" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Tratamiento Aplicado / Procedimiento <span style="color:red;">*</span></label>
                <textarea name="treatment" class="form-control" rows="4" required></textarea>
            </div>
            
            <div class="form-group">
                <label>Recomendaciones para el paciente</label>
                <textarea name="recommendations" class="form-control" rows="2"></textarea>
            </div>

            <div class="form-group">
                <label>Notas Internas</label>
                <textarea name="notes" class="form-control" rows="2"></textarea>
            </div>

            <button type="submit" name="add_record" class="btn btn-primary" style="margin-top: 15px;"><i class="fas fa-save"></i> Guardar Registro Clínico</button>
        </form>
    </div>
<?php endif; ?>

<?php include 'views/footer.php'; ?>
