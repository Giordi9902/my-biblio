<?php
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
$query = $_GET['query'] ?? '';
$conn = dbconnect();
$sql = "SELECT Autore FROM Autori WHERE Autore LIKE ? ORDER BY Autore LIMIT 20";
$stmt = $conn->prepare($sql);
$like = "%$query%";
$stmt->bind_param("s", $like);
$stmt->execute();
$res = $stmt->get_result();

$autori = [];
while($riga = $res->fetch_assoc()) {
    $autori[] = $riga["Autore"];
}
echo json_encode($autori);
