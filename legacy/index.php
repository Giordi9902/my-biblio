<?php
ini_set('arg_separator.output',';'); 
ini_set('session.use_only_cookies', 1);
ini_set('session.use_trans_sid', 0);
error_reporting(E_ALL);
session_start();
if (isset($_GET['logout']))
$logout=$_GET['logout'];
else
$logout=0;
if ($logout==1) 
{
session_destroy();
$logout=0;
}

//echo "ServerName: " . $_SERVER['SERVER_NAME'] . "<br>";
//echo "Document Root: " . $_SERVER['DOCUMENT_ROOT'] . "<br>";
//echo "Requested URI: " . $_SERVER['REQUEST_URI'] . "<br>";
$_SERVER['DOCUMENT_ROOT']=realpath(dirname(__FILE__));
include_once $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Gestione Biblioteche - (C) Organizzazione</title>
  <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-15">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="./style/StileBiblios.css" rel="stylesheet" type="text/css">
</head>
<body class="body_index">
<div class="page-wrapper">
  <header class="header-section">
    <div class="header-content">
      <img src="./immagini_libri/intestazione.png" alt="Intestazione Biblioteca" class="header-image">
    </div>
    <?php
    crea_menu(1,$conn);
    ?>
  </header>

  <main class="main-content">
    <div class="content-container">
      <div class="image-wrapper">
        <img src="./immagini_libri/Gestionale.png" alt="Gestionale" class="logo-small">
        <img src="./immagini_libri/booksfvc.jpg" alt="Libri" class="main-image">
      </div>
    </div>
  </main>

  <footer class="footer-section">
    <div class="footer-content">
      <p>Software realizzato da <a href="mailto:autore@example.com">Autore originale</a></p>
      <p>Copyright Organizzazione</p>
      <p>Indirizzo rimosso</p>
      <p><a href="https://example.org">https://example.org</a></p>
    </div>
  </footer>
</div>
</body>
</html>
