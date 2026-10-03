-- biblio.Allegati definition

CREATE TABLE `Allegati` (
  `IdAllegato` int unsigned NOT NULL AUTO_INCREMENT,
  `Allegato` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAllegato`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Anagrafe definition

CREATE TABLE `Anagrafe` (
  `IdUtenteKey` int NOT NULL AUTO_INCREMENT,
  `Cognome` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Nome` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DATA_NASC` datetime DEFAULT NULL,
  `LUOGO_NASC` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TELEFONO` varchar(11) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TESSERA` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `E_MAIL` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdProfessione` int DEFAULT NULL,
  `SOSPESO` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Documento` int DEFAULT NULL,
  `IdStato` int DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdUtenteKey`),
  KEY `Professioni` (`IdProfessione`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Autori definition

CREATE TABLE `Autori` (
  `IdAutoreKey` int NOT NULL AUTO_INCREMENT,
  `Autore` varchar(65) CHARACTER SET latin1 COLLATE latin1_general_cs DEFAULT NULL,
  `Cognome` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Nome` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAutoreKey`),
  UNIQUE KEY `Autori_UNIQUE` (`Cognome`,`Nome`,`Autore`)
) ENGINE=InnoDB AUTO_INCREMENT=6378 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Biblioteche definition

CREATE TABLE `Biblioteche` (
  `IdBiblioteca` int NOT NULL AUTO_INCREMENT,
  `Sala` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Responsabile` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Building` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Piano` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Telefono` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `e_mail` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `url` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdBiblioteca`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.BoxRivista definition

CREATE TABLE `BoxRivista` (
  `Box` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Inventario` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `IdBoxRivistaKey` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`IdBoxRivistaKey`)
) ENGINE=InnoDB AUTO_INCREMENT=559 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Censura definition

CREATE TABLE `Censura` (
  `IdCensura` int unsigned NOT NULL AUTO_INCREMENT,
  `Censura` varchar(48) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCensura`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Collocazione definition

CREATE TABLE `Collocazione` (
  `IdCollocazione` int unsigned NOT NULL AUTO_INCREMENT,
  `IdBiblioteca` int NOT NULL,
  `IdLocazione` int DEFAULT NULL,
  `Num_Locazione` int DEFAULT NULL,
  `Descrizione` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCollocazione`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Collocazione_Riviste definition

CREATE TABLE `Collocazione_Riviste` (
  `Box` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Inventario` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Curatori_New definition

CREATE TABLE `Curatori_New` (
  `IdCuratori` int NOT NULL AUTO_INCREMENT,
  `IdLibro` int NOT NULL,
  `IdAutore` int NOT NULL,
  `Nota` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCuratori`),
  KEY `fk_Curatori_New_1_idx` (`IdLibro`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Dcc_Classi definition

CREATE TABLE `Dcc_Classi` (
  `IdClassePk` int NOT NULL AUTO_INCREMENT,
  `Classe` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Denominazione` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdClassePk`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Disciplina definition

CREATE TABLE `Disciplina` (
  `IdDisciplina` int NOT NULL AUTO_INCREMENT,
  `Disciplina` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdDisciplina`)
) ENGINE=InnoDB AUTO_INCREMENT=372 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Editori definition

CREATE TABLE `Editori` (
  `IdEditoreKey` int NOT NULL AUTO_INCREMENT,
  `Editore` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdEditoreKey`),
  UNIQUE KEY `Editori_UNIQUE` (`Editore`)
) ENGINE=InnoDB AUTO_INCREMENT=277 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.GenereSoftware definition

CREATE TABLE `GenereSoftware` (
  `IdGenere` int unsigned NOT NULL AUTO_INCREMENT,
  `GenereSoftware` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdGenere`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.LibroSaggio definition

CREATE TABLE `LibroSaggio` (
  `IdLibroSaggioPk` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `Nota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdLibroSaggioPk`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Lingue definition

CREATE TABLE `Lingue` (
  `IdLingua` int NOT NULL AUTO_INCREMENT,
  `Lingua` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdLingua`),
  UNIQUE KEY `Lingue_UNIQUE` (`Lingua`)
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Locazione definition

CREATE TABLE `Locazione` (
  `IdLocazione` int unsigned NOT NULL AUTO_INCREMENT,
  `Locazione` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdLocazione`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.LocazioneBoxRivista definition

CREATE TABLE `LocazioneBoxRivista` (
  `IdPlace` int unsigned NOT NULL AUTO_INCREMENT,
  `Contenitore` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Posizione` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdPlace`)
) ENGINE=InnoDB AUTO_INCREMENT=61 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Nazioni definition

CREATE TABLE `Nazioni` (
  `IdNazione` int NOT NULL AUTO_INCREMENT,
  `Nazione` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdNazione`),
  UNIQUE KEY `Nazioni_UNIQUE` (`Nazione`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabella delle Nazioni';


-- biblio.Prefissi_Cognome definition

CREATE TABLE `Prefissi_Cognome` (
  `Prefisso` varchar(50) NOT NULL,
  `lunghezza` int DEFAULT '2',
  PRIMARY KEY (`Prefisso`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- biblio.Prestito definition

CREATE TABLE `Prestito` (
  `IdPrestito` int NOT NULL AUTO_INCREMENT,
  `IdUtente` int DEFAULT NULL,
  `IdLibro` int DEFAULT NULL,
  `Documento` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `TESSERA` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DATA_PRES` datetime DEFAULT NULL,
  `DATA_REST` datetime DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdPrestito`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Professioni definition

CREATE TABLE `Professioni` (
  `IdProfessione` int NOT NULL AUTO_INCREMENT,
  `Professione` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`IdProfessione`),
  UNIQUE KEY `professioni_unique` (`Professione`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Programma definition

CREATE TABLE `Programma` (
  `IdProgramma` int unsigned NOT NULL AUTO_INCREMENT,
  `IdSoftware` int DEFAULT NULL,
  `Programma` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Directory` varchar(250) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `SUB_TITLE` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `PARTE` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `IdDisciplina` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdLinguaggio` int DEFAULT NULL,
  `TIPO` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DIMENSIONE` int DEFAULT NULL,
  `REPERIBILE` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `RIFER` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `AVAILABLE` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Licenza` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Sorgente` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Eseguibile` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Libreria` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Tipo_programma` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Compresso` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdProgramma`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Sezione definition

CREATE TABLE `Sezione` (
  `IdSezioneKey` int NOT NULL AUTO_INCREMENT,
  `Sezione` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdSezioneKey`)
) ENGINE=InnoDB AUTO_INCREMENT=1226 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Software definition

CREATE TABLE `Software` (
  `IdSoftware` int DEFAULT NULL,
  `IdRivista` int DEFAULT NULL,
  `TITOLO` varchar(70) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdEditore` int DEFAULT NULL,
  `IdGenere` int DEFAULT NULL,
  `ANNO` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `MESE` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdNazione` int DEFAULT NULL,
  `DISTRIBUZIONE` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `CAPACITY` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `FORMATO` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Supporto` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `CODICE` varchar(12) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `VOLUME` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PREZZO` float DEFAULT NULL,
  `Custodia` int DEFAULT NULL,
  `PRESTATO` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PRESENTE` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `SMARRITO` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `POSIZIONE` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `COPIE` int DEFAULT '1',
  `Allegato` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DataInserimento` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Soggetti definition

CREATE TABLE `Soggetti` (
  `IdFilm` int DEFAULT NULL,
  `Soggetto` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.SottoTitoloRivista definition

CREATE TABLE `SottoTitoloRivista` (
  `IdSubTitle` int unsigned NOT NULL AUTO_INCREMENT,
  `IdArticolo` int DEFAULT NULL,
  `SubTitle` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdSubTitle`)
) ENGINE=InnoDB AUTO_INCREMENT=806 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.SottoTitoloTestata definition

CREATE TABLE `SottoTitoloTestata` (
  `IdSottoTitoloTestata` int unsigned NOT NULL AUTO_INCREMENT,
  `IdTestata` int DEFAULT NULL,
  `Titolo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdSottoTitoloTestata`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Stati definition

CREATE TABLE `Stati` (
  `IdStato` int NOT NULL AUTO_INCREMENT,
  `Stato` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `IdNazione` int NOT NULL DEFAULT '0',
  PRIMARY KEY (`IdStato`),
  UNIQUE KEY `IdStato_UNIQUE` (`Stato`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabella degli Stati';


-- biblio.StatoConservativo definition

CREATE TABLE `StatoConservativo` (
  `IdStatoKey` int NOT NULL AUTO_INCREMENT,
  `Stato` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdStatoKey`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Supporti definition

CREATE TABLE `Supporti` (
  `IdSupporto` int unsigned NOT NULL AUTO_INCREMENT,
  `Supporto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdSupporto`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TabellaKeywords definition

CREATE TABLE `TabellaKeywords` (
  `IdArticolo` int DEFAULT NULL,
  `IdKeyword` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TabellaSubDiscipline definition

CREATE TABLE `TabellaSubDiscipline` (
  `IdSubDisciplina` int unsigned NOT NULL AUTO_INCREMENT,
  `IdDisciplina` int DEFAULT NULL,
  `SubDisciplina` varchar(35) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdSubDisciplina`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TabellaSuono definition

CREATE TABLE `TabellaSuono` (
  `IdSuono` int unsigned NOT NULL AUTO_INCREMENT,
  `Suono` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdSuono`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TabellaTitoliOriginali definition

CREATE TABLE `TabellaTitoliOriginali` (
  `IdTitoloOriginale` int unsigned NOT NULL AUTO_INCREMENT,
  `TitoloOriginale` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdTitoloOriginale`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TipoCodiciLibro definition

CREATE TABLE `TipoCodiciLibro` (
  `IdTipoCodiceLibro` int NOT NULL AUTO_INCREMENT,
  `Tipo_Codici_Libro` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`IdTipoCodiceLibro`),
  UNIQUE KEY `TipoCodiciLibro_UNIQUE` (`Tipo_Codici_Libro`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TipoCopertina definition

CREATE TABLE `TipoCopertina` (
  `idTipoCopertina` int NOT NULL AUTO_INCREMENT,
  `TipoCopertina` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`idTipoCopertina`),
  UNIQUE KEY `TipoCopertina_UNIQUE` (`TipoCopertina`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TipoDocumento definition

CREATE TABLE `TipoDocumento` (
  `IdTipoDocumenti` int unsigned NOT NULL AUTO_INCREMENT,
  `TipoDocumento` char(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdTipoDocumenti`),
  UNIQUE KEY `TipoDocumento_UNIQUE` (`TipoDocumento`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TipoLibri definition

CREATE TABLE `TipoLibri` (
  `IdBookType` int NOT NULL AUTO_INCREMENT,
  `Tipo` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`IdBookType`),
  UNIQUE KEY `TipoLibri_UNIQUE` (`Tipo`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TipoTesto definition

CREATE TABLE `TipoTesto` (
  `IdTipoTestoKey` int NOT NULL AUTO_INCREMENT,
  `TipoLibro` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdTipoTestoKey`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Traduttori definition

CREATE TABLE `Traduttori` (
  `IdTraduttore` int unsigned NOT NULL AUTO_INCREMENT,
  `Traduttore` varchar(65) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdTraduttore`),
  UNIQUE KEY `Traduttori_UNIQUE` (`Traduttore`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Traduzioni definition

CREATE TABLE `Traduzioni` (
  `IdTraduzione` int unsigned NOT NULL AUTO_INCREMENT,
  `IdLibro` int DEFAULT NULL,
  `Nota` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdTraduzione`),
  UNIQUE KEY `Traduzioni_UNIQUE` (`IdLibro`,`Nota`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Valute definition

CREATE TABLE `Valute` (
  `IdValuta` int NOT NULL AUTO_INCREMENT,
  `IdNazione` int DEFAULT NULL,
  `Valuta` varchar(32) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdValuta`),
  UNIQUE KEY `Valute_UNIQUE` (`IdNazione`,`Valuta`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.VersioneLibri definition

CREATE TABLE `VersioneLibri` (
  `IdBookType` int NOT NULL AUTO_INCREMENT,
  `Versione` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdBookType`),
  UNIQUE KEY `TipoLibri_UNIQUE` (`Versione`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.dcc_divisioni definition

CREATE TABLE `dcc_divisioni` (
  `Classe` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Divisione` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdDccDivisioni` int NOT NULL AUTO_INCREMENT,
  PRIMARY KEY (`IdDccDivisioni`)
) ENGINE=InnoDB AUTO_INCREMENT=1831 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.dcc_sezioni definition

CREATE TABLE `dcc_sezioni` (
  `Divisione` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Sezione` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.dccdenominazionedivisioni definition

CREATE TABLE `dccdenominazionedivisioni` (
  `Divisione` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Denominazione` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.dccdenominazionesezioni definition

CREATE TABLE `dccdenominazionesezioni` (
  `Sezione` char(3) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Denominazione` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.illustrazioni_riviste definition

CREATE TABLE `illustrazioni_riviste` (
  `IdIllustrazione` int unsigned NOT NULL AUTO_INCREMENT,
  `IdRivista` int DEFAULT NULL,
  `Descrizione` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Pagina` smallint DEFAULT NULL,
  PRIMARY KEY (`IdIllustrazione`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.infoarticoli definition

CREATE TABLE `infoarticoli` (
  `IdArticolo` int DEFAULT NULL,
  `Bibliografia` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Listato` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.keywords definition

CREATE TABLE `keywords` (
  `IdKeyword` int unsigned NOT NULL AUTO_INCREMENT,
  `Keyword` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdKeyword`),
  UNIQUE KEY `keywords_unique` (`Keyword`)
) ENGINE=InnoDB AUTO_INCREMENT=757 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.menu definition

CREATE TABLE `menu` (
  `idMenu` tinyint NOT NULL AUTO_INCREMENT,
  `idPage` tinyint DEFAULT NULL,
  `Menu` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `MenuLink` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdOrder` int NOT NULL,
  `IdFather` int DEFAULT NULL,
  PRIMARY KEY (`idMenu`)
) ENGINE=InnoDB AUTO_INCREMENT=76 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.note_programmi definition

CREATE TABLE `note_programmi` (
  `IdProgramma` int DEFAULT NULL,
  `Nota_Programma` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.note_software definition

CREATE TABLE `note_software` (
  `IdNoteSoftware` int unsigned NOT NULL AUTO_INCREMENT,
  `Nota_Software` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  PRIMARY KEY (`IdNoteSoftware`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.notearticoli definition

CREATE TABLE `notearticoli` (
  `IdNoteArticoli` int unsigned NOT NULL AUTO_INCREMENT,
  `IdArticolo` int DEFAULT NULL,
  `Note` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `Bibliografia` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Listato` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdNoteArticoli`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.pagine definition

CREATE TABLE `pagine` (
  `idPage` tinyint NOT NULL AUTO_INCREMENT,
  `Pagina` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Titolo` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`idPage`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.part_iva_editori definition

CREATE TABLE `part_iva_editori` (
  `IdEditore` int DEFAULT NULL,
  `PART_IVA` varchar(25) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.produttori_software definition

CREATE TABLE `produttori_software` (
  `IdProduttore` int unsigned NOT NULL AUTO_INCREMENT,
  `Produttore` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdProduttore`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.tabella_box definition

CREATE TABLE `tabella_box` (
  `Box` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdBox` smallint DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.tabella_formati definition

CREATE TABLE `tabella_formati` (
  `IdFormato` int unsigned NOT NULL AUTO_INCREMENT,
  `Formato` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdFormato`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.tabella_note definition

CREATE TABLE `tabella_note` (
  `IdTabellaNote` int unsigned NOT NULL AUTO_INCREMENT,
  `IdNota` int NOT NULL,
  `Nota` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  PRIMARY KEY (`IdTabellaNote`)
) ENGINE=InnoDB AUTO_INCREMENT=686 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.tabella_note_allegati definition

CREATE TABLE `tabella_note_allegati` (
  `IdRivista` int DEFAULT NULL,
  `Contiene` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.tabella_nuove_sezioni definition

CREATE TABLE `tabella_nuove_sezioni` (
  `IdSect` int DEFAULT NULL,
  `Sect` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.tabella_studenti definition

CREATE TABLE `tabella_studenti` (
  `IdUtente` int DEFAULT NULL,
  `CLASSE` char(1) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `sezione` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `SPECIALIZZ` varchar(14) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `MATRICOLA` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Sospeso` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.AutoBiografia definition

CREATE TABLE `AutoBiografia` (
  `IdAutoBiografia` int NOT NULL AUTO_INCREMENT,
  `IdAutoreKey` int NOT NULL,
  `Biografia` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAutoBiografia`),
  KEY `AutoBiografia_Autori_FK` (`IdAutoreKey`),
  CONSTRAINT `AutoBiografia_Autori_FK` FOREIGN KEY (`IdAutoreKey`) REFERENCES `Autori` (`IdAutoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabella Autobiografia Autore';


-- biblio.AutorePseudonimo definition

CREATE TABLE `AutorePseudonimo` (
  `IdPseudonimoAutore` int NOT NULL AUTO_INCREMENT,
  `IdAutoreKey` int NOT NULL,
  `Pseudonimo` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL COMMENT 'Pseudonimo Autore',
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdPseudonimoAutore`),
  KEY `AutorePseudonimo_Autori_FK` (`IdAutoreKey`),
  CONSTRAINT `AutorePseudonimo_Autori_FK` FOREIGN KEY (`IdAutoreKey`) REFERENCES `Autori` (`IdAutoreKey`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Autori_Email definition

CREATE TABLE `Autori_Email` (
  `IdAutoreEmail` int NOT NULL AUTO_INCREMENT,
  `IdAutore` int NOT NULL,
  `Email` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAutoreEmail`),
  KEY `IdAutore` (`IdAutore`),
  CONSTRAINT `Autori_Email_ibfk_1` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`)
) ENGINE=InnoDB AUTO_INCREMENT=66 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Autori_Webpage definition

CREATE TABLE `Autori_Webpage` (
  `IdAutoreWebpageKey` int NOT NULL AUTO_INCREMENT,
  `WebPage` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `IdAutore` int NOT NULL,
  PRIMARY KEY (`IdAutoreWebpageKey`),
  KEY `IdAutore` (`IdAutore`),
  CONSTRAINT `Autori_Webpage_ibfk_1` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.City definition

CREATE TABLE `City` (
  `IdCity` int NOT NULL AUTO_INCREMENT,
  `City` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `IdCountry` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCity`),
  UNIQUE KEY `City_UNIQUE` (`City`,`IdCountry`),
  KEY `IdCountry` (`IdCountry`),
  CONSTRAINT `City_ibfk_1` FOREIGN KEY (`IdCountry`) REFERENCES `Nazioni` (`IdNazione`)
) ENGINE=InnoDB AUTO_INCREMENT=63 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.CodiceFiscaleEditore definition

CREATE TABLE `CodiceFiscaleEditore` (
  `IdCodiceFiscaleEditore` int NOT NULL AUTO_INCREMENT,
  `IdEditore` int DEFAULT NULL,
  `CodiceFiscaleEditore` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCodiceFiscaleEditore`),
  KEY `CodiceFiscaleEditore_Editori_FK` (`IdEditore`),
  CONSTRAINT `CodiceFiscaleEditore_Editori_FK` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`),
  CONSTRAINT `CodiceFiscaleEditore_ibfk_1` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Collana definition

CREATE TABLE `Collana` (
  `IdCollana` int NOT NULL AUTO_INCREMENT,
  `Collana` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `IdEditore` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCollana`),
  UNIQUE KEY `Collana_UNIQUE` (`Collana`,`IdEditore`),
  UNIQUE KEY `Collana_UNIQUE_1` (`Collana`,`IdEditore`),
  KEY `IdEditore` (`IdEditore`),
  CONSTRAINT `Collana_ibfk_1` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`)
) ENGINE=InnoDB AUTO_INCREMENT=380 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Editori_email definition

CREATE TABLE `Editori_email` (
  `IdEditoreKey` int DEFAULT NULL,
  `E_MAIL` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `IdEditoreKey` (`IdEditoreKey`),
  CONSTRAINT `Editori_email_ibfk_1` FOREIGN KEY (`IdEditoreKey`) REFERENCES `Editori` (`IdEditoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Editori_web definition

CREATE TABLE `Editori_web` (
  `IdEditore` int DEFAULT NULL,
  `WEB_PAGE` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY `IdEditore` (`IdEditore`),
  CONSTRAINT `Editori_web_ibfk_1` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Indirizzi_Editori definition

CREATE TABLE `Indirizzi_Editori` (
  `IdIndirizziEditoriPk` int NOT NULL AUTO_INCREMENT,
  `IdEditoreKey` int DEFAULT NULL,
  `Via` varchar(26) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Numero` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdCity` int DEFAULT NULL,
  `Localita` varchar(26) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Cap` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Telefono` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Fax` varchar(18) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdStato` int DEFAULT NULL,
  `IdPaese` int DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdIndirizziEditoriPk`),
  KEY `fk_Indirizzi_Editori_idx` (`IdEditoreKey`),
  KEY `IdCity` (`IdCity`),
  CONSTRAINT `fk_Indirizzi_Editori` FOREIGN KEY (`IdEditoreKey`) REFERENCES `Editori` (`IdEditoreKey`),
  CONSTRAINT `Indirizzi_Editori_ibfk_1` FOREIGN KEY (`IdCity`) REFERENCES `City` (`IdCity`)
) ENGINE=InnoDB AUTO_INCREMENT=222 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.IndirizzoAnagrafe definition

CREATE TABLE `IndirizzoAnagrafe` (
  `IdIndirizzoAnagrafeKey` int NOT NULL AUTO_INCREMENT,
  `IdUtente` int DEFAULT NULL,
  `VIA` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `NUM_CIV` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `CITY` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `CAP` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `COMUNE` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `PROVINCIA` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `TESSERA` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdProfessione` int DEFAULT NULL,
  `IdComune` int DEFAULT NULL,
  `IdProvincia` int DEFAULT NULL,
  `IdRegione` int DEFAULT NULL,
  `IdStato` int DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdIndirizzoAnagrafeKey`),
  KEY `Professioni` (`IdProfessione`) USING BTREE,
  KEY `IdUtente` (`IdUtente`),
  CONSTRAINT `IndirizzoAnagrafe_ibfk_1` FOREIGN KEY (`IdUtente`) REFERENCES `Anagrafe` (`IdUtenteKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.NotaAutore definition

CREATE TABLE `NotaAutore` (
  `IdNotaAutoreKey` int NOT NULL AUTO_INCREMENT,
  `IdAutoreKey` int NOT NULL,
  `Nota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdNotaAutoreKey`),
  KEY `NotaAutore_Autori_FK` (`IdAutoreKey`),
  CONSTRAINT `NotaAutore_Autori_FK` FOREIGN KEY (`IdAutoreKey`) REFERENCES `Autori` (`IdAutoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Testata definition

CREATE TABLE `Testata` (
  `IdTestata` int NOT NULL AUTO_INCREMENT,
  `Titolo` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdEditore` int DEFAULT NULL,
  `ISSN` varchar(14) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Sottotitolo` varchar(65) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Tipo_periodo` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdLingua` int DEFAULT NULL,
  `IdDisciplina` int DEFAULT NULL,
  `IdFormato` int DEFAULT NULL,
  `DataInserimento` datetime DEFAULT NULL,
  PRIMARY KEY (`IdTestata`),
  UNIQUE KEY `Testata_UNIQUE` (`Titolo`,`IdEditore`),
  KEY `Testata_Editori_FK` (`IdEditore`),
  CONSTRAINT `Testata_Editori_FK` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`)
) ENGINE=InnoDB AUTO_INCREMENT=103 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Tutorial definition

CREATE TABLE `Tutorial` (
  `IdTutorialKey` int NOT NULL AUTO_INCREMENT,
  `Titolo` varchar(1014) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Sottotitolo` varchar(1024) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Sommario` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Parte` smallint unsigned NOT NULL,
  `DataPubblicazione` date NOT NULL,
  `IdLingua` int DEFAULT NULL,
  `TipoTutorial` enum('Cartaceo','Digitale','Audio') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Cartaceo',
  `Numero_Pagine` smallint unsigned NOT NULL,
  `DataInserimento` datetime DEFAULT CURRENT_TIMESTAMP,
  `Numero_Edizione` smallint unsigned NOT NULL DEFAULT '1',
  PRIMARY KEY (`IdTutorialKey`),
  KEY `IdLingua` (`IdLingua`),
  CONSTRAINT `Tutorial_ibfk_1` FOREIGN KEY (`IdLingua`) REFERENCES `Lingue` (`IdLingua`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.AutoriTutorial definition

CREATE TABLE `AutoriTutorial` (
  `IdAutoreTutorialKey` int NOT NULL AUTO_INCREMENT,
  `IdTutorialKey` int NOT NULL,
  `IdAutore` int NOT NULL,
  `TipoAutore` enum('Autore','Curatore','Illustratore','Traduttore','Prefattore','Commento','Revisore Tecnico','Appendice','Presentazione') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Autore',
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAutoreTutorialKey`),
  UNIQUE KEY `AutoriTutorial_UNIQUE` (`IdTutorialKey`,`IdAutore`,`TipoAutore`),
  KEY `FK_Autori` (`IdAutore`) USING BTREE,
  CONSTRAINT `Autori_FK` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`),
  CONSTRAINT `FK_AutoriTutorial` FOREIGN KEY (`IdTutorialKey`) REFERENCES `Tutorial` (`IdTutorialKey`)
) ENGINE=InnoDB AUTO_INCREMENT=51 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Biblios definition

CREATE TABLE `Biblios` (
  `IdLibroKey` int NOT NULL AUTO_INCREMENT,
  `IdEditore` int NOT NULL DEFAULT '0',
  `Titolo` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Titolo',
  `Volume` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'U',
  `Tomo` char(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Anno_Edizione` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Numero_Edizione` char(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `EdizioneFuoriCommercio` enum('False','True') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'False',
  `Prezzo` float NOT NULL DEFAULT '0',
  `IdValuta` int DEFAULT '2',
  `Prestato` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'False',
  `Presente` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'True',
  `IdLingua` int NOT NULL DEFAULT '1',
  `IdPosizione` int DEFAULT '1',
  `IdCityEdizione` int DEFAULT '0',
  `Pagine` smallint DEFAULT NULL,
  `PagIntro` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Inserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `StatoConservativo` int NOT NULL DEFAULT '1',
  `Copie` int NOT NULL DEFAULT '1',
  `IdBookType` enum('Cartaceo','Digitale','Audio') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Cartaceo',
  `IdTipoCopertina` int NOT NULL DEFAULT '1',
  PRIMARY KEY (`IdLibroKey`),
  UNIQUE KEY `Biblios_UNIQUE` (`IdEditore`,`Titolo`,`Volume`,`Tomo`,`Anno_Edizione`),
  KEY `Biblios_Valute_FK` (`IdValuta`),
  KEY `Biblios_City_FK` (`IdCityEdizione`),
  KEY `IdLingua` (`IdLingua`),
  KEY `StatoConservativo` (`StatoConservativo`),
  KEY `Biblios_TipoCopertina_FK` (`IdTipoCopertina`),
  CONSTRAINT `Biblios_City_FK` FOREIGN KEY (`IdCityEdizione`) REFERENCES `City` (`IdCity`),
  CONSTRAINT `Biblios_Editori_FK` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`),
  CONSTRAINT `Biblios_ibfk_1` FOREIGN KEY (`IdLingua`) REFERENCES `Lingue` (`IdLingua`),
  CONSTRAINT `Biblios_ibfk_2` FOREIGN KEY (`StatoConservativo`) REFERENCES `StatoConservativo` (`IdStatoKey`),
  CONSTRAINT `Biblios_TipoCopertina_FK` FOREIGN KEY (`IdTipoCopertina`) REFERENCES `TipoCopertina` (`idTipoCopertina`),
  CONSTRAINT `Biblios_Valute_FK` FOREIGN KEY (`IdValuta`) REFERENCES `Valute` (`IdValuta`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1522 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.BibliotecaLibri definition

CREATE TABLE `BibliotecaLibri` (
  `idBibliotecaLibriPk` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdBiblioteca` int NOT NULL DEFAULT '2',
  `DataInserimento` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idBibliotecaLibriPk`),
  UNIQUE KEY `BibliotecaLibri_UNIQUE` (`IdLibroKey`,`IdBiblioteca`),
  KEY `FK_BibliotecaLibri_biblioteca` (`IdBiblioteca`),
  CONSTRAINT `FK_BibliotecaLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`),
  CONSTRAINT `FK_BibliotecaLibri_biblioteca` FOREIGN KEY (`IdBiblioteca`) REFERENCES `Biblioteche` (`IdBiblioteca`)
) ENGINE=InnoDB AUTO_INCREMENT=2118 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Capitoli definition

CREATE TABLE `Capitoli` (
  `IdCapitoli` int NOT NULL AUTO_INCREMENT,
  `IdLibro` int NOT NULL,
  `IdAutore` int NOT NULL,
  `Capitolo` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Titolo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Pagina` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCapitoli`),
  KEY `IdLibro` (`IdLibro`),
  KEY `IdAutore` (`IdAutore`),
  CONSTRAINT `Capitoli_ibfk_1` FOREIGN KEY (`IdLibro`) REFERENCES `Biblios` (`IdLibroKey`),
  CONSTRAINT `Capitoli_ibfk_2` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.CapitoliLibro definition

CREATE TABLE `CapitoliLibro` (
  `IdCapitoli` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdAutore` int NOT NULL,
  `Capitolo` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Titolo` varchar(80) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Pagina` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCapitoli`),
  KEY `IdLibroKey` (`IdLibroKey`),
  CONSTRAINT `CapitoliLibro_ibfk_1` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Catalogo definition

CREATE TABLE `Catalogo` (
  `IdCatalogoKey` int NOT NULL AUTO_INCREMENT,
  `IdEditore` int NOT NULL,
  `IdAutore` int NOT NULL,
  `Titolo` varchar(128) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Volume` char(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '1',
  `Tomo` char(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'U',
  `Pagine` int NOT NULL DEFAULT '0',
  `IdCollana` int NOT NULL,
  `Anno_Edizione` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Edizione` int NOT NULL DEFAULT '1',
  `Prezzo` decimal(10,0) NOT NULL,
  `IdLingua` int NOT NULL,
  `IdDisciplina` int NOT NULL,
  `IdCityEdizione` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCatalogoKey`),
  KEY `IdAutore` (`IdAutore`),
  KEY `IdCityEdizione` (`IdCityEdizione`),
  KEY `IdCollana` (`IdCollana`),
  KEY `IdLingua` (`IdLingua`),
  KEY `IdDisciplina` (`IdDisciplina`),
  CONSTRAINT `Catalogo_ibfk_1` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`),
  CONSTRAINT `Catalogo_ibfk_2` FOREIGN KEY (`IdCityEdizione`) REFERENCES `City` (`IdCity`),
  CONSTRAINT `Catalogo_ibfk_3` FOREIGN KEY (`IdCollana`) REFERENCES `Collana` (`IdCollana`),
  CONSTRAINT `Catalogo_ibfk_4` FOREIGN KEY (`IdLingua`) REFERENCES `Lingue` (`IdLingua`),
  CONSTRAINT `Catalogo_ibfk_5` FOREIGN KEY (`IdCityEdizione`) REFERENCES `City` (`IdCity`),
  CONSTRAINT `Catalogo_ibfk_6` FOREIGN KEY (`IdCityEdizione`) REFERENCES `City` (`IdCity`),
  CONSTRAINT `Catalogo_ibfk_7` FOREIGN KEY (`IdDisciplina`) REFERENCES `Disciplina` (`IdDisciplina`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Codici_Libri definition

CREATE TABLE `Codici_Libri` (
  `idPk` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `Idcodicelibri` int NOT NULL DEFAULT '4',
  `codice` varchar(13) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idPk`),
  UNIQUE KEY `Codici_Libri_UNIQUE` (`IdLibroKey`,`Idcodicelibri`,`codice`),
  KEY `Codici_Libri_TipoCodiciLibro_FK` (`Idcodicelibri`),
  CONSTRAINT `Codici_Libri_TipoCodiciLibro_FK` FOREIGN KEY (`Idcodicelibri`) REFERENCES `TipoCodiciLibro` (`IdTipoCodiceLibro`),
  CONSTRAINT `FK_CodiciLIbri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=2715 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.CollanaLibri definition

CREATE TABLE `CollanaLibri` (
  `IdCollanaLibriPk` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdCollana` int NOT NULL,
  `NumeroCollana` int NOT NULL DEFAULT '0',
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCollanaLibriPk`),
  KEY `FK_CollanaLibri` (`IdLibroKey`),
  KEY `FK_CollanaLibri_Collana` (`IdCollana`),
  CONSTRAINT `FK_CollanaLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`),
  CONSTRAINT `FK_CollanaLibri_Collana` FOREIGN KEY (`IdCollana`) REFERENCES `Collana` (`IdCollana`)
) ENGINE=InnoDB AUTO_INCREMENT=1135 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.CommentoLibro definition

CREATE TABLE `CommentoLibro` (
  `IdCommenti` int unsigned NOT NULL AUTO_INCREMENT,
  `IdLibro` int DEFAULT NULL,
  `Nota` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCommenti`),
  KEY `IdLibro` (`IdLibro`),
  CONSTRAINT `CommentoLibro_ibfk_1` FOREIGN KEY (`IdLibro`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.CopertineLibri definition

CREATE TABLE `CopertineLibri` (
  `IdCopertinaLibro` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `NomeImmagine` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdCopertinaLibro`),
  KEY `FK_CopertineLibri` (`IdLibroKey`),
  CONSTRAINT `FK_CopertineLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.DimensioneLibri definition

CREATE TABLE `DimensioneLibri` (
  `idDimensioneLibriPk` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `Width` decimal(3,1) NOT NULL,
  `Height` decimal(3,1) NOT NULL,
  `Depth` decimal(3,1) NOT NULL,
  `Weight` decimal(5,2) DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idDimensioneLibriPk`),
  KEY `FK_DimensioneLibri` (`IdLibroKey`),
  CONSTRAINT `FK_DimensioneLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Discipline_Libri definition

CREATE TABLE `Discipline_Libri` (
  `IdDisciplineLibri` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdDisciplina` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdDisciplineLibri`),
  UNIQUE KEY `Discipline_Libri_UNIQUE` (`IdLibroKey`,`IdDisciplina`),
  KEY `FK_DisciplineLibri` (`IdDisciplina`),
  CONSTRAINT `Discipline_Libri_Biblios_FK` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `FK_DisciplineLibri` FOREIGN KEY (`IdDisciplina`) REFERENCES `Disciplina` (`IdDisciplina`)
) ENGINE=InnoDB AUTO_INCREMENT=3201 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Discipline_Tutorial definition

CREATE TABLE `Discipline_Tutorial` (
  `IdDisciplineTutorial` int NOT NULL AUTO_INCREMENT,
  `IdTutorialKey` int NOT NULL,
  `IdDisciplina` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdDisciplineTutorial`),
  UNIQUE KEY `Discipline_Tutorisal_UNIQUE` (`IdTutorialKey`,`IdDisciplina`),
  KEY `FK_DisciplineTutorial` (`IdDisciplina`) USING BTREE,
  CONSTRAINT `Discipline_Tutorial_Biblios_FK` FOREIGN KEY (`IdTutorialKey`) REFERENCES `Tutorial` (`IdTutorialKey`) ON DELETE RESTRICT ON UPDATE RESTRICT,
  CONSTRAINT `FK_Discipline` FOREIGN KEY (`IdDisciplina`) REFERENCES `Disciplina` (`IdDisciplina`) ON DELETE RESTRICT ON UPDATE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=169 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Tabella ponte tra Tutorial e Discipline';


-- biblio.Editori_Libri definition

CREATE TABLE `Editori_Libri` (
  `IdEditoreLibro` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdEditore` int NOT NULL,
  `DataInserimento` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdEditoreLibro`),
  UNIQUE KEY `Editori_Libri_UNIQUE` (`IdLibroKey`,`IdEditore`),
  KEY `FK_EditoriLibri` (`IdEditore`),
  CONSTRAINT `FK_EditoriBiblios` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`),
  CONSTRAINT `FK_EditoriLibri` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`)
) ENGINE=InnoDB AUTO_INCREMENT=975 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.FormatoLibri definition

CREATE TABLE `FormatoLibri` (
  `idFormatoLibriPk` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdBookType` int NOT NULL,
  `IdTipoCopertina` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idFormatoLibriPk`),
  KEY `FK_FormatoLibri` (`IdLibroKey`),
  CONSTRAINT `FK_FormatoLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Note_Libri definition

CREATE TABLE `Note_Libri` (
  `IdNoteLibri` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `Nota` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdNoteLibri`),
  KEY `FK_NoteLibri` (`IdLibroKey`),
  CONSTRAINT `FK_NoteLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=1222 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Posizione_Libri definition

CREATE TABLE `Posizione_Libri` (
  `idPosizione_Libri` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdPosizione` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`idPosizione_Libri`),
  UNIQUE KEY `Posizione_Libri_UNIQUE` (`IdLibroKey`,`IdPosizione`),
  CONSTRAINT `FK_PosizioneLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Prefattori_Libri definition

CREATE TABLE `Prefattori_Libri` (
  `IdPrefattoreLibro` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdAutore` int NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdPrefattoreLibro`),
  UNIQUE KEY `IdLibroKey` (`IdLibroKey`,`IdAutore`),
  CONSTRAINT `FK_Prefattori` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.RegistroLibri definition

CREATE TABLE `RegistroLibri` (
  `IdRegistroLibri` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `Copia` int NOT NULL DEFAULT '1',
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `Stato` enum('Presente','Prestato','Smarrito','Ceduto','Rubato','Venduto') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT 'Presente',
  PRIMARY KEY (`IdRegistroLibri`),
  UNIQUE KEY `RegistroLibri_UNIQUE` (`IdLibroKey`,`Copia`),
  CONSTRAINT `FK_RegistroLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=1522 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.RistampeLibro definition

CREATE TABLE `RistampeLibro` (
  `IdRistampeLibro` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `AnnoRistampa` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `NumeroRistampa` int NOT NULL,
  `MeseRistampa` int NOT NULL,
  PRIMARY KEY (`IdRistampeLibro`),
  KEY `FK_RistampeLibro` (`IdLibroKey`),
  CONSTRAINT `FK_RistampeLibro` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=47 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Rivista definition

CREATE TABLE `Rivista` (
  `IdRivista` int NOT NULL DEFAULT '0',
  `Inventario` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `IdTestata` int NOT NULL DEFAULT '0',
  `IdEditore` int NOT NULL DEFAULT '0',
  `Numero` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `Mese` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `Anno` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `Tomo` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Volume` varchar(8) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Pagine` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `Prezzo` decimal(10,0) NOT NULL DEFAULT '0',
  `IdValuta` int DEFAULT NULL,
  `Posizione` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `IdPlace` int NOT NULL DEFAULT '0',
  `Formato` varchar(7) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '',
  `IdLingua` int NOT NULL DEFAULT '0',
  `Copie` smallint NOT NULL DEFAULT '1',
  `DataInserimento` date NOT NULL DEFAULT '1889-01-01',
  `OraInserimento` time NOT NULL DEFAULT '00:00:00',
  `Abbonamento` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'False',
  `Duplicato` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'False',
  `Smarrito` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'False',
  PRIMARY KEY (`IdRivista`),
  KEY `Rivista_Testata_FK` (`IdTestata`),
  KEY `IdLingua` (`IdLingua`),
  KEY `IdEditore` (`IdEditore`),
  KEY `IdValuta` (`IdValuta`),
  CONSTRAINT `Rivista_ibfk_1` FOREIGN KEY (`IdLingua`) REFERENCES `Lingue` (`IdLingua`),
  CONSTRAINT `Rivista_ibfk_2` FOREIGN KEY (`IdEditore`) REFERENCES `Editori` (`IdEditoreKey`),
  CONSTRAINT `Rivista_ibfk_3` FOREIGN KEY (`IdValuta`) REFERENCES `Valute` (`IdValuta`),
  CONSTRAINT `Rivista_ibfk_4` FOREIGN KEY (`IdValuta`) REFERENCES `Valute` (`IdValuta`),
  CONSTRAINT `Rivista_Testata_FK` FOREIGN KEY (`IdTestata`) REFERENCES `Testata` (`IdTestata`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.SottoTitoloLibro definition

CREATE TABLE `SottoTitoloLibro` (
  `IdSottoTitoloLibro` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `Sottotitolo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdSottoTitoloLibro`),
  KEY `SottotitoloLibro_biblios_FK` (`IdLibroKey`),
  CONSTRAINT `SottotitoloLibro_biblios_FK` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci COMMENT='Contiene un eventuale sottotitlo di un libro';


-- biblio.StatoConservativoLibro definition

CREATE TABLE `StatoConservativoLibro` (
  `IdStatoConservativoKey` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdStatoConservativo` int NOT NULL,
  PRIMARY KEY (`IdStatoConservativoKey`),
  KEY `FK_Stato_Conservativo` (`IdLibroKey`),
  CONSTRAINT `FK_Stato_Conservativo` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=1314 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TipoTestoLibro definition

CREATE TABLE `TipoTestoLibro` (
  `IdTipoTestoLibroKey` int NOT NULL AUTO_INCREMENT,
  `IdTipoTesto` int NOT NULL,
  `IdLibroKey` int NOT NULL,
  `DataInserimento` datetime NOT NULL,
  PRIMARY KEY (`IdTipoTestoLibroKey`),
  KEY `IdLibroKey` (`IdLibroKey`),
  KEY `IdTipoTesto` (`IdTipoTesto`),
  CONSTRAINT `TipoTestoLibro_ibfk_1` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`),
  CONSTRAINT `TipoTestoLibro_ibfk_2` FOREIGN KEY (`IdTipoTesto`) REFERENCES `TipoTesto` (`IdTipoTestoKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Titoli_Originali_Libri definition

CREATE TABLE `Titoli_Originali_Libri` (
  `IdTitoloOriginaleKey` int unsigned NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `TitoloOriginale` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  PRIMARY KEY (`IdTitoloOriginaleKey`),
  UNIQUE KEY `Titoli_Originali_Libri_UNIQUE` (`IdLibroKey`,`TitoloOriginale`),
  CONSTRAINT `FK_Titoli_Originali_Libri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.TomoLibro definition

CREATE TABLE `TomoLibro` (
  `IdTomoLibro` int NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `Volume` varchar(2) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Tomo` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdTomoLibro`),
  UNIQUE KEY `TomoLibro_UNIQUE` (`IdLibroKey`,`Volume`,`Tomo`),
  CONSTRAINT `TomoLibro_Biblios_FK` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=128 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.AllegatiRiviste definition

CREATE TABLE `AllegatiRiviste` (
  `IdAllegatoPk` int(11) unsigned zerofill NOT NULL,
  `IdRivista` int DEFAULT NULL,
  `IdAllegato` int unsigned DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAllegatoPk`),
  KEY `IdAllegato` (`IdAllegato`),
  KEY `IdRivista` (`IdRivista`),
  CONSTRAINT `AllegatiRiviste_ibfk_2` FOREIGN KEY (`IdAllegato`) REFERENCES `Allegati` (`IdAllegato`),
  CONSTRAINT `AllegatiRiviste_ibfk_3` FOREIGN KEY (`IdRivista`) REFERENCES `Rivista` (`IdRivista`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.Articoli definition

CREATE TABLE `Articoli` (
  `IdArticolo` int NOT NULL AUTO_INCREMENT,
  `IdRivista` int NOT NULL,
  `IdTestata` int NOT NULL,
  `Numero` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `IdSezione` int NOT NULL,
  `Titolo` varchar(120) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Parte` varchar(4) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `IdDisciplina` int NOT NULL,
  `IdLingua` int NOT NULL,
  `Tipo` varchar(15) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Pagina` varchar(6) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Numero_Pagine` tinyint NOT NULL,
  `Reperibile` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Disponibile` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Inventario` varchar(5) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `Archiviato` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime DEFAULT NULL,
  PRIMARY KEY (`IdArticolo`),
  KEY `Articoli_Rivista_FK` (`IdRivista`),
  KEY `IdLingua` (`IdLingua`),
  KEY `IdDisciplina` (`IdDisciplina`),
  KEY `IdSezione` (`IdSezione`),
  CONSTRAINT `Articoli_ibfk_1` FOREIGN KEY (`IdLingua`) REFERENCES `Lingue` (`IdLingua`),
  CONSTRAINT `Articoli_ibfk_2` FOREIGN KEY (`IdDisciplina`) REFERENCES `Disciplina` (`IdDisciplina`),
  CONSTRAINT `Articoli_ibfk_3` FOREIGN KEY (`IdSezione`) REFERENCES `Sezione` (`IdSezioneKey`),
  CONSTRAINT `Articoli_ibfk_4` FOREIGN KEY (`IdRivista`) REFERENCES `Rivista` (`IdRivista`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.AutoriArticoli definition

CREATE TABLE `AutoriArticoli` (
  `IdAutoreArticolo` int NOT NULL AUTO_INCREMENT,
  `IdAutore` int DEFAULT NULL,
  `IdArticolo` int DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAutoreArticolo`),
  KEY `AutoriArticoli_Articoli_FK` (`IdArticolo`),
  KEY `IdAutore` (`IdAutore`),
  CONSTRAINT `AutoriArticoli_Articoli_FK` FOREIGN KEY (`IdArticolo`) REFERENCES `Articoli` (`IdArticolo`),
  CONSTRAINT `AutoriArticoli_ibfk_1` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`),
  CONSTRAINT `AutoriArticoli_ibfk_2` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.AutoriLibri definition

CREATE TABLE `AutoriLibri` (
  `IdAutoreLibriKey` int unsigned NOT NULL AUTO_INCREMENT,
  `IdLibroKey` int NOT NULL,
  `IdAutore` int NOT NULL,
  `TipoAutore` enum('Autore','Curatore','Illustratore','Traduttore','Prefattore','Commento','Revisore Tecnico','Appendice','Presentazione') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Autore',
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdAutoreLibriKey`),
  UNIQUE KEY `AutoriLibri_UNIQUE` (`IdLibroKey`,`IdAutore`,`TipoAutore`),
  KEY `FK_Autori` (`IdAutore`),
  CONSTRAINT `FK_Autori` FOREIGN KEY (`IdAutore`) REFERENCES `Autori` (`IdAutoreKey`),
  CONSTRAINT `FK_AutoriLibri` FOREIGN KEY (`IdLibroKey`) REFERENCES `Biblios` (`IdLibroKey`)
) ENGINE=InnoDB AUTO_INCREMENT=2017 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.InfoArticoli definition

CREATE TABLE `InfoArticoli` (
  `IdInfoArticoli` int NOT NULL AUTO_INCREMENT,
  `IdArticolo` int DEFAULT NULL,
  `Bibliografia` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `Listato` enum('True','False') CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdInfoArticoli`),
  KEY `IdArticolo` (`IdArticolo`),
  CONSTRAINT `InfoArticoli_ibfk_1` FOREIGN KEY (`IdArticolo`) REFERENCES `Articoli` (`IdArticolo`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;


-- biblio.NotaRivista definition

CREATE TABLE `NotaRivista` (
  `IdNoteRiviste` int unsigned NOT NULL AUTO_INCREMENT,
  `IdRivista` int DEFAULT NULL,
  `Note` varchar(256) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `DataInserimento` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`IdNoteRiviste`),
  KEY `NotaRivista_Rivista_FK` (`IdRivista`),
  CONSTRAINT `NotaRivista_ibfk_1` FOREIGN KEY (`IdRivista`) REFERENCES `Rivista` (`IdRivista`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;