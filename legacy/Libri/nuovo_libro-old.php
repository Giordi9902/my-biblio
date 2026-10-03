<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Nuovo Libro</title>
<link href="/style/StileBiblios.css" rel="stylesheet" type="text/css">
</head>
<body>
<?php

$action="/Libri/add_libro.php";
print "<form action=\"$action\" method=\"post\">";
?>
<table>
    <tr>
      <td class="campi_input">Titolo</td>
      <td class="campi_input"> <textarea name="titolo" cols="80"></textarea> </td>
      <td class="campi_input">  </td>
    </tr>
<tr>
 <td class="campi_input" valign="top">
Autori
 </td>
 <td class="campi_input">
<?php
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$sql="Select IdAutore,Autore From Autori order by Autore";
$query_autori=$conn->query($sql);
print '<Select name="Autori[]" multiple size=5>';
while ($record=$query_autori->fetch_assoc())
{
print "<option value=".$record[IdAutore].">".$record[Autore] ;
}
print "</select>" ;
?>
 </td>
 </tr>
 <tr>
<td class="campi_input"> Editore </td>
<td class="campi_input">
<?php
$sqlEditori="Select IdEditore,Editore From Editori Order By Editore";
$Editori=$conn->query($sqlEditori);
print "<select name=\"editore\">";
while ($record=$Editori->fetch_assoc())
{
print "<option value=".$record[IdEditore].">".$record[Editore]."</option>" ;
}
print "</select>";
?>
</td>
<td class="campi_input">  </td>
</tr>
?>
    <tr>
      <td class="campi_input"> Volume </td>
      <td class="campi_input"> <input type="text" name="volume" size=10> </td>
      <td class="campi_input"> Tomo </td>
      <td class="campi_input"> <input type="text" name="tomo" size=10> </td>
      <td class="campi_input">  </td>
    </tr>
    <tr>
<?php
//include 'dbconnect_biblio.php';
$sqlCollana="Select IdCollana,Collana From Collana Order By Collana";
$Collana=$conn->query($sqlCollana); 
print '<td class="campi_input"> Collana </td>';
print '<td class="campi_input">';
print "<Select name=Collana>" ;
print "<option value=-1 Selected>"."Scegli la Collana</option>";
while ($record=$Collana->fetch_assoc())
{
print "<option value=".$record[IdCollana].">".$record[Collana] ;
}
print "</select>";
?>
</td>
      <td class="campi_input"> Numero Collana </td>
      <td class="campi_input"> <input type="text" name="numero_Collana" size=10 value=0>  </td>
      <td class="campi_input">  </td>
    </tr>
    <tr>
      <td class="campi_input"> Anno Edizione </td>
      <td class="campi_input"> <input type="text" name="anno_edizione" size=10> </td>
      <td class="campi_input"> Edizione N. </td>
      <td class="campi_input"> <input type="text" name="numero_edizione" size=10> </td>
      <td class="campi_input">  </td>
    </tr>
    <tr>
      <td class="campi_input"> Prezzo </td>
      <td class="campi_input"> <input type="text" name="prezzo" size=10> </td>
      <td class="campi_input"> Valuta </td>
      <td class="campi_input">
<?php
$sqlvaluta="Select IdValuta,Valuta From Valute";
$queryvaluta=$conn->query($sqlvaluta);
print "<Select name=\"valuta\">";
print "<option value="." 207 "."Selected>"."Scegli la valuta"."</option>";
while ($record=$queryvaluta->fetch_assoc())
{
print "<option value=".$record[IdValuta].">".$record[Valuta]."</option>" ;
}
print "</select>" ;
?>
</td>
 <td class="campi_input">  </td>
    </tr>
    <tr>
      <td class="campi_input">ISBN 13</td>
      <td class="campi_input"><input type="text" name="isbn13" size=20></td>
      <td class="campi_input">ISBN 10</td>
      <td class="campi_input"><input type="text" name="isbn10" size=20></td>
      <td class="campi_input">CL</td>
      <td class="campi_input"><input type="text" name="cl" size=20></td>
    </tr>
<!--    
    <tr>
      <td class="campi_input"> Prestato </td>
      <td class="campi_input"> Si<input type="radio" name="prestato" value=true> NO<input type="radio" name="prestato" value=false></td>
      <td class="campi_input">  </td>
    </tr>
    -->
    <tr>
      <td class="campi_input"> Lingua </td>
<td class="campi_input">
      <?php
$sqllingua="Select IdLingua,Lingua from Lingue";
$query_lingua=$conn->query($sqllingua);
print "<Select name=lingua>";
while ($record=$query_lingua->fetch_assoc())
{
print "<option value=".$record[IdLingua].">".$record[Lingua]."</option>" ;
}
print "</select>" ;
 ?>
 </td>
      <td class="campi_input">  </td>
    </tr>
    <tr>
      <td class="campi_input"> Disciplina </td>
      <td class="campi_input">
      <?php
$sqlDisciplina="Select IdDisciplina,Disciplina from Disciplina order by Disciplina";
$queryDisciplina=$conn->query($sqlDisciplina) ;
print "<Select name=Disciplina[] multiple size=3>";
while ($record=$queryDisciplina->fetch_assoc())
{
print "<option value=".$record[IdDisciplina].">".$record[Disciplina]."</option>" ;
}
print "</select>" ;
 ?>
 </td>
      <td class="campi_input">  </td>
    </tr>
    <tr>
      <td class="campi_input"> Posizione </td>
      <td class="campi_input">
      <?php
 $sqllocazione="Select IdLocazione,Locazione from locazioni";
 $querylocazione=$conn->query($sqllocazione) ;
print "<Select name=locazione>";
while ($record=$querylocazione->fetch_assoc())
{
print "<option value=".$record[IdLocazione].">".$record[Locazione]."</option>" ;
}
print "</select>" ;
 ?>
 </td>
</tr>
<!--    
    <tr halign="top">
      <td class="campi_input"> Citta' edizione </td>
      <td class="campi_input" align="top">
-->      
<?php
/*
$sqlcity="Select IdCity,City from tabella_city Order BY City" ;
$querycity=$conn->query( $sqlcity);
print "<Select name=city_edizione>";
while ($record=$querycity->fetch_assoc())
{
print "<option value=".$record[IdCity].">".$record[City]."</option>" ;
}
print "</select>" ;
*/
?>
<!--  </td>
     </tr>
-->     
    <tr>
      <td class="campi_input"> Pagine </td>
      <td class="campi_input"> <input type="text" name="pagine" size=10> </td>
      <td class="campi_input"> Pagine introduttive </td>
      <td class="campi_input"> <input type="text" name="pag_intro" size=10> </td>
      <td class="campi_input">  </td>
    </tr>
   <tr>
      <td class="campi_input"> Stato Conservativo</td>
      <td class="campi_input">
      <?php
$sqlstato="Select IdStato,Stato from statoconservativo order by stato" ;
 $querystato=$conn->query($sqlstato);
print "<Select name=statoconservativo>";
while ($record=$querystato->fetch_assoc())
{
print "<option value=".$record[IdStato].">".$record[Stato]."</option>" ;
}
print "</select>" ;
 ?>
 </td>
      <td class="campi_input">  </td>
     </tr>

<tr>
      <td class="campi_input"> Biblioteca</td>
      <td class="campi_input">
<?php
 $sqlbiblioteca="Select IdBiblioteca,Sala, Responsabile from Biblioteche order by IdBiblioteca" ;
 $querybiblioteca=$conn->query($sqlbiblioteca);
 print "<Select name=biblioteca>";
 print "<option value=0 Selected>"."Scegli la Biblioteca</option>";
if($querybiblioteca->num_rows>0)
{
while ($record=$querybiblioteca->fetch_assoc())
{
print "<option value=".$record[IdBiblioteca].">".$record[Sala]."-".$record[Responsabile]."</option>" ;
}
print "</select>" ;
}
?>
 </td>
 </tr>
 <tr>
 <td class="campi_input"></td>
        <td class="campi_input"> 
            <input type="submit" name="Inserisci" value="Inserisci">
            <input type="reset" name="Cancella" value="Cancella"> 
        </td>
</tr>
</table>
</form>
</body>
