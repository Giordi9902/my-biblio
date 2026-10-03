/*
foreach($codici as $x => $x_value) {
  echo "Key=" . $x . ", Value=" . $x_value;
  echo "<br>";
} 
$arCodiciLibri=array();
$sqlcodici ="select IdTipoCodiceLibro, Tipo_Codici_Libro from TipoCodiciLibro";
$query_codici=$conn->query($sqlcodici);
while ($record=$query_codici->fetch_assoc())
{
$key=$record['IdTipoCodiceLibro'];
$arCodiciLibri[$key]=$record["Tipo_Codici_Libro"];
}
foreach($arCodiciLibri as $x => $x_value) {
  echo "Key=" . $x . ", Value=" . $x_value;
  echo "<br>";
} 
*/
