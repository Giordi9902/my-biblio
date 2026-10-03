<?php
/*ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);*/
include $_SERVER['DOCUMENT_ROOT']."/funzioni/funzioni.php";
$conn=dbconnect();
$Titolo=$_POST["titolo"];
$Titolo=mysqli_real_escape_string($conn,$Titolo);
$SottoTitolo=$_POST["sottotitolo"];
$SottoTitolo=mysqli_real_escape_string($conn,$SottoTitolo);
$Sommario=$_POST["sommario"];
$Sommario=mysqli_real_escape_string($conn,$Sommario);
$tipotutorial = $_POST['tipotutorial']; // es: "Cartaceo"
$data_pubblicazione=$_POST["data_pubblicazione"];
if(isset($_POST["numero_edizione"]))
$numero_edizione=$_POST["numero_edizione"];
else
    $numero_edizione=0;
if(isset($_POST["parte"]))
$parte=$_POST["parte"];
else
    $parte=1;
$lingua=$_POST["lingua"];
$Disciplina=$_POST["Disciplina"];// Le discipline sono multiple
$pagine=$_POST["pagine"];
$Autori=$_POST["autori"];
$autori_json = $_POST["autori"];
$discipline_json=$_POST["Disciplina"];
$datainserimento=data_ora_oggi();
/*if(esiste_libro($Titolo,$IdEditore,$volume, $tomo, $isbn,$conn)==true)
{
//msg_show("Libro esistente in biblioteca");
$esiste_tutorial=true;
}
else
$esiste_libro=false;*/
$esiste_tutorial=false;
$errore=false;
if(!$esiste_tutorial)
    {
        //msg_show("Libro non esistente");
                $query_ins_tutorial="Insert INTO Tutorial (Titolo, Sottotitolo, Sommario,Parte,DataPubblicazione, Numero_Edizione, IdLingua,Numero_Pagine,TipoTutorial)
                        values ('$Titolo','$SottoTitolo','$Sommario',$parte,'$data_pubblicazione',$numero_edizione,$lingua,$pagine,'$tipotutorial')";
       //msg_show($query_ins_tutorial);
        //echo "Query: ".$query_ins_libro."<br>";
        $conn->query("Start transaction");
        //msg_show("Transaction started");
        $result=$conn->query($query_ins_tutorial);
        if ($result)
            {
               // msg_show("New record created successfully");
                $inserted_tutorial=true;
                $IdTutorial=$conn->insert_id;
                msg_show("IdTutorial:".$IdTutorial);
                $errore=false;
            }
        else
            {
                $inserted_tutorial=false;
                $errore=true;
               // msg_show("No record inserted");
            }
            //-------------------------------------------------------
             //  Aggiornamento registro libri
            //-------------------------------------------------------
                    //$registro_aggiornato=0;
                    //msg_show("Registro libri da aggiornare con".$IdLibro);
                    //$errore = aggiorna_registro_tutorial($conn, $IdTutorial);
                   /*if(!$errore)
                    msg_show("Registro libri aggiornato");
                    else
                    msg_show("Registro libri non aggiornato");*/
            if(!$errore)
                {

                    //-------------------------------------------------------
                    //Aggiornamento Autori
                    //-------------------------------------------------------
                    //$errore=aggiorna_autori($conn,$IdLibro);
                    //$errore=aggiorna_autori_json($conn,$IdLibro,$autori_json);
                    $result= aggiorna_autori_tutorial_json($conn,$IdTutorial,$autori_json);
                    if ($result)
                        {
                           // msg_show("New record created successfully");
                $errore=false;
            }
        else
            {
                $errore=true;
               // msg_show("No record inserted");
            }

                    //-------------------------------------------------------
                    // Aggiornamento Discipline Tutorial
                    //-------------------------------------------------------
                    $result=Aggiorna_Discipline_Tutorial_json($conn,$IdTutorial,$discipline_json);
                    if($result){
                        $errore=false;
                    //msg_show("Discipline aggiornata");
                    }
                    else
                    {
                    //msg_show("Discipline non aggiornata");
                    $errore=true;
                    }
                    //-------------------------------------------------------
                    // Aggiornamento Codici Libri
                    //-------------------------------------------------------

                  /* if(!$errore)
                    msg_show("Codici Libri aggiornata");
                    else
                    msg_show("Codici libri non aggiornata");*/
                    //-------------------------------------------------------
                    //Aggiornamento Biblioteca
                    //-------------------------------------------------------
                    //-------------------------------------------------------
                    // Aggiornamento Stato Conservativo Libri
                    //-------------------------------------------------------
                    //$errore=aggiorna_Stato_Conservativo_Libri($conn,$IdLibro,$statoconservativo);
                  //if(!$errore)
                   // msg_show("Stato Conservativo");
                   // else
                    //msg_show("Stato Conservativo non aggiornata");
                    //-------------------------------------------------------
                    //Aggiornamento Biblioteca
                    //--
                    //$errore=aggiorna_biblioteca($conn,$IdLibro,$IdBiblioteca);
                   /* if(!$errore)
                    msg_show("BibliotecaLibri aggiornata");
                    else
                    msg_show("Bibliotecalibri non aggiornata");*/

                    //-------------------------------------------------------
                    //Aggiornamento Sottotitolo
                    //-------------------------------------------------------
                   /* if($SottoTitolo!="")
                    {
                    $errore=aggiorna_sottotitolo($conn,$IdLibro,$SottoTitolo);
                    }
                    //$errore=0;
                    */
                    //-------------------------------------------------------
                    // Esecuzione della transazione se non ci sono errori
                    //-------------------------------------------------------
                    if(!$errore)
                        {
                            $conn->query("Commit");
                            msg_show("Transazione eseguita correttamente");
                            msg_show("Tutorial ".$IdTutorial);
                            $transazione=true;
                        }
                    else
                        {
                            $conn->query("rollback");
                            msg_show ("Transazione non eseguita - Rollback della transazione");
                        }
            }
            //------------------------------------------------------------
            // Rollback della transazione perchè si sono verificati errori
            //------------------------------------------------------------
            else
                {
                    $conn->query("rollback");
                    msg_show ("Transazione non eseguita - Rollback della transazione");

                    }

}
else
{
msg_show("Tutorial già esistente");
}
//if($transazione) display_book();
?>

