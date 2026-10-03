<div class="container">
<?php
$conn = dbconnect();
$action = "/Libri/add_libro.php";
print "<form action=\"$action\" method=\"post\">";
?>

<!-- TITOLO -->
<div class="row">
  <div class="field">
    <label for="ftitolo">Titolo</label>
    <input type="text" id="ftitolo" name="titolo" placeholder="Titolo..">
  </div>
</div>
<div class="row">
  <div class="field">
    <label for="fsubtitolo">Sottotitolo</label>
    <input type="text" id="fsubtitolo" name="sottotitolo" placeholder="Sottotitolo..">
  </div>
</div>
<!-- AUTORI -->
<div class="row">
  <div class="field">
    <label for="autori">Autori</label>
    <input name="autori" id="autori" placeholder="Scrivi e seleziona autori...">
  </div>
</div>

<!-- PUBBLICAZIONE -->
<div class="row">

  <!-- PUBBLICAZIONE -->
<div class="row">

  <div class="field large">
    <label>Editore</label>
    <?php
    $sqlEditori="Select IdEditoreKey,Editore From Editori Order By Editore";
    $Editori=$conn->query($sqlEditori);
    print "<select name='editore'>";
    print "<option value=-1>Scegli editore</option>";
    while ($r=$Editori->fetch_assoc()){
      print "<option value=".$r['IdEditoreKey'].">".$r['Editore']."</option>";
    }
    print "</select>";
    ?>
  </div>

  <div class="field large">
    <label>Città</label>
    <?php
    $sqlCity="Select IdCity,City from City Order By City";
    $City=$conn->query($sqlCity);
    print "<select name='IdCityEdizione'>";
    print "<option value=-1>Scegli città</option>";
    while ($r=$City->fetch_assoc()){
      print "<option value=".$r['IdCity'].">".$r['City']."</option>";
    }
    print "</select>";
    ?>
  </div>

  <div class="field small">
    <label>Anno</label>
    <input type="text" name="anno_edizione" maxlength="4">
  </div>

  <div class="field small">
    <label>Edizione</label>
    <input type="text" name="numero_edizione" maxlength="3">
  </div>

</div>

<!-- RISTAMPA -->
<div class="row">

  <div class="field small">
    <label>Ristampa</label>
    <input type="text" name="ristampa" maxlength="3">
  </div>

  <div class="field small">
    <label>Anno ristampa</label>
    <input type="text" name="data_ristampa" maxlength="4">
  </div>
<div class="field large">
    <label>Stato conservativo</label>
    <?php
    $sql="Select IdStatoKey,Stato from StatoConservativo order by Stato";
    $q=$conn->query($sql);
    print "<select name='statoconservativo'>";
    while ($r=$q->fetch_assoc()){
      print "<option value=".$r['IdStatoKey'].">".$r['Stato']."</option>";
    }
    print "</select>";
    ?>
  </div>

  <div class="field large">
    <label>Tipo copertina</label>
    <?php
    $sql="Select IdTipoCopertina,TipoCopertina from TipoCopertina";
    $q=$conn->query($sql);
    print "<select name='TipoCopertina'>";
    print "<option value=0>Scegli</option>";
    while ($r=$q->fetch_assoc()){
      print "<option value=".$r['IdTipoCopertina'].">".$r['TipoCopertina']."</option>";
    }
    print "</select>";
    ?>
  </div>
</div>
</div>

<!-- DETTAGLI -->
<div class="row">
  <div class="field small">
    <label>Volume</label>
    <input type="text" name="volume" value="U">
  </div>

  <div class="field small">
    <label>Tomo</label>
    <input type="text" name="tomo">
  </div>

  <div class="field small">
    <label>Pagine</label>
    <input type="text" name="pagine">
  </div>

  <div class="field small">
    <label>Pag. introduttive</label>
    <input type="text" name="pag_intro">
  </div>
<div class="field medium">
  <label>Tipo libro</label>

  <div class="radio-group">

    <label>
      <input type="radio" name="tipolibro" value="Cartaceo" checked>
      Cartaceo
    </label>

    <label>
      <input type="radio" name="tipolibro" value="Digitale">
      Digitale
    </label>

    <label>
      <input type="radio" name="tipolibro" value="Audio">
      Audio
    </label>

  </div>
</div>
</div>
<!-- COLLANA -->
<div class="row">
  <div class="field collana">
    <label>Collana</label>
    <input name="Collana" id="Collana">
  </div>

  <div class="field small">
    <label>Numero Collana</label>
    <input type="text" name="numero_Collana" value="0">
  </div>
</div>

<!-- PREZZO -->
<div class="row">
  <div class="field small">
    <label>Prezzo</label>
    <input type="text" name="prezzo">
  </div>

  <div class="field medium">
    <label>Valuta</label>
    <?php
    $sql="Select IdValuta,Valuta From Valute";
    $q=$conn->query($sql);
    print "<select name='valuta'>";
    while ($r=$q->fetch_assoc()){
      print "<option value=".$r['IdValuta'].">".$r['Valuta']."</option>";
    }
    print "</select>";
    ?>
  </div>
</div>

<!-- CODICI -->
<div class="row">
  <div class="field"><label>ISBN13</label><input type="text" name="isbn13"></div>
  <div class="field"><label>ISBN10</label><input type="text" name="isbn10"></div>
  <div class="field"><label>CL</label><input type="text" name="cl"></div>
  <div class="field"><label>BN</label><input type="text" name="bn"></div>
  <div class="field"><label>EAN</label><input type="text" name="ean"></div>
  <div class="field"><label>ISSN</label><input type="text" name="issn"></div>
</div>

<!-- CLASSIFICAZIONE -->
<div class="row">
  <div class="field collana">
    <label>Lingua</label>
    <?php
    $q=$conn->query("Select IdLingua,Lingua from Lingue");
    print "<select name='lingua'>";
    while ($r=$q->fetch_assoc()){
      print "<option value=".$r['IdLingua'].">".$r['Lingua']."</option>";
    }
    print "</select>";
    ?>
  </div>

  <div class="field large">
    <label>Disciplina</label>
    <input name="Disciplina" id="Disciplina">
  </div>
</div>

<!-- POSIZIONE -->
<div class="row">
  <div class="field collana">
    <label>Biblioteca</label>
    <?php
    $q=$conn->query("Select IdBiblioteca,Sala,Responsabile from Biblioteche");
    print "<select name='IdBiblioteca'>";
    while ($r=$q->fetch_assoc()){
      print "<option value=".$r['IdBiblioteca'].">".$r['Sala']."-".$r['Responsabile']."</option>";
    }
    print "</select>";
    ?>
  </div>

  <div class="field collana">
    <label>Posizione</label>
    <?php
    $q=$conn->query("Select IdLocazione,Locazione from Locazione");
    print "<select name='locazione'>";
    while ($r=$q->fetch_assoc()){
      print "<option value=".$r['IdLocazione'].">".$r['Locazione']."</option>";
    }
    print "</select>";
    ?>
  </div>
</div>

<!-- BOTTONI -->
<div class="row">
  <div class="field">
    <input type="submit" value="Inserisci">
  </div>
  <div class="field">
    <input type="reset" value="Reset">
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
