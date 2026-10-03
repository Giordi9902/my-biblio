<style type="text/css">
.campi_input
{
	color: #6B7BBF 
	font-style: normal 
	font-size: 10 
	font-weight: bold 
	font-family: arial, helvetica, sans-serif 
}
</style>
<table align="center" cellpadding=0 cellspacing=5>
<form action="add_rivista.php" method="post">
<td class="campi_input">
Inventario
</td>
 <td class="campi_input">  
 <input type=text name="Inventario" size="10">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Testata  
 </td>  
 <td class="campi_input">  
<?
include("dbconnect_biblio.php") ;
$query_testata="Select IdTestata,Titolo, IdEditore From testate Where IdTestata='$IdTestata'" ;
$testate=mysqli_query("Select IdTestata,Titolo,IdEditore,IdLingua From testate Where IdTestata!='$IdTestata'");
$Testata=mysqli_query($query_testata);
$Testata=mysqli_fetch_array($Testata); 
$titolo=$Testata[Titolo];
$IdEditore=$Testata[IdEditore] ;
print "<Select name=Testata>"; 
print "<option value=".$IdTestata." Selected>".$titolo;
while ($record=mysqli_fetch_array($testate))
{
print "<option value=".$record[IdTestata].">".$record[Titolo] ;
}
print "</select>";
?>
  </td>  
  </tr>  
  <tr>  
  <td class="campi_input">  
  Editore  
  </td>  
  <td class="campi_input">
<?
include("dbconnect_biblio.php");
$query_editore=mysqli_query("Select IdEditore,Editore From Editori where IdEditore='$IdEditore'") ;
$Editori=mysqli_query("Select IdEditore,Editore From Editori where IdEditore!='$IdEditore'") ;
$sel_editore=mysqli_fetch_array($query_editore) ;
$Ideditore=$sel_editore[IdEditore] ;
$editore=$sel_editore[Editore] ;
print "<Select name=editore>" ;
print "<option value=".$IdEditore." Selected>".$editore ;
while ($record=mysqli_fetch_array($Editori))
{
print "<option value=".$record[IdEditore].">".$record[Editore] ;
}
print "</select>"; 
?>
 </td>  
  </tr>  
  <tr>  
 <td class="campi_input">  
 Numero  
 </td>  
 <td class="campi_input">  
 <input type=text name="numero" size="10">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Mese  
 </td>  
 <td class="campi_input">    
 <input type=text name="mese" size="20">  
 </td>  
 </tr>  
  <tr>  
  <td class="campi_input">  
  Anno  
 </td>  
 <td>  
  <input type=text name="anno" size="10" maxlength="5">  
  </td>  
  </tr>  
  <tr>  
  <td class="campi_input">  
  Tomo  
  </td>  
  <td>  
  <input type=text name="tomo" size="10">  
  </td>  
  </tr> 
 <tr>
 <td class="campi_input">
 Volume
 </td>
 <td>
 <input type=text name="volume" size="10">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Pagine
 </td>
 <td>
 <input type=text name="pagine" size="10">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Prezzo
 </td>
 <td class="campi_input">
 <input type=text name="prezzo" size="10">
 </td>
 </tr>
<tr>
 <td class="campi_input">
 Valuta
 </td>
 <td class="campi_input">  
<? 
include("dbconnect_biblio.php");
$query_valuta=mysqli_query("Select IdValuta,Valuta From Valute");
print "<Select name=valuta>";
while ($record=mysqli_fetch_array($query_valuta))
{
print "<option value=".$record[IdValuta].">".$record[Valuta] ;
}
print "</select>" ;
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Posizione
 </td>
 <td class="campi_input">
 <input type=text name="posizione">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Lingua
 </td>
 <td class="campi_input"> 
<? 
 $query_lingua=mysqli_query("Select IdLingua,Lingua from tabellalingue") ;
print "<Select name=lingua>";
while ($record=mysqli_fetch_array($query_lingua))
{
print "<option value=".$record[IdLingua].">".$record[Lingua] ;
}
print "</select>" ;
 ?>
</td>
 </tr>
 <tr>
 <td class="campi_input">
 Copie
 </td>
 <td class="campi_input">
 <input type=text name="copie">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Abbonamento
 </td>
 <td class="campi_input">
 <input type=text name="abbonamento">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Duplicato
 </td>
 <td class="campi_input">
 <input type=text name="duplicato">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Smarrito
 </td>
 <td class="campi_input">
 <input type=text name="smarrito">
 </td>
 </tr>
  <tr>
 <td class="campi_input">
  </td>
 <td class="campi_input"><input type="submit" name="Inserisci" value="Inserisci">
 <input type="reset" name="Cancella" value="Cancella">
 </td>
 </tr>
 </form>
 </table>  

