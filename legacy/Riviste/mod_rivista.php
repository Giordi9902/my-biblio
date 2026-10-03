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
<form action="change_rivista.php" method="post">
<?
include("dbconnect_biblio.php");
include("funzioni/funzioni.php");
$IdRivista=$_GET["IdRivista"];
$query_rivista="Select IdRivista,IdTestata,Inventario,IdEditore,Numero, Mese, Anno, Tomo, Volume, Pagine, Prezzo, Posizione, Formato, IdValuta, IdLingua,Copie, Abbonamento, Duplicato, Smarrito, DataInserimento, OraInserimento from Rivista where IdRivista='$IdRivista'";
$Testata=mysqli_query($query_rivista);
$Testata=mysqli_fetch_array($Testata);
$IdTestata=$Testata[IdTestata];
$query_testata="Select IdTestata,Titolo, IdEditore From testate Where IdTestata='$IdTestata'" ;
$testate=mysqli_query("Select IdTestata,Titolo,IdEditore,IdLingua From testate Where IdTestata!='$IdTestata'");
$Testata=mysqli_query($query_testata);
$Testata=mysqli_fetch_array($Testata);
$titolo=$Testata[Titolo];
$IdEditore=$Testata[IdEditore] ;
$editore=editore($IdEditore);
?>
<td class="campi_input">
Inventario
</td>
 <td class="campi_input">
 <?
print "<input type=text name=Inventario size=10 value=".$Testata[IdRivista].">";
?>
 </td>
 </tr>
 <tr>  
 <td class="campi_input">  
 Testata
 </td>
 <td class="campi_input">
<?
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
$Editori=mysqli_query("Select IdEditore,Editore From Editori where IdEditore!='$IdEditore'") ;
print "<Select name=Editore>" ;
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
 <?
print "<input type=text name=Numero size=10 value=".$Testata[Numero].">";
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Mese
 </td>
 <td class="campi_input">
<?
print "<input type=text name=Mese size=10 value=".$Testata[Mese].">";
?>
 </td>
 </tr>
  <tr>
  <td class="campi_input">
  Anno
 </td>
 <td>
  <?
print "<input type=text name=Anno size=10 value=".$Testata[Anno].">";
?>
  </td>
  </tr>
  <tr>
  <td class="campi_input">
  Tomo
  </td>
  <td>
  <?
print "<input type=text name=Tomo size=10 value=".$Testata[Tomo].">";
?>
  </td>
  </tr>
 <tr>
 <td class="campi_input">
 Volume
 </td>
 <td>
 <?
print "<input type=text name=Volume size=10 value=".$Testata[Volume].">";
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
  Pagine
 </td>
 <td>
<?
print "<input type=text name=Pagine size=10 value=".$Testata[Pagine].">";
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Prezzo
 </td>
 <td class="campi_input">
 <?
print "<input type=text name=Prezzo size=10 value=".$Testata[Prezzo].">";
?>
 </td>
 </tr>
<tr>
 <td class="campi_input">
 Valuta
 </td>
 <td class="campi_input">
<?
//include("dbconnect_biblio.php");
$IdValuta=$Testata[IdValuta];
$query_valuta=mysqli_query("Select IdValuta,Valuta From Valute where IdValuta=$IdValuta");
print "<Select name=Valuta>";
$Valuta=mysqli_fetch_array($query_valuta);
print "<option value=".$Valuta[IdValuta].">".$Valuta[Valuta];
$query_valuta=mysqli_query("Select IdValuta,Valuta From Valute where IdValuta!=$IdValuta");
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
 <?
print "<input type=text name=Posizione size=10 value=".$Testata[Posizione].">";
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Lingua
 </td>
 <td class="campi_input">
<?
$IdLingua=$Testata[IdLingua];
$query_lingua=mysqli_query("Select IdLingua,Lingua from tabellalingue where IdLingua!=$IdLingua") ;
print "<Select name=Lingua>";
print "<option value=".$IdLingua." Selected>".lingua($IdLingua);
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
 <?
print "<input type=text name=Copie size=10 value=".$Testata[Copie].">";
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Abbonamento
 </td>
 <td class="campi_input">
 <?
print "<input type=text name=Abbonamento size=10 value=".$Testata[Abbonamento].">";
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Duplicato
 </td>
 <td class="campi_input">
 <?
print "<input type=text name=Duplicato size=10 value=".$Testata[Duplicato].">";
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input">
 Smarrito
 </td>
 <td class="campi_input">
 <?
print "<input type=text name=Smarrito size=10 value=".$Testata[Smarrito].">";
?>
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

