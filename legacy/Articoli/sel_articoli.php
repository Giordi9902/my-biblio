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

$qry_articoli="Select * From Articoli Order By IdArticolo";
$articoli = $conn->query($qry_articoli);
print '<div class="datatable-wrapper">';
print '<table id="articoli-table" class="display">';
print '<thead>';
print "<tr>";
print "<th>";
print "Art.";
print "</th>";
print "<th>";
print "Titolo";
print "</th>";
print "<th>";
print "Parte";
print "</th>";
print "<th>";
print "Sezione";
print "</th>";
print "<th>";
print "Lingua";
print "</th>";
print "<th>";
print "Pag.";
print "</th>";
print "<th>";
print "Pagg.";
print "</th>";
print "<th>";
print "Operazioni";
print "</th>";
print "<th>";
print " ";
print "</th>";
print "</tr>";
print '</thead>';
$i=0;
print '<tbody>';
// Visualizzazione delle Biblioteche
while ($record=mysqli_fetch_array($articoli))
{
// Ricerca Lingua
$IdLingua=$record['IdLingua'];
$lingua=mysqli_query($conn,"Select * from tabellalingue where IdLingua=$IdLingua");
$language=mysqli_fetch_array($lingua);
print "<td>";
print "<a href=articolo.php?IdArticolo=".$record['IdArticolo'].">".$record[IdArticolo]."</a>";
print "</td>";
print "<td>";
print $record['Titolo'];
print "</td>";
print "<td>";
print $record['Parte'];
print "</td>";
print "<td>";
$Sezione=$record['IdSezione'];
$qry_sezione=mysqli_query($conn,"Select IdSezione, Sezione from Sezione where IdSezione=$Sezione");
$Sezione=mysqli_fetch_array($qry_sezione);
print $Sezione['Sezione'];
print "</td>";
print "<td>";
print $language['Cod_Lingua'];
print "</td>";
print "<td>";
print $record['Pagina'];
print "</td>";
print "<td>";
print $record['Pagine'];
print "</td>";
print "<td>";
print "<a href=mod_articolo.php?IdArticolo=".$record['IdArticolo'].">"."Modifica</a>";
print "</td>";
print "<td>";
print "<a href=del_articolo.php?IdArticolo=".$record['IdArticolo'].">"."Elimina</a>";
print "</td>";
print "</tr>";
}
print '</tbody>';
print "</table>";
?>
