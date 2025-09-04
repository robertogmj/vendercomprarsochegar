<div id="titconteudopainel">Categorias</div>

<?php 
$bgcont = 0;
	$sql = mysql_query("select * from categoria");
  	while ($coluna = mysql_fetch_array($sql)) { ?>
<?php if($bgcont == 0){ ?>	
    <div id="listapainell"><?php echo $coluna[categoria] ?></div>
	<div id="optlistapainell"><a href="principal.php?link=3&amp;acao=Alterar&amp;id= <?php echo $coluna[id_categoria] ; ?> " >Alterar</a> | <a href ="principal.php?link=3&amp;acao=Excluir&amp;id=<?php echo $coluna[id_categoria] ; ?>">Excluir</a></div>
<?php 
$bgcont = 1;
} else { ?>
	<div id="listapainel"><?php echo $coluna[categoria] ?></div>
	<div id="optlistapainel"><a href="principal.php?link=3&amp;acao=Alterar&amp;id= <?php echo $coluna[id_categoria] ; ?> " >Alterar</a> | <a href ="principal.php?link=3&amp;acao=Excluir&amp;id=<?php echo $coluna[id_categoria] ; ?>">Excluir</a></div>
<?php 
$bgcont = 0;
} ?>    
  <?php } ?>
	<div id="newlistapainel"><a href="principal.php?link=3">Nova Categoria</a></div>