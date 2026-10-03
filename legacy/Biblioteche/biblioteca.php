<?
session_start(); 
$s="biblioteca.php";
session_register($s);
include("REG_VISITA.PHP") 
?>
<? Include("conta_utenti.inc");?>
<html>
<head>
<meta name="keywords" content="biblioteca">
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
if (risoluzione()>800)
document.write('<link rel="stylesheet" type="text/css" href="stile1024.css">');
else
document.write('<link rel="stylesheet" type="text/css" href="stile800.css">');
</script>
</head>
<body leftmargin="0" topmargin="1" background="background.gif" BGCOLOR="FFFFFF">
<!--font face=arial font size=1 -->
<!-- Tabella principale -->

<? include("Main_table.inc") ?>
<!-- Tabella intermedia -->

<table Width=100% height=90% border=0 align=center BGCOLOR="#FFFFFF" cellspacing=0>
<tr valign=top bgcolor="#FFFFFF">
<td class=principale valign="top">
<SCRIPT LANGUAGE="JAVASCRIPT" src="script/displaydata.js"></SCRIPT>
</td>
<td class=principale>
<? printf("Questa pagina è stata visitata  ".$utenti_pagina. " volte"); ?>
</td>
<td class=principale>
<?include("scegli_sezione.php")?></td>
</tr>
<tr>
<td width=20% halign=center valign=top border=0>
<? include("biblioteca_menu.php") ?>
<script language="Javascript" src="script/calendario.js"></script>
<? include("controlla_posta.inc") ?>
<table width=100% border=0>
<td>
<img src="immagini\cons.gif" width=141 height=141>
</td>
</table>
</td>
<td class=principale width=55% valign=top halign=center>
<?include("incostruzione.inc")?>
</td>
<td align=right width=25% valign=top border=0>
<?include("disp_links.php")?>
</td>
</tr>
</table>
<!--Tabella finale Ultima riga -->
<table Width=100% border=0 height=10 align=center bgcolor="#FFFFFF">
<td class="principale" align=center valign=top height=50%>
<a href="mailto:autore@example.com">Autore originale</a>
</td>
</table>
</body>
</html>


<!-- Pagina HTML realizzata con WEB-edIT 1.0 - Web editor in lingua italiana -->

<!--Ultima versione del:23/05/2004 18.09.46 -->
