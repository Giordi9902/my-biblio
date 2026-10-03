<?php
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
$cognome=$_POST["cognome"];
$nome=$_POST["nome"];
$autore=$_POST["autore"];
$query_ins_autore="Insert INTO Autori (Cognome,Nome,Autore) values ('$cognome', '$nome', '$autore')";
if (esiste_autore($cognome,$nome,$autore,$conn)==0)
    {
        $query_ins_autore="Insert INTO Autori (Cognome,Nome,Autore) values ('$cognome', '$nome', '$autore')";
        if($conn->query($query_ins_autore))
            msg_show("Inserimento riuscito");
        else
            msg_show("Inserimento non risucito");
        $IdAutore=$conn->insert_id;
        $sql = "UPDATE Autori SET IdAutore='$IdAutore' WHERE IdAutoreKey='$IdAutore'";
        if($conn->query($sql))
            {
                $msg="Aggiornamento riuscito";
                msg_show($msg);
            }
        else
            {
                $msg="Error: " . $sql . "<br>" . $conn->error;
                msg_show($msg);
            }
        $msg="Autore inserito nella tabella Autori"."<br>"."IdAutore:".$IdAutore;
        msg_goback($msg);
    }
    else
        {
            msg_goback("Autore presente nella tabella Autori");
        }
?>
