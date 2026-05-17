<?php
// login.php
session_start();
require_once 'includes/db.php';

// Si ya está logueado, redirigir
if (isset($_SESSION['user_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['cancel'])) {
        // Redirigir al inicio si cancela
        header('Location: index.php');
        exit;
    }

    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($email) && !empty($password)) {
        try {
            // Solo chequear por username porque la tabla no tiene columna email
            $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
            $stmt->execute([$email]);
            $user = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($user && password_verify($password, $user['password'])) {
                // Login exitoso
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_role'] = $user['role'];
                $_SESSION['user_email'] = $user['email'];
                header('Location: dashboard.php');
                exit;
            } else {
                $error = 'Correo o contraseña incorrectos.';
            }
        } catch (\PDOException $e) {
            $error = "Error de base de datos.";
        }
    } else {
        $error = 'Por favor, completa todos los campos.';
    }
}
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acceso - Sistema de Podología</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body {
            background-color: var(--primary-dark);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .login-container {
            background: var(--white);
            padding: 40px;
            border-radius: var(--radius-lg);
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 400px;
        }

        .login-header {
            text-align: center;
            margin-bottom: 30px;
        }

        .login-header i {
            font-size: 3rem;
            color: var(--primary-color);
            margin-bottom: 10px;
        }

        .login-header h1 {
            font-size: 1.5rem;
            color: var(--text-main);
        }

        .login-links {
            text-align: center;
            margin-top: 20px;
            font-size: 0.9rem;
        }

        .login-links a {
            color: var(--primary-color);
            text-decoration: none;
            font-weight: 500;
        }

        .login-links a:hover {
            text-decoration: underline;
        }

        .btn-container {
            display: flex;
            gap: 10px;
            margin-top: 20px;
        }

        .btn-container button {
            flex: 1;
            justify-content: center;
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="login-header">
            <i class="fas fa-shoe-prints"></i>
            <h1>Acceso al Sistema</h1>
        </div>

            <?php if ($error): ?>
            <div
                style="background: #fed7d7; color: #9b2c2c; padding: 10px; border-radius: var(--radius-md); margin-bottom: 20px; text-align: center; font-size: 0.9rem;">
                    <?= htmlspecialchars($error) ?>
            </div>
            <?php endif; ?>

        <form method="POST" action="login.php">
            <div class="form-group">
                <label>Correo Electrónico</label>
                <div style="position: relative;">
                    <i class="fas fa-envelope"
                        style="position: absolute; left: 15px; top: 15px; color: var(--text-muted);"></i>
                    <input type="email" name="email" class="form-control" style="padding-left: 40px;"
                        placeholder="ejemplo@correo.com" required>
                </div>
            </div>

            <div class="form-group">
                <label>Contraseña</label>
                <div style="position: relative;">
                    <i class="fas fa-lock"
                        style="position: absolute; left: 15px; top: 15px; color: var(--text-muted);"></i>
                    <input type="password" name="password" class="form-control" style="padding-left: 40px;"
                        placeholder="Tu contraseña" required>
                </div>
            </div>

            <div class="btn-container">
                <button type="submit" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Ingresar</button>
                <button type="submit" name="cancel" class="btn btn-secondary"
                    style="background-color: var(--text-muted);" formnovalidate><i class="fas fa-times"></i>
                    Cancelar</button>
            </div>
        </form>

        <div class="login-links">
            <a href="index.php"><i class="fas fa-arrow-left"></i> Volver al inicio</a>
        </div>
    </div>

</body>

</html>