<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Form nuovo libro</title>
<link href="/style/StileBiblios.css" rel="stylesheet" type="text/css">
    <style>
    
    </style>
</head>
<?php
$action="/Libri/add_libro.php";
print "<form action=\"$action\" method=\"post\">";
?>
<body>
<div class="container">
  <form action="action_page.php">
    <div class="row">
      <div class="col-15">
        <label for="ftitolo">Titolo</label>
      </div>
      <div class="col-75">
        <input type="text" id="ftitolo" name="titolo" placeholder="Titolo..">
      </div>
    </div>
    <div class="row">
      <div class="col-15">
        <label for="lautori">Autori</label>
      </div>
      <div class="col-75">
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
    <!--    <input type="text" id="lautori" name="Autori" placeholder="Autori.."> -->
      </div>
    </div>
    <div class="row">
      <div class="col-15">
        <label for="country">Editore</label>
      </div>
      <div class="col-75">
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
      </div>
    </div>
    <div class="row">
      <div class="col-15">
        <label for="volume">Volume</label>
      </div>
      <div class="col-15">
      <input type="text" name="volume" placeholder="Volume...">
      </div>
      <div class="col-15">
      <label for="tomo">Tomo</label>
      </div>
      <div class="col-15">
      <input type="text" name="tomo" placeholder="Tomo...">
      </div>      
    </div>
    <div class="row">
 <div class="col-15">
        <label for="Collana">Collana</label>
      </div>
      <div class="col-50">
       <?php
//include 'dbconnect_biblio.php';
$sqlCollana="Select IdCollana,Collana From Collana Order By Collana";
$Collana=$conn->query($sqlCollana); 
print "<Select name=Collana>" ;
print "<option value=-1 Selected>"."Scegli la Collana</option>";
while ($record=$Collana->fetch_assoc())
{
print "<option value=".$record[IdCollana].">".$record[Collana] ;
}
print "</select>";
?>   
      </div>
 <div class="col-10">
        <label for="numeroCollana">Numero Collana</label>
      </div>
 <div class="col-15">
      <input type="text" name="numero_Collana" value="0" placeholder="Numero Collana...">
      </div>
</div>
    <div class="row">
<div class="col-15">
        <label for="anno_edizione">Anno Edizione</label>
      </div>
 <div class="col-15">
      <input type="text" name="anno_edizione" value="0" placeholder="Anno Edizione...">
      </div>
<div class="col-15">
        <label for="numero_edizione">Numero Edizione</label>
      </div>
 <div class="col-15">
      <input type="text" name="numero_edizione" value="0" placeholder="Numero Edizione...">
      </div>
 </div>      

    <div class="row">
<div class="col-15">
        <label for="prezzo">Prezzo</label>
      </div>
 <div class="col-15">
      <input type="text" name="prezzo" value="0" placeholder="Prezzo...">
      </div>
<div class="col-15">
        <label for="valuta">Valuta</label>
      </div> 
<div class="col-15">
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
</div>
</div>
 <div class="row">
<div class="col-15">
        <label for="isbn">ISBN13</label>
      </div>
 <div class="col-15">
      <input type="text" name="isbn13" placeholder="ISBN13 ...">
      </div>
<div class="col-15">
        <label for="isbn10">ISBN10</label>
      </div>
 <div class="col-15">
      <input type="text" name="isbn10" placeholder="ISBN10...">
      </div>
<div class="col-15">
        <label for="cl">CL</label>
      </div>

      <div class="col-15">
      <input type="text" name="cl" placeholder="CL...">
      </div>
</div>   
 <div class="row">
<div class="col-15">
        <label for="lingua">Lingua</label>
      </div>
 <div class="col-15">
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
      </div>
 <div class="col-15">
        <label for="Disciplina">Disciplina</label>
      </div>
 <div class="col-25">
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
 </div>
</div>
<div class="row">
 <div class="col-15">
        <label for="posizione">Posizione</label>
      </div>
 <div class="col-25">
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
 </div>
</div>
 <div class="row">
<div class="col-15">
        <label for="pagine">Pagine</label>
      </div>
 <div class="col-15">
      <input type="text" name="pagine" placeholder="Pagine ...">
      </div>
<div class="col-15">
        <label for="pag_intro">Pagine Introduttive</label>
      </div>
 <div class="col-15">
      <input type="text" name="pag_intro" placeholder="Pagine introduttive...">
      </div>
</div>
 <div class="row">
<div class="col-15">
        <label for="statoconservativo">Stato conservativo</label>
      </div>
 <div class="col-15">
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
 </div>
<div class="col-15">
        <label for="biblioteca">Biblioteca</label>
      </div>
  <div class="col-15">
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
 </div> 
</div>
<div class="row">
<div class="col-15">
        <label for="submit"> -----  </label>
      </div>
 <div class="col-15">
      <input type="submit" name="Inserisci" value="Submit">
    </div>
     <div class="col-15">
      <input type="reset" name="Cancella" value="Reset">
    </div>
</div>   
  </form>
</div>
</html>
