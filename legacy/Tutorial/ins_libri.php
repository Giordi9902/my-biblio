<!DOCTYPE HTML>
<html>
<head>
  <title>Gestione Biblioteche - (C) Organizzazione</title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="/style/StileBiblios.css" rel="stylesheet" type="text/css">
<!-- Includi Tagify -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@yaireo/tagify/dist/tagify.css">
<script src="https://cdn.jsdelivr.net/npm/@yaireo/tagify"></script>
</head>
<body>
<div class="container">
    <div class="biblioteca">
        Gestionale - Gestione Biblioteche 
    </div>
    <?php
        include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
        $conn=dbconnect();
        crea_menu(9,$conn);
        include $_SERVER['DOCUMENT_ROOT']."/Tutorial/nuovo_tutorial.php";
    ?>
</div>
 </body>
</html>
