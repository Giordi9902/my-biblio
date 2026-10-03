<?php
include $_SERVER['DOCUMENT_ROOT']."/script/dbconnect.php";
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$IdEditore=$_POST["ideditore"];
$Collana=$_POST["Collana"];
/*echo "Editore:".$Ideditore;
echo "<br>";
echo "Collana:".$Collana;
echo "<br>";
*/
$errore=false;
$transaction=false;
if (esiste_Collana($Collana,$IdEditore,$conn))
print ("Collana già esistente");
else
{
$conn->query("Start transaction");
$sql_ins_Collana="Insert INTO Collana (IdEditore, Collana) values ('$IdEditore','$Collana')";
//print "query:".$sql_ins_Collana;
//echo "<br>";
//$query_ins=$conn->query($sql_ins_Collana);
//print "Errore:".$conn->sqlstate;
/*if($conn->error==="") 
{
	$errore=false;
	print "Errore:-->".$errore;
}*/
   if ($conn->query($sql_ins_Collana)=== true)     
            {
                echo "New record created successfully";
            } 
    else 
            {
                echo "Error: " . $query_ins_Collana . "<br>" . $conn->error;
                $errore=true;
            }
/*
else 
            {
                echo "Error: " . $query_ins_Collana . "<br>" . $conn->error;
                $errore=true;
                print "Errore:".$errore;
            }
            */
if($errore===false)
{
	$conn->query("commit");
	print "Transazione eseguita correttamente";
}
else {
		$conn->query("rollback");
		print "Transazione non eseguita!";
	}
}
?>
