<?php
session_start(); 
$s="ins_articoli.php";
session_register($s);
include("REG_VISITA.PHP") 
?>
<html>
<head>
<script language="JavaScript"> 
function massimizza()
{
window.moveTo(0,0); 
if (IE) { self.resizeTo(screen.availWidth,screen.availHeight); } 
if (NS) { self.outerHeight = screen.availHeight; window.outerWidth = screen.availWidth; } 
}
</script>
<script language="JavaScript">
function risoluzione()
{
var w=0;

if (window.screen) {
   w = window.screen.Width;
}
return w;
}
</script>
<script language="Javascript">
{
if (risoluzione()>800)
document.write('<link rel="stylesheet" type="text/css" href="stile1024.css">');
else
document.write('<link rel="stylesheet" type="text/css" href="stile800.css">');
}
</script>

<title> Scuola</title>
</head>
<BODY onResize="massimizza()" onload="massimizza()" leftmargin="0" topmargin="1" background="background.gif" BGCOLOR="FFFFFF">
<font face=arial font size=1>
<!-- Tabella principale -->
<? include("Main_table.inc") ?>
<!-- Tabella intermedia -->
<table WIDTH=760 height=80% border=0 align=center BGCOLOR="#FFFFFF" cellspacing=0>
<tr class="principale" valign=top bgcolor="#FFFFFF">
<script Language="JavaScript" src="script/displaydata.js">
</script>
</tr>
<tr>
<td width=20% halign=center valign=top border=0>
<?include("_menu.php")?>
<table>
<td>
<img src="\immagini\download.jpg" width=144 height=144>
</td>
</table>
</td>
<td class=principale width=60% valign=top halign=center>
<?include("ins_Articolo.inc")?>
</td>
<td align=right width=20% valign=top border=0>
<?include("disp_links.php")?>
</table>
</td>
</tr>
</table>
<!--Tabella finale Ultima riga -->
<table WIDTH=760 border=0 height=10 align=center bgcolor="#FFFFFF">
<td class="principale" align=center valign=top height=50%>
<a href="mailto:autore@example.com">Autore originale</a>
</td>
</table>
</body>
</html>
<!-- Pagina HTML realizzata con WEB-edIT 1.0 - Web editor in lingua italiana -->

<!--Ultima versione del:21/04/2004 13.43.33 -->
