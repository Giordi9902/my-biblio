<?
function data_oggi()
{
//$data_inserimento=date("Y-m-d");
return date("Y-m-d");
}
function tempo_ora()
{
return date("H:i:s");
}

// Ricerca Lingua
function lingua($IdLingua)
{
$lingua=mysqli_query("Select * from tabellalingue where IdLingua=$IdLingua");
$language=mysqli_fetch_array($lingua);
return $language[Cod_Lingua];
}
function city_edizione($IdCityEdizione)
{
$city=mysqli_query("Select * from tabella_city where IdCity=$IdCityEdizione");
$city=mysqli_fetch_array($city);
return $city[City];
}

function editore($IdEditore)
{
$editore=mysqli_query("Select * from Editori where IdEditore=$IdEditore");
$editore=mysqli_fetch_array($editore);
return $editore[Editore];
}
// Crea lista Autori
function elenco_autori($query)
{
$lista_autori="";
while ($record=mysqli_fetch_array($query))
{
$Autori=mysqli_query("select * from Autori where IdAutore=$record[IdAutore]");
while ($rec_autori=mysqli_fetch_array($Autori))
{
$lista_autori=$lista_autori."<a href=sel_articoli.php?IdAutore=".$record[IdAutore].">";
$lista_autori=$lista_autori.$rec_autori[Autore].", ".$rec_autori[Nome].";";
}
}
return $lista_autori;
}
function visualizza_pagina($Page=1, $query, $RecsPerPage, $numTotalRecs)
 {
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
                $nav="<table align=center>";
$numPages = ceil($numTotalRecs / $RecsPerPage);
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
$nav=$nav."</table>";
        print $nav;
        return($result);

}

function msg_goback($messaggio)
{
print '<table align=center bgcolor="#1EB3E5">
  <tbody>
    <tr>
      <td align=center>';
       print $messaggio;
       print '</td>
        </tr>
    <tr>
      <td align=center>';
       print "<a href=\"Javascript:history.back()\">Torna indietro</a>";
       print '</td>
        </tr>
  </tbody>
</table>';
}
// Function Votato
function votato($IdUser,$IdSondaggio)
{
$trovato=false;
$cerca_votante=mysqli_query("Select IdUser, IdSondaggio from UtentiSondaggi where (IdSondaggio='$IdSondaggio') and (IdUser='$IdUser')");
if ((mysqli_affected_rows()==0))
{
$trovato=false;
}
else
{
$trovato=true;
}
return $trovato;
}
// Function Votato
function votato_articolo($IdUser,$IdArticolo)
{
$trovato=false;
$cerca_votante=mysqli_query("Select IdUser, IdArticolo from UtentiArticoli where (IdArticolo='$IdArticolo') and (IdUser='$IdUser')");
if ((mysqli_affected_rows()>0))
{
$trovato=true;
}
else
{
$trovato=false;
}
return $trovato;
}
function ins_voto($IdUser,$data_voto,$ora_voto,$IdSondaggio, $IdRisposta,$hostname)
{
$voto_inserito=false;
if ($IdRisposta!=null)
{
$query="insert into UtentiSondaggi (IdUser,
DataVoto, 
OraVoto, 
IdSondaggio,
IdRisposta,
Remote_Address) 
  values('$IdUser',
  '$data_voto',
  '$ora_voto',
'$IdSondaggio',
'$IdRisposta',
 '$hostname')";
$result=mysqli_query("$query") or die(mysqli_error());
if (mysqli_affected_rows()>0)
$voto_inserito=true;
else
$voto_inserito=false;
}
return $voto_inserito;
}
function ins_voto_articolo($IdUser,$data_voto,$ora_voto,$IdArticolo, $IdVoto,$hostname)
{
$voto_inserito=false;
if ($IdArticolo!=null)
{
$query="insert into UtentiVotiArticoli (IdUser,
DataVoto, 
OraVoto, 
IdArticolo,
IdVoto,
Remote_Address) 
  values('$IdUser',
  '$data_voto',
  '$ora_voto',
'$IdArticolo',
'$IdVoto',
 '$hostname')";
$result=mysqli_query("$query") or die(mysqli_error());
if (mysqli_affected_rows()>0)
$voto_inserito=true;
else
$voto_inserito=false;
}
return $voto_inserito;
}
function update_voto($IdSondaggio,$IdRisposta)
{
$trova_voto="select IdSondaggio,IdRisposta from VotiSondaggi where (IdSondaggio='$IdSondaggio') and (IdRisposta='$IdRisposta')";
$result=mysqli_query($trova_voto);
if (mysqli_affected_rows()>0)
{
$qry_updatevoto="update VotiSondaggi set voti=voti+1 where (IdSondaggio='$IdSondaggio') and (IdRisposta='$IdRisposta')";
$result=mysqli_query($qry_updatevoto);
}
else
{
$ins_voto="Insert into VotiSondaggi (IdSondaggio, IdRisposta, Voti) values ('$IdSondaggio','$IdRisposta','1')";
$result=mysqli_query($ins_voto);
}
}
function update_voto_articolo($IdArticolo,$IdVoto)
{
$trova_voto="select IdArticolo,IdVoto from VotiArticoli where (IdArticolo='$IdArticolo') and (IdVoto='$IdVoto')";
$result=mysqli_query($trova_voto);
if (mysqli_affected_rows()>0)
{
$qry_updatevoto="update VotiArticoli set voti=voti+1 where (IdArticolo='$IdArticolo') and (IdVoto='$IdVoto')";
$result=mysqli_query($qry_updatevoto);
}
else
{
$ins_voto="Insert into VotiArticoli (IdArticolo, IdVoto, Voti) values ('$IdArticolo','$IdVoto','1')";
$result=mysqli_query($ins_voto);
}
}

// Restituisce l'ultimo articolo inserito
function last_art()
{
$Id=0;
$qry=mysqli_query("Select IdArticolo From Articoli order by DataInserimento asc Limit 1"); // $Id,$Id");
$record=mysqli_fetch_array($qry);
$Id=$record['IdArticolo'];
return ($Id);
}
// Restituisce gli ultimi articoli inseriti
function ultimi_articoli($n)
{
$a=array();
$Id=0;
$i=1;
$qry=mysqli_query("Select IdArticolo From Articoli where TipoArticolo!='Editoriale' order by DataInserimento desc Limit $n"); // $Id,$Id");
while ($record=mysqli_fetch_array($qry))
$a[$i++]=$record['IdArticolo'];
return ($a);
}
function ultimo_Editoriale()
{
$Id=0;
$qry=mysqli_query('Select IdArticolo From Articoli where TipoArticolo="Editoriale" order by DataInserimento desc Limit 1'); // $Id,$Id");
$record=mysqli_fetch_array($qry);
$Id=$record['IdArticolo'];
return ($Id);
}
function ultima_newsletter()
{
$Id=0;
$qry=mysqli_query('Select IdArticolo From MessaggiNewsletter order by DataInserimento,OraInserimento desc Limit 1'); // $Id,$Id");
$record=mysqli_fetch_array($qry);
$Id=$record['IdArticolo'];
return ($Id);
}
function ultima_rassegna()
{
$Id=0;
$qry=mysqli_query('Select IdRassegna From RassegnaStampa  order by DataInserimento asc Limit 1'); // $Id,$Id");
$record=mysqli_fetch_array($qry);
$Id=$record['IdRassegna'];
return ($Id);
}
// Restituisce un articolo scelto a caso
function random_art()
{
$Id=0;
$qry=mysqli_query("SELECT IdArticolo FROM Articoli ORDER BY RAND(NOW()) LIMIT 1");
$record=mysqli_fetch_array($qry);
$Id=$record['IdArticolo'];
return ($Id);
}

function send_mail2($fromname, $fromaddress, $toname, $toaddress, $subject, $message)
{
    
   $headers  = "MIME-Version: 1.0\n";
   $headers .= "Content-type: text/plain; charset=iso-8859-1\n";
   $headers .= "X-Priority: 3\n";
   $headers .= "X-MSMail-Priority: Normal\n";
   $headers .= "X-Mailer: php\n";
   $headers .= "From: ".$fromname."<".$fromaddress.">\n";
   return mail($toaddress, $subject, $message, $headers) or die('Impossibile inviare il messaggio');
}

function attachment($message,$UrlAllegato,$file_type,$mime_boundary)
{
// Aggiunta del file di Attachment al messaggio
$attach = "--{$mime_boundary}\n" .
              "Content-Type: {$file_type};\n".
              " name=\"{$UrlAllegato}\"\n" .
              "Content-Disposition: attachment;\n" .
              " filename=\"{$UrlAllegato}\"\n" .
              "Content-Transfer-Encoding: base64\n\n" . 
              $data . "\n\n" . 
              "--{$mime_boundary}--\n";
return $attach;
}

function put_headers($fromname, $fromaddress,$mime_boundary)
{
 $headers = 'From: "'.$fromname.'" < '.$fromaddress.' > '."\n";
$headers .= "\nMIME-Version: 1.0\n";
$headers .= "X-Priority: 3\n";
   $headers .= "X-MSMail-Priority: Normal\n";
   $headers .= 'Reply-to: "'.$fromname.'"'." < ".$fromaddress." > "."\n";
   $headers .= "X-Mailer: php ".phpversion()."\n";
$headers .= "Content-type: multipart/mixed;\n".
 " boundary=\"{$mime_boundary}\"";
return $headers;
}

function display_mail_sender($fromaddress)
{
echo "Da:".$fromname."  ".$fromaddress."<br>";
}
function display_mailto($toaddress)
{
echo "A:",$toname."  ".$toaddress."<br>";
}
function display_mail_subject($subject)
{
echo "Subject:".$subject."<br>";
}
function display_mail_message($message)
{
echo "Messaggio:".$messaggio."<br>";
}

function send_mail($fromname, $fromaddress, $toname, $toaddress, $subject, $messaggio,$allegato)
{
if ($_SERVER['SERVER_NAME']!='www.gestioneinfo.it')
$path="percorso/rimosso";
else
$path=$_SERVER["DOCUMENT_ROOT"]."/public";
if (!is_array($allegato))
$UrlAllegato="";
else
{
$UrlAllegato=$allegato['UrlAllegato'];
$file_type=$allegato['TipoAllegato'];
}
// Controlla se c'e' l'allegato
if ($UrlAllegato!="")
{
$file=fopen($UrlAllegato,"rb");
$data=fread($file,filesize($UrlAllegato));
fclose($file);
$semi_rand=md5(time());
$mime_boundary="==Multipart_Boundary_x{$semi_rand}x";
$headers=put_headers($fromname, $fromaddress,$mime_boundary);
$message = "This is a multi-part message in MIME format.\n\n". 
             "--{$mime_boundary}\n" . 
             "Content-Type: text/html; charset=\"iso-8859-1\"\n" . 
             "Content-Transfer-Encoding: 7bit\n\n".
             $messaggio . "\n\n";
 $data = chunk_split(base64_encode($data));
$message.=attachment($message,$UrlAllegato,$file_type,$mime_boundary);
}
else
{
  $headers  = "MIME-Version: 1.0\r\n";
   $headers .= "Content-type: text/plain; charset=iso-8859-1\r\n";
   $headers .= "X-Priority: 3\r\n";
   $headers .= "X-MSMail-Priority: Normal\r\n";
   $headers .= 'From: "'.$fromname.'" < '.$fromaddress.' > '."\r\n";
   $headers .= 'Reply-to: "'.$fromname.'"'." < ".$fromaddress." > "."\r\n";
   $headers .= "X-Mailer: php ".phpversion()."\r\n";
}
 mail($toaddress, $subject, $message, $headers) or die('Impossibile inviare il messaggio');
}
// Sceglie in maniera casuale un banner da visualzizare
function scegli_banner($L=468, $P=10)
{
$banner="Select Banner_code from Banners where Larghezza='$L' Order by RAND(NOW()) Limit 1";
$banner_qry=mysqli_query($banner) or die(mysqli_error());
$riga=mysqli_fetch_array($banner_qry) or die (mysqli_error()) ;
$script=$riga['Banner_code'];
return $script;
}

function mese_to_int($mese)
{
$intmese=0;
switch($mese)
{
case "Gennaio":$intmese='01';break;
case "Febbraio":$intmese='02';break;
case "Marzo":$intmese='03';break;
case "Aprile":$intmese='04';break;
case "Maggio":$intmese='05';break;
case "Giugno":$intmese='06';break;
case "Luglio":$intmese='07';break;
case "Agosto":$intmese='08';break;
case "Settembre":$intmese='09';break;
case "Ottobre":$intmese='10';break;
case "Novembre":$intmese='11';break;
case "Dicembre":$intmese='12';break;
}
return $intmese;
}

function check_email_address($email) {
  // Controllo le lunghezze e la presenza di una unica "@"
  if (!ereg("[^@]{1,64}@[^@]{1,255}", $email)) {
    // Email non valida a causa di un numero errato di caratteri
    return false;
  }
  // Divido l'indirizzo in parti per semplicità
  $email_array = explode("@", $email);
  $local_array = explode(".", $email_array[0]);
  for ($i = 0; $i < sizeof($local_array); $i++) {
     if (!ereg("^(([A-Za-z0-9!#$%&'*+/=?^_`{|}~-][A-Za-z0-9!#$%&'*+/=?^_`{|}~\.-]{0,63})|(\"[^(\\|\")]{0,62}\"))$", $local_array[$i])) {
      return false;
    }
  }  
  if (!ereg("^\[?[0-9\.]+\]?$", $email_array[1])) { // IP
    $domain_array = explode(".", $email_array[1]);
    if (sizeof($domain_array) < 2) {
        return false;
    }
    for ($i = 0; $i < sizeof($domain_array); $i++) {
      if (!ereg("^(([A-Za-z0-9][A-Za-z0-9-]{0,61}[A-Za-z0-9])|([A-Za-z0-9]+))$", $domain_array[$i])) {
        return false;
      }
    }
  }
  return true;
} 
// Funzione per determinare se l'indirizzo email inserito è corretto

function isvalidemail($email)
{
if(!eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email)) 
{ 
return false;
} else 
{ 
    return true;
} 
}
// Funzione per caricare una immagine nell'articolo
function upload_picture($uploadfile)
{
$imagefile = basename($uploadfile);
if ($imagefile!="")
   {
      if (copy($uploadfile, "$path/$imagefile"))
        	 {unlink($uploadfile);
		    $upload=true;
		    } else
         	{
            		$upload=false;
		}
   }
return ($upload);	
}

function dirTree($dir) {
    $d = dir($dir);
    while (false !== ($entry = $d->read())) {
        if($entry != '.' && $entry != '..' && is_dir($dir.$entry))
            $arDir[$entry] = dirTree($dir.$entry.'/');
    }
    $d->close();
    return $arDir;
 }

 function printTree($array, $level=0) {
    foreach($array as $key => $value) {
        echo "<div class='dir' style='width: ".($level*20)."px;'>&nbsp;</div>".$key."<br/>\n";
        if(is_array($value))
            printTree($value, $level+1);
    }
 }
 

?>