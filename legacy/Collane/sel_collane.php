<!DOCTYPE html>
<html>
<head>
<title>Seleziona Collane</title>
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
$RecsPerPage=DEFAULT_NUM_RECS;
$conn=dbconnect();
if($conn->connect_error) echo "Errore di connessione";//Collana.IdEditore as IdEdit
$sql_collane="Select Collana.IdCollana as IdColl,Collana.Collana as Coll, Editori.Editore as Edit From Collana,Editori where Collana.IdEditore=Editori.IdEditoreKey Order by IdCollana Asc, Edit Asc";
//"Select Collana,IdEditore From Collana,Editori where colland.IdEditore=Editori.IdEditore Order by Collana Asc";
$query_collane=$conn->query($sql_collane);
if($conn->connect_error) echo "Errore di connessione";
$numTotalRecs = $query_collane->num_rows;
//$sql_risultato=visualizza_pagina($Page,$sql_collane,$RecsPerPage, $numTotalRecs);
//echo "risultato=".$sql_risultato;
//$risultato=$conn->query($sql_risultato);
print '<div class="datatable-wrapper">';
print '<table id="collane-table" class="display">';
print "<thead>";
print "<tr>";
print "<th>";
print "IdCollana";
print "</th>";
print "<th>";
print "Collana";
print "</th>";
print "<th>";
print "Editore";
print "</th>";
print "</tr>";
print "</thead>";
$i=0;
print "<tbody>";
// Visualizzazione delle Biblioteche
while ($record=$query_collane->fetch_assoc())
{
	if ($i==0)
			{
			$classe="tr_blue";
			$i=1;
		}
		else
		{
			$i=0;
			$classe="tr_bianco";
		}
print "<tr class=$classe>";
print "<td>";
print $record["IdColl"];
print "</td>";
print "<td>";
print $record["Coll"];
print "</td>";
print "<td>";
print $record["Edit"];
print "</td>";
print "</tr>";
}
print "</table>";
?>
