<?php
$IdLibro=1283;
$x_codice="9788817018029";
//echo $_SERVER["DOCUMENT_ROOT"];
$conn=new mysqli('localhost', 'root', '********','Biblioteca');
if ($conn->connect_error) {
  die("connessione fallita: " . $conn->connect_error);
  exit;
}
$sqlcodici="select * from TipoCodiciLibro where Tipo_Codici_Libro='ISBN13'";
//$sql="select * from TipoCodiciLibro;";
printf("query=%s\n",$sqlcodici);
if($conn->query($sqlcodici))
       printf("Query eseguita<br>");
      else
        printf("Error message: %s\n", $conn->error);
      $query_codici=$conn->query($sqlcodici);
                  $codice_libro=$query_codici->fetch_assoc();
                  $IdCodice=$codice_libro["IdTipoCodiceLibro"];
                  printf("Codice Libro: %s\n",$codice_libro["IdTipoCodiceLibro"]);
                  printf("Codice_Libro=%d",$IdCodice);
                  $sqlCodici_Libri="insert into Codici_Libri (IdLibroKey,Idcodicelibri,codice) values ($IdLibro,$IdCodice,$x_codice)";
                  printf("Query insert codici:%s\n",$sqlCodici_Libri);
                  if($conn->query($sqlCodici_Libri))
                    $errore=0;
                  else
                    $errore=1;
?>
