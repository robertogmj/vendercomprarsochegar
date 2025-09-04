<?php
include "conexao.php";
require_once('phpmailer/class.phpmailer.php');

$acao = $_POST["acao"];
$id = $_POST["id"];

$txt_cliente 	= $_POST["txt_cliente"];
$txt_login 	 	= $_POST["txt_login"];
$txt_aemail		= $_POST["txt_aemail"];
$txt_bemail		= $_POST["txt_bemail"];


if ($acao == "Inserir"){

	/*** Gerar Senha Aleatoria ***/

	$nome = "vendercompraresochegar";        
    // Recebe concatenado o nome da pessoa + o tempo
    $aux = $nome.time();
    // Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
    $txt_senha = substr(md5($aux),0,8);

	$sql= "INSERT INTO cliente (nome_cliente, login_cliente, email_acliente, email_bcliente, senha_cliente) VALUES ('$txt_cliente', '$txt_login', '$txt_aemail', '$txt_bemail', '$txt_senha')";
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	$phpmail = new PHPMailer();
 
    $phpmail->IsSMTP(); // envia por SMTP
    $phpmail->Host = "mail.godesigners.com.br"; // SMTP servers
    $phpmail->SMTPAuth = true; // Caso o servidor SMTP precise de autenticação
    $phpmail->Username = "contato@godesigners.com.br"; // SMTP username
    $phpmail->Password = "crypter@1408"; // SMTP password
 
    $phpmail->IsHTML(true);
 
    $phpmail->From = "contato@godesigners.com.br";
    $phpmail->FromName = "VenderCompraresoChegar.com.br";
 
   	$phpmail->AddAddress($txt_aemail);
	$phpmail->AddAddress($txt_bemail);
    $phpmail->Subject = "VenderCompraresoChegar.com.br";
	$phpmail->Body .= "Seu cadastro no VenderComprar&eacute;s&oacute;Chegar.com.br foi realizado com sucesso abaixo você verá os seus dados de acesso ao site. <br /><br />";
	$phpmail->Body .= "Nome: $txt_cliente <br />";
	$phpmail->Body .= "Login: $txt_login <br />";
    $phpmail->Body .= "E-mail Principal: $txt_aemail <br />";
	$phpmail->Body .= "Senha: $txt_senha <br />";
  
    $send = $phpmail->Send();	
}

	echo "<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=2'>
			<script type \"text/JavaScript\">
				alert(\"Seu cadastro foi realizado com sucesso, Sua senha de acesso foi enviada para o seu email de cadastro\");
			</script>";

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