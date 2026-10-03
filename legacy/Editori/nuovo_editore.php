<div class="container">
<?php
$conn=dbconnect();
$action="/Editori/add_editore.php";
print "<form action=\"$action\" method=\"post\">";
?>
    <div class="row">
      <div class="col-3">
        <label for="feditore">Editore</label>
      </div>
      <div class="col-50">
        <input type="text" id="feditore" name="editore" placeholder="Editore..">
      </div>
    </div>
    <div class="row">
      <div class="col-3">
        <label for="fvia">Via</label>
      </div>
      <div class="col-50">
        <input type="text" id="fvia" name="via" placeholder="Via..">
      </div>
      </div>
      <div class="row">
      <div class="col-7">
        <label for="fnumerocivico">Numero Civico</label>
      </div>
      <div class="col-15">
        <input type="text" id="fnumerocivico" name="numero" placeholder="Numero Civico..">
      </div>
    </div>
    <hr>
    <div class="row">
      <div class="col-3">
        <label for="city">Città</label>
      </div>
      <div class="col-75">
<input name='city' id="city" placeholder="Scrivi e seleziona una città esistente o nuova...">
      </div>
    </div>
<hr>
    <div class="row">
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
        <label for="cap">Cap</label>
      </div>
 <div class="col-7">
      <input type="text" name="cap" placeholder="Cap..." required>
      </div>
      <div class="col-7">
        <label for="LOc">Località</label>
      </div>
 <div class="col-7">
      <input type="text" name="loc" placeholder="Località..." required>
      </div>
 </div>

</div>
<hr>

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

    fetch("ajax_collana.php?query=" + encodeURIComponent(value))
      .then(RES => RES.json())
      .then(function(whitelist){
        tagify.settings.whitelist = whitelist;
        tagify.dropdown.show.call(tagify, value);
      });
  });
</script>
