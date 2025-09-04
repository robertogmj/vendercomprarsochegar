	<div id="titconteudopainel">Subcategorias</div>
	<?php 
$bgcont = 0;	 	
 	$sql = "select c.*, s.* from categoria c, subcategoria s where c.id_categoria = s.id_categoria order by c.categoria";
   	$resultado= mysql_query($sql);
	while ($coluna = mysql_fetch_array($resultado)) { ?>
<?php if($bgcont == 0){ ?>	
    <div id="listapainell"><?php echo $coluna[categoria] ?> | <?php echo $coluna[subcategoria] ?></div>
    <div id="optlistapainell"><a href="principal.php?link=5&amp;acao=Alterar&amp;id= <?php echo $coluna[id_subcategoria] ; ?> " >Alterar</a> | <a href ="principal.php?link=5&amp;acao=Excluir&amp;id=<?php echo $coluna[id_subcategoria] ; ?>">Excluir</a></div>
<?php 
$bgcont = 1;
} else { ?> 
	<div id="listapainel"><?php echo $coluna[categoria] ?> | <?php echo $coluna[subcategoria] ?></div>
    <div id="optlistapainel"><a href="principal.php?link=5&amp;acao=Alterar&amp;id= <?php echo $coluna[id_subcategoria] ; ?> " >Alterar</a> | <a href ="principal.php?link=5&amp;acao=Excluir&amp;id=<?php echo $coluna[id_subcategoria] ; ?>">Excluir</a></div>
<?php 
$bgcont = 0;
} ?>       
    <?php } ?>
	<div id="newlistapainel"><a href="principal.php?link=5">Nova Subcategoria</a></div>
