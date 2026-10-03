<?
include("dbconnect.php");
include("funzioni/funzioni.php");
$IdRivista=$_POST["Inventario"];
$IdTestata=$_POST["Testata"];
$IdEditore=$_POST["Editore"];
$IdLingua=$_POST["Lingua"];
$Pagine=$_POST["Pagine"];
$Numero=$_POST["Numero"];
$Tomo=$_POST["Tomo"];
$Volume=$_POST["Volume"];
$Prezzo=$_POST["Prezzo"];
$Mese=$_POST["Mese"];
$Anno=$_POST["Anno"];
$Valuta=$_POST["Valuta"];
$Posizione=$_POST["Posizione"];
$Copie=$_POST["Copie"];
$Abbonamento=$_POST["Abbonamento"];
$Duplicato=$_POST["Duplicato"];
$Smarrito=$_POST["Smarrito"];
$change_qry="Update Rivista set IdTestata=$IdTestata,
IdLingua=$IdLingua,
Pagine=$Pagine,
Inventario=$IdRivista,
Numero='$Numero',
IdValuta=$Valuta,
Tomo='$Tomo',
Volume='$Volume',
Prezzo=$Prezzo,
Mese='$Mese',
Anno='$Anno',
Posizione='$Posizione',
Copie=$Copie,
Abbonamento='$Abbonamento',
Duplicato='$Duplicato',
Smarrito='$Smarrito'
Where IdRivista=$IdRivista";
//$qry="Select count(IdRivista) as Conta from Rivista where IdRivista=$IdRivista";
$change=mysqli_query($change_qry);
// Visualizza messaggio di conferma della modifica
msg_goback("Testata modificata con successo");
?>
