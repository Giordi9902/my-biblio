<?php
$pagina=9;
$sql="Select * From menu where idPage=".$pagina. " order by IdOrdine";
if($conn->connect_error) echo "errore di connessione";
$menu = $conn->query($sql);
print '<ul>';
$i=0;
while ($record=$menu->fetch_assoc())
{
$i++;
print "<li>";
print "<a href=".$record[MenuLink].">".$record[Menu]."</a>";
print "</li>";
}
print "</ul>";
?>
