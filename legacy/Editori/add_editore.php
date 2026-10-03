<?php
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
$editore=$_POST["editore"];
//print "Editore:".$editore;
//print "<br>";
$via=$_POST["via"];
//print "Via:".$via;
//print "<br>";
$numero=$_POST["numero"];
//print "Numero:".$numero;
//print "<br>";
$IdCity=$_POST["IdCityEdizione"];
//print "City:".$city;
//print "<br>";
if(isset($_POST["loc"]))
$loc=$_POST["loc"];
else
    $loc="";
if(isset($_POST["cap"]))
$cap=$_POST["cap"];
else
    $cap="";
if(isset($_POST["telefono"]))
$telefono=$_POST["telefono"];
else
    $telefono="";
//print "Telefono:".$telefono;
//print "<br>";
if(isset($_POST["fax"]))
$fax=$_POST["fax"];
else
    $fax="";
//print "Fax:".$fax;
//print "<br>";
if(isset($_POST["IdStato"]))
$IdStato=$_POST["IdStato"];
else
    $IdStato=0;
//print "Stato:".$stato;
if(isset($_POST["IdPaese"]))
$IdPaese=$_POST["IdPaese"];
else
    $IdPaese=0;
//echo "Paese:".$paese;
//print "<br>";
$transazione=false;
$errore=false;   
$ins_editore=false;
$ins_indirizzo=false;
$conn->query("Start transaction");
print "Transaction started<br>";
if (esiste_editore($editore,$conn)==false)
{
    $sql_ins_editore="Insert INTO Editori ( Editore) values ('$editore')";
    if ($conn->query($sql_ins_editore)=== true)     
            {
                echo "New record created successfully<br>";
                $ins_editore=true;
                $IdEditore=$conn->insert_id;
                //print "IdEditore:".$IdEditore."<br>"; 
            } 
    else 
            {
                echo "Error: " . $sql_ins_editore . "-->" . $conn->error."<br>";
                $errore=true;
            }
}
else 
{
print "Editore esistente <br>";
$IdEditore=getIdEdizione($editore,$conn);
print "IdEdizione:".$IdEditore."<BR>";
}
$errore2=false;
if(esiste_indirizzo_editore($IdEditore, $via, $numero, $IdCity, $loc, $cap, $telefono, $fax,$conn)==false)
        {
        //print "Indirizzo non esistente"."<br>";
            $sql_ins_indirizzo="Insert INTO Indirizzi_Editori (IdEditore,Via,Numero,IdCity,Localita,Cap,Telefono,Fax,IdStato,IdPaese)
            values ('$IdEditore','$via','$numero','$IdCity','$loc','$cap','$telefono','$fax','$IdStato','$IdPaese')";
            //print "sql_ins_indirizzo:".$sql_ins_indirizzo;
            if ($conn->query($sql_ins_indirizzo)=== true)     
                    {
                        echo "New record created successfully<br>";
                        $ins_indirizzo=true;
                    } 
            else 
                    {
                        echo "Error: " . $query_ins_indirizzo . "<br>" . $conn->error;
                        $errore2=true;
                    }
         }           
else print "Indirizzo esistente";
if($errore==false and $errore2==false) 
                    {
                        $conn->query("Commit");
                        print "Transazione eseguite correttamente<br>";
                        $transazione=true;
                    }
            else 
                {
                    $conn->query("rollback");
                    print "Transazione non eseguita - Rollback della transazione<br>";
                }
if ($ins_editore==false and $ins_indirizzo==false)
{
print "Editore ed indirizzo gia' esistente "."<br>";
print '<a href="ins_Editori.php">Indietro</a>';
}
print "<p>";
print '<a href="ins_Editori.php">Indietro</a>';
print "</p>";
?>
