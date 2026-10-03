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
<?php
include("dbconnect_biblio.php");
$IdArticolo=$_GET["IdArticolo"];
$IdTestata=$_GET["IdTestata"];
 if (!isset($IdArticolo))
{
print    "IdArticolo non definito";
}
else
{
$trova_articolo=mysqli_query("Select * From articoli where IdArticolo=$IdArticolo");
$articolo=mysqli_fetch_array($trova_articolo);
$IdRivista=$articolo["IdRivista"];
$trova_testata=mysqli_query("Select IdTestata,IdRivista from Rivista where IdRivista=$IdRivista");
$Testata=mysqli_fetch_array($trova_testata);
$IdTestata=$Testata["IdTestata"];
$IdDisciplina=$articolo["IdDisciplina"];
$IdLingua=$articolo["IdLingua"];
$IdSezione=$articolo["IdSezione"];
$numero=$articolo["Numero"];
$titolo=$articolo["Titolo"];
$pagina=$articolo["Pagina"];
$pagine=$articolo["Pagine"];
$parte=$articolo["Parte"];
}
?>
<table align="center" cellpadding=0 cellspacing=5>
<form action="change_articolo.php" method="post">
<tr>
<td>
<?php
print '<input type=hidden name=IdArticolo value='.$IdArticolo.">";
?>
</td>
</tr>
<tr>
<td class="campi_input" valign=top>
Titolo
</td>
 <td class="campi_input">
<?php
print '<textarea name="titolo" rows="3" cols="50">'.$titolo.'</textarea>';
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Testata
 </td>
 <td class="campi_input">
<?php
if (isset($IdTestata))
{
$Testata=mysqli_query("Select IdTestata,Titolo From testate Where IdTestata=$IdTestata") ;
$Testata=mysqli_fetch_array($Testata);
$testate=mysqli_query("Select IdTestata,Titolo,IdLingua From testate Where IdTestata!=$IdTestata");
$titolo=$Testata[Titolo];
print "<Select name=Testata>";
print "<option value=".$IdTestata." Selected>".$titolo;
}
else
{
$testate="Select IdTestata,Titolo From testate";
$testate=mysqli_query($testate);
print "<Select name=Testata>";
print "<option value=103"." Selected>"."Scegli la Testata";
}
while ($record=mysqli_fetch_array($testate))
{
print "<option value=".$record[IdTestata].">".$record[Titolo] ;
}
print "</select>";
?>
  </td>
  </tr>
  <tr>
 <td class="campi_input" valign=top>
Autori
 </td>
 <td class="campi_input">
<?php
include("dbconnect_biblio.php");
$query_autori=mysqli_query("Select IdAutore,Autore From Autori order by Autore");
print '<Select name="Autori[]" multiple size=5>';
while ($record=mysqli_fetch_array($query_autori))
{
print "<option value=".$record[IdAutore].">".$record[Autore] ;
}
print "</select>" ;
?>
 </td>
 </tr>
<tr>
<td class="campi_input">
Inv. Testata
</td>
 <td class="campi_input">
<?php
 print '<input type=text name="inventario" size="10" value='.$IdRivista.'>';
 ?>
 </td>
 </tr>
  <tr>
 <td class="campi_input">
 Numero
 </td>
 <td class="campi_input">
 <?php
 print '<input type=text name="numero" size="10" value='.$numero.'>';
 ?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
Sezione
 </td>
 <td class="campi_input">
<?php
include("dbconnect_biblio.php");
if (isset($IdSezione))
{
$query_sezione=mysqli_query("Select IdSezione, Sezione From Sezione where IdSezione=$IdSezione Order by Sezione") ;
$sezioni=mysqli_query("Select IdSezione,Sezione From Sezione where IdSezione!=$IdSezione Order by Sezione") ;
$sel_sezione=mysqli_fetch_array($query_sezione);
$Sezione=$sel_sezione[Sezione];
print "<Select name=Sezione>";
print "<option value=".$sel_sezione[IdSezione]." Selected>".$sel_sezione[Sezione] ;
}
else
{
print "<Select name=Sezione>";
print "<Print Option value=1255 Selected> Scegli una Sezione";
}
while ($record=mysqli_fetch_array($sezioni))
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
<?php
  print '<input type=text name="parte" size="10" maxlength="5" value='.$parte.'>';
  ?>
  </td>
  </tr>
<tr>
 <td class="campi_input">
Disciplina
 </td>
 <td class="campi_input">
<?php
 if (isset($IdDisciplina))
{
$query_Disciplina=mysqli_query("Select IdDisciplina, Disciplina From Disciplina where IdDisciplina=$IdDisciplina Order by Disciplina") ;
$discipline=mysqli_query("Select IdDisciplina, Disciplina From Disciplina where IdDisciplina!=$IdDisciplina Order by Disciplina") ;
$sel_Disciplina=mysqli_fetch_array($query_Disciplina);
$Disciplina=$sel_Disciplina[Disciplina];
print "<Select name=Disciplina>";
print "<option value=".$sel_Disciplina[IdDisciplina]." Selected>".$sel_Disciplina[Disciplina] ;
}
else
{
print "<Select name=Disciplina>";
print "<Print Option value=9999 Selected> Scegli una Disciplina";
}
while ($record=mysqli_fetch_array($discipline))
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
if (isset($IdLingua))
{
$query_lingua=mysqli_query("Select IdLingua,Lingua From tabellalingue Where IdLingua=$IdLingua Order By Lingua");
$lingue=mysqli_query("Select IdLingua,Lingua From tabellalingue Where IdLingua!=$IdLingua Order By Lingua");
$sel_lingua=mysqli_fetch_array($query_lingua);
$lingua=$sel_lingua[Lingua];
print "<Select name=lingua>";
print "<option value=".$IdLingua." Selected>". $lingua ;
}
else
{
print "<Select name=lingua>";
print "<Print Option value=9999 Selected> Scegli una lingua";
}
while ($record=mysqli_fetch_array($lingue))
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
<?php
 print '<input type=text name="pagina" size="10" value='.$pagina.'>';
 ?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Pagine
 </td>
 <td>
 <?php
 print '<input type=text name="pagine" size="10" value='.$pagine.'>';
 ?>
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
 <td class="campi_input"><input type="submit" name="Modifica" value="Modifica">
 <input type="reset" name="Cancella" value="Cancella">
 </td>
 </tr>
 </form>
 </table>  

