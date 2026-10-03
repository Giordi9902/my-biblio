$autori_json = $_POST["autori"]; // es. '[{"value":"Umberto Eco"}, {"value":"Jorge Luis Borges"}]'
function aggiorna_autori_json($autori_json):int
{
$autori_array = json_decode($autori_json, true);
$errore=false;
foreach ($autori_array as $autore) {
    $nome = $conn->real_escape_string($autore['value']);

    // Se non esiste, lo inserisco
    $result = $conn->query("SELECT IdAutoreKey FROM Autori WHERE Autore = '$nome'");
    if ($result->num_rows == 0) {
        $conn->query("INSERT INTO Autori (Autore) VALUES ('$nome')");
        $id_autore = $conn->insert_id;
    } else {
        $row = $result->fetch_assoc();
        $id_autore = $row['IdAutore'];
    }

    // Inserisco relazione libro-autore
    $conn->query("INSERT INTO AutoriLibri (IdLibroKey, IdAutore) VALUES ('$IdLibro', '$id_autore')");
}
}
