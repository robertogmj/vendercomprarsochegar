<?php
if (!isset($_SESSION[cliente][NOME]))
{
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=form_login.php'>
			<script type \"text/JavaScript\">
				alert(\"Você deve estar logado para ter acesso a sua conta, digite seu login e senha cadastrados.\");
			</script>";
	print "<script type = 'text/javascript'> location.href = 'index.php?link=4'</script>";
}
?>

<div id="box_cliconta">
<div id="cli_alterardados"><a href="index.php?link=2&amp;acao=Alterar&amp;id=<?php echo $_SESSION[cliente][ID]; ?>">Alterar meus dados</a></div>
<div id="cli_meusanuncios"><a href="#">Meus Anuncios</a></div>
<div id="cli_anunciosinteresse"><a href="#">Anuncios de meu Interesse</a></div>
</div>