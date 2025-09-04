<head>
<script type="text/javascript">
<!--
function MM_jumpMenu(targ,selObj,restore){ //v3.0
  eval(targ+".location='"+selObj.options[selObj.selectedIndex].value+"'");
  if (restore) selObj.selectedIndex=0;
}
//-->
</script>
</head>

<?php
session_start();
include "conexao.php";
$acao 	= $_GET["acao"];
$id		= $_GET["id"];

$id_categoria = $_GET[id_categoria];

if ($acao != ""){
	$sql 	= "SELECT p.*, c.*, s.* FROM anuncio p, categoria c, subcategoria s WHERE p.id_categoria = c.id_categoria and p.id_subcategoria = s.id_subcategoria and p.id_anuncio = '$id'  ";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
		if ($_GET["consulta"] == "sim")
	{
		$id_categoria = $_GET[id_categoria];
	}
	else
	{
		$id_categoria = $linha[id_categoria];
	}
	
	$id_categoria 	 = $linha[id_categoria];
	$id_subcategoria = $linha[id_subcategoria];
	$title_anuncio	 = $linha[title_anuncio];
	$img_anuncio	 = $linha[img_anuncio];
	$desc_anuncio	 = $linha[desc_anuncio];
	$valor_anuncio	 = $linha[valor_anuncio];
	$id_cliente		 = $linha[id_cliente];
	$link_anuncio	 = $linha[link_anuncio];
} 

?>

<div id="titconteudopainel">Novo Anuncio</div>

<form action="op_anuncio.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
<div id="formpainel">Categoria
<select name= "txtidcategoria" id="txtidcategoria" onchange="MM_jumpMenu('parent',this,0)">
   <option></option>
   <?php
		$sql = "SELECT * FROM categoria ORDER BY categoria";				
		$qry = mysql_query($sql);
		while ($linha = mysql_fetch_array($qry)){ 
	?>
    <option value ="principal.php?link=9&amp;acao=<?php echo $acao; ?>&amp;consulta=sim&amp;id_categoria=<?php echo $linha[id_categoria]; ?>&amp;id=<?php echo $id; ?>"<?php if ($linha[id_categoria] == $id_categoria) echo "selected"; ?>><?php echo $linha[categoria]; ?> </option>
	<?php } ?>
</select>
</div>
<?php if ($id_categoria !="") {?>
<div id="formpainel">
SubCategoria
<select name="txt_idsubcategoria" id="txt_idsubcategoria">
<option value="1"> Selecione a categoria </option>
<?php 
	$sql_subcat = "SELECT * FROM subcategoria WHERE id_categoria =  '$id_categoria' ORDER BY subcategoria";				
	$qry_subcat = mysql_query($sql_subcat);
	while ($linha_subcat = mysql_fetch_array($qry_subcat)){
	$valor = $linha_subcat[id_subcategoria];
		if ($id_subcategoria == $valor){
		$selecionado = "selected";
		}else{
		$selecionado ="";
		}	
		print "<option value = \"$valor\" $selecionado > $linha_subcat[subcategoria] </option>";
		}
?>
</select>
</div>
<div id="formpainel">
Cliente 
<select name="txt_idcliente" id="txt_idcliente">
<option value="1"> Selecione o cliente </option>
<?php 
	$sql_cli = "SELECT * FROM cliente ORDER BY nome_cliente";				
	$qry_cli = mysql_query($sql_cli);
	while ($linha_cli = mysql_fetch_array($qry_cli)){
	$valor = $linha_cli[id_cliente];
		if ($id_cliente == $valor){
		$selecionado = "selected";
		}else{
		$selecionado ="";
		}	
		print "<option value = \"$valor\" $selecionado > $linha_cli[nome_cliente] </option>";
		}
?>
</select>
</div>
<div id="formpainel">Anuncio: <input name="txt_anuncio" type="text" id="txt_anuncio" value="<?php echo $title_anuncio; ?>" size="50" /></div>
<div id="formpainel">Imagem: <input name="nome_arquivo" type="file" id="nome_arquivo"  />
	<?php if($img_anuncio != ""){ ?>
	<a href="imgs/<?php echo $img_anuncio;?>" rel="lightbox[roadtrip]" ><?php echo "<img src =imgs/".$img_anuncio." border =0 width=50px height=50px align=right>"; ?> </a>
    <?php } ?>
</div>
<div id="formpainel">Valor: R$ <input name="txt_valor" type="text" id="txt_valor" value="<?php echo $valor_anuncio; ?>" /></div>
<div id="formpainel">Link Anuncio: <input name="txt_link" type="text" id="txt_link" value="<?php echo $link_anuncio; ?>" /></div>
<div id="formpainel">Descri&ccedil;&atilde;o: <textarea name="txt_descricao" cols="35" rows="1" id="txt_descricao" ><?php echo $desc_anuncio; ?></textarea></div>
<input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
<input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
<input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />
<input name="txt_idcategoria" type="hidden" id="txt_idcategoria" value="<?php echo $id_categoria; ?>" />
<input name="txt_imganuncio" type="hidden" id="txt_imganuncio" value="<?php echo $img_anuncio; ?>" />
</form>
<?php } ?>