<!DOCTYPE html>
<html>
<head>
<title>Seleziona Testate</title>
<link href="/style/StileBiblios.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php
ini_set('arg_separator.output',';');
ini_set('session.use_only_cookies', 1);
ini_set('session.use_trans_sid', 0);
session_start();
if (isset($_GET['logout']))
$logout=$_GET['logout'];
else
$logout=0;
if ($logout==1)
{
session_destroy();
$logout=0;
}
define ("DEFAULT_NUM_RECS", 40);
$conn=dbconnect();
if($conn->connect_error) echo "Errore di connessione";
$RecsPerPage=DEFAULT_NUM_RECS;
//$query_testate="Select * From Testata order By Titolo";
//$result = $conn->query($query_testate);
if(isset($_GET["IdTestata"]))
$IdTestata=$_GET["IdTestata"];
else
	$IdTestata=0;
/*if(isset($_POST["titolo"]))
$Titolo=$_POST["titolo"];
else
	$Titolo="";
if(isset($_POST["numero"]))
$Numero=$_POST["numero"];
else
	$Numero="";
$Anno=$_POST["anno"];

$Inventario=$_POST["inventario"];
if ($Titolo=="")
{
	$query_rivista="Select * From Rivista where IdTestata='$IdTestata' Order By Anno, Numero";
$Rivista = mysqli_query($conn,$query_rivista);
}
else
{
$Titolo=$_POST["titolo"];
$Numero=$_POST["numero"];
$Anno=$_POST["anno"];
$Inventario=$_POST["inventario"];

}
$query="Select * From Rivista where (IdTestata=$IdTestata)";
 if ($Numero<>"")
$query=$query." and Numero='$Numero'";
if ($Anno<>"")
$query=$query." and Anno='$Anno'";
if ($Inventario<>"")
$query=$query."and Inventario='$Inventario' Order By Anno, Numero";
*/
$query_riviste="Select * From Rivista order by IdRivista,Numero,Mese,Anno";
$Rivista = mysqli_query($conn,$query_riviste);
print '<div class="datatable-wrapper">';
print '<table id="riviste-table" class="display">';
print "<thead>";
print "<tr>";
print "<th>";
print "Inv.";
print "</th>";
print "<th>";
print "Testata";
print "</th>";
print "<th>";
print "Numero";
print "</th>";
print "<th>";
print "Mese";
print "</th>";
print "<th>";
print "Anno";
print "</th>";
print "<th>";
print "Tomo";
print "</th>";
print "<th>";
print "Volume";
print "</th>";
print "<th>";
print "Pagine";
print "</th>";
print "<th>";
print "Prezzo";
print "</th>";
print "<th>";
print "Valuta";
print "</th>";
print "<th>";
print "Posizione";
print "</th>";
print "<th>";
print "Lingua";
print "</th>";
print "<th>";
print "Copie";
print "</th>";
print "<th>";
print "Abbonamento";
print "</th>";
print "<th>";
print "Duplicato";
print "</th>";
print "<th>";
print "Smarrito";
print "</th>";
print "<th>";
print "Modifica";
print "</th>";
print "<th>";
print "Elimina";
print "</th>";
print "</tr>";
print '</thead>';
$i=0;
print "<tbody>";
// Visualizzazione delle Biblioteche
while ($record=mysqli_fetch_array($Rivista))
{
	if ($i==0)
			{
			$classe="bkcolor_blue";
			$i=1;
		}
		else
		{
			$i=0;
			$classe="bkcolor_white";
		}
// Ricerca Lingua
$IdLingua=$record['IdLingua'];
$lingua=mysqli_query($conn,"Select * from Lingue where IdLingua=$IdLingua");
$language=mysqli_fetch_array($lingua);
// Ricerca Editore
$IdEditore=$record['IdEditore'];
$editore=mysqli_query($conn,"Select * from Editori where IdEditoreKey=$IdEditore");
$editore=mysqli_fetch_array($editore);
$IdTestata=$record['IdTestata'];
$query_Testata_IdTestata="Select IdTestata,Titolo from Testata where IdTestata=$IdTestata";
//echo $query_Testata_IdTestata;
$Testata=mysqli_query($conn,$query_Testata_IdTestata);
$IdTestata=mysqli_fetch_array($Testata);
$Titolo=$IdTestata['Titolo'];
//echo "Titolo:".$Titolo;
print "<tr class=$classe>";
print "<td>";
print "<a href=articoli.php?IdRivista=".$record['IdRivista']."&IdTestata=".$record['IdTestata'].">".$record['IdRivista']."</a>";
print "</td>";
print "<td>";
print $Titolo;
print "</td>";
print "<td>";
print $record['Numero'];
print "</td>";
print "<td>";
print $record['Mese'];
print "</td>";
print "<td>";
print $record['Anno'];
print "</td>";
print "<td>";
print $record['Tomo'];
print "</td>";
print "<td>";
print $record['Volume'];
print "</td>";
print "<td>";
print $record['Pagine'];
print "</td>";
print "<td>";
print $record['Prezzo'];
print "</td>";
print "<td>";
$valuta=valuta($record['IdValuta'],$conn);
print $valuta;
print "</td>";
print "<td>";
print $record['Posizione'];
print "</td>";
print "<td>";
print $language['Lingua'];
print "</td>";
print "<td>";
print $record['Copie'];
print "</td>";
print "<td>";
if ($record['Abbonamento']=0)
//print "<img src="."./icone/ok.png".">";
print "Si";
else
//print "<img src="."/icone/no.png".">";
print "No";
//print $record[Abbonamento];
print "</td>";
print "<td>";
if($record['Duplicato']=0)
print "Si";
else
print "No";
print "</td>";
print "<td>";
if($record['Smarrito']=0)
print "Si";
else
print "No";
print "</td>";
print "<td>";
print "<a href=mod_rivista.php?IdRivista=".$record['IdRivista'].">"."Modifica</a>";
print "</td>";
print "<td>";
print "<a href=del_rivista.php?IdRivista=".$record['IdRivista'].">"."Elimina</a>";
print "</td>";
print "</tr>";
}
print "</tbody>";
print "</table>";
print '</div>';
?>
