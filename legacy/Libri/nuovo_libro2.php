<div class="container">
<?php
$conn=dbconnect();
$action="/Libri/add_libro.php";
print "<form action=\"$action\" method=\"post\">";
?>
    <div class="row">
      <div class="col-3">
        <label for="ftitolo">Titolo</label>
      </div>
      <div class="col-75">
        <input type="text" id="ftitolo" name="titolo" placeholder="Titolo..">
      </div>
    </div>
    <div class="row">
      <div class="col-5">
        <label for="fsubtitolo">Sottotitolo</label>
      </div>
      <div class="col-75">
        <input type="text" id="fsubtitolo" name="sottotitolo" placeholder="Sottotitolo..">
      </div>
    </div>
    <hr>
    <div class="row">
      <div class="col-3">
        <label for="autori">Autori</label>
      </div>
      <div class="col-75">
<!--label for="autori">Autori:</label -->
<input name='autori' id="autori" placeholder="Scrivi e seleziona autori esistenti o nuovi...">
<?php
/*$i=0;
$sql="Select IdAutoreKey,Autore From Autori order by Autore";
$query_autori=$conn->query($sql);
print "<Select name=Autori[] multiple size=5 title=\"Scegli autore\">";
while ($record=$query_autori->fetch_assoc())
{
print "<option value=".$record['IdAutoreKey'].">".$record['Autore'] ;
}
print "</select>" ;*/
?>
      </div>
    </div>
<hr>
    <div class="row">
      <div class="col-3">
        <label>Editore</label>
      </div>
      <div class="col-15">
<?php
$sqlEditori="Select IdEditoreKey,Editore From Editori Order By Editore";
$Editori=$conn->query($sqlEditori);
print "<select name=\"editore\" title=\"Scegli l'editore\">";
print "<option value=-1 Selected>"."Scegli editore</option>";
while ($record=$Editori->fetch_assoc())
{
print "<option value=".$record['IdEditoreKey'].">".$record['Editore']."</option>" ;
}
print "</select>";
?>
      </div>
      <div class="col-7">
        <label>Città Edizione</label>
      </div>
<div class="col-15">
<?php
$sqlCity="Select IdCity,City from City Order By City";
$City=$conn->query($sqlCity);
print "<select name=\"IdCityEdizione\" title=\"Scegli la città di pubblicazione\">";
print "<option value=-1 Selected>"."Scegli Città</option>";
while ($record=$City->fetch_assoc())
{
print "<option value=".$record['IdCity'].">".$record['City']."</option>" ;
}
print "</select>";
?>
      </div>
      <div class="col-7">
        <label for="anno_edizione">Anno Edizione</label>
      </div>
 <div class="col-7">
      <input type="text" name="anno_edizione" placeholder="Anno Edizione..." required>
      </div>
<div class="col-7">
        <label for="numero_edizione">Num. Edizione</label>
      </div>
 <div class="col-7">
      <input type="text" name="numero_edizione" placeholder="Numero Edizione..." required>
      </div>
<div class="col-7">
        <label for="ristampa">Num. Ristampa</label>
      </div>
 <div class="col-5">
      <input type="text" name="ristampa" placeholder="Ristampa...">
      </div>
<div class="col-3">
        <label for="data_ristampa">Del</label>
      </div>
 <div class="col-5">
      <input type="text" name="data_ristampa" placeholder="Anno...">
      </div>
 </div>
 <hr>
    <div class="row">
      <div class="col-3">
        <label for="volume">Volume</label>
      </div>
      <div class="col-3">
      <input type="text" name="volume" Value ="U" placeholder="Volume..." required>
      </div>
      <div class="col-3">
      <label for="tomo">Tomo</label>
      </div>
      <div class="col-3">
      <input type="text" name="tomo" placeholder="Tomo...">
      </div>
      <div class="col-3">
        <label for="pagine">Pagine</label>
      </div>
 <div class="col-5">
      <input type="text" name="pagine" placeholder="Pagine ...">
      </div>
<div class="col-8">
        <label for="pag_intro">Pag. Introduttive</label>
      </div>
 <div class="col-7">
      <input type="text" name="pag_intro" placeholder="Pagine introduttive...">
      </div>
      <div class="col-10">
        <label for="statoconservativo">Stato conservativo</label>
      </div>
 <div class="col-15">
<?php
$sqlstato="Select IdStatoKey,Stato from StatoConservativo order by Stato" ;
 $querystato=$conn->query($sqlstato);
print "<Select name=statoconservativo>";
while ($record=$querystato->fetch_assoc())
{
print "<option value=".$record['IdStatoKey'].">".$record['Stato']."</option>" ;
}
print "</select>" ;
 ?>
 </div>
 <div class="col-10">
        <label for="tipocopertina">Tipo Copertina</label>
      </div>
        <div class="col-15">
  <?php
 $sqltipocopertina="Select IdTipoCopertina,TipoCopertina from TipoCopertina order by IdTipoCopertina" ;
 $querytipocopertina=$conn->query($sqltipocopertina);
 print "<Select name=TipoCopertina>";
 print "<option value=0 Selected>"."Scegli il tipo di copertina</option>";
if($querytipocopertina->num_rows>0)
{
while ($record=$querytipocopertina->fetch_assoc())
{
print "<option value=".$record['IdTipoCopertina'].">".$record['TipoCopertina']."</option>" ;
}
print "</select>" ;
}
?>
 </div>
</div>
    <hr>
    <div class="row">
 <div class="col-3">
        <label for="Collana">Collana</label>
      </div>
      <div class="col-25">
      <input name='Collana' id="Collana" placeholder="Inserisci una collana..." title="Se la collana non esiste, verrà aggiunta">
       <?php
       /*
$sqlCollana="Select IdCollana,Collana From Collana Order By Collana";
$Collana=$conn->query($sqlCollana); 
print "<Select name=Collana>" ;
print "<option value=-1 Selected>"."Scegli la Collana</option>";
while ($record=$Collana->fetch_assoc())
{
print "<option value=".$record['IdCollana'].">".$record['Collana'] ;
}
print "</select>";
*/
?>   
      </div>
 <div class="col-7">
        <label for="numeroCollana">Numero Collana</label>
      </div>
 <div class="col-7">
      <input type="text" name="numero_Collana" value="0" placeholder="Numero Collana...">
      </div>
</div>
<hr>
    <div class="row">
<div class="col-3">
        <label for="prezzo">Prezzo</label>
      </div>
 <div class="col-15">
      <input type="text" name="prezzo" required placeholder="Prezzo...">
      </div>
<div class="col-5">
        <label for="valuta">Valuta</label>
      </div> 
<div class="col-10">
<?php
$sqlvaluta="Select IdValuta,Valuta From Valute";
$queryvaluta=$conn->query($sqlvaluta);
print "<Select name=\"valuta\">";
print "<option value="." 207 "."Selected>"."Scegli la valuta"."</option>";
while ($record=$queryvaluta->fetch_assoc())
{
print "<option value=".$record['IdValuta'].">".$record['Valuta']."</option>" ;
}
print "</select>" ;
?>
</div>
</div>
<hr>
<div class="row">
<div class="col-7">
        <label>Codice Libro</label>
      </div>
</div>
 <div class="row">
      <div class="col-5">
        <label for="isbn13">ISBN13</label>
      </div>
      <div class="col-8">
        <input type="text" name="isbn13" placeholder="ISBN13 ...">
      </div>
      <div class="col-5">
        <label for="isbn10">ISBN10</label>
      </div>
      <div class="col-7">
      <input type="text" name="isbn10" placeholder="ISBN10...">
      </div>
      <div class="col-5">
        <label for="cl">CL</label>
      </div>
      <div class="col-7">
        <input type="text" name="cl" placeholder="Codice Libro...">
      </div>
      <div class="col-5">
        <label for="bn">BN</label>
      </div>
      <div class="col-7">
      <input type="text" name="bn" placeholder="Book Number...">
      </div>
<div class="col-5">
        <label for="EAN">EAN</label>
      </div>
      <div class="col-7">
      <input type="text" name="ean" placeholder="EAN...">
      </div>
      <div class="col-8">
        <label for="issn">ISSN</label>
      </div>
      <div class="col-7">
      <input type="text" name="issn" placeholder="ISSN...">
      </div>
</div>   
<hr>
 <div class="row">
<div class="col-3">
        <label for="lingua">Lingua</label>
      </div>
 <div class="col-15">
      <?php
$sqllingua="Select IdLingua,Lingua from Lingue";
$query_lingua=$conn->query($sqllingua);
print "<Select name=lingua>";
while ($record=$query_lingua->fetch_assoc())
{
print "<option value=".$record['IdLingua'].">".$record['Lingua']."</option>" ;
}
print "</select>" ;
 ?>
      </div>
 <div class="col-5">
        <label for="Disciplina">Disciplina</label>
      </div>
 <div class="col-25">
 <input name='Disciplina' id="Disciplina" placeholder="Inserisci una o più discipline..." title="Se la disciplina non esiste, verrà aggiunta">
      <?php
      /*
       *
$sqlDisciplina="Select IdDisciplina,Disciplina from Disciplina order by Disciplina";
$queryDisciplina=$conn->query($sqlDisciplina) ;
print "<Select name=Disciplina[] multiple size=3 title=\"Scegli le discipline pertinenti\">";
while ($record=$queryDisciplina->fetch_assoc())
{
print "<option value=".$record['IdDisciplina'].">".$record['Disciplina']."</option>" ;
}
print "</select>" ;*/
 ?>
 </div>
</div>
<!--div class="row"-->
 <!--/div-->
 <!--div class="row"-->
<hr>
 <div class="row">
<div class="col-5">
        <label for="biblioteca">Biblioteca</label>
      </div>
  <div class="col-15">
  <?php
 $sqlbiblioteca="Select IdBiblioteca,Sala, Responsabile from Biblioteche order by IdBiblioteca" ;
 $querybiblioteca=$conn->query($sqlbiblioteca);
 print "<Select name=IdBiblioteca>";
 print "<option value=0 Selected>"."Scegli la Biblioteca</option>";
if($querybiblioteca->num_rows>0)
{
while ($record=$querybiblioteca->fetch_assoc())
{
print "<option value=".$record['IdBiblioteca'].">".$record['Sala']."-".$record['Responsabile']."</option>" ;
}
print "</select>" ;
}
?>
 </div> 
 <div class="col-5">
        <label for="posizione">Posizione</label>
      </div>
 <div class="col-15">
      <?php
 $sqllocazione="Select IdLocazione,Locazione from Locazione";
 $querylocazione=$conn->query($sqllocazione) ;
print "<Select name=locazione>";
while ($record=$querylocazione->fetch_assoc())
{
print "<option value=".$record['IdLocazione'].">".$record['Locazione']."</option>" ;
}
print "</select>" ;
 ?>
</div>
</div>
<div class="row">
 <div class="col-5">
      <input type="submit" name="Inserisci" value="Submit">
    </div>
     <div class="col-5">
      <input type="reset" name="Cancella" value="Reset">
    </div>
</div>   
  </form>
</div>
<script>
  var input = document.querySelector('input[name=autori]');
  var tagify = new Tagify(input, {
    whitelist: [],
    maxTags: 20,
    enforceWhitelist: false, // puoi inserire nuovi autori se non esistono
    dropdown: {
      maxItems: 20,
      classname: "tags-look",
      enabled: 0,
      closeOnSelect: false
    }
  });

  // Autocomplete dinamico
  tagify.on('input', function(e){
    var value = e.detail.value;

    fetch("ajax_autori.php?query=" + encodeURIComponent(value))
      .then(RES => RES.json())
      .then(function(whitelist){
        tagify.settings.whitelist = whitelist;
        tagify.dropdown.show.call(tagify, value);
      });
  });
</script>
<script>
  var input = document.querySelector('input[name=Disciplina]');
  var tagify = new Tagify(input, {
    whitelist: [],
    maxTags: 20,
    enforceWhitelist: false, // puoi inserire nuove discipline
    dropdown: {
      maxItems: 20,
      classname: "tags-look",
      enabled: 0,
      closeOnSelect: false
    }
  });

  // Autocomplete dinamico
  tagify.on('input', function(e){
    var value = e.detail.value;

    fetch("ajax_discipline.php?query=" + encodeURIComponent(value))
      .then(RES => RES.json())
      .then(function(whitelist){
        tagify.settings.whitelist = whitelist;
        tagify.dropdown.show.call(tagify, value);
      });
  });
</script>
<script>
  var input = document.querySelector('input[name=Collana]');
  var tagify = new Tagify(input, {
    whitelist: [],
    maxTags: 20,
    enforceWhitelist: false, // puoi inserire nuove collane
    dropdown: {
      maxItems: 20,
      classname: "tags-look",
      enabled: 0,
      closeOnSelect: false
    }
  });

  // Autocomplete dinamico
  tagify.on('input', function(e){
    var value = e.detail.value;

    fetch("ajax_collana.php?query=" + encodeURIComponent(value))
      .then(RES => RES.json())
      .then(function(whitelist){
        tagify.settings.whitelist = whitelist;
        tagify.dropdown.show.call(tagify, value);
      });
  });
</script>
