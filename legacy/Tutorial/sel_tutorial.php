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
if (isset($IdBiblioteca))
{
$qry_tutorial="Select * From Biblios where idBiblioteca=$IdBiblioteca Order By IdLibroKey,IdEditore, Volume ASC, Tomo ASC";
$tutorial = $conn->query($qry_tutorial);
}
else
{
$qry_tutorial="Select * From Tutorial Order By IdTutorialKey,Titolo,Numero_Edizione Asc,Parte ASC";
$tutorial=$conn->query($qry_tutorial);
}
print '<div class="datatable-wrapper">';
print '<table id="tutorial-table" class="display">';
print '<thead>';
print "<tr>";
print "<th>";
print "IdTutorial";
print "</th>";
print "<th>";
print "Titolo";
print "</th>";
print "<th>";
print "Edizione";
print "</th>";
print "<th>";
print "Parte";
print "</th>";
print "<th>";
print "Lingua";
print "</th>";
print "<th>";
print "Pagine";
print "</th>";
print "</tr>";
print '</thead>';
print '<tbody>';
while ($record=$tutorial->fetch_assoc())
{
print "<tr>";
print "<td>";
print $record['IdTutorialKey'];
print "</td>";
print "<td>";
print $record['Titolo'];
print "</td>";
print "<td>";
print $record['Numero_Edizione'];
print "</td>";
print "<td>";
print $record['Parte'];
print "</td>";
print "<td>";
$IdLingua=$record['IdLingua'];
print lingua($IdLingua, $conn);
print "</td>";
print "<td>";
print $record['Numero_Pagine'];
print "</td>";
print "</tr>";
}
print '</tbody>';
print "</table>";
print '</div>';
?>
