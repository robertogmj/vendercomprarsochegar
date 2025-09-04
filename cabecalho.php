<div id="cabecalhofront">
	<div id="info_topo">
	<?php 
	if (!isset($_SESSION[cliente][NOME])) 
	{	
		echo "Usuario nao logado "; 
	}
	else 
	{
	    echo "Seja bem vindo: " .$_SESSION[cliente][NOME]; ?>
		<div id="logout" style="float:right;"><a href="index.php?link=18">Sair</a></div>
        <?php  
	}	
		?>     
    <br />
    Data: <?php $dia_da_semana = array("Domingo", "Segunda Feira", "Ter&ccedil;a Feira", "Quarta Feira", "Quinta Feira", "Sexta Feira", "S&aacute;bado");$num_dia = date(w); $dia_extenso = $dia_da_semana[$num_dia]; echo $dia_extenso.", ".date("d/m/Y");?> Hora: <?php echo date("H:i"); ?> - IP: <?php echo getenv("REMOTE_ADDR");	?>	
	</div>
</div>
<div id="cabecalhomenu">
	<div id="menuhorizontal">
    <ul id="menu">
       <li><a href="index.php">Anuncios</a></li>
       <li><a href="index.php?link=3">Clientes</a></li>
       <li><a href="index.php?link=5">Minha Conta</a></li>
       <li><a href="index.php?link=6">Como funciona?</a></li>
       <li><a href="index.php?link=7">Termo de uso</a></li>
       <li><a href="#">Parceiros</a></li>
       <li><a href="#">A Empresa</a></li>
       <li><a href="#">Fale Conosco</a></li>
    </ul></div>
</div>