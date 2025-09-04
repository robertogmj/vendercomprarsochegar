<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$txt_cliente 	= $_POST["txt_cliente"];
$txt_login 	 	= $_POST["txt_login"];
$txt_senha   	= $_POST["txt_senha"];
$txt_aemail		= $_POST["txt_aemail"];
$txt_bemail		= $_POST["txt_bemail"];


if ($acao == "Inserir"){

	$sql= "INSERT INTO cliente (nome_cliente, login_cliente, email_acliente, email_bcliente, senha_cliente) VALUES ('$txt_cliente', '$txt_login', '$txt_aemail', '$txt_bemail', '$txt_senha')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";
}

if ($acao==Alterar){

	$sql = "UPDATE cliente SET
	nome_cliente 			= '$txt_cliente'		,
	login_cliente 			= '$txt_login'			,
	senha_cliente 			= '$txt_senha'			,
	email_acliente 			= '$txt_aemail'			,
	email_bcliente			= '$txt_bemail' 
	WHERE id_cliente = '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";

}

if ($acao == Excluir){

	$sql = "DELETE FROM cliente WHERE id_cliente = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=6'</script>";

}

?>