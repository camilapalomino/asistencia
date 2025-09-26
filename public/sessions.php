<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
session_start();
require_login();

$message = "";

// Crear sesión
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $date = $_POST['session_date'];
    $title = $_POST['title'];
    $grupo = $_POST['grupo'];

    $stmt = $pdo->prepare("INSERT INTO sessions (session_date, title, grupo) VALUES (?, ?, ?)");
    $stmt->execute([$date, $title, $grupo]);
    $message = "Sesión creada.";
}

// Actualizar sesión
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['id'];
    $date = $_POST['session_date'];
    $title = $_POST['title'];
    $grupo = $_POST['grupo'];

    $stmt = $pdo->prepare("UPDATE sessions SET session_date=?, title=?, grupo=? WHERE id=?");
    $stmt->execute([$date, $title, $grupo, $id]);
    $message = "Sesión actualizada.";
}

// Eliminar sesión
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM sessions WHERE id=?");
    $stmt->execute([$id]);
    $message = "Sesión eliminada.";
}

// Filtros
$from = $_GET['from'] ?? null;
$to   = $_GET['to'] ?? null;
$grupo = $_GET['grupo'] ?? null;

$sql = "SELECT * FROM sessions WHERE 1=1";
$params = [];
if ($from) { $sql .= " AND session_date >= ?"; $params[] = $from; }
if ($to)   { $sql .= " AND session_date <= ?"; $params[] = $to; }
if ($grupo){ $sql .= " AND grupo = ?"; $params[] = $grupo; }

$sql .= " ORDER BY session_date DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$sessions = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gestión de Sesiones</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

<h2>Gestión de Sesiones</h2>
<?php if ($message): ?>
    <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- Formulario de creación -->
<div class="card mb-4">
    <div class="card-header">Crear Sesión</div>
    <div class="card-body">
        <form method="post" class="row g-2">
            <input type="hidden" name="action" value="create">
            <div class="col-md-3">
                <input type="date" class="form-control" name="session_date" required>
            </div>
            <div class="col-md-4">
                <input class="form-control" name="title" placeholder="Título (ej: Matemáticas)" required>
            </div>
            <div class="col-md-3">
                <input class="form-control" name="grupo" placeholder="Grupo" required>
            </div>
            <div class="col-md-2">
                <button class="btn btn-primary w-100">Agregar</button>
            </div>
        </form>
    </div>
</div>

<!-- Filtros -->
<form method="get" class="row g-2 mb-3">
    <div class="col-md-3">
        <label>Desde</label>
        <input type="date" name="from" class="form-control" value="<?= htmlspecialchars($from) ?>">
    </div>
    <div class="col-md-3">
        <label>Hasta</label>
        <input type="date" name="to" class="form-control" value="<?= htmlspecialchars($to) ?>">
    </div>
    <div class="col-md-3">
        <label>Grupo</label>
        <input name="grupo" class="form-control" value="<?= htmlspecialchars($grupo) ?>">
    </div>
    <div class="col-md-3">
        <label>&nbsp;</label>
        <button class="btn btn-secondary w-100">Filtrar</button>
    </div>
</form>

<!-- Tabla de sesiones -->
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Fecha</th>
            <th>Título</th>
            <th>Grupo</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($sessions as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= $s['session_date'] ?></td>
            <td><?= htmlspecialchars($s['title']) ?></td>
            <td><?= htmlspecialchars($s['grupo']) ?></td>
            <td>
                <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                        data-bs-target="#editModal<?= $s['id'] ?>">Editar</button>
                <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Eliminar esta sesión?')">Eliminar</a>
            </td>
        </tr>

        <!-- Modal editar -->
        <div class="modal fade" id="editModal<?= $s['id'] ?>" tabindex="-1">
          <div class="modal-dialog">
            <form method="post" class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Editar Sesión</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="id" value="<?= $s['id'] ?>">
                  <div class="mb-2">
                      <label>Fecha</label>
                      <input type="date" class="form-control" name="session_date" value="<?= $s['session_date'] ?>" required>
                  </div>
                  <div class="mb-2">
                      <label>Título</label>
                      <input class="form-control" name="title" value="<?= htmlspecialchars($s['title']) ?>" required>
                  </div>
                  <div class="mb-2">
                      <label>Grupo</label>
                      <input class="form-control" name="grupo" value="<?= htmlspecialchars($s['grupo']) ?>" required>
                  </div>
              </div>
              <div class="modal-footer">
                <button class="btn btn-primary">Guardar cambios</button>
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
              </div>
            </form>
          </div>
        </div>
    <?php endforeach; ?>
    </tbody>
</table>

<a href="index.php" class="btn btn-secondary">Volver al inicio</a>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
