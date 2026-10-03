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
$conn=dbconnect();
if ($conn->connect_errno) {
    printf("Connect failed: %s\n", $conn->connect_error);
    exit();
}

// if (!defined("BASE_PATH")) define('BASE_PATH', isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : substr($_SERVER['PATH_TRANSLATED'],0, -1*strlen($_SERVER['SCRIPT_NAME'])));
// $_SERVER['DOCUMENT_ROOT']=BASE_PATH;
//$connect=$_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
//include $connect;
//include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
// $Page=$_GET["page"];
// define ("DEFAULT_NUM_RECS", 100);
// $RecsPerPage=DEFAULT_NUM_RECS;

/*
if ($conn->connect_error) {
    printf("Connect failed: %s\n", $conn->connect_error);
    exit();
}
*/
$qry_autori="Select IdAutoreKey,Autore, Cognome,Nome,DataInserimento FROM Autori Order By Autore ASC";
//print "Query Autori:".$qry_autori;
$autori = $conn->query($qry_autori);
if($conn->connect_error) echo "errore di connessione";

//else
//echo "Nessun errore di connessione";

//$numTotalRecs = $Autori->num_rows;
//echo "record=".$numTotalRecs;
//echo "<br>";
//$sql_risultato=visualizza_pagina($Page,$qry_autori,$RecsPerPage, $numTotalRecs);
//echo "risultato=".$sql_risultato;
//$risultato=$conn->query($qry_autori);
//echo "<br>";
//echo $risultato->num_rows;
print '<div class="datatable-wrapper">';
print '<table id="autori-table" class="display">';
print "<thead>";
print "<tr>";
print "<th class=\"cognome\">";
print "IdAutore";
print "</th>";
print "<th class=\"cognome\">";
print "Autore";
print "</th>";
print "<th class=\"cognome\">";
print "Cognome";
print "</th>";
print "<th class=\"cognome\">";
print "Nome";
print "</th>";
print "<th class=\"cognome\">";
print "Data Inserimento";
print "</th>";
print "</tr>";
print "</thead>";
print "<tbody>";

// Visualizzazione degli Autori
while ($record=$autori->fetch_assoc())
{
print "<tr>";
print "<td>";
print $record['IdAutoreKey'];
print "</td>";
print "<td>";
print $record['Autore'];
print "</td>";
print "<td>";
print $record['Cognome'];
print "</td>";
print "<td>";
print $record['Nome'];
print "</td>";
print "<td>";
print $record['DataInserimento'];
print "</td>";
print "</tr>";
}
print "</tbody>";
print "</table>";
print '</div>';
?>



