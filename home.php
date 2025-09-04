<?php  include "conexao.php"; ?>

<div id="cats_menu">
<?php  include "cats_menu.php"; ?>
</div>

<?php 
	$sql=mysql_query("SELECT a.*, c.* from anuncio a, categoria c WHERE a.id_categoria = c.id_categoria ORDER BY rand() LIMIT 0, 9");

	while ($i < 9)
	{$id_anuncio = @mysql_result($sql,$i,id_anuncio);
?>
<div id="box_anunhome">

<a href="http://www.<?php echo @mysql_result($sql,$i,link_anuncio); ?>"><?php echo "<img src=admin/imgs/".@mysql_result($sql,$i,img_anuncio)." border =0 width=130px height=130px align=left>"; ?></a>

<div id="title_anunhome"><a href="http://www.<?php echo @mysql_result($sql,$i,link_anuncio); ?>"><?php echo @mysql_result($sql,$i,title_anuncio); ?></a></div>
<div id="cont_anunhome"><strong>R$</strong> <?php echo @mysql_result($sql,$i,valor_anuncio); ?></div>
<?php
	$id_cliente = @mysql_result($sql,$i,id_cliente);
	$sqlcli="SELECT * from cliente WHERE id_cliente = '$id_cliente'";
	$qrycli = mysql_query($sqlcli);
	$linhacli = mysql_fetch_assoc($qrycli);
	$nome_cliente = $linhacli[nome_cliente];
?>	
<div id="cont_anunhome"><strong>Parceiro:</strong><br /> <?php echo $nome_cliente; ?></div>
<input name="txt_produto" type="hidden" id="txt_produto" value = "<?php  echo @mysql_result($sql,$i,produto); ?>" />
<input name="txt_preco" type="hidden" id="txt_preco" value = "<?php  echo @mysql_result($sql,$i,preco); ?>" />
<input name="txt_qtde" type="hidden" id="txt_qtde" value = "1" />
<input type="hidden" name="id_produto" value = "<?php  echo $id_produto; ?>"/>                
<input name="funcao" type="hidden" id="funcao" value="INSERIR" />
</form>
<div id="cont_anunhome"><a href="http://www.<?php echo @mysql_result($sql,$i,link_anuncio); ?>"><img src="admin/images/bt_veranuncio.jpg" border="0" /></a></div>
</div>
<?php 
	$i++;
	if ($i%2==0)
	echo "</tr>";
   }
?>