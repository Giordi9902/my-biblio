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
$qry_libri="Select * From Biblios where idBiblioteca=$IdBiblioteca Order By IdLibroKey,IdEditore, Volume ASC, Tomo ASC";
$libri = $conn->query($qry_libri);
}
else
{
$qry_libri="Select * From Biblios Order By IdLibroKey,IdEditore, Titolo, Volume ASC, Tomo ASC";
$libri=$conn->query($qry_libri);
}
print '<div class="datatable-wrapper">';
print '<table id="libri-table" class="display">';
print '<thead>';
print "<tr>";
print "<th>";
print "IdLibro";
print "</th>";
print "<th>";
print "Titolo";
print "</th>";
print "<th>";
print "Vol.";
print "</th>";
print "<th>";
print "Tomo";
print "</th>";
print "<th>";
print "Ed.";
print "</th>";
print "<th>";
print "Pubbl.";
print "</th>";
print "<th>";
print "Editore";
print "</th>";
print "<th>";
print "Citta'";
print "</th>";
print "<th>";
print "Prezzo";
print "</th>";
print "<th>";
print "Valuta";
print "</th>";
print "<th>";
print "Lingua";
print "</th>";
print "<th>";
print "Pagg.";
print "</th>";
print "</tr>";
print '</thead>';
print '<tbody>';
while ($record=$libri->fetch_assoc())
{
// Ricerca Editore
$IdEditore=$record['IdEditore'];
$qry_editore="Select * from Editori where IdEditoreKey='$IdEditore'";
$reseditore=$conn->query($qry_editore);
$editore=$reseditore->fetch_assoc();
print "<tr>";
print "<td>";
print $record['IdLibroKey'];
print "</td>";
print "<td>";
print $record['Titolo'];
print "</td>";
print "<td>";
print $record['Volume'];
print "</td>";
print "<td>";
print $record['Tomo'];
print "</td>";
print "<td>";
print $record['Numero_Edizione'];
print "</td>";
print "<td>";
print $record['Anno_Edizione'];
print "</td>";
print "<td>";
print $editore['Editore'];
print "</td>";
print "<td>";
$IdCityEdizione=$record['IdCityEdizione'];
$city=city_edizione($IdCityEdizione, $conn);
print $city;
print "</td>";
print "<td>";
print $record['Prezzo'];
print "</td>";
print "<td>";
$IdValuta=$record['IdValuta'];
print valuta($IdValuta,$conn);
print "</td>";
print "<td>";
$IdLingua=$record['IdLingua'];
print lingua($IdLingua, $conn);
print "</td>";
print "<td>";
print $record['Pagine'];
print "</td>";
print "</tr>";
}
print '</tbody>';
print "</table>";
print '</div>';
?>
