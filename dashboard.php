<?php
// dashboard.php
require_once 'includes/auth.php';
require_once 'includes/db.php';

// Obtener estadísticas rápidas
try {
    $stmt_pacientes = $pdo->query("SELECT COUNT(*) FROM patients");
    $total_pacientes = $stmt_pacientes->fetchColumn();

    $stmt_citas_hoy = $pdo->query("SELECT COUNT(*) FROM appointments WHERE date(appointment_date) = date('now')");
    $citas_hoy = $stmt_citas_hoy->fetchColumn();

    $stmt_servicios = $pdo->query("SELECT COUNT(*) FROM services WHERE status = 1");
    $total_servicios = $stmt_servicios->fetchColumn();

    // Próximas citas de hoy
    $stmt_proximas = $pdo->query("SELECT a.appointment_date, p.first_name, p.last_name, s.name as service_name, a.status 
                                  FROM appointments a 
                                  JOIN patients p ON a.patient_id = p.id 
                                  JOIN services s ON a.service_id = s.id 
                                  WHERE date(a.appointment_date) >= date('now') 
                                  ORDER BY a.appointment_date ASC LIMIT 5");
    $proximas_citas = $stmt_proximas->fetchAll(PDO::FETCH_ASSOC);

} catch (\PDOException $e) {
    die("Error en la consulta: " . $e->getMessage());
}

include 'views/header.php';
?>

<div class="page-header">
    <h1 class="page-title">Panel de Control</h1>
    <a href="citas.php?action=new" class="btn btn-primary"><i class="fas fa-plus"></i> Nueva Cita</a>
</div>

<div class="dashboard-stats">
    <div class="stat-card">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div class="stat-details">
            <h3>Total Pacientes</h3>
            <p><?= htmlspecialchars($total_pacientes) ?></p>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: var(--secondary-color);">
        <div class="stat-icon" style="color: var(--secondary-color);"><i class="fas fa-calendar-check"></i></div>
        <div class="stat-details">
            <h3>Citas Hoy</h3>
            <p><?= htmlspecialchars($citas_hoy) ?></p>
        </div>
    </div>
    
    <div class="stat-card" style="border-left-color: var(--warning);">
        <div class="stat-icon" style="color: var(--warning);"><i class="fas fa-list-ul"></i></div>
        <div class="stat-details">
            <h3>Servicios Activos</h3>
            <p><?= htmlspecialchars($total_servicios) ?></p>
        </div>
    </div>
</div>

<div class="card">
    <h2 style="margin-bottom: 20px; font-size: 1.2rem; color: var(--primary-dark);">Próximas Citas</h2>
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>Fecha y Hora</th>
                    <th>Paciente</th>
                    <th>Servicio</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
                <?php if (count($proximas_citas) > 0): ?>
                    <?php foreach ($proximas_citas as $cita): ?>
                        <tr>
                            <td><?= date('d/m/Y H:i', strtotime($cita['appointment_date'])) ?></td>
                            <td><?= htmlspecialchars($cita['first_name'] . ' ' . $cita['last_name']) ?></td>
                            <td><?= htmlspecialchars($cita['service_name']) ?></td>
                            <td>
                                <?php 
                                    $badge_class = 'warning';
                                    if ($cita['status'] == 'Completada') $badge_class = 'success';
                                    if ($cita['status'] == 'Cancelada') $badge_class = 'danger';
                                ?>
                                <span class="badge <?= $badge_class ?>"><?= htmlspecialchars($cita['status']) ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4" style="text-align: center; color: var(--text-muted);">No hay citas próximas agendadas.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'views/footer.php'; ?>
