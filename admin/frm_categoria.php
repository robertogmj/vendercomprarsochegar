<?php include "conexao.php";
$acao 	= $_GET["acao"];
$id 	= $_GET["id"];
if ($acao != "") 
{
	$sql = "SELECT * FROM categoria WHERE id_categoria= $id";
	$resultado = mysql_query ($sql);
	$linha = mysql_fetch_array($resultado);
	$categoria = $linha[categoria];
}
?>
<div id="titconteudopainel">Categorias</div>
<form id="form1" name="form1" method="post" action="op_categoria.php">
    <div id="formpainel">Categoria <input name="txt_categoria" type="text" id="txt_categoria" size="35" value= "<?php echo $categoria; ?>" />
    <input type="hidden" name="id" value= " <?php echo $id; ?>" />
    <input type="hidden" name="acao" value = "<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
    <input type="submit" name="Submit" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
    </div>
</form>