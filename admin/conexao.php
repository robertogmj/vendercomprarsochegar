<?php

$host 		= "dbmy0101.whservidor.com";
$usuario 	= "godesigners_5";
$senha 		= "decrypter1408";
$db=mysql_connect($host,$usuario,$senha) or die("Não foi possivel fazer a conexão com o servidor de banco de ");
mysql_select_db("godesigners_5",$db) or die("Não foi possivel fazer a conexão com o banco de dados");

?>
