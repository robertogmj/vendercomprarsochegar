<?php  include "conexao.php";

$acao 	= $_POST["acao"];
$id		= $_POST["id"];

if ($acao==Aprovar ){
	$sql= "UPDATE comentario SET valido='S' WHERE id_comentario = $id";
	mysql_query ($sql);	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=10'</script>";
}

if ($acao==Reprovar){
	$sql= "UPDATE comentario SET valido='N' WHERE id_comentario = $id";
	mysql_query ($sql);	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=10'</script>";
}

?>
