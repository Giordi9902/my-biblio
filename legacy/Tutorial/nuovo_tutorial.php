<div class="container">
<?php
$conn = dbconnect();
$action = "/Tutorial/add_tutorial.php";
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
<!-- Sommario -->
<div class="row">
  <div class="field">
    <label for="Sommario">Sommario</label>
    <textarea name="sommario" placeholder="Inserisci un sommario del tutorial.." value="Inserisci un sommario del tutorial.."></textarea>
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
  <div class="field small">
    <label>Data di Pubblicazione</label>
    <input type="date" name="data_pubblicazione" maxlength="4" placeholder="Inserisci la data di pubblicazione">
  </div>

  <div class="field small">
    <label>Edizione</label>
    <input type="text" name="numero_edizione" maxlength="3">
  </div>
 <div class="field small">
    <label>Parte</label>
    <input type="text" name="parte" maxlength="3"  placeholder="Inserisci la parte" value="1" required>
  </div>
</div>
<!-- DETTAGLI -->
<div class="row">

  <div class="field small">
    <label>Pagine</label>
    <input type="text" name="pagine">
  </div>

<div class="field medium">
  <label>Tipo tutorial</label>

  <div class="radio-group">

    <label>
      <input type="radio" name="tipotutorial" value="Cartaceo" checked>
      Cartaceo
    </label>

    <label>
      <input type="radio" name="tipotutorial" value="Digitale">
      Digitale
    </label>

    <label>
      <input type="radio" name="tipotutorial" value="Audio">
      Audio
    </label>

  </div>
</div>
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


<!-- BOTTONI -->
<div class="row">
  <div class="field small">
    <input type="submit" value="Inserisci">
  </div>
  <div class="field small">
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
