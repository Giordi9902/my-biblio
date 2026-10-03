<?
// Software realizzato da Autore originale
// (C) Autore originale
$pagina="11";
$menu = mysqli_query("Select * From menu where idPage=$pagina", $mysqli_id);
print '<table align=center>';
print "<tr>";
$i=0;
while ($record=mysqli_fetch_array($menu))
{
$i++;
print "<td>";
print "<a href=".$record[MenuLink].">".$record[Menu]." | ". "</a>";
print "</td>";
}
print "</tr>";
print "</table>";
?>
