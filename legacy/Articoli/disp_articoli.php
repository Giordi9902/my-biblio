<?php
$Sezione=$_GET['IdSezione'];
include("dbconnect.php");
$db=mysqli_connect( $dbhost, $dbuser , $dbpassword );
$dbname="Costituzione";
$tabella="costituzione";
mysqli_select_db($dbname,$db);
$result=mysqli_query("select * from $tabella where IdSezione=$Sezione") or die ("Impossibile trovare la tabella");
$tratto='"immagini\puntino_blu1x1.gif"';
echo "<table width=50% border=0>";
echo "<tr>";
echo "<td class=principale><b>Articoli</b></td>";
echo "</tr>";
echo "<tr>";
echo "<td><img src=$tratto width=150 height=1></td>";
echo "</tr>";
echo "<tr>";
echo "<td class=secondario>";
while ($riga=mysqli_fetch_array($result))
{
$idArticolo=$riga["IdArticolo"];
//$Articolo=$riga["Articolo"];
echo '<tr>';
echo "<td class=secondario>";
echo '<a  href=Articolo.php?IdArticolo='.$idArticolo.'>'.'Art. '.$idArticolo.'</a>';
echo "</td>";
echo '</tr>';
}
echo "</td>";
echo "</tr>";
echo "</table>"
?>
<!-- Pagina HTML realizzata con WEB-edIT 1.0 - Web editor in lingua italiana -->
<!--Ultima versione del:18/04/2004 13.06.49 -->
