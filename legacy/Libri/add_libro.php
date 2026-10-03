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
$IdEditore=$_POST["editore"];
$tipolibro = $_POST['tipolibro']; // es: "Cartaceo"
$IdEditore_json=$_POST["editore"];
$volume=$_POST["volume"];
$tomo=$_POST["tomo"];
if(isset($_POST["Collana"]))
{
    $Collana=$_POST["Collana"];
$collana_json=$_POST["Collana"];
}
/*else
    $Collana=0;
    */
if(isset($_POST["numero_Collana"]))
$numero_Collana=$_POST["numero_Collana"];
else
    $numero_Collana=0;
$anno_edizione=$_POST["anno_edizione"];
if(isset($_POST["numero_edizione"]))
$numero_edizione=$_POST["numero_edizione"];
else
    $numero_edizione=0;
$prezzo=$_POST["prezzo"];
$valuta=$_POST["valuta"];
//$prestato=$_POST["prestato"];
$lingua=$_POST["lingua"];
$Disciplina=$_POST["Disciplina"];// Le discipline sono multiple
$locazione=$_POST["locazione"];
$IdCityEdizione=$_POST["IdCityEdizione"];
$pagine=$_POST["pagine"];
$pag_intro=$_POST["pag_intro"];
$statoconservativo=$_POST["statoconservativo"];
$TipoCopertina=$_POST["TipoCopertina"];
$IdBiblioteca=$_POST["IdBiblioteca"];
$Autori=$_POST["autori"];
$autori_json = $_POST["autori"];
$discipline_json=$_POST["Disciplina"];
$datainserimento=data_ora_oggi();
//Creazione array con codici dei libri
$codici=array();
if (isset($_POST["bn"]))
{
$BN=$_POST["bn"];
$key="BN";
$codici[$key]=$BN;
//print "bn=".$BN."<BR>";
}
if(isset($_POST["isbn13"]))
{
$isbn=$_POST["isbn13"];//isbn13
$key="ISBN13";
$codici[$key]=$isbn;
//print "isbn13=".$isbn."<br>";
}
if(isset($_POST["isbn10"]))
{
$isbn10=$_POST["isbn10"];
$key="ISBN10";
$codici[$key]=$isbn10;
//print "isbn10=".$isbn10."<br>";
}
if (isset($_POST["cl"]))
{
$cl=$_POST["cl"];
$key="CL";
$codici[$key]=$cl;
//print "cl=".$cl."<br>";
}
if (isset($_POST["ean"]))
{
$ean=$_POST["ean"];
$key="EAN";
$codici[$key]=$ean;
//print "ean=".$ean."<br>";
}
if (isset($_POST["issn"]))
{
$issn=$_POST["issn"];
$key="ISSN";
$codici[$key]=$issn;
//print "issn=".$issn."<br>";
}
if(!isset($numero_Collana)) $numero_Collana=0;
$transazione=false;
if(esiste_libro($Titolo,$IdEditore,$volume, $tomo, $isbn,$conn)==true)
{
//msg_show("Libro esistente in biblioteca");
$esiste_libro=true;
}
else
$esiste_libro=false;
$errore=false;
if(!$esiste_libro)
    {
        //msg_show("Libro non esistente");
                $query_ins_libro="Insert INTO Biblios (Titolo, IdEditore, Volume, Tomo, Anno_Edizione, Numero_Edizione, Prezzo, IdValuta, IdLingua, IdPosizione,Pagine,
                            PagIntro, StatoConservativo,Inserimento,IdTipoCopertina,IdCityEdizione,IdBookType)
                        values ('$Titolo','$IdEditore','$volume','$tomo','$anno_edizione','$numero_edizione','$prezzo','$valuta','$lingua','$locazione',
                                '$pagine','$pag_intro','$statoconservativo','$datainserimento','$TipoCopertina','$IdCityEdizione','$tipolibro')";
       // msg_show($query_ins_libro);
        //echo "Query: ".$query_ins_libro."<br>";
        $conn->query("Start transaction");
        //msg_show("Transaction started");
        $result=$conn->query($query_ins_libro);
        if ($result)
            {
                //msg_show("New record created successfully");
                $inserted_book=true;
                $IdLibro=$conn->insert_id;
                $errore=false;
            }
        else
            {
                $inserted_book=false;
                $errore=true;
               // msg_show("No record inserted");
            }
            //-------------------------------------------------------
             //  Aggiornamento registro libri
            //-------------------------------------------------------
                    $registro_aggiornato=0;
                    //msg_show("Registro libri da aggiornare con".$IdLibro);
                    $errore = aggiorna_registro_libro($conn, $IdLibro);
                   /*if(!$errore)
                    msg_show("Registro libri aggiornato");
                    else
                    msg_show("Registro libri non aggiornato");*/
            if(!$errore)
                {
                    //-------------------------------------------------------
                    //  Aggiornamento CollanaLibri
                    //-------------------------------------------------------
                    //msg_box("Sto per aggiornare Collana Libri");
                    //if($numero_Collana!=0)
                   // {
                    //echo "Sto per aggiornare Collana Libri";
                    $errore=aggiorna_Collana_Libri_json($conn,$IdLibro,$collana_json,$IdEditore,$numero_Collana);
                    /*if(!$errore)
                    msg_show("Collana libri aggiornata");
                    else
                    msg_show("Collana libri non aggiornata");
                    */
                    //}
                    //-------------------------------------------------------
                    //  Aggiornamento CollanaLibri
                    //-------------------------------------------------------
                    $errore=aggiorna_Editore_libri($conn,$IdLibro,$IdEditore);
                    /*if(!$errore)
                    msg_show("Editore libri aggiornata");
                    else
                    msg_show("Editore libri non aggiornata");*/
                    //-------------------------------------------------------
                    //Aggiornamento Autori
                    //-------------------------------------------------------
                    //$errore=aggiorna_autori($conn,$IdLibro);
                    $errore=aggiorna_autori_json($conn,$IdLibro,$autori_json);
                   /*if(!$errore)
                    msg_show("Autori libri aggiornata");
                    else
                    msg_show("Autori libri non aggiornata");*/
                    //-------------------------------------------------------
                    // Aggiornamento Discipline Libri
                    //-------------------------------------------------------
                    //$errore=aggiorna_discipline($conn,$IdLibro,$discipline);
                    $errore=aggiorna_Discipline_Libri_json($conn,$IdLibro,$discipline_json);
                    /*if(!$errore)
                    msg_show("Discipline aggiornata");
                    else
                    msg_show("Discipline non aggiornata");*/
                    //-------------------------------------------------------
                    // Aggiornamento Codici Libri
                    //-------------------------------------------------------
                    $errore=aggiorna_Codici_Libri($conn,$codici,$IdLibro);
                  /* if(!$errore)
                    msg_show("Codici Libri aggiornata");
                    else
                    msg_show("Codici libri non aggiornata");*/
                    //-------------------------------------------------------
                    // Aggiornamento Stato Conservativo Libri
                    //-------------------------------------------------------
                    $errore=aggiorna_Stato_Conservativo_Libri($conn,$IdLibro,$statoconservativo);
                  /*if(!$errore)
                    msg_show("Stato Conservativo");
                    else
                    msg_show("Stato Conservativo non aggiornata");*/
                    //-------------------------------------------------------
                    //Aggiornamento Biblioteca
                    //-------------------------------------------------------
                    $errore=aggiorna_biblioteca($conn,$IdLibro,$IdBiblioteca);
                   /* if(!$errore)
                    msg_show("BibliotecaLibri aggiornata");
                    else
                    msg_show("Bibliotecalibri non aggiornata");*/

                    //-------------------------------------------------------
                    //Aggiornamento Sottotitolo
                    //-------------------------------------------------------
                    if($SottoTitolo!="")
                    {
                    $errore=aggiorna_sottotitolo($conn,$IdLibro,$SottoTitolo);
                    }
                    //$errore=0;
                    //-------------------------------------------------------
                    // Esecuzione della transazione se non ci sono errori
                    //-------------------------------------------------------
                    if(!$errore)
                        {
                            $conn->query("Commit");
                            msg_show("Transazione eseguita correttamente");
                            msg_show("Libro ".$IdLibro);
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
msg_show("Libro già esistente");
}
if($transazione) display_book();
?>

