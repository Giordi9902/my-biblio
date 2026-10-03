<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
<head>
  <title>Gestione Biblioteche - (C) Organizzazione</title>
  <meta http-equiv="Content-Type" content="text/html; charset=ISO-8859-15">
  <meta name="GENERATOR" content="Quanta Plus">
  <style>
  TD {width="0" height="0" colspan="0" rowspan="0" style="color: #7f7eb8; font-family: arial, helvetica, sans-serif; font-size: 100; font-style: normal; font-weight: bold"}
  </style>
</head>
<body  topmargin="0">
<table width=100% border=0>
<tr>
<td>
<img src="immagini_libri/imagesbook.jpeg" width="94" height="85" border="0" hspace="0" vspace="0">
</td>
<td>
Gestione Biblioteche 
</td>
</tr>
</table>
<table width=100% align="center">
<tr>
<td>
<?
$pagina=2;
$IdTestata=$_GET["IdTestata"];
$Titolo=$_GET["Titolo"];
$Testata=urlencode($_GET["Testata"]);
include("dbconnect_sito.php");
$menu = mysqli_query("Select * From menu where idPage=$pagina");
print "<table align=center>";
print "<tr>";
while ($record=mysqli_fetch_array($menu))
{
print "<td>";
print "<a href=".$record[MenuLink]."?IdTestata=".$IdTestata."&Testata=".$Testata.">".$record[Menu]." | ". "</a>";
print "</td>";
}
print "</tr>";
print "</table>";
 include("dbconnect_biblio.php");
 include("nuova_rivista.php");
 ?>
 </td>
 <td></td>
</tr>
</table>
</body>
</html>
