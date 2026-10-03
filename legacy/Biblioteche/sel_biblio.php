<?
$biblio = mysqli_query("Select * From Biblioteche");
print '<table width=100% align=center cellpadding=0 cellspacing=0>';
print "<tr>";
print "<td>";
print "Biblioteca";
print "</td>";
print "<td>";
print "Building";
print "</td>";
print "<td>";
print "Piano";
print "</td>";
print "<td>";
print "Sala";
print "</td>";
print "<td>";
print "Responsabile";
print "</td>";
print "<td>";
print "Telefono";
print "</td>";
print "<td>";
print "e_mail";
print "</td>";
print "<td>";
print "url";
print "</td>";
print "</tr>";
print "<tr>";
$i=0;
// Visualizzazione delle Biblioteche
while ($record=mysqli_fetch_array($biblio))
{
	if ($i==0)
			{
			$colore="#d3e8ff";
			$i=1;
		}
		else
		{
			$i=0;
			$colore="#FFFFFF";
		}
print "<td bgcolor=$colore>";
print $record[IdBiblioteca];
print "</td>";
print "<td bgcolor=$colore>";
print $record[Building];
print "</td>";
print "<td bgcolor=$colore>";
print $record[Piano];
print "</td>";
print "<td bgcolor=$colore>";
print $record[Sala];
print "</td>";
print "<td bgcolor=$colore>";
print $record[Responsabile];
print "</td>";
print "<td bgcolor=$colore>";
print $record[Telefono];
print "</td>";
print "<td bgcolor=$colore>";
print $record[e_mail];
print "</td>";
print "<td bgcolor=$colore>";
print $record[url];
print "</td>";
print "</tr>";
}

print "</table>";
?>
