<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
session_start();
require_login();

$group = $_GET['group'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

// Obtener grupos existentes
$groups = $pdo->query("SELECT DISTINCT grupo FROM students ORDER BY grupo")->fetchAll(PDO::FETCH_COLUMN);

// Consulta dinámica
$sql = "SELECT s.grupo, st.fullname, se.session_date, a.status
        FROM attendance a
        JOIN students st ON a.student_id = st.id
        JOIN sessions se ON a.session_id = se.id
        JOIN students s ON st.id = s.id
        WHERE 1=1";

$params = [];
if ($group) {
    $sql .= " AND st.grupo = ?";
    $params[] = $group;
}
if ($from && $to) {
    $sql .= " AND se.session_date BETWEEN ? AND ?";
    $params[] = $from;
    $params[] = $to;
}

$sql .= " ORDER BY se.session_date ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$rows = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Reportes de Asistencia</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="container py-4">
<h2>Reportes de Asistencia</h2>

<!-- Filtros -->
<form method="get" class="row mb-4">
    <div class="col">
        <label>Grupo:</label>
        <select name="group" class="form-select">
            <option value="">Todos</option>
            <?php foreach ($groups as $g): ?>
                <option value="<?= $g ?>" <?= $g==$group?'selected':'' ?>><?= $g ?></option>
            <?php endforeach; ?>
        </select>
    </div>
    <div class="col">
        <label>Desde:</label>
        <input type="date" name="from" class="form-control" value="<?= $from ?>">
    </div>
    <div class="col">
        <label>Hasta:</label>
        <input type="date" name="to" class="form-control" value="<?= $to ?>">
    </div>
    <div class="col align-self-end">
        <button class="btn btn-primary">Filtrar</button>
    </div>
</form>

<!-- Tabla -->
<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>Fecha</th>
            <th>Grupo</th>
            <th>Alumno</th>
            <th>Estado</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($rows as $r): ?>
        <tr>
            <td><?= $r['session_date'] ?></td>
            <td><?= $r['grupo'] ?></td>
            <td><?= htmlspecialchars($r['fullname']) ?></td>
            <td><?= ucfirst($r['status']) ?></td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>

<!-- Botones de exportación -->
<a href="../src/export_pdf.php?group=<?= $group ?>&from=<?= $from ?>&to=<?= $to ?>" class="btn btn-danger">Exportar PDF</a>
<a href="../src/export_csv.php?group=<?= $group ?>&from=<?= $from ?>&to=<?= $to ?>" class="btn btn-success">Exportar CSV</a>

<hr>

<!-- Gráfico -->
<canvas id="chart" height="100"></canvas>

<?php
// Preparar datos para gráfico: % de asistencia
$summary = [];
foreach ($rows as $r) {
    if (!isset($summary[$r['status']])) $summary[$r['status']] = 0;
    $summary[$r['status']]++;
}
?>

<script>
const ctx = document.getElementById('chart').getContext('2d');
new Chart(ctx, {
    type: 'pie',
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

<a href="index.php" class="btn btn-secondary mt-3">Volver al inicio</a>
</body>
</html>

