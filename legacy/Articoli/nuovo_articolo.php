<style type="text/css">
.campi_input
{
	color: #000000
	font-style: normal
	font-size: 10
	font-weight: bold
	font-family: arial, helvetica, sans-serif
}
</style>
<table align="center" cellpadding=0 cellspacing=4>
<form action="add_articolo.php" method="post">
<tr>
 <td class="campi_input">
 Testata
 </td>
 <td class="campi_input">
<?php
$IdRivista=$_GET["IdRivista"];
if ($IdRivista<>NULL)
{
$Testata=mysqli_query("Select IdRivista, Numero, Mese, Anno from Rivista WHERE IdRivista=$IdRivista");
if (mysqli_num_rows($Testata)>0)
	 {
	$record=mysqli_fetch_array($Testata);
	$numero=$record["Numero"];
	$mese=$record["Mese"];
	$anno=$record["Anno"];
	 }
}
$IdTestata=$_GET["IdTestata"];
$IdEditore=$_GET["IdEditore"];
include("dbconnect_biblio.php");
if ($IdTestata<>NULL)
{
$Testata=mysqli_query("Select IdTestata,Titolo, IdEditore From testate Where IdTestata=$IdTestata") ;
$Testata=mysqli_fetch_array($Testata);
$testate=mysqli_query("Select IdTestata,Titolo,IdEditore,IdLingua From testate Where IdTestata!=$IdTestata");
$titolo=$Testata[Titolo];
$IdEditore=$Testata[IdEditore] ;
print $titolo;
//print "<Select name=Testata>";
//print "<option value=".$IdTestata." Selected>".$titolo;
}
else
{
$testate="Select IdTestata,Titolo, IdEditore From testate";
$testate=mysqli_query($testate);
print "<Select name=Testata>";
print "<option value=103"." Selected>"."Scegli la Testata";
while ($record=mysqli_fetch_array($testate))
{
print "<option value=".$record[IdTestata].">".$record[Titolo] ;
}
print "</select>";
}
?>
  </td>
  </tr>
  <tr>
  <td class="campi_input">
Editore
  </td>
  <td class="campi_input">
<?php
include("dbconnect_biblio.php");
if (isset($IdEditore))
{
$query_editore=mysqli_query("Select IdEditore,Editore From Editori where IdEditore=$IdEditore") ;
$Editori=mysqli_query("Select IdEditore,Editore From Editori where IdEditore!=$IdEditore") ;
$sel_editore=mysqli_fetch_array($query_editore) ;
$Ideditore=$sel_editore[IdEditore] ;
$editore=$sel_editore[Editore] ;
print $editore;
//print "<Select name=editore>" ;
//print "<option value=".$IdEditore." Selected>".$editore ;
}
else
{
print "<Select name=editore>" ;
$Editori=mysqli_query("Select IdEditore,Editore From Editori") ;
while ($record=mysqli_fetch_array($Editori))
{
print "<option value=".$record[IdEditore].">".$record[Editore] ;
}
print "</select>";
}
?>
 </td>
  </tr>
<tr>
<td class="campi_input">
Titolo
</td>
 <td class="campi_input">
 <input type=text name="titolo" size="80">
 </td>
 </tr>
<tr>
 <td class="campi_input" valign="top">
Autori
 </td>
 <td class="campi_input" valign="top">
<?php
// Selezione ed inserimento degli Autori
include("dbconnect_biblio.php");
$query_autori=mysqli_query("Select IdAutore,Autore,Nome From Autori order by Autore");
print '<Select name="Autori[]" multiple size=4>';
while ($record=mysqli_fetch_array($query_autori))
{
if ($record[Nome]!=null)
{
print "<option value=".$record[IdAutore].">".$record[Autore].",".$record[Nome];
}
else
{
//print "Manca il nome dell'autore";
print "<option value=".$record[IdAutore].">".$record[Autore] ;
}
}
print "</select>" ;
?>
</td>
<td class="campi_input" valign="top" align="left">
<img src="/Icone_Nuove/MorePeople.ico">
<a href="nuovo_autore.php">Nuovo Autore</a>
 </td>
 </tr>
<tr>
 <td class="campi_input">
<?php
 print '<input type="hidden" name="Inventario" size="10" value='.$IdRivista.'>';
 ?>
 </td>
 </tr>
  <tr>
 <td class="campi_input">
 Numero
 </td>  
 <td class="campi_input">
<?php
 print '<input type=text name="numero" size="6" value='.$numero.'>';
 ?>
 &nbsp;&nbsp; Mese &nbsp;&nbsp;
 <?php
 print '<input type=text name="mese" size="15" value='.$mese.'>';
 ?>
 </tr>
 <tr>
 <td class="campi_input">
Sezione
 </td>
 <td class="campi_input">
<?php
include "../script/dbconnect.php";
$query_sezione=mysqli_query("Select IdSezione, Sezione From Sezione Order By Sezione");
print "<Select name=Sezione>";
print "<option value=1255 Selected"."> Scegli la Sezione" ;
while ($record=mysqli_fetch_array($query_sezione))
{
print "<option value=".$record[IdSezione].">".$record[Sezione] ;
}
print "</select>" ;
?>
 </td>
 </tr>
   <tr>
  <td class="campi_input">
  Parte
 </td>
 <td>
  <input type=text name="parte" size="10" maxlength="5">
  </td>
  </tr>
<tr>
 <td class="campi_input">
Disciplina
 </td>
 <td class="campi_input">
<?php
include("dbconnect_biblio.php");
$query_Disciplina=mysqli_query("Select IdDisciplina,Disciplina From Disciplina");
print "<Select name=Disciplina>";
print "<option value=1255 Selected> Scegli la Disciplina" ;
while ($record=mysqli_fetch_array($query_Disciplina))
{
print "<option value=".$record[IdDisciplina].">".$record[Disciplina] ;
}
print "</select>" ;
?>
 </td>
 </tr>
  <tr>
 <td class="campi_input">
Lingua
 </td>
 <td class="campi_input">
<?php
include("dbconnect_biblio.php");
$query_lingua=mysqli_query("Select IdLingua,Lingua From tabellalingue");
print "<Select name=lingua>";
print "<option value=1255 Selected> Scegli la Lingua" ;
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
 Pagina
 </td>
 <td>
 <input type=text name="pagina" size="10">
 &nbsp;&nbsp; Pagine &nbsp;&nbsp;
  <input type=text name="pagine" size="10">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
Reperibile
 </td>
 <td class="campi_input">
 <input type=text name="reperibile" size="10">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Disponibile
 </td>
 <td class="campi_input">
 <input type=text name="disponibile">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Archiviato
 </td>
 <td class="campi_input"> 
<input type=text name="archiviato">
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

