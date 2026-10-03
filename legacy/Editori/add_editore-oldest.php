<?php
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$editore=$_POST["editore"];
print "Editore:".$editore;
print "<br>";
$via=$_POST["via"];
print "Via:".$via;
print "<br>";
$numero=$_POST["numero"];
print "Numero:".$numero;
print "<br>";
$city=$_POST["city"];
print "City:".$city;
print "<br>";
$loc=$_POST["loc"];
print "Loc:".$loc;
print "<br>";
$cap=$_POST["cap"];
print "Cap:".$cap;
print "<br>";
$telefono=$_POST["telefono"];
print "Telefono:".$telefono;
print "<br>";
$fax=$_POST["fax"];
print "Fax:".$fax;
print "<br>";
$stato=$_POST["stato"];
print "Stato:".$stato;
print "<br>";
$paese=$_POST["paese"];
echo "Paese:".$paese;
print "<br>";
if (esiste_editore($editore,$conn)==false)
{
$sql_ins_editore="Insert INTO Editori 
(
Editore,
Via,
Numero,
IdCity,
Localita,
Cap,
Telefono,
Fax,
Stato,
Paese)
values
(
'$editore',
'$via',
'$numero',
'$city',
'$loc',
'$cap',
'$telefono',
'$fax',
'$stato',
'$paese'
)";

//print "Query:".$sql_ins_editore;

$query=$conn->query($sql_ins_editore);
print "Errore:".$conn->error;
$IdEditore=$conn->insert_id;

$sql = "UPDATE Editori SET IdEditore='$IdEditore' WHERE IdEditoreKey='$IdEditore'";
if($conn->query($sql))
echo "Aggiornamento riuscito";
else
echo "Error: " . $sql . "<br>" . $conn->error;
if(esiste_indirizzo_editor($IdEditore, $Via, $Numero, $IdCity, $loc, $cap, $telefono, $fax,$conn)==false)
{
$sql_ins_indirizzo="Insert INTO Indirizzi_Editori (IdEditore,Via,Numero,IdCity,Localita,Cap,Telefono,Fax,Stato,Paese)
values
(
'$IdEditore',
'$via',
'$numero',
'$IdCity',
'$loc',
'$cap',
'$telefono',
'$fax',
'$stato',
'$paese'
)";
$query=$conn->query($sql_ins_indirizzo);
//print "Errore:".$conn->error;
}
}
else
{
print "Editore gia' esistente "."<br>";
print '<a href="ins_Editori.php">Indietro</a>';
}
?>
