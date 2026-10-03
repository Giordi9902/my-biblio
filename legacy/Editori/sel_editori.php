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
if (isset($_GET["page"]))
$Page=$_GET["page"];
else
$Page=0;
define ("DEFAULT_NUM_RECS", 25);
$RecsPerPage=DEFAULT_NUM_RECS;
//include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
if($conn->connect_error) echo "Errore di connessione";
$sql_join_Editori_Indirizzi="Select Editori.Editore,Indirizzi_Editori.* from Editori Inner Join Indirizzi_Editori on Editori.IdEditoreKey=Indirizzi_Editori.IdEditoreKey";
$query_editore=$conn->query($sql_join_Editori_Indirizzi);
if($conn->connect_error) echo "Errore di connessione";
print '<div class="datatable-wrapper">';
print '<table id="editori-table" class="display">';
print '<thead>';
print "<tr>";
print "<th>";
print "Editore";
print "</th>";
print "<th>";
print "Via";
print "</th>";
print "<th>";
print "Numero";
print "</th>";
print "<th>";
print "Citta'";
print "</th>";
print "<th>";
print "Localita'";
print "</th>";
print "<th>";
print "CAP";
print "</th>";
print "<th>";
print "Telefono";
print "</th>";
print "<th>";
print "FAX";
print "</th>";
print "<th>";
print "Stato";
print "</th>";
print "<th>";
print "Paese";
print "</th>";
print "</tr>";
print "</thead>";
$i=0;
// Visualizzazione delle Biblioteche
while ($record=$query_editore->fetch_assoc())
{
print "<tr>";
print "<td>";
print $record["Editore"];
print "</td>";
print "<td>";
print $record["Via"];
print "</td>";
print "<td>";
print $record["Numero"];
print "</td>";
print "<td>";
print $record["IdCity"];
print "</td>";
print "<td>";
print $record["Localita"];
print "</td>";
print "<td>";
print $record["Cap"];
print "</td>";
print "<td>";
print $record["Telefono"];
print "</td>";
print "<td>";
print $record["Fax"];
print "</td>";
print "<td>";
print $record["IdStato"];
print "</td>";
print "<td>";
print $record["IdPaese"];
print "</td>";
print "</tr>";
}
print "</table>";
print "</div>";
?>
