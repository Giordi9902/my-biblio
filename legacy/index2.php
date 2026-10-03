<?php
ini_set('arg_separator.output',';'); 
ini_set('session.use_only_cookies', 1);
ini_set('session.use_trans_sid', 0);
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
/*if (!defined("BASE_PATH")) define('BASE_PATH', isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : substr($_SERVER['PATH_TRANSLATED'],0, -1*strlen($_SERVER['SCRIPT_NAME'])));
$_SERVER['DOCUMENT_ROOT']=BASE_PATH;*/
$_SERVER['DOCUMENT_ROOT']=realpath(dirname(__FILE__));
$connect=$_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $connect;
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
?>
<!DOCTYPE html>
<html>
<head>
  <title>Gestione Biblioteche - (C) Organizzazione</title>
  <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-15">
  <link href="/style/StileBiblios.css" rel="stylesheet" type="text/css">
</head>
<body class="body_index">
<div class="container_indexpage">            
<div class="row">
        <img src="./immagini_libri/intestazione.png">
        </div>
<div class="row">
        <div class="menu">
    <?php
            crea_menu(1,$conn);
            ?>
            </div>
</div>
<div class="row">
    <div class="image">
        <img src="./immagini_libri/Gestionale.png" width="51">
    </div>
    <div class="image">
        <img src="./immagini_libri/booksfvc.jpg" align=center>
    </div>
</div>
<div class="row">
    <div>
        <p>Software realizzato da <a href="mailto:autore@example.com">Autore originale</p>
    </div>
</div>
<div class="row">
    <div>
        <p>Copyright Organizzazione</p>
    </div>
</div>
<div class="row">
    <div>
        <p>Indirizzo rimosso</p>
    </div>
</div>    
<div class="row">    
    <div>
        <p><a href="https://example.org">https://example.org</p>
    </div>
</div>    
</div>    
</div>
</body>
</html>
