<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
session_start();
require_login();

// Inicializar variables
$message = "";

// Crear alumno
if (isset($_POST['action']) && $_POST['action'] === 'create') {
    $code = $_POST['student_code'];
    $fullname = $_POST['fullname'];
    $grupo = $_POST['grupo'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("INSERT INTO students (student_code, fullname, grupo, email) VALUES (?, ?, ?, ?)");
    try {
        $stmt->execute([$code, $fullname, $grupo, $email]);
        $message = "Alumno agregado con éxito.";
    } catch (PDOException $e) {
        $message = "Error: " . $e->getMessage();
    }
}

// Actualizar alumno
if (isset($_POST['action']) && $_POST['action'] === 'update') {
    $id = $_POST['id'];
    $code = $_POST['student_code'];
    $fullname = $_POST['fullname'];
    $grupo = $_POST['grupo'];
    $email = $_POST['email'];

    $stmt = $pdo->prepare("UPDATE students SET student_code=?, fullname=?, grupo=?, email=? WHERE id=?");
    $stmt->execute([$code, $fullname, $grupo, $email, $id]);
    $message = "Alumno actualizado con éxito.";
}

// Eliminar alumno
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM students WHERE id=?");
    $stmt->execute([$id]);
    $message = "Alumno eliminado.";
}

// Obtener lista de alumnos
$stmt = $pdo->query("SELECT * FROM students ORDER BY fullname");
$students = $stmt->fetchAll();
?>
<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Gestión de Alumnos</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body class="container py-4">

<h2>Gestión de Alumnos</h2>
<?php if ($message): ?>
    <div class="alert alert-info"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>

<!-- Formulario de creación -->
<div class="card mb-4">
    <div class="card-header">Agregar Alumno</div>
    <div class="card-body">
        <form method="post">
            <input type="hidden" name="action" value="create">
            <div class="row mb-2">
                <div class="col">
                    <input class="form-control" name="student_code" placeholder="Código" required>
                </div>
                <div class="col">
                    <input class="form-control" name="fullname" placeholder="Nombre completo" required>
                </div>
            </div>
            <div class="row mb-2">
                <div class="col">
                    <input class="form-control" name="grupo" placeholder="Grupo" required>
                </div>
                <div class="col">
                    <input type="email" class="form-control" name="email" placeholder="Email">
                </div>
            </div>
            <button class="btn btn-primary">Agregar</button>
        </form>
    </div>
</div>

<!-- Tabla de alumnos -->
<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Código</th>
            <th>Nombre</th>
            <th>Grupo</th>
            <th>Email</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
    <?php foreach ($students as $s): ?>
        <tr>
            <td><?= $s['id'] ?></td>
            <td><?= htmlspecialchars($s['student_code']) ?></td>
            <td><?= htmlspecialchars($s['fullname']) ?></td>
            <td><?= htmlspecialchars($s['grupo']) ?></td>
            <td><?= htmlspecialchars($s['email']) ?></td>
            <td>
                <!-- Botón editar -->
                <button class="btn btn-sm btn-warning" data-bs-toggle="modal"
                        data-bs-target="#editModal<?= $s['id'] ?>">Editar</button>

                <!-- Botón eliminar -->
                <a href="?delete=<?= $s['id'] ?>" class="btn btn-sm btn-danger"
                   onclick="return confirm('¿Seguro de eliminar este alumno?')">Eliminar</a>
            </td>
        </tr>

        <!-- Modal editar -->
        <div class="modal fade" id="editModal<?= $s['id'] ?>" tabindex="-1">
          <div class="modal-dialog">
            <form method="post" class="modal-content">
              <div class="modal-header">
                <h5 class="modal-title">Editar Alumno</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                  <input type="hidden" name="action" value="update">
                  <input type="hidden" name="id" value="<?= $s['id'] ?>">
                  <div class="mb-2">
                      <label>Código</label>
                      <input class="form-control" name="student_code" value="<?= htmlspecialchars($s['student_code']) ?>" required>
                  </div>
                  <div class="mb-2">
                      <label>Nombre completo</label>
                      <input class="form-control" name="fullname" value="<?= htmlspecialchars($s['fullname']) ?>" required>
                  </div>
                  <div class="mb-2">
                      <label>Grupo</label>
                      <input class="form-control" name="grupo" value="<?= htmlspecialchars($s['grupo']) ?>" required>
                  </div>
                  <div class="mb-2">
                      <label>Email</label>
                      <input type="email" class="form-control" name="email" value="<?= htmlspecialchars($s['email']) ?>">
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
