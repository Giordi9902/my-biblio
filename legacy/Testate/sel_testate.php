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
//$Page=$_GET["page"];
define ("DEFAULT_NUM_RECS", 40);
$conn=dbconnect();
if($conn->connect_error) echo "Errore di connessione";
//$Page=$_GET["page"];
$RecsPerPage=DEFAULT_NUM_RECS;
$query_testate="Select * From Testata order By Titolo";
$result = $conn->query($query_testate);
$numTotalRecs = $result->num_rows;
$risultato=$conn->query($query_testate);
print '<div class="datatable-wrapper">';
print '<table id="testate-table" class="display">';
print "<thead>";
print "<tr>";
print "<th>";
print "IdTestata";
print "</th>";
print "<th>";
print "Titolo";
print "</th>";
print "<th>";
print "Sottotitolo";
print "</th>";
print "<th>";
print "Editore";
print "</th>";
print "<th>";
print "ISSN";
print "</th>";
print "<th>";
print "Periodicita`";
print "</th>";
print "<th>";
print "Lingua";
print "</th>";
print "<th>";
print "Formato";
print "</th>";
print "</tr>";
print "</thead>";
print "<tbody>";
$i=0;
while ($record=$risultato->fetch_assoc())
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
$query_lingua="Select IdLingua,Lingua from Lingue where IdLingua='$IdLingua'";
$lingua=$conn->query($query_lingua);
$language=$lingua->fetch_assoc();
// Ricerca Editore
$IdEditore=$record["IdEditore"];
$query_editore="Select * from Editori where IdEditoreKey='$IdEditore'";
$editore=$conn->query($query_editore);
$riga_editore=$editore->fetch_assoc();
print "<tr class=$classe>";
print "<td>";
print $record["IdTestata"];
print "</td>";
print "<td>";
print "<a href=Rivista.php?IdTestata=".$record["IdTestata"].">".$record["Titolo"]."</a>";
print "</td>";
print "<td>";
print $record['Sottotitolo'];
print "</td>";
print "<td>";
print $riga_editore["Editore"];
print "</td>";
print "<td>";
print $record["ISSN"];
print "</td>";
print "<td>";
print $record["Tipo_periodo"];
print "</td>";
print "<td>";
print $language["Lingua"];
print "</td>";
print "<td>";
print $record['Formato'];
print "</td>";
print "</tr>";
}
print "</tbody>";
print "</table>";
print '</div>';
?>
