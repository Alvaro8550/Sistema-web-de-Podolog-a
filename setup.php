<?php
// setup.php
require_once 'includes/db.php';

try {
    // 1. Users
    $pdo->exec("CREATE TABLE IF NOT EXISTS users (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        username TEXT UNIQUE NOT NULL,
        password TEXT NOT NULL,
        role TEXT DEFAULT 'podologo',
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // 2. Patients
    $pdo->exec("CREATE TABLE IF NOT EXISTS patients (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        first_name TEXT NOT NULL,
        last_name TEXT NOT NULL,
        document_id TEXT UNIQUE NOT NULL,
        phone TEXT,
        email TEXT,
        address TEXT,
        birth_date DATE,
        medical_history TEXT,
        allergies TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    )");

    // 3. Services
    $pdo->exec("CREATE TABLE IF NOT EXISTS services (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        name TEXT NOT NULL,
        description TEXT,
        price REAL NOT NULL,
        duration_minutes INTEGER DEFAULT 30,
        status INTEGER DEFAULT 1
    )");

    // 4. Appointments
    $pdo->exec("CREATE TABLE IF NOT EXISTS appointments (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        patient_id INTEGER,
        service_id INTEGER,
        appointment_date DATETIME NOT NULL,
        status TEXT DEFAULT 'Pendiente', -- Pendiente, Completada, Cancelada
        notes TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
        FOREIGN KEY (service_id) REFERENCES services(id) ON DELETE SET NULL
    )");

    // 5. Clinical Records
    $pdo->exec("CREATE TABLE IF NOT EXISTS clinical_records (
        id INTEGER PRIMARY KEY AUTOINCREMENT,
        patient_id INTEGER NOT NULL,
        appointment_id INTEGER,
        diagnosis TEXT NOT NULL,
        treatment TEXT NOT NULL,
        recommendations TEXT,
        notes TEXT,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (patient_id) REFERENCES patients(id) ON DELETE CASCADE,
        FOREIGN KEY (appointment_id) REFERENCES appointments(id) ON DELETE SET NULL
    )");

    // Insert Default User (Admin)
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM users");
    $stmt->execute();
    if ($stmt->fetchColumn() == 0) {
        $password = password_hash('admin123', PASSWORD_DEFAULT);
        $pdo->exec("INSERT INTO users (username, password, role) VALUES ('admin', '$password', 'admin')");
        
        // Insert sample service
        $pdo->exec("INSERT INTO services (name, description, price, duration_minutes) VALUES 
            ('Quiropodia Básica', 'Corte de uñas, eliminación de durezas y callosidades.', 35.00, 30),
            ('Tratamiento Papiloma', 'Eliminación de verruga plantar.', 50.00, 45),
            ('Uña Encarnada', 'Extracción de espícula y cura.', 40.00, 30)");
            
        // Insert sample patient
        $pdo->exec("INSERT INTO patients (first_name, last_name, document_id, phone, email, medical_history) VALUES 
            ('Juan', 'Pérez', '12345678A', '600123456', 'juan@example.com', 'Diabetes Tipo 2')");
            
        echo "Base de datos configurada e inicializada con éxito.<br>";
    } else {
        echo "La base de datos ya estaba configurada.<br>";
    }

    echo "Puedes ir al <a href='index.php'>Dashboard</a>.";

} catch (\PDOException $e) {
    die("Error al configurar la base de datos: " . $e->getMessage());
}
?>
