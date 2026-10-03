<?php
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
$query = $_GET['query'] ?? '';
$conn = dbconnect();
$sql = "SELECT Disciplina FROM Disciplina WHERE Disciplina LIKE ? ORDER BY Disciplina LIMIT 20";
$stmt = $conn->prepare($sql);
$like = "%$query%";
$stmt->bind_param("s", $like);
$stmt->execute();
$res = $stmt->get_result();

$discipline = [];
while($riga = $res->fetch_assoc()) {
    $discipline[] = $riga["Disciplina"];
}
echo json_encode($discipline);
