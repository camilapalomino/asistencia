<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
session_start();
require_login();

$message = "";

// Si seleccionamos sesión
$session_id = $_GET['session_id'] ?? null;

// Guardar asistencias
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $session_id) {
    foreach ($_POST['status'] as $student_id => $status) {
        // Verificar si ya existía
        $stmt = $pdo->prepare("SELECT id FROM attendance WHERE session_id=? AND student_id=?");
        $stmt->execute([$session_id, $student_id]);
        $exists = $stmt->fetchColumn();

        if ($exists) {
            $stmt = $pdo->prepare("UPDATE attendance SET status=? WHERE id=?");
            $stmt->execute([$status, $exists]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO attendance (session_id, student_id, status) VALUES (?, ?, ?)");
            $stmt->execute([$session_id, $student_id, $status]);
        }
    }
    $message = "Asistencia guardada.";
}

// Cargar sesiones
$sessions = $pdo->query("SELECT * FROM sessions ORDER BY session_date DESC")->fetchAll();

// Si hay sesión seleccionada → cargar estudiantes del grupo
$students = [];
if ($session_id) {
    $stmt = $pdo->prepare("SELECT * FROM sessions WHERE id=?");
    $stmt->execute([$session_id]);
    $session = $stmt->fetch();

    if ($session) {
        $stmt = $pdo->prepare("SELECT * FROM students WHERE grupo=? ORDER BY name");
        $stmt->execute([$session['grupo']]);
        $students = $stmt->fetchAll();

        // Traer asistencias ya registradas
        $stmt = $pdo->prepare("SELECT student_id, status FROM attendance WHERE session_id=?");
        $stmt->execute([$session_id]);
        $attendanceData = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    }
}
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Registro de Asistencia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

<h2>Registro de Asistencia</h2>

<?php if ($message): ?>
    <div class="alert alert-success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- Selector de sesión -->
<form method="get" class="mb-3">
    <label for="session_id">Seleccionar sesión:</label>
    <select name="session_id" id="session_id" class="form-select" onchange="this.form.submit()">
        <option value="">-- Elige una sesión --</option>
        <?php foreach ($sessions as $s): ?>
            <option value="<?= $s['id'] ?>" <?= ($s['id']==$session_id?'selected':'') ?>>
                <?= $s['session_date'] ?> - <?= htmlspecialchars($s['title']) ?> (Grupo <?= htmlspecialchars($s['grupo']) ?>)
            </option>
        <?php endforeach; ?>
    </select>
</form>

<?php if ($session_id && $students): ?>
    <h4>Sesión: <?= $session['session_date'] ?> - <?= htmlspecialchars($session['title']) ?> (Grupo <?= htmlspecialchars($session['grupo']) ?>)</h4>

    <form method="post">
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Estudiante</th>
                    <th>Estado</th>
                </tr>
            </thead>
            <tbody>
            <?php foreach ($students as $st): 
                $status = $attendanceData[$st['id']] ?? 'absent'; ?>
                <tr>
                    <td><?= htmlspecialchars($st['name']) ?></td>
                    <td>
                        <select name="status[<?= $st['id'] ?>]" class="form-select">
                            <option value="present" <?= $status=='present'?'selected':'' ?>>Presente</option>
                            <option value="absent" <?= $status=='absent'?'selected':'' ?>>Ausente</option>
                            <option value="late" <?= $status=='late'?'selected':'' ?>>Tarde</option>
                        </select>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <button class="btn btn-primary">Guardar asistencia</button>
    </form>
<?php endif; ?>

<a href="index.php" class="btn btn-secondary mt-3">Volver al inicio</a>

</body>
</html>
