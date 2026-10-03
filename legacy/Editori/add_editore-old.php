<?php
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$editore=$_POST["editore"];
print "Editore:".$editore;
print "<br>";
$via=$_POST["via"];
print "Via:".$via;
print "<br>";
$numero=$_POST["numero"];
print "Numero:".$numero;
print "<br>";
$city=$_POST["city"];
print "City:".$city;
print "<br>";
$loc=$_POST["loc"];
print "Loc:".$loc;
print "<br>";
$cap=$_POST["cap"];
print "Cap:".$cap;
print "<br>";
$telefono=$_POST["telefono"];
print "Telefono:".$telefono;
print "<br>";
$fax=$_POST["fax"];
print "Fax:".$fax;
print "<br>";
$stato=$_POST["stato"];
print "Stato:".$stato;
print "<br>";
$paese=$_POST["paese"];
echo "Paese:".$paese;
print "<br>";
$transazione=false;
$errore=false;
if (esiste_editore($editore,$conn)==false)
{
    $sql_ins_editore="Insert INTO Editori ( Editore) values ('$editore')";
    $conn->query("Start transaction");
        print "Transaction started<br>";
    if ($conn->query($query_ins_editore)=== true)     
            {
                echo "New record created successfully";
            } 
    else 
            {
                echo "Error: " . $query_ins_editore . "<br>" . $conn->error;
                $errore=true;
            }
    if($errore==false)
            {
                $IdEditore=$conn->insert_id;
                $sql = "UPDATE Editori SET IdEditore='$IdEditore' WHERE IdEditoreKey='$IdEditore'";
                if($conn->query($sql))
                    echo "Aggiornamento riuscito";
                else
                    {
                        echo "Error: " . $sql . "<br>" . $conn->error;
                        $errore=true;
                    }
            }        
    if(esiste_indirizzo_editore($IdEditore, $via, $numero, $IdCity, $loc, $cap, $telefono, $fax,$conn)==false)
        {
            $sql_ins_indirizzo="Insert INTO Indirizzi_Editori (IdEditore,Via,Numero,IdCity,Localita,Cap,Telefono,Fax,Stato,Paese)
            values ('$IdEditore','$via','$numero','$IdCity','$loc','$cap','$telefono','$fax','$stato','$paese')";
            if ($conn->query($query_ins_indirizzo)=== true)     
                    {
                        echo "New record created successfully";
                    } 
            else 
                    {
                        echo "Error: " . $query_ins_indirizzo . "<br>" . $conn->error;
                        $errore=true;
                    }
            if($errore==false) 
                    {
                        $conn->query("Commit");
                        print "Transazione eseguite correttamente";
                        $transazione=true;
                    }
            else 
                {
                    $conn->query("rollback");
                    print "Transazione non eseguita - Rollback della transazione";
                }
        }
    else
                {
                $conn->query("rollback");
                print "Transazione non eseguita - Rollback della transazione";
                }
} // esiste editore       
//}
else
{
print "Editore gia' esistente "."<br>";
print '<a href="ins_Editori.php">Indietro</a>';
}
?>
