<?php
$IdArticolo=$_GET["IdArticolo"];
$articoli = mysqli_query("Select * from articoli Where IdArticolo=$IdArticolo");
$autori_articoli=mysqli_query("Select * From AutoriArticoli where IdArticolo=$IdArticolo");
$lista_autori="";
while ($rec_aut_articoli=mysqli_fetch_array($autori_articoli))
{
$Autori=mysqli_query("select * from Autori where IdAutore=$rec_aut_articoli[IdAutore]");
while ($rec_autori=mysqli_fetch_array($Autori))
$lista_autori=$lista_autori.$rec_autori[Autore].',';
}
print '<table width=100% align=center cellpadding=0 cellspacing=0>';
$i=0;
// Visualizzazione delle Biblioteche

while ($record=mysqli_fetch_array($articoli))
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
// Ricerca Lingua
$IdLingua=$record[IdLingua];
$lingua=mysqli_query("Select * from tabellalingue where IdLingua=$IdLingua");
$language=mysqli_fetch_array($lingua);
print "<tr>";
print "<td>";
print "Autori: ".$lista_autori;
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Articolo:".$record[IdArticolo]."</a>";
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Numero:".$record[Numero];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Titolo:".$record[Titolo];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Parte:".$record[Parte];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Disciplina:".$record[Disciplina];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Lingua:".$language[Lingua];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Pagina:".$record[Pagina];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Pagine: ".$record[Numero_Pagine];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Reperibile:".$record[Reperibile];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Disponibile:".$record[Disponibile];
print "</td>";
print "</tr>";
print "<tr>";
print "<td bgcolor=$colore>";
print "Archiviato:".$language[Archiviato];
print "</td>";
print "</tr>";
}
print "</table>";
?>
