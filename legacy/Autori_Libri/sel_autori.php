<!DOCTYPE html>
<html>
<head>
<title>Seleziona Autori</title>
<style type="text/css">
.campi_input
{
	color: #6B7BBF;
	font-style: bold;
	font-size: 11;
	font-weight: bold;
	font-family: arial, helvetica, sans-serif;
}
.tr_blue {background-color:#d3e8ff}
.tr_bianco {background-color:#ffffff}
.cognome {width:30%;color: #000000; font-family: arial, helvetica, sans-serif; font-size: 14px; font-style: normal; font-weight: normal}
   TD {color: #7f7eb8; font-family: arial, helvetica, sans-serif; font-size: 35; font-style: normal; font-weight: normal;margin-left:auto;margin-right:auto;}
  table {width:90%; border:0;border-collapse:none; margin-left:auto;margin-right:auto;}
  body {margin-top:0px;}
  .bkcolor_blue {background-color:#d3e8ff;}
  .bckcolor_white {background-color:#FFFFFF;}
</style>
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
if (!defined("BASE_PATH")) define('BASE_PATH', isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : substr($_SERVER['PATH_TRANSLATED'],0, -1*strlen($_SERVER['SCRIPT_NAME'])));
$_SERVER['DOCUMENT_ROOT']=BASE_PATH;
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$Page=$_GET["page"];
define ("DEFAULT_NUM_RECS", 100);
$RecsPerPage=DEFAULT_NUM_RECS;
$connect=$_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $connect;
/*
if ($conn->connect_error) {
    printf("Connect failed: %s\n", $conn->connect_error);
    exit();
}
*/
$qry_autori="Select * From Autori Order By Autore ASC";
//print "Query Autori:".$qry_autori;
$Autori = $conn->query($qry_autori);
if($conn->connect_error) echo "errore di connessione";

//else
//echo "Nessun errore di connessione";

$numTotalRecs = $Autori->num_rows;
//echo "record=".$numTotalRecs;
//echo "<br>";
$sql_risultato=visualizza_pagina($Page,$qry_autori,$RecsPerPage, $numTotalRecs);
//echo "risultato=".$sql_risultato;
$risultato=$conn->query($sql_risultato);
//echo "<br>";
//echo $risultato->num_rows;
print '<table>';
print "<thead>";
print "<tr>";
print "<th class=\"cognome\">";
print "Cognome";
print "</th>";
print "<th class=\"cognome\">";
print "Nome";
print "</th>";
print "<th class=\"cognome\">";
print "Autore";
print "</th>";
print "</tr>";
print "</thead>";
print "<tbody>";

// Visualizzazione degli Autori
while ($record=$risultato->fetch_assoc())
{
	if ($i==0)
			{
			$classe="tr_blue";
			$i=1;
		}
		else
		{
			$i=0;
			$classe="tr_white";
		}		

print "<tr class=$classe>";
print "<td class=\"cognome\">";
print $record[Cognome];
print "</td>";
print "<td class=\"cognome\">";
print $record[Nome];
print "</td>";
print "<td class=\"cognome\">";
print $record[Autore];
print "</td>";
print "</tr>";
}
print "</tbody>";
print "</table>";
?>
</body>
</html>



