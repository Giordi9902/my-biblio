<?php
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
?>
<!DOCTYPE html>
<html>
<head>
<title>Nuova Disciplina</title>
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
table {width:70%; border:none; border-collapse:collapse; margin-left:auto;margin-right:auto;}
.td_titolo {width:0px;height:0px;color: #7f7eb8; font-family: arial, helvetica, sans-serif; font-size: 100; font-style: normal; font-weight: bold;}
</style>
</head>
<body>
<form action="add_Disciplina.php" method="post"> 
<table>
 <tr> 
 <td class="campi_input"> 
Disciplina
 </td> 
 <td class="campi_input">
 <input type=text name="Disciplina" size="80">  
 </td>  
 </tr>
  <tr>  
 <td class="campi_input">  
  </td>  
 <td class="campi_input"> 
 	<input type="submit" name="Inserisci" value="Inserisci">
 <input type="reset" name="Cancella" value="Cancella">   
 </td>  
 </tr>  
 </table>
 </form>  
   


