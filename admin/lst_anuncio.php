<?php 
session_start();
?>
<div id="titconteudopainel">Anuncios</div>

<?php
$bgcont = 0;
	$sql = "SELECT p.*, c.*, s.* FROM anuncio p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria ORDER BY p.title_anuncio";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){	
?>
<?php if($bgcont == 0){ ?>	
    <div id="listapainell">id: <?php echo $linha[id_anuncio]; ?> | <?php echo $linha[categoria]." | ".$linha[subcategoria]; ?> | <?php echo $linha[title_anuncio]; ?> | R$ <?php echo $linha[valor_anuncio]; ?></div>    
    <div id="optlistapainell"><a href="principal.php?link=9&amp;acao=Alterar&amp;id=<?php echo $linha[id_anuncio]; ?>">Alterar</a> | <a href="principal.php?link=9&amp;acao=Excluir&amp;id=<?php echo $linha[id_anuncio]; ?>">Excluir</a></div>    
<?php 
$bgcont = 1;
} else { ?> 	
	<div id="listapainel">id: <?php echo $linha[id_anuncio]; ?> | <?php echo $linha[categoria]." | ".$linha[subcategoria]; ?> | <?php echo $linha[title_anuncio]; ?> | R$ <?php echo $linha[valor_anuncio]; ?></div>    
    <div id="optlistapainel"><a href="principal.php?link=9&amp;acao=Alterar&amp;id=<?php echo $linha[id_anuncio]; ?>">Alterar</a> | <a href="principal.php?link=9&amp;acao=Excluir&amp;id=<?php echo $linha[id_anuncio]; ?>">Excluir</a></div>
<?php 
$bgcont = 0;
} ?>    
	<?php } ?>

	<div id="newlistapainel"><a href="principal.php?link=9">Inserir</a></div>

