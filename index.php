<?php
// index.php (Public Home Page)
require_once 'includes/db.php';

try {
    // Obtener los servicios activos
    $stmt = $pdo->query("SELECT * FROM services WHERE status = 1 ORDER BY name ASC");
    $servicios = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (\PDOException $e) {
    die("Error al cargar servicios.");
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clínica de Podología Integral</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            display: block; /* Override flex for landing page */
            background-color: var(--white);
        }
        .navbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 50px;
            background-color: var(--white);
            box-shadow: var(--shadow-sm);
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .navbar-brand {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-dark);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .hero-section {
            background: linear-gradient(135deg, var(--bg-light) 0%, #e2e8f0 100%);
            padding: 80px 50px;
            text-align: center;
            border-bottom: 1px solid var(--border-color);
        }
        .hero-section h1 {
            font-size: 3rem;
            color: var(--primary-dark);
            margin-bottom: 20px;
            font-weight: 800;
        }
        .hero-section p {
            font-size: 1.2rem;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto 30px auto;
            line-height: 1.6;
        }
        .services-section {
            padding: 80px 50px;
            background-color: var(--white);
        }
        .section-title {
            text-align: center;
            font-size: 2rem;
            color: var(--primary-dark);
            margin-bottom: 50px;
        }
        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            max-width: 1200px;
            margin: 0 auto;
        }
        .service-card {
            background: var(--white);
            border: 1px solid var(--border-color);
            border-radius: var(--radius-lg);
            padding: 30px;
            text-align: center;
            transition: transform 0.3s, box-shadow 0.3s;
        }
        .service-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-md);
            border-color: var(--primary-color);
        }
        .service-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
            margin-bottom: 20px;
        }
        .service-card h3 {
            font-size: 1.3rem;
            color: var(--primary-dark);
            margin-bottom: 15px;
        }
        .service-card p {
            color: var(--text-muted);
            margin-bottom: 20px;
            line-height: 1.5;
        }
        .service-price {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary-color);
        }
        .public-footer {
            background-color: var(--primary-dark);
            color: var(--white);
            text-align: center;
            padding: 30px;
            margin-top: 50px;
        }
    </style>
</head>
<body>

    <nav class="navbar">
        <a href="index.php" class="navbar-brand">
            <i class="fas fa-shoe-prints" style="color: var(--secondary-color);"></i> PodoSys
        </a>
        <div>
            <a href="login.php" class="btn btn-primary"><i class="fas fa-user-md"></i> Acceso Personal</a>
        </div>
    </nav>

    <header class="hero-section">
        <h1>Cuidamos la salud de tus pies</h1>
        <p>Atención profesional, tratamientos especializados y la mejor tecnología para garantizar el bienestar de tu pisada.</p>
        <a href="#servicios" class="btn btn-primary" style="font-size: 1.1rem; padding: 15px 30px;">Ver Nuestros Servicios</a>
    </header>

    <section id="servicios" class="services-section">
        <h2 class="section-title">Nuestros Servicios Destacados</h2>
        
        <div class="services-grid">
            <?php if (count($servicios) > 0): ?>
                <?php foreach ($servicios as $srv): ?>
                    <div class="service-card">
                        <i class="fas fa-notes-medical service-icon"></i>
                        <h3><?= htmlspecialchars($srv['name']) ?></h3>
                        <p><?= htmlspecialchars($srv['description']) ?></p>
                        <div style="display: flex; justify-content: space-between; align-items: center; border-top: 1px solid #e2e8f0; padding-top: 15px; margin-top: 15px;">
                            <span style="color: var(--text-muted);"><i class="far fa-clock"></i> <?= htmlspecialchars($srv['duration_minutes']) ?> min</span>
                            <span class="service-price">$<?= number_format($srv['price'], 2) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p style="text-align: center; width: 100%; color: var(--text-muted);">Actualmente no hay servicios disponibles.</p>
            <?php endif; ?>
        </div>
    </section>

    <footer class="public-footer">
        <p>&copy; <?= date('Y') ?> Clínica de Podología. Todos los derechos reservados.</p>
    </footer>

</body>
</html>
