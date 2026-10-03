<?php
include $_SERVER['DOCUMENT_ROOT'].'/funzioni/funzioni.php';
$connect=$_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
$Page=$_GET["page"];
define("DEFAULT_NUM_RECS", 10);
$RecsPerPage=DEFAULT_NUM_RECS;
$query_testate="Select * From testate order By Titolo";
$result = $conn->query($query_testate);
$numTotalRecs = $result->num_rows;
$query_risultato=visualizza_pagina($Page,$query_testate,$RecsPerPage, $numTotalRecs);
$risultato=$conn->query($query_risultato);
print "<table>";
print "<thead>";
print "<tr>";
print "<th class=\"td_titolo\">";
print "Titolo";
print "</th>";
print "<th class=\"td_sottotitolo\">";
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
$IdLingua=$record[IdLingua];
$query_lingua="Select IdLingua,Lingua from Lingue where IdLingua='$IdLingua'";
$lingua=$conn->query($query_lingua);
$language=$lingua->fetch_assoc();
// Ricerca Editore
$IdEditore=$record[IdEditore];
$query_editore="Select * from Editori where IdEditore='$IdEditore'";
$editore=$conn->query($query_editore);
$riga_editore=$editore->fetch_assoc();
print "<tr class=\"$classe\">";
print "<td class=\"td_titolo\">";
print "<a href=Rivista.php?IdTestata=".$record[IdTestata].">".$record[Titolo]."</a>";
print "</td>";
print "<td class=\"td_sottotitolo\">";
print $record[Sottotitolo];
print "</td>";
print "<td>";
print $riga_editore[Editore];
print "</td>";
print "<td>";
print $record[ISSN];
print "</td>";
print "<td>";
print $record[Tipo_periodo];
print "</td>";
print "<td>";
print $language[Lingua];
print "</td>";
print "<td>";
if ($record[Formato]!=0)
print $record[Formato];
else
print "Sconosciuto";
print "</td>";
print "</tr>";
}
print "</tbody>";
print "</table>";
?>
