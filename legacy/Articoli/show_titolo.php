<?php
$parte=$_GET['IdParte'];
include("dbconnect.php");
$db=mysqli_connect( $dbhost, $dbuser , $dbpassword ); 
$dbname="Costituzione";
$tabella="Titoli";
$principale="principale";
$secondario="secondario";
$bgcolor="#8FA1B3";
$tab_categorie="Categorie";
mysqli_select_db($dbname,$db);
$tratto='"immagini\puntino_blu1x1.gif"';
$stile="border-top: solid 1pt c0af40; font-size:2px";
echo "<table WIDTH=100% bgcolor=$bgcolor cellpadding=1 cellspacing=2 BORDER=0>";
echo "<tr>";
echo "<td class=$principale>";
echo "<b>Links</b></td>";
echo "<td class=$principale></td>";
echo "</tr>";
echo "<tr>";
echo "<td class=$principale><img src=$tratto width=120 height=1></td>";
echo "</tr>";
$cat=mysqli_query("SELECT categoria FROM $tab_categorie where categoria !='Mappe'order by categoria");
 while ($categoria=mysqli_fetch_array($cat)) 
 {
  $array_categoria[]=$categoria["categoria"];
  }
foreach($array_categoria as $chiave=>$val) 
{

	 $conta_link=mysqli_query("Select count(*) as Conta FROM $tabella WHERE Categoria like '$val'");
     $dati_link=mysqli_query("SELECT * FROM $tabella WHERE Categoria like '$val' order by descrizione");
	 $conta=mysqli_fetch_array($conta_link);
		 if ($conta[0]>0)
	 {
	 echo "<tr>";
				echo "<td class=$secondario><b>".$val."</td></b>";
				echo "<td class=$secondario>"."</td>";
		echo "</tr>";
     while ($link=mysqli_fetch_array($dati_link)) 
	 {
         $descrizione=$link["Descrizione"];
         $url=$link["Link"];
		 //$titolo=$link["Titolo"];
		 echo "<tr>";
		 //Associazione Docenti Europei per lo Sviluppo delle TEcnologie Didattiche
				echo "<td class=$secondario><a href=".$url.">".$descrizione. "</a></td>";
				
		echo "</tr>";
   }
	}
}
echo "</table>";
?>
<!-- Pagina HTML realizzata con WEB-edIT 1.0 - Web editor in lingua italiana -->
<!--Ultima versione del:18/04/2004 13.13.27 -->
