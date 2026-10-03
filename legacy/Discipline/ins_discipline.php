<!DOCTYPE HTML>
<html>
<head>
<title>Inserisci Discipline</title>
<style type="text/css">
.campi_input
{
	color: #6B7BBF;
	font-style: bold;
	font-size: 11;
	font-weight: bold;
	font-family: arial, helvetica, sans-serif;
}
.tr_blue {background-color:#d3e8ff}
.tr_bianco {background-color:#ffffff}
body {margin-top:0px;}
table {width:100%; border:none; border-collapse:collapse; margin-left:auto;margin-right:auto;}
.td_titolo {width:0px;height:0px;color: #7f7eb8; font-family: arial, helvetica, sans-serif; font-size: 100; font-style: normal; font-weight: bold;}
</style>
</head>
<body>
<body>
<table>
<tr>
<td>
<!--img src="/immagini_libri/imagesbook.jpeg" width="94" height="85" border="0" hspace="0" vspace="0"> -->
</td>
<td class="td_titolo">
Gestionale 0.001 - Gestione Biblioteche - Discipline
</td>
</tr>
</table>
<table>
<tr>
<td>
<?php
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $_SERVER['DOCUMENT_ROOT']."/Discipline/discipline_menu.php";
include $_SERVER['DOCUMENT_ROOT']."/Discipline/nuova_Disciplina.php";
 ?>
 </td>
 <td></td>
</tr>
</table>
</body>
</html>
