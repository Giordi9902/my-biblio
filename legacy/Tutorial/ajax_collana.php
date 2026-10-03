<?php
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
$query = $_GET['query'] ?? '';
$conn = dbconnect();
$sql = "SELECT Collana FROM Collana WHERE Collana LIKE ? ORDER BY Collana LIMIT 20";
$stmt = $conn->prepare($sql);
$like = "%$query%";
$stmt->bind_param("s", $like);
$stmt->execute();
$res = $stmt->get_result();

$collane = [];
while($riga = $res->fetch_assoc()) {
    $collane[] = $riga["Collana"];
}
echo json_encode($collane);
