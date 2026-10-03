<?php
$pagina=4;
$sql="Select * From menu where idPage=".$pagina;
if($conn->connect_error) echo "errore di connessione";
$menu = $conn->query($sql);
print '<table align=center>';
print "<tr>";
$i=0;
while ($record=$menu->fetch_assoc())
{
$i++;
print "<td>";
print "<a href=".$record[MenuLink].">".$record[Menu]." | ". "</a>";
print "</td>";
}
print "</tr>";
print "</table>";
?>
