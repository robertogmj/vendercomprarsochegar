<?php
include "conexao.php";
$acao 			= $_GET["acao"];
$id 			= $_GET["id"];
if ($acao != "") 
{
	$sql = "select c.*, s.* from categoria c, subcategoria s where c.id_categoria = s.id_categoria  and id_subcategoria= $id";
	$resultado = mysql_query ($sql);
	$linha = mysql_fetch_array($resultado);
	$subcategoria = $linha[subcategoria];
	$id_categoria	= $linha[id_categoria];
}
?>

<div id="titconteudopainel">Subcategorias</div>
<form id="form1" name="form1" method="post" action="op_subcategoria.php">
	<div id="formpainel">Categoria
    <select name = "id_categoria">
    <option> </option>
    <?php 
		$sql_cat = "select * from categoria order by categoria";
		$result = mysql_query($sql_cat);
		while ($registro = mysql_fetch_array($result)){
			$valor = $registro["id_categoria"];
			if ($id_categoria == $valor)
					   $selecionado = "selected";
					else
						$selecionado = "";
			print "<option value = \"$valor\" $selecionado > $registro[categoria] </option>";
		}
	  ?>
      </select></div>
      <div id="formpainel">Subcategoria
      <input name="txt_subcategoria" type="text" id="txt_subcategoria" size="35" value= "<?php echo $subcategoria; ?>" />
	  </div>
      <input type="hidden" name="id" value= " <?php echo $id; ?>" />
      <input type="hidden" name="acao" value = "<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
      <input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
</form>