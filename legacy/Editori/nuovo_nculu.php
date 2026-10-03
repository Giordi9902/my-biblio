<!DOCTYPE html>
<html>
<head>
<title>Nuovo Nculu</title>
<link href="/dist/css/select2.min.css" rel="stylesheet">
<script src="/dist/js/select2.min.js"></script>
<SCRIPT>
$(document).ready(function() 
{
    $('.js-example-basic-multiple').select2();
});
</script>
</head>
<body>
<table> 
<form action="add_editore.php" method="post"> 
<tr>
<td class="campi_input"> 
Editore 
 </td> 
 <td class="campi_input"> 
 <input type=text name="editore" size="80"> 
 </td>
 </tr> 
 <tr> 
 <td class="campi_input"> 
 Via 
 </td> 
 <td class="campi_input">
 <input type=text name="via" size="80">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Numero  
 </td>  
 <td class="campi_input">  
 <input type=text name="numero" size="10" maxlength="6">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Citta'  
 </td>
  <td>
<Select class="js-example-basic-multiple" name="city[]" multiple> 
 <?php
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
// dbconnect();
 $sql_city="Select IdCity,City From tabella_city Order by City";
$city=$conn->query($sql_city);
//print "<option value=100000>"."Seleziona una citta'"."</option>" ;
while ($record=$city->fetch_assoc())
{
print "<option value=".$record['IdCity'].">".$record[City]."</option>" ;
}
?>
</select>
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Localita'  
 </td>  
 <td class="campi_input">  
 <input type=text name="loc" size="50">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 CAP  
 </td>  
 <td>  
 <input type=text name="cap" size="10" maxlength="10">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Telefono  
 </td>  
 <td>  
 <input type=text name="telefono">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Fax  
 </td>  
 <td>  
 <input type=text name="fax">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Stato  
 </td>  
 <td>  
 <input type=text name="stato">  
 </td>  
 </tr>  
 <tr>  
 <td class="campi_input">  
 Paese  
 </td>  
 <td class="campi_input">  
 <input type=text name="paese">  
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
</body>
</html>

