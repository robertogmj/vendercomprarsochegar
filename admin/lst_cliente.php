<?php 
session_start();
?>

<div id="titconteudopainel">Clientes Cadastrados</div>

<?php
$bgcont = 0;
	$sql = "SELECT * FROM cliente ORDER BY nome_cliente ASC";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	?>
<?php if($bgcont == 0){ ?>	
    <div id="listapainell">id: <?php echo $linha[id_cliente]; ?> | <?php echo $linha[nome_cliente]; ?></div>
    <div id="optlistapainell"><a href="principal.php?link=7&amp;acao=Alterar&amp;id=<?php echo $linha[id_cliente]; ?>">Alterar</a> | <a href="principal.php?link=7&amp;acao=Excluir&amp;id=<?php echo $linha[id_cliente]; ?>">Excluir</a></div>
<?php 
$bgcont = 1;
} else { ?> 
	<div id="listapainel">id: <?php echo $linha[id_cliente]; ?> | <?php echo $linha[nome_cliente]; ?></div>
    <div id="optlistapainel"><a href="principal.php?link=7&amp;acao=Alterar&amp;id=<?php echo $linha[id_cliente]; ?>">Alterar</a> | <a href="principal.php?link=7&amp;acao=Excluir&amp;id=<?php echo $linha[id_cliente]; ?>">Excluir</a></div> 
<?php 
$bgcont = 0;
} ?>      
<?php } ?>
	<div id="newlistapainel"><a href="principal.php?link=7">Novo Cliente</a></div>
