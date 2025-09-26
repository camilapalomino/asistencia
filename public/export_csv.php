<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_login();

header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=reporte_asistencia.csv");

$output = fopen("php://output", "w");
fputcsv($output, ["Fecha","Grupo","Alumno","Estado"]);

$group = $_GET['group'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

$sql = "SELECT st.fullname, se.session_date, st.grupo, a.status
        FROM attendance a
        JOIN students st ON a.student_id = st.id
        JOIN sessions se ON a.session_id = se.id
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

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

while ($r = $stmt->fetch()) {
    fputcsv($output, [$r['session_date'],$r['grupo'],$r['fullname'],$r['status']]);
}
fclose($output);
