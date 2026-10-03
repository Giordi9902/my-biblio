<?php
function data_oggi()
{
//$data_inserimento=date("Y-m-d");
return date("Y-m-d");
}
function data_ora_oggi()
{
return date("Y-m-d H:i:s");
}
function tempo_ora()
{
return date("H:i:s");
}
function base_path()
{
    if (!defined("BASE_PATH")) define('BASE_PATH', isset($_SERVER['DOCUMENT_ROOT']) ? $_SERVER['DOCUMENT_ROOT'] : substr($_SERVER['PATH_TRANSLATED'],0, -1*strlen($_SERVER['SCRIPT_NAME'])));
    return BASE_PATH;   
}
// Ricerca Lingua
function lingua($IdLingua, $conn)
{
$sql="Select * from Lingue where IdLingua=$IdLingua";
$lingua=$conn->query($sql);
$language=$lingua->fetch_assoc();
return $language['Lingua'];
}
// Ricerca Valuta
function valuta($IdValuta, $conn)
{
$sql="Select * from Valute where IdValuta=$IdValuta";
$valuta=$conn->query($sql);
$Valuta=$valuta->fetch_assoc();
return $Valuta['Valuta'];
}
function editore($IdEditore, $conn)
{
$sql="Select * from Editori where IdEditore=$IdEditore";
$qryeditore=$conn->query($sql);
$editore=$qryeditore->fetch_assoc();
$ed=$editore['Editore'];
return $ed;
}
function city_edizione($IdCityEdizione, $conn)
{
$sql="Select * from City where IdCity=$IdCityEdizione";
$qrycity=$conn->query($sql);
$city=$qrycity->fetch_assoc();
return $city['City'];
}
// Restituisce il numero d righe selezionate
function righe_selezionate($query)
{
return ($query->num_rows);
}
// Crea lista Autori
function elenco_autori($query)
{
$lista_autori="";
while ($record=$query->fetch_assoc())
{
$sql="select * from Autori where IdAutore=$record[IdAutore]";
$Autori=$conn->query($sql);
while ($rec_autori=$Autori->fetch_assoc())
{
$lista_autori=$lista_autori."<a href=sel_articoli.php?IdAutore=".$record['IdAutore'].">";
$lista_autori=$lista_autori.$rec_autori['Autore'].", ".$rec_autori['Nome'].";";
}
}
return $lista_autori;
}

function visualizza_pagina($Page=1, $query, $RecsPerPage, $numTotalRecs)
 {
   $PHP_SELF=$_SERVER['SCRIPT_NAME'];
 //print "Query in ingresso:".$query;
if($Page <= 1)
        {
          $Page = 1;
          $query = $query . " LIMIT 0, " . $RecsPerPage;
        }
      else
        {
	$query = $query . " LIMIT " . (($Page-1) * $RecsPerPage) . ", " .$RecsPerPage;
	}
		$result = $query;
        //echo "Query=".$query."<br>";
		$nav="<table align=center>";
        $nav.="<tr>";
$numPages = ceil($numTotalRecs / $RecsPerPage);
//echo "NumPages=".$numPages."=".$numTotalRecs."/".$RecsPerPage;
//if ($numPages>25) $numPages=25;
// Can we have a link to the previous page?
      if($Page > 1)
        $nav .= "<td class=notizie><a href='$PHP_SELF?page=" . ($Page-1) . "'>&lt;&lt; Prev</a> |</td>";

      for($i = 1; $i < $numPages+1; $i++)
      {
        if($Page == $i)
        {
          // Bold the page and dont make it a link
          $nav .= "<td class=notizie> <b>$i</b> |</td>";
        }
        else
        {
          // Link the page
          $nav .= "<td class=notizie> <a href='$PHP_SELF?page=$i'>$i</a> |</td>";
        }
      }

      // Can we have a link to the next page?
      if($Page < $numPages)
        $nav .= "<td class=notizie> <a href='$PHP_SELF?page=" . ($Page+1) . "'>Next &gt;&gt;</a></td>";
   $nav.="</tr>";
$nav=$nav."</table>";
	print $nav;
	//echo "Query in uscita:".$result;
	return($result);

}
function esiste_articolo($titolo,$IdRivista,$pagina,$conn)
{
$sql="Select Titolo, IdRivista, Pagina from articoli where (Titolo='$titolo') and (IdRivista=$IdRivista) and (Pagina=$pagina)";
$cerca_articolo=$conn->query($sql);
if (($cerca_articolo->num_rows)==0)
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
//-----------------------------------
// Function Esiste_rivista
function esiste_rivista($Idtestata, $numero, $mese, $anno,$conn)
{
$sql="Select IdTestata, Numero, Mese, Anno from Rivista where (IdTestata='$IdTestata') and (Numero='$numero') and (Mese='$mese') and (Anno='$anno')";
$cerca_rivista=$conn->query($sql);
if (($cerca_rivista->num_rows)==0)
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
// Funzione Esiste_editore
function esiste_indirizzo_editore($IdEditore, $Via, $Numero, $IdCity, $Localita, $Cap, $Telefono, $Fax,$conn)
{
$trovato=false;
$sql="Select $IdEditore, $Via, $Numero, $IdCity, $Localita, $Cap, $Telefono, $Fax from Indirizzi_Editori 
where IdEditore='$IdEditore' and Via='$Via' and Numero='$Numero' and Localita='$Localita' and Cap='$Cap' and Telefono='$Telefono' and Fax='$Fax'";
//print "Sql:".$sql;
/*
print "<br>";
$cerca_indirizzo=$conn->query($sql);
print "Errore:".$conn->error;
$righe=$cerca_indirizzo->num_rows;
*/
$righe=0;
if ($righe==0)
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
function getIdEdizione($Editore, $conn)
{
//print "getIdEditore <br>";
$sql="Select * from Editori where Editore='$Editore'";
//print "sql:".$sql."<br>";
$qryeditore=$conn->query($sql);
$IdEditore=$qryeditore->fetch_assoc();
//print "IdEdtoreKey:".$IdEditore['IdEditoreKey'];
return $IdEditore['IdEditoreKey'];
}
function esiste_editore($editore,$conn)
{
$trovato=false;
$sql="Select Editore from Editori where Editore='$editore'";
$cerca_editore=$conn->query($sql);
$righe=$cerca_editore->num_rows;
if ($righe==0)
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
function esiste_autore($cognome,$nome,$autore,$conn)
{
$trovato=0;
$sql="Select Autore,Cognome,Nome from Autori where (Autore='$autore') or (Cognome='$cognome' and Nome='$nome')";
//print "Sql:".$sql."<br>";
$cerca_autore=$conn->query($sql);
$righe=$cerca_autore->num_rows;
//msg_show("Numrighe=".$righe);
if ($righe==0)
{
$trovato=0;
}
else
{
$trovato=1;
}
//msg_show("Trovato=".$trovato);
return $trovato;
}
function esiste_libro($Titolo,$IdEditore,$volume, $tomo, $isbn,$conn)
{
$trovato=false;
//print "Esiste libro ($titolo,  $IdEditore,  $isbn)";
/*
print "Titolo:".$Titolo."<br>";
print "IdEditore:".$IdEditore."<br>";
print "Volume:".$volume."<br>";
print "Tomo:".$tomo."<br>";
*/
$sql_titolo="Select Titolo,IdEditore,Volume, Tomo from Biblios where Titolo='$Titolo' and IdEditore='$IdEditore' and Volume='$volume' and Tomo='$tomo'";
//$sql_titolo="Select Titolo,IdEditore,Volume from Biblios where Titolo='$Titolo' and IdEditore='$IdEditore' and Volume='$volume'";
//print "Sql:".$sql_titolo."<br>";
$cerca_titolo=$conn->query($sql_titolo);
$righe=$cerca_titolo->num_rows;
//print "Righe:".$righe."<br>";
if ($righe==0)
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
// Visualizza un messaggio
function msg_show($messaggio)
{
print "<DIV style=\"background-color:#FF4500; width:400px; padding:10px; margin-left:auto; margin-right:auto; margin-top:10px; border-radius:12px;\">";
       print $messaggio."<BR>";
print "</div>";
}
// Visualizza un messaggio e permette di tornare alla pagina pecedente
function msg_goback($messaggio)
{
print "<DIV style=\"background-color:#9ACD32; width:400px; padding:10px; margin-left:auto; margin-right:auto; margin-top:10px; border-radius:12px;\">";
       print $messaggio."<BR>";
       print "<a href=\"Javascript:history.back()\">Torna indietro</a>";
print "</div>";
}
function http_request($server, $port=80)
{ 
    echo "Pagina http_request";
    echo $server;
    $data = "<pre>\n"; 
    $query = "HEAD / HTTP/1.0"; 
    $fp = fsockopen($server, $port); 
    if ($fp)
            { 
                fputs($fp, $query."\r\n\n"); 
                while(($str=fgets($fp)) != "\r\n" )
                        {
                            $data .= $str; 
                            echo $data;
                        }
            fclose($fp);
            }
    return $data."</pre>\n"; 
}

function form_select_editore($conn):void
{
$sqlEditori="Select IdEditore,Editore From Editori Order By Editore";
$Editori=$conn->query($sqlEditori);
print "<select name=\"editore\">";
while ($record=$Editori->fetch_assoc())
{
print "<option value=".$record['IdEditore'].">".$record['Editore']."</option>" ;
}
print "</select>";
}
function esiste_Collana($Collana,$IdEditore,$conn)
{
$trovato=false;
$sql_Collana="Select Collana,IdEditore where Collana='$titolo' and IdEditore='$IdEditore'";
$cerca_Collana=$conn->query($sql_Collana);
$righe=$cerca_Collana->num_rows;
if ($righe==0)
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}

// Software realizzato da Autore originale
// (C) Autore originale
function crea_menu($page,$conn)
{
//  echo "Page=".$page;
if($conn->connect_error) echo "errore di connessione";
$sql="Select * From menu where idPage=".$page. " order by IdOrder";
$menu = $conn->query($sql);
print '<ul>';
while ($record=$menu->fetch_assoc())
{
print "<li>";
print "<a href=".$record['MenuLink'].">".$record['Menu']."</a>";
print "</li>";
}
print "</ul>";
}
function dbconnect()
{
  //echo "ciao";
$conn=new mysqli('localhost', 'root', '********','Biblioteca');
if ($conn->connect_error) {
  die("connessione fallita: " . $conn->connect_error);
  exit;
}
return $conn;
}
//-------------------------------------------------------
//Aggiornamento registro libri
//-------------------------------------------------------
 function aggiorna_registro_libro($conn,$IdLibro):int
 {
 $errore=false;
 $registro_aggiornato=false;
  $query_insert="Insert into RegistroLibri (IdLibroKey) values ($IdLibro);";
//msg_show($query_insert);
                    if ($conn->query($query_insert))
                    {
                    $registro_aggiornato=true;
                    //msg_show("Registro Libri aggiornato");
                    $errore=false;
                    }
                    else
                    {
                    $registro_aggiornato=false;
                    //msg_show("Registro Libri non aggiornato");
                    $errore=true;
                    }
return $errore;
}
//-------------------------------------------------------
//  Aggiornamento CollanaLibri
//-------------------------------------------------------
function aggiorna_Collana_libri($conn,$IdLibro,$IdCollana,$NumeroCollana):int
{
$errore=0;
$query_insert="Insert into CollanaLibri (IdLibroKey,IdCollana,NumeroCollana) values ('$IdLibro','$IdCollana','$NumeroCollana')";
msg_show($query_insert);
                    if ($conn->query($query_insert))
                        {
                            //$Collanalibri_aggiornato=1;
                            $errore=0;
                        }
                    else
                        {
                            //$Collanalibri_aggiornato=0;
                            $errore=1;
                      }
if($errore==1)
return 1;
else 
return 0;
}
//-------------------------------------------------------
//  Aggiornamento Editore_Libri
//-------------------------------------------------------
function aggiorna_Editore_libri($conn,$IdLibro,$IdEditore):int
{
$errore=0;
$query_insert="Insert into Editori_Libri (IdLibroKey,IdEditore) values ('$IdLibro','$IdEditore');";
//msg_show($query_insert);
                    if ($conn->query($query_insert))
                        {
                            //$Collanalibri_aggiornato=1;
                            $errore=0;
                        }
                    else
                        {
                            //$Collanalibri_aggiornato=0;
                            $errore=1;
                      }
if($errore==1)
return 1;
else
return 0;
}
//-------------------------------------------------------
//Aggiornamento Autori
//-------------------------------------------------------
function aggiorna_autori($conn,$IdLibro):int
{
  //echo "Inserendo gli Autori ";
 // print_r($_POST["Autori"]);
foreach($_POST["Autori"] as $IdAutore)
                        {
                            $qry_ins_autori="Insert into AutoriLibri (IdAutore,IdLibroKey) values ('$IdAutore','$IdLibro')";
                           // msg_show($qry_ins_autori);
                            if ($conn->query($qry_ins_autori))
                                $errore=0;
                            else
                                $errore=1;
                        } 
//echo "Errore=".$errore;
return $errore;
}
//Inserisci elenco autori tramite tagify
function aggiorna_autori_json($conn,$IdLibroKey,$autori_json):int
{
$autori_array = json_decode($autori_json, true);
$errore=false;
foreach ($autori_array as $autore) {
    $nome = $conn->real_escape_string($autore['value']);

    // Se non esiste, lo inserisco
    $result = $conn->query("SELECT IdAutoreKey FROM Autori WHERE Autore = '$nome'");
    if ($result->num_rows == 0) {
        $errore=$conn->query("INSERT INTO Autori (Autore) VALUES ('$nome')");
        $id_autore = $conn->insert_id;
    } else {
        $row = $result->fetch_assoc();
        $id_autore = $row['IdAutoreKey'];
    }

    // Inserisco relazione libro-autore
    $errore=$conn->query("INSERT INTO AutoriLibri (IdLibroKey, IdAutore) VALUES ('$IdLibroKey', '$id_autore')");
}
return $errore;
}
//Inserisci elenco autori tramite tagify
function aggiorna_autori_tutorial_json($conn,$IdTutorialKey,$autori_json):int
{
$autori_array = json_decode($autori_json, true);
$errore=false;
foreach ($autori_array as $autore) {
    $nome = $conn->real_escape_string($autore['value']);
    // Se non esiste, lo inserisco
    $result = $conn->query("SELECT IdAutoreKey FROM Autori WHERE Autore = '$nome'");
    if ($result->num_rows == 0) {
        $errore=$conn->query("INSERT INTO Autori (Autore) VALUES ('$nome');");
        $id_autore = $conn->insert_id;
    } else {
        $row = $result->fetch_assoc();
        $id_autore = $row['IdAutoreKey'];
    }

    // Inserisco relazione tutorial-autore
    $query="INSERT INTO AutoriTutorial (IdTutorialKey, IdAutore) VALUES ($IdTutorialKey,$id_autore)";
    $errore=$conn->query($query);
}
return $errore;
}
//Inserisci elenco discipline tramite tagify
function aggiorna_Discipline_Libri_json($conn,$IdLibroKey,$discipline_json):int
{
$discipline_array = json_decode($discipline_json, true);
$errore=false;
foreach ($discipline_array as $disciplina) {
    $nome = $conn->real_escape_string($disciplina['value']);

    // Se non esiste, lo inserisco
    $result = $conn->query("SELECT IdDisciplina FROM Disciplina WHERE Disciplina = '$nome'");
    if ($result->num_rows == 0) {
        $errore=$conn->query("INSERT INTO Disciplina (Disciplina) VALUES ('$nome')");
        $id_disciplina = $conn->insert_id;
    } else {
        $row = $result->fetch_assoc();
        $id_disciplina = $row['IdDisciplina'];
    }

    // Inserisco relazione disciplina_libro
    $errore=$conn->query("INSERT INTO Discipline_Libri (IdLibroKey, IdDisciplina) VALUES ('$IdLibroKey', '$id_disciplina')");
}
return $errore;
}
//Inserisci elenco discipline tramite tagify
function Aggiorna_Discipline_Tutorial_json($conn,$IdTutorial,$discipline_json):int
{
$discipline_array = json_decode($discipline_json, true);
$errore=false;
msg_show("IdTutorial:".$IdTutorial);
foreach ($discipline_array as $disciplina) {
    $nome = $conn->real_escape_string($disciplina['value']);

    // Se non esiste, lo inserisco
    $result = $conn->query("SELECT IdDisciplina FROM Disciplina WHERE Disciplina = '$nome'");
    if ($result->num_rows == 0) {
        $errore=$conn->query("INSERT INTO Disciplina (Disciplina) VALUES ('$nome')");
        $id_disciplina = $conn->insert_id;
    } else {
        $row = $result->fetch_assoc();
        $id_disciplina = $row['IdDisciplina'];
    }

    // Inserisco relazione disciplina_libro
    $errore=$conn->query("INSERT INTO Discipline_Tutorial (IdTutorialKey, IdDisciplina) VALUES ($IdTutorial, $id_disciplina)");
}
return $errore;
}
//Inserisci elenco Collane_Libri tramite tagify
function aggiorna_Collana_Libri_json($conn,$IdLibroKey,$collana_json,$IdEditore,$Numero_Collana):int
{
$collana_array = json_decode($collana_json, true);
$errore=false;
if($collana_array!=null)
{
foreach ($collana_array as $collana) {
    $nome = $conn->real_escape_string($collana['value']);

    // Se non esiste, lo inserisco
    $result = $conn->query("SELECT IdCollana FROM Collana WHERE Collana = '$nome';");
    if ($result->num_rows == 0) {
        $errore=$conn->query("INSERT INTO Collana (Collana,IdEditore) VALUES ('$nome','$IdEditore');");
        $id_collana = $conn->insert_id;
    } else {
        $row = $result->fetch_assoc();
        $id_collana = $row['IdCollana'];
    }

    // Inserisco relazione disciplina_libro
    $errore=$conn->query("INSERT INTO CollanaLibri (IdLibroKey, IdCollana,NumeroCollana) VALUES ('$IdLibroKey', '$id_collana','$Numero_Collana');");
}
}
return $errore;
}
//-------------------------------------------------------
//Aggiornamento Biblioteca
//-------------------------------------------------------
function aggiorna_biblioteca($conn,$IdLibrokey,$IdBiblioteca):int
{
$errore=0;
$qry_ins_biblioteca="Insert into BibliotecaLibri (IdLibroKey,IdBiblioteca) values ('$IdLibrokey','$IdBiblioteca')";
                            //msg_show($qry_ins_biblioteca);
                            if($conn->query($qry_ins_biblioteca))
                            $errore=0;
                            else
                            $errore=1;
//echo "Errore=".$errore;
  return $errore;
}
//-------------------------------------------------------
//Aggiornamento Sottotitolo
//-------------------------------------------------------
function aggiorna_sottotitolo($conn,$IdLibrokey,$SottoTitolo):int
{
$errore=0;
$qry_ins_sottotitolo="Insert into SottoTitoloLibro (IdLibroKey,Sottotitolo) values ('$IdLibrokey','$SottoTitolo')";
                            //msg_show($qry_ins_sottotitolo);
                            if($conn->query($qry_ins_sottotitolo))
                            $errore=0;
                            else
                            $errore=1;
  return $errore;
}
//-------------------------------------------------------
//Aggiornamento Stato Conservativo Libro
// 23/03/2016
//-------------------------------------------------------
function aggiorna_Stato_Conservativo_Libri($conn,$IdLibrokey,$statoconservativo):int
{
$errore=0;
$qry_ins_statoconservativo="Insert into StatoConservativoLibro (IdLibroKey,IdStatoConservativo) values ($IdLibrokey,$statoconservativo)";
                            msg_show($qry_ins_statoconservativo);
                            if($conn->query($qry_ins_statoconservativo))
                            $errore=0;
                            else
                            $errore=1;
  return $errore;
}


//-------------------------------------------------------
// Aggiornamento Discipline
//-------------------------------------------------------
function aggiorna_discipline($conn,$IdLibro):int
{
  //mysqli_report(MYSQLI_REPORT_ALL);
  $errore=0;
  try {
foreach($_POST["Disciplina"] as $IdDisciplina)
                        {
                            $qry_ins_Disciplina="Insert into Discipline_Libri (IdLibroKey,IdDisciplina) values ($IdLibro, $IdDisciplina)";
                            //msg_show($qry_ins_Disciplina);
                            if($conn->query($qry_ins_Disciplina))
                              $errore=0;
                          else
                            $errore=1;
                      }
  }
  catch (mysqli_sql_exception $e) {
    error_log($e->__toString());
}
//echo "Errore=".$errore;
return $errore;
}

//-------------------------------------------------------
// Aggiornamento Codici Libri
//-------------------------------------------------------
function aggiorna_Codici_Libri($conn,$codici,$IdLibro):int
{
  $errore=0;
  foreach($codici as $x => $x_codice) 
          {
              if($x_codice!='')
                {
                  $sqlcodici ="select * from TipoCodiciLibro where Tipo_Codici_Libro='$x';";
                  //msg_show($sqlcodici);
                  //$query_codici=$conn->query($sqlcodici);
                  /*if ($conn->error) {
                    try {
                        throw new Exception("MySQL error $conn->error <br> Query:<br> $sqlcodici", $conn->errno);
                        } catch(Exception $e ) {
                                                echo "Error No: ".$e->getCode(). " - ". $e->getMessage() . "<br >";
                                                echo nl2br($e->getTraceAsString());
                                                }
                                    }
                  if(!$conn->error)
                  echo "errore=".$conn->error;
                  if($query_codici)
                  {
                     printf("Error message: %s\n", $conn->error);
                     msg_show("Query eseguita");
                  }
                  else
                    msg_show("Errore:".$conn->error);*/
                  $query_codici=mysqli_query($conn,$sqlcodici);
                  //if(!$query_codici)
                   // echo "Errore=".mysqli_error($conn);
                  $codice_libro=$query_codici->fetch_assoc();
                  $IdCodice=$codice_libro["IdTipoCodiceLibro"];
                  //msg_show("Codice_Libro=".$IdCodice);
                  //msg_show("Codice_Libro=".$x_codice);
                  $sqlCodici_Libri="insert into Codici_Libri (IdLibroKey,Idcodicelibri,codice) values ($IdLibro,$IdCodice,'$x_codice')";
                  //msg_show($sqlCodici_Libri);
                  if($conn->query($sqlCodici_Libri))
                    $errore=0;
                  else
                    $errore=1;
               }
         }
//echo "Errore codici libri=".$errore;
return $errore;
}
//-------------------------------------------------------
// Aggiornamento IdLibro
//-------------------------------------------------------
function aggiorna_idlibro($conn,$IdLibro):int
{
$errore=0;
                  // msg_show("IdLibro:".$IdLibro);

                    $sql = "UPDATE Biblios SET IdLibro='$IdLibro' WHERE IdLibroKey='$IdLibro'";
                    //msg_show($sql);
                    if($conn->query($sql))
                        {
                            //msg_show("Aggiornamento IdLibro riuscito");
                            $book_update=1;
                        }
                    else
                        {
                            $errore=1;
                            $book_update=0;
                        } 
               
return $errore;
}
?>


