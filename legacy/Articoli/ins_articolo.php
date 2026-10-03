<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN
		"http://www.w3.org/TR/html4/loose.dtd"">
<html>
<head>
  <title>Gestione Biblioteche - (C) Organizzazione</title>
  <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-15">
  <meta name="GENERATOR" content="Quanta Plus">
</head>
<body  topmargin="0">
<table width=100% border=0>
<tr>
<td>
<img src="immagini_libri/imagesbook.jpeg" width="94" height="85" border="0" hspace="0" vspace="0">
</td>
<td width="0" height="0" colspan="0" rowspan="0" style="color: #7f7eb8; font-family: arial, helvetica, sans-serif; font-size: 35; font-style: normal; font-weight: bold; ">
Gestione Biblioteche 
</td>
</tr>
</table>
<table width=100% align="center" cellpadding=0 cellspacing=0>
<tr>
<td bgcolor="#F1F1F1" width=15%" valign="top">
<img src="/immagini_libri/typewriter.jpg" >
</td>
<td bgcolor="#dfb8b9">
<?php
$IdRivista=$_GET["IdRivista"];
$IdTestata=$_GET["IdTestata"];
 include("dbconnect_sito.php");
 include("articoli_menu.php");
include("dbconnect_biblio.php");
include ("nuovo_articolo.php");
  ?>
 </td>
 <td></td>
</tr>
</table>
</body>
</html>
