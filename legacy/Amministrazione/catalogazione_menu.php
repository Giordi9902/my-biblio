<?
// Software realizzato da Autore originale
// (C) Autore originale
$pagina="11";
$sql="Select * From menu where idPage=".$pagina. " order by IdOrdine";
if($conn->connect_error) echo "errore di connessione";
$menu = $conn->query($sql);
print '<ul>';
while ($record=$menu->fetch_assoc())
{
print "<li>";
print "<a href=".$record[MenuLink].">".$record[Menu]."</a>";
print "</li>";
}
print "</ul>";
?>
