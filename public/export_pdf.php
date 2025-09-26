<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/auth.php';
require_login();

require_once __DIR__ . '/../vendor/autoload.php'; // si usas Dompdf

use Dompdf\Dompdf;

$group = $_GET['group'] ?? '';
$from = $_GET['from'] ?? '';
$to = $_GET['to'] ?? '';

// Consulta igual que en reports.php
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
$rows = $stmt->fetchAll();

// HTML para el PDF
$html = "<h2>Reporte de Asistencia</h2><table border='1' cellpadding='5'>
<tr><th>Fecha</th><th>Grupo</th><th>Alumno</th><th>Estado</th></tr>";
foreach ($rows as $r) {
    $html .= "<tr>
        <td>{$r['session_date']}</td>
        <td>{$r['grupo']}</td>
        <td>{$r['fullname']}</td>
        <td>{$r['status']}</td>
    </tr>";
}
$html .= "</table>";

$dompdf = new Dompdf();
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();
$dompdf->stream("reporte_asistencia.pdf", ["Attachment"=>true]);
