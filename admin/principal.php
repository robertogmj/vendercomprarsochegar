<?php include "conexao.php";
session_start();

if (!isset($_SESSION["txt_login"]) and !isset($_SESSION["txt_senha"])) 
{
  	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=principal.php?link=1'>
			<script type \"text/JavaScript\">
				alert(\"Você deve estar logado para ter acesso ao painel de controle, digite seu login e senha cadastrados.\");
			</script>";
	print "<script type = 'text/javascript'> location.href = 'form_login.php'</script>";
}

 ?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Vender e Comprar e so Chegar - Painel de Controle</title>
<link href="css/estilos.css" rel="stylesheet" type="text/css" />
</head>
<body>
	<div id="principalpainel">
    	<div id="cabecalhopainel"><?php include "cabecalho.php"; ?></div>
		<div id="menupainel"><?php include "menu.php"; ?></div>
		<div id="conteudopainel">
			<?php 
				$link = $_GET["link"];			
				$pag[1] = "home.php";
				$pag[2] = "lst_categoria.php";
				$pag[3] = "frm_categoria.php";
				$pag[4] = "lst_subcategoria.php";
				$pag[5] = "frm_subcategoria.php";
				$pag[6] = "lst_cliente.php";
				$pag[7] = "frm_cliente.php";
				$pag[8] = "lst_anuncio.php";
				$pag[9] = "frm_anuncio.php";
				$pag[10] = "lst_comentario.php";
				$pag[11] = "frm_comentario.php";
				if (!empty ($link)) //Se a variavel link n&atilde;o estiver vazia
				{
					if (file_exists($pag[$link])) //se o arquivo existir 
					{
						include $pag[$link]; // inclua o arquivo
					}
					else
					{
						include "home.php";
					}
				}
				else
				{
					include "home.php";
				}
			?>
		</div>    
		<div id="rodapepainel">      
			<?php include "rodape.php"; ?>   
	</div>
 </div>   
</body>
</html>