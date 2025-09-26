<?php
require_once __DIR__ . '/../src/db.php';
require_once __DIR__ . '/../src/auth.php';
session_start();
require_login();

$grupo = $_GET['grupo'] ?? null;
$year = $_GET['year'] ?? date('Y');

$params = [$year.'-01-01', $year.'-12-31'];
$sql = "
SELECT DATE_FORMAT(sess.session_date, '%Y-%m') as ym,
 SUM(a.status = 'present') AS presents,
 SUM(a.status = 'absent') AS absents,
 COUNT(a.id) AS total_records
FROM attendance a
JOIN sessions sess ON sess.id = a.session_id
JOIN students s ON s.id = a.student_id
WHERE sess.session_date BETWEEN ? AND ?
";
if($grupo) {
    $sql .= " AND s.grupo = ?";
    $params[] = $grupo;
}
$sql .= " GROUP BY ym ORDER BY ym";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$data = $stmt->fetchAll();

echo json_encode($data);
