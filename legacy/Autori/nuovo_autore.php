<!DOCTYPE html>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Nuovo Libro</title>
<style type="text/css">
.campi_input
{
	color: #6B7BBF;
	font-style: bold;
	font-size: 11;
	font-weight: bold;
	font-family: arial, helvetica, sans-serif;
	width:10%;
	text-align:left;
	margin-left:auto;
	margin-right:auto;
}
table {width:90%; border:0;border-collapse:none; margin-left:auto;margin-right:auto;}
</style>
</head>
<body>
<table>
<form action="add_autore.php" method="post">
<tr>
<td class="campi_input">
Cognome
 </td>
 <td class="campi_input">
 <input type=text name="cognome" size="50">
 </td>
 </tr>
 <tr>
 <td class="campi_input">
Nome
 </td>
 <td class="campi_input">
 <input type=text name="nome" size="50">
 </td>
 </tr>
 <tr>
  <td class="campi_input">
Autore
 </td>
 <td class="campi_input">
 <input type=text name="autore" size="50">
 </td>
 </tr>
 <tr>
 <td class="campi_input">  
  </td>  
 <td class="campi_input"> <input type="submit" name="Inserisci" value="Inserisci">
 <input type="reset" name="Cancella" value="Cancella">   
 </td>  
 </tr>  
 </form>  
 </table>


