<?php 
session_start();
$txt_login = $_SESSION["txt_login"];
?>
<div id="logocabecalhopainel"><img src="images/logovendercomprar.png" width="150" height="90" /></div>
<div id="tit_painel">Painel de Controle</div>
<div id="infosbarras">
<div id="barra_userinfo">
	<strong>Login: </strong><?php echo $txt_login; ?><strong> - Data: </strong>
	<?php 
	$dia_da_semana = array("Domingo", "Segunda Feira", "Ter&ccedil;a Feira", "Quarta Feira", "Quinta Feira", "Sexta eira", "S&aacute;bado");				
	$num_dia = date(w);
	$dia_extenso = $dia_da_semana[$num_dia];

	echo $dia_extenso.", ".date("d/m/Y");?> - <b> Hora: </b> <?php echo date("H:i"); ?> - <b> IP: </b> <?php echo getenv("REMOTE_ADDR");	?>
</div>
</div>
<div id="barra_voltar"><a href="../index.php">Voltar a Home</a></div>



