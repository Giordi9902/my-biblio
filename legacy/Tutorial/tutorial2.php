<!DOCTYPE HTML>
<html>
<head>
  <title>Gestione Biblioteche - (C) Organizzazione</title>
  <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-15">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="/style/StileBiblios.css" rel="stylesheet" type="text/css">
</head>
<body>
  <div class="contenitore">
<table>
<tr>
<td>
<img src="/immagini_libri/imagesbook.jpeg" width="94" height="85" border="0" hspace="0" vspace="0">
</td>
<td width="0" height="0" colspan="0" rowspan="0" style="color: #7f7eb8; font-family: arial, helvetica, sans-serif; font-size: 35; font-style: normal; font-weight: bold; ">
Gestione Biblioteche 
</td>
</tr>
</table>
</div>
<div class="contenitore">
<table>
<tr>
<td>
<?php
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
crea_menu(9,$conn);
 ?>
 </td>
 <td></td>
</tr>
</table>
</div>
<div class="contenitore">
      <?php
      include $_SERVER['DOCUMENT_ROOT']."/Tutorial/sel_tutorial.php";
      ?>
</div>
</body>
</html>
