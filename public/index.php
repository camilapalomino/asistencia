<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';

// iniciar sesión de forma segura
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_login();

// Usuario logueado
$username = $_SESSION['username'] ?? 'Usuario';

// Datos rápidos para estadísticas
$totalStudents = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$totalSessions = $pdo->query("SELECT COUNT(*) FROM sessions")->fetchColumn();
$totalAttendance = $pdo->query("SELECT COUNT(*) FROM attendance")->fetchColumn();

// Resumen de asistencia
$summary = $pdo->query("SELECT status, COUNT(*) as total FROM attendance GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Dashboard - Control de Asistencia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="container py-4">

<!-- Bienvenida -->
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Bienvenido, <?= htmlspecialchars($username) ?></h2>
    <a href="logout.php" class="btn btn-danger">Cerrar sesión</a>
</div>

<!-- Tarjetas rápidas -->
<div class="row mb-4">
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h4 class="card-title"><?= $totalStudents ?></h4>
                <p class="card-text">Alumnos registrados</p>
                <a href="students.php" class="btn btn-primary">Gestionar alumnos</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h4 class="card-title"><?= $totalSessions ?></h4>
                <p class="card-text">Sesiones creadas</p>
                <a href="sessions.php" class="btn btn-primary">Gestionar sesiones</a>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card text-center shadow-sm">
            <div class="card-body">
                <h4 class="card-title"><?= $totalAttendance ?></h4>
                <p class="card-text">Registros de asistencia</p>
                <a href="attendance.php" class="btn btn-primary">Registrar asistencia</a>
            </div>
        </div>
    </div>
</div>

<!-- Gráfico de resumen -->
<div class="card shadow-sm">
    <div class="card-header">Resumen de asistencia</div>
    <div class="card-body">
        <canvas id="chart" height="100"></canvas>
    </div>
</div>

<script>
const ctx = document.getElementById('chart').getContext('2d');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: <?= json_encode(array_keys($summary)) ?>,
        datasets: [{
            data: <?= json_encode(array_values($summary)) ?>,
            backgroundColor: ['#28a745','#dc3545','#ffc107']
        }]
    },
    options: { responsive: true }
});
</script>

<!-- Enlace a reportes -->
<div class="mt-4">
    <a href="reports.php" class="btn btn-success btn-lg">Ver reportes detallados</a>
</div>

</body>
</html>
