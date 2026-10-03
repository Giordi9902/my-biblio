<!DOCTYPE html>
<html>
<head>
<title>Seleziona Discipline</title>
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
$Page=$_GET["page"];
define ("DEFAULT_NUM_RECS", 40);
$RecsPerPage=DEFAULT_NUM_RECS;
$conn=dbconnect();
if($conn->connect_error) msg_show("Errore di connessione");
$sqlqry_discipline="Select IdDisciplina, Disciplina from Disciplina Order by Disciplina Asc";
$query_discipline=$conn->query($sqlqry_discipline);
if($conn->connect_error) 
	msg_show("Errore di connessione");
$numTotalRecs = $query_discipline->num_rows;
//$sql_risultato=visualizza_pagina($Page,$sqlqry_discipline,$RecsPerPage, $numTotalRecs);
//$risultato=$conn->query($sql_risultato);
print '<div class="datatable-wrapper">';
print '<table id="discipline-table" class="display">';
print "<thead>";
print "<tr>";
print "<th>";
print "IdDisciplina";
print "</th>";
print "<th>";
print "Disciplina";
print "</th>";
print "</tr>";
print "</thead>";
print "<tbody>";
$i=0;
$cnt=0;
// Visualizzazione delle Biblioteche
//while ($record=$risultato->fetch_assoc())
while($record=$query_discipline->fetch_assoc())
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
	print "<tr style=$style>";
	print "<td>";
	print $record["IdDisciplina"];
	print "</td>";
	print "<td>";
	print $record["Disciplina"];
	print "</td>";
	print "</tr>";
}
print "</tbody>";
print "</table>";
print '</div>';
?>
