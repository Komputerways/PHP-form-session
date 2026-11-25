// Constants

<?php
const MYSQL_MACHINE_HOST = "localhost";
const MYSQL_USER_NAME = "script_php";
const MYSQL_PASSWORD = "zh6tjPp6T56N4dbF";
const MYSQL_DATA_BASE = "exercices_php";
const MYSQL_CHARSET = "utf8";
const MYSQL_PREFIXE_DSN = "mysql";
const MYSQL_DSN = MYSQL_PREFIXE_DSN."host=".MYSQL_MACHINE_HOST 
                                    .";dbname=".MYSQL_DATA_BASE
                                    .";charset=".MYSQL_CHARSET;
                                    




// Characteres et options de traitement des chaines
const HTMLSPECIALCHARS_ENCODING = "UTF-8";
const HTMLSPECIALCHARS_FLAGS = ENT_COMPAT;
                                    





// Connexion à un serveur MySQL et à la base de données via PDO
function PDO_connecte_MySQL() {
	try {
      $base = new PDO(MYSQL_DSN, MYSQL_USER_NAME, MYSQL_PASSWORD);                      
   }
   catch (PDOException $e) {
      exit('Erreur de connexion au serveur MySQL : '. $e->getMessage());
   }
   return $base;
}
