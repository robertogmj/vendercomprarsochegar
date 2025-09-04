<?php  include "conexao.php";
session_start();
 ?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Vender &amp; Comprar &eacute; s&oacute; Chegar - Classificados Online </title>
<link href="admin/css/estilos.css" rel="stylesheet" type="text/css" />
<script type="text/javascript" src="js/jquery-1.9.1.min.js"></script>

<script type="text/javascript" src="lib/jquery.jcarousel.min.js"></script>
<link rel="stylesheet" type="text/css" href="skins/tango/skin.css" />
<script type="text/javascript">
jQuery(document).ready(function() {
    jQuery('#mycarousel').jcarousel();
});
</script>

</head>
<body>   
<div id="principalfront">
<?php  include "cabecalho.php"; ?>
<?php  include "menu.php"; ?>
<div id="home_conteudo"><?php  
			
			$link = $_GET["link"];			
			
			$pag[1] = "home.php";
			$pag[2] = "frm_cliente.php";
			$pag[3] = "pg_cliente.php";
			$pag[4] = "login_cliente.php";
			$pag[5] = "conta_cliente.php";
			$pag[6] = "tutorial.php";
			$pag[7] = "termouso.php";
			$pag[8] = "full_anuncio.php";
	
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
<?php  include "rodape.php"; ?>  
</div>
</div>
</body>
</html>
