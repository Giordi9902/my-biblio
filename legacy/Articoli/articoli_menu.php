<?php
$IdTestata=$_GET["IdTestata"];
$IdRivista=$_GET["IdRivista"];
$IdArticolo=$_GET["IdArticolo"];
$pagina="4";
$sql_menu="Select * From menu where idPage=$pagina";
$menu = $conn->query($sql_menu);
print '<table align=center>';
print "<tr>";
$i=0;
while ($record=$menu->fetch_assoc())
{
$i++;
print "<td>";
print "<a href=".$record[MenuLink]."?IdTestata=".$IdTestata."&IdArticolo=".$IdArticolo."&IdRivista=".$IdRivista.">".$record[Menu]." | ". "</a>";
print "</td>";
}
print "</tr>";
print "</table>";
?>
