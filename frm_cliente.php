<?php
session_start();
include "conexao.php";
$acao 	= $_GET["acao"];
$id		= $_GET["id"];

if ($acao != "")
{
	$sql 	= "SELECT * FROM cliente WHERE id_cliente = '$id'";
	
	$qry 	= mysql_query($sql);
	$linha	= mysql_fetch_array($qry);
	
	$id_cliente 	 = $linha[id_cliente];
	$nome_cliente	 = $linha[nome_cliente];
	$login_cliente	 = $linha[login_cliente];
	$email_acliente	 = $linha[email_acliente];
	$email_bcliente	 = $linha[email_bcliente];
} 
?>

<div id="titconteudofront">Novo Cliente</div>

<form action="op_cliente.php" method="post" enctype="multipart/form-data" name="form1" id="form1">
	<div id="formfront">Nome: <input name="txt_cliente" type="text" id="txt_cliente" value="<?php echo $nome_cliente; ?>" size="50" /></div>
    <div id="formfront">Login: <input name="txt_login" type="text" id="txt_login" value="<?php echo $login_cliente; ?>" size="50" /></div>
    <div id="formfront">Email Principal: <input name="txt_aemail" type="text" id="txt_aemail" value="<?php echo $email_acliente; ?>" size="42" /></div>
	<div id="formfront">Email Alternativo: <input name="txt_bemail" type="text" id="txt_bemail" value="<?php echo $email_bcliente; ?>" size="40" /></div>

<?php
if($acao == ""){ ?>
<div id="boxtermosuso">
	<?php include "termouso.php"; ?>       
</div>
<?php } ?>

    <div id="formfront"><input type="submit" name="Submit" value="<?php if ($acao !="") {echo "Atualizar meus dados";} else { echo "Aceito os Termos, Realizar meu Cadastro";} ?>" /></div>
    <input name="acao" type="hidden" id="acao" value="<?php if ($acao !="") {echo $acao;} else { echo "Inserir";} ?>" />
    <input name="id" type="hidden" id="id" value="<?php echo $id; ?>" />          
</form>