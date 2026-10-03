<?
function data_oggi()
{
//$data_inserimento=date("Y-m-d");
return date("Y-m-d");
}
function tempo_ora()
{
return date("H:i:s");
}
// Ricerca Lingua
function lingua($IdLingua)
{// Ricerca Lingua
$lingua=mysqli_query("Select * from tabellalingue where IdLingua=$IdLingua");
$language=mysqli_fetch_array($lingua);
return $language[Cod_Lingua];
}
function editore($IdEditore)
{
$editore=mysqli_query("Select * from Editori where IdEditore=$IdEditore");
$editore=mysqli_fetch_array($editore);
return $editore[Editore];


}
function city_edizione($IdCityEdizione)
{
$city=mysqli_query("Select * from tabella_city where IdCity=$IdCityEdizione");
$city=mysqli_fetch_array($city);
return $city[City];
}
// Restituisce il numero d righe selezionate
function righe_selezionate($query)
{
return mysqli_num_rows($query);
}
// Crea lista Autori
function elenco_autori($query)
{
$lista_autori="";
while ($record=mysqli_fetch_array($query))
{
$Autori=mysqli_query("select * from Autori where IdAutore=$record[IdAutore]");
while ($rec_autori=mysqli_fetch_array($Autori))
{
$lista_autori=$lista_autori."<a href=sel_articoli.php?IdAutore=".$record[IdAutore].">";
$lista_autori=$lista_autori.$rec_autori[Autore].", ".$rec_autori[Nome].";";
}
}
return $lista_autori;
}
function visualizza_pagina($Page=1, $query, $RecsPerPage, $numTotalRecs)
 {
if($Page <= 1)
        {
          $Page = 1;
          $query = $query . " LIMIT 0, " . $RecsPerPage;
        }
      else
        {
	$query = $query . " LIMIT " . (($Page-1) * $RecsPerPage) . ", " .$RecsPerPage;
	}
		$result = $query;
		$nav="<table align=center>";
$numPages = ceil($numTotalRecs / $RecsPerPage);
// Can we have a link to the previous page?
      if($Page > 1)
        $nav .= "<td class=notizie><a href='$PHP_SELF?page=" . ($Page-1) . "'>&lt;&lt; Prev</a> |</td>";

      for($i = 1; $i < $numPages+1; $i++)
      {
        if($Page == $i)
        {
          // Bold the page and dont make it a link
          $nav .= "<td class=notizie> <b>$i</b> |</td>";
        }
        else
        {
          // Link the page
          $nav .= "<td class=notizie> <a href='$PHP_SELF?page=$i'>$i</a> |</td>";
        }
      }

      // Can we have a link to the next page?
      if($Page < $numPages)
        $nav .= "<td class=notizie> <a href='$PHP_SELF?page=" . ($Page+1) . "'>Next &gt;&gt;</a></td>";
$nav=$nav."</table>";
	print $nav;
	return($result);

}
function esiste_articolo($titolo,$IdRivista,$pagina)
{
$cerca_articolo=mysqli_query("Select Titolo, IdRivista, Pagina from articoli where (Titolo='$titolo') and (IdRivista=$IdRivista) and (Pagina=$pagina)");
if ((mysqli_num_rows($cerca_articolo)==0))
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
// Function Esiste_rivista
function esiste_rivista($Idtestata, $numero, $mese, $anno)
{
$cerca_rivista=mysqli_query("Select IdTestata, Numero, Mese, Anno from Rivista where (IdTestata='$IdTestata') and (Numero='$numero') and (Mese='$mese') and (Anno='$anno')");
if ((mysqli_num_rows($cerca_rivista)==0))
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
// Funzione Esiste_editore

function esiste_editore($editore)
{
$cerca_editore=mysqli_query("Select Editore from Editori where Editore='$editore'");
if ((mysqli_num_rows($cerca_editore)==0))
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}

function esiste_autore($autore, $nome)
{
$cerca_autore=mysqli_query("Select Autore, Nome from Autori where (Autore='$autore') and (Nome='$nome')");
if ((mysqli_num_rows($cerca_autore)==0))
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
function msg_goback($messaggio)
{
print '<table align=center bgcolor="#1EB3E5">
  <tbody>
    <tr>
      <td align=center>';
       print $messaggio;
       print '</td>
        </tr>
    <tr>
      <td align=center>';
       print "<a href=\"Javascript:history.back()\">Torna indietro</a>";
       print '</td>
        </tr>
  </tbody>
</table>';
}
function http_request($server, $port=80)
{ 
echo "Pagina http_request";
echo $server;
$data = "<pre>\n"; 
$query = "HEAD / HTTP/1.0"; 
$fp = fsockopen($server, $port); 
if ($fp)
{ 
fputs($fp, $query."\r\n\n"); 
while( ($str=fgets($fp)) != "\r\n" )
{
$data .= $str; 
echo $data;
}
fclose($fp); 
return $data."</pre>\n"; 
}
} 

?>
<!-- Pagina HTML realizzata con WEB-edIT 1.0 - Web editor in lingua italiana -->

<!--Ultima versione del:14/05/2004 19.04.38 -->
