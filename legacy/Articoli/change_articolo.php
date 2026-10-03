<?php
include("dbconnect.php");
include("funzioni/funzioni.php");
$IdArticolo=$_POST["IdArticolo"];
$IdTestata=$_POST["Testata"];
$IdRivista=$_POST["inventario"];
$IdDisciplina=$_POST["Disciplina"];
$IdLingua=$_POST["lingua"];
$IdSezione=$_POST["Sezione"];
$titolo=$_POST["titolo"];
$pagina=$_POST["pagina"];
$pagine=$_POST["pagine"];
$numero=$_POST["numero"];
$parte=$_POST["parte"];
$change_qry="Update articoli
set
IdTestata=$IdTestata,
IdRivista=$IdRivista,
IdDisciplina=$IdDisciplina,
IdLingua=$IdLingua,
IdSezione=$IdSezione,
Titolo='$titolo',
Pagina=$pagina,
Pagine=$pagine,
Parte='$parte',
Numero='$numero'
where IdArticolo=$IdArticolo";
mysqli_query($change_qry);
// Visualizza messaggio di conferma della modifica
msg_goback("Articolo modificato con successo");
?>
