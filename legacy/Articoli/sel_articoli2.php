<?php
include "/funzioni/funzioni.php";
include "/script/dbconnect_biblio.php";
$IdAutore=$_GET["IdAutore"];
$IdRivista=$_GET["IdRivista"];
$IdTestata=$_GET["IdTestata"];
if (isset($IdAutore))
{
$aut=mysqli_query("Select * from AutoriArticoli where IdAutore=$IdAutore");
$IdArt="(";
while ($record=mysqli_fetch_array($aut))
{
$IdArt=$IdArt.$record[IdArticolo].",";
}
$IdArt=substr_replace($IdArt,"",strlen($IdArt)-1,strlen($IdArt));
$IdArt=$IdArt.")";
//print righe_selezionate($aut_articoli);
$articoli=mysqli_query("Select * from articoli Where IdArticolo in $IdArt Order By  Titolo, Parte,Pagina");
}
else
{
$articoli=mysqli_query("Select * from articoli Where IdRivista=$IdRivista Order By Pagina, Titolo, Parte");
}
print '<table width=100% align=center cellpadding=0 cellspacing=0>';
print "<tr>";
print "<td width=6%>";
print "Art.";
print "</td>";
print "<td>";
print "Titolo";
print "</td>";
print "<td align=center>";
print "Parte";
print "</td>";
print "<td align=center>";
print "Sezione";
print "</td>";
print "<td align=center>";
print "Lingua";
print "</td>";
print "<td align=center>";
print "Pag.";
print "</td>";
print "<td align=center>";
print "Pagg.";
print "</td>";
print "<td align=center>";
print "Operazioni";
print "</td>";
print "<td align=center>";
print " ";
print "</td>";
print "</tr>";
$i=0;
// Visualizzazione delle Biblioteche
while ($record=mysqli_fetch_array($articoli))
{
	if ($i==0)
			{
			$bgcolor="#eeeee4";
			$i=1;
		}
		else
		{
			$i=0;
			$bgcolor="#ffffff";
		}
// Ricerca Lingua
$IdLingua=$record[IdLingua];
$lingua=mysqli_query("Select * from tabellalingue where IdLingua=$IdLingua");
$language=mysqli_fetch_array($lingua);
print "<td bgcolor=$bgcolor>";
print "<a href=articolo.php?IdArticolo=".$record[IdArticolo].">".$record[IdArticolo]."</a>";
print "</td>";
print "<td bgcolor=$bgcolor>";
print $record[Titolo];
print "</td>";
print "<td bgcolor=$bgcolor align=center>";
print $record[Parte];
print "</td>";
print "<td bgcolor=$bgcolor align=center>";
$Sezione=$record[IdSezione];
$qry_sezione=mysqli_query("Select IdSezione, Sezione from Sezione where IdSezione=$Sezione");
$Sezione=mysqli_fetch_array($qry_sezione);
print $Sezione[Sezione];
print "</td>";
print "<td bgcolor=$bgcolor align=center>";
print $language[Cod_Lingua];
print "</td>";
print "<td bgcolor=$bgcolor align=center>";
print $record[Pagina];
print "</td>";
print "<td bgcolor=$bgcolor align=center>";
print $record[Pagine];
print "</td>";
print "<td bgcolor=$bgcolor align=center>";
print "<a href=mod_articolo.php?IdArticolo=".$record[IdArticolo].">"."Modifica</a>";
print "</td>";
print "<td bgcolor=$bgcolor align=center>";
print "<a href=del_articolo.php?IdArticolo=".$record[IdArticolo].">"."Elimina</a>";
print "</td>";
print "</tr>";
}
print "</table>";
?>
