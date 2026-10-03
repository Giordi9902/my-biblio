<?php
session_start();
include("dbconnect.php");
$tabella="utenti";
$dbname="CookieUtente";
if (!isset($_SESSION['Login']))   $_SESSION['Login']=false;
$IdUser=session_id();
$data=date('Y-m-d');
if (!ISSET($HTTP_COOKIE_VARS["CookieUtente"]))
setcookie("CookieUtente",$IdUser,time()+60*60*24*365);
else
$IdUser=$HTTP_COOKIE_VARS["CookieUtente"];
// Apertura tabelle dei dati
mysqli_select_db($dbname,$db);
$username=$_POST["username"];
if (strlen($username)<=3)
{
session_write_close();
$url=$_SERVER['HTTP_REFERER']; 
header ("Location: $url"); 
}
$username=mysqli_escape_string($username);
$password=$_POST["password"];
$password=mysqli_escape_string($password);
$tabella="utenti";
// Ricerca nella tabella Utenti la coppia UserName e UserPassword
$query="Select IdUser, Username, UserPassword from $tabella where ('$password'=UserPassword) and  ('$username'=Username)";
$result=mysqli_query("$query") or die(mysqli_error());
// Legge IdUser
$record=mysqli_fetch_array($result);
$UserId=$record["IdUser"];
// Se esiste l'utente con username e password allora consenti il login 
if (mysqli_num_rows($result)==1)
{
$_SESSION['Login']=true;
$UserId=$record['IdUser'];
$permessi="permessiutenti";
$query_permessi="Select IdUtente, TipoPermesso from $permessi where IdUtente='$UserId'";
$risultato=mysqli_query($query_permessi);
if (mysqli_num_rows($risultato)>0)
{
$record=mysqli_fetch_array($risultato);
$permit=$record["TipoPermesso"];
if (!isset($_SESSION["TipoPermesso"]))
$_SESSION["TipoPermesso"]=$permit;
}
session_write_close();
$url="index.php";
header ("Location: $url"); 
}
else // Invia l'utente sulla pagina di registrazione
{
$_SESSION['Login']=false;
session_write_close();
$url="RegistraUtente.php";
header ("Location: $url"); 
}
?>
<!-- Pagina HTML realizzata con WEB-edIT 1.0 - Web editor in lingua italiana -->
<!--Ultima versione del:18/04/2004 12.31.06 -->
