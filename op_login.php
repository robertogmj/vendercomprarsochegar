<?php
include "conexao.php"; 
session_start();
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
</head>
<body>
<?php 
$txt_login = mysql_escape_string($_POST["txt_login"]);
$txt_senha = mysql_escape_string($_POST["txt_senha"]); 
 $sql = "SELECT * FROM cliente where login_cliente ='$txt_login' and senha_cliente= '$txt_senha'";
 $resultado = mysql_query($sql);
 if ( mysql_num_rows($resultado) > 0){
 	$_SESSION["txt_login"] = $txt_login;
	$_SESSION["txt_senha"] = $txt_senha;	
	
	$linha = mysql_fetch_array($resultado);
	$cliente[ID]		=	$linha[id_cliente];
	$cliente[NOME]		=	$linha[nome_cliente];
	$cliente[EMAIL]		=	$linha[email_acliente];		
	$cliente[EMAILB]	=	$linha[email_bcliente];		
	$cliente[LOGIN]	 	=	$linha[login_cliente]; 	
	$cliente[SENHA]		=	$linha[senha_cliente]; 	

	$_SESSION[cliente] = $cliente;
	
	print "<script type = 'text/javascript'> location.href = 'index.php?link=5'</script>";	
			
 } else {
	unset($_SESSION["txt_login"]);
	unset($_SESSION["txt_senha"]);
	echo "
		<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=index.php?link=4'>
		<script type \"text/JavaScript\">
			alert(\"Login ou senha não encontrado, tente novamente ou caso ainda nao tenha se cadastrado, realize-o no botao CLIENTE\");
		</script>";
		print "<script type = 'text/javascript'> location.href = 'index.php?link=4'</script>";
 }
?>
</body>
</html>