<?php 
session_start();
?>

<div id="titconteudopainel">Comentários</div>

<?php
$bgcont = 0;
	$sql = "SELECT * FROM comentario ORDER BY id_comentario DESC";
	$qry = mysql_query($sql);
	while ($linha = mysql_fetch_array($qry)){ 
    	
		$sqlcli = "SELECT * FROM cliente WHERE id_cliente = $linha[id_cliente] LIMIT 0,1";
		$qrycli = mysql_query($sqlcli);	
		$linhacli = mysql_fetch_assoc($qrycli);
		
		$sqlanu = "SELECT * FROM anuncio WHERE id_anuncio = $linha[id_anuncio] LIMIT 0,1";
		$qryanu = mysql_query($sqlanu);	
		$linhaanu = mysql_fetch_assoc($qryanu);	?>

<?php if($linha[valido] == "S"){ ?>        
	<?php if($bgcont == 0){ ?>	
  		<div id="listapainell"><strong>Anuncio:</strong> <?php echo $linhaanu[title_anuncio]; ?> | <strong>Cliente:</strong> <?php echo $linhacli[nome_cliente]; ?></div>
    	<div id="listapainell"><strong>Comentario:</strong> <?php echo $linha[comentario]; ?></div>
    	<div id="optlistapaineld">
        	<form id="form1" name="form1" method="post" action="op_comentario.php">    		
    		<input type="hidden" name="id" value= " <?php echo $linha[id_comentario]; ?>" />
    		<input type="hidden" name="acao" value = "Reprovar" />
    		<input type="submit" name="Submit" value="Reprovar" />
			</form>
        </div>
	<?php 
	$bgcont = 1;
	} else { ?> 
		<div id="listapainel"><strong>Anuncio:</strong> <?php echo $linhaanu[title_anuncio]; ?> | <strong>Cliente:</strong> <?php echo $linhacli[nome_cliente]; ?></div>
    	<div id="listapainel"><strong>Comentario:</strong> <?php echo $linha[comentario]; ?></div>
    	<div id="optlistapaineld">
        	<form id="form1" name="form1" method="post" action="op_comentario.php">    		
    		<input type="hidden" name="id" value= " <?php echo $linha[id_comentario]; ?>" />
    		<input type="hidden" name="acao" value = "Reprovar" />
    		<input type="submit" name="Submit" value="Reprovar" />
			</form>
        </div>
	<?php 
	$bgcont = 0;
	} 
	}else{	?>
	<div id="listapaineld"><strong>Anuncio:</strong> <?php echo $linhaanu[title_anuncio]; ?> | <strong>Cliente:</strong> <?php echo $linhacli[nome_cliente]; ?></div>
   	<div id="listapaineld"><strong>Comentario:</strong> <?php echo $linha[comentario]; ?></div>
   	<div id="optlistapainela">
     	<form id="form1" name="form1" method="post" action="op_comentario.php">    		
   		<input type="hidden" name="id" value= " <?php echo $linha[id_comentario]; ?>" />
    	<input type="hidden" name="acao" value = "Aprovar" />
    	<input type="submit" name="Submit" value="Aprovar" />
		</form>
   </div>
<?php }

	}?>  
