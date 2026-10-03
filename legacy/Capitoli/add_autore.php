<?php
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$cognome=$_POST["cognome"];
$nome=$_POST["nome"];
$autore=$_POST["autore"];
if (!esiste_autore($cognome,$nome,$autore,$conn))
{
$query_ins_autore="Insert INTO Autori
(
Cognome,
Nome,
Autore)
values
(
'$cognome',
'$nome',
'$autore'
)";
$qry=$conn->query($query_ins_autore);
$IdAutore=$conn->insert_id;
echo "IdAutore=".$IdAutore;
/*if($IdLibro==false) 
echo "Error: " . $query_ins_libro . "<br>" . $conn->error;
else
echo "Inserimento riuscito";
}*/
//--------------------------------
$sql = "UPDATE Autori SET IdAutore='$IdAutore' WHERE IdAutoreKey='$IdAutore'";
if($conn->query($sql))
echo "Aggiornamento riuscito";
else
echo "Error: " . $sql . "<br>" . $conn->error;
//}


msg_goback("Autore inserito nella tabella Autori");
//print "Autore inserito nella tabella Autori";
//print "<br>";
//print "<a href=\"Javascript:history.back()\">Torna indietro</a>";
}
else
{
msg_goback("Autore gi� presente nella tabellAutoriri");
//print "Autore gi� presente nella tabellAutoriri";
//print "<br>";
//print "<a href=\"Javascript:history.back()\">Torna indietro</a>";
}
?>
