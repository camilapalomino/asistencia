<?php
require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../src/db.php';
use Dompdf\Dompdf;

$session_id = $_GET['session_id'] ?? null;
if(!$session_id) { die('session_id required'); }

$stmt = $pdo->prepare("
 SELECT s.student_code, s.fullname, a.status, a.notes
 FROM students s
 LEFT JOIN attendance a ON a.student_id = s.id AND a.session_id = ?
 WHERE s.grupo = (SELECT grupo FROM sessions WHERE id = ?)
 ORDER BY s.fullname
");
$stmt->execute([$session_id, $session_id]);
$rows = $stmt->fetchAll();

// construir HTML
$html = '<h2>Lista de asistencia</h2>';
$html .= '<table border="1" cellpadding="6" cellspacing="0" width="100%">';
$html .= '<thead><tr><th>Código</th><th>Nombre</th><th>Estado</th><th>Notas</th></tr></thead><tbody>';
foreach($rows as $r){
    $html .= "<tr><td>{$r['student_code']}</td><td>{$r['fullname']}</td><td>{$r['status']}</td><td>{$r['notes']}</td></tr>";
}
$html .= '</tbody></table>';

// generar PDF
$dompdf = new Dompdf(['isRemoteEnabled' => true]);
$dompdf->loadHtml($html);
$dompdf->setPaper('A4','portrait');
$dompdf->render();
$dompdf->stream("lista_asistencia_session_{$session_id}.pdf", ["Attachment" => false]);
exit;
