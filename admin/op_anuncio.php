<?php
include "conexao.php";

$acao = $_POST["acao"];
$id = $_POST["id"];

$txt_idcategoria 	= $_POST["txt_idcategoria"];
$txt_idsubcategoria = $_POST["txt_idsubcategoria"];
$txt_anuncio		= $_POST["txt_anuncio"];
$txt_imganuncio	 	= $_POST["txt_imganuncio"];
$txt_valor   		= $_POST["txt_valor"];
$txt_descricao 		= $_POST["txt_descricao"];
$txt_idcliente 		= $_POST["txt_idcliente"];
$txt_link 			= $_POST["txt_link"];

$diapro = date("Y/m/d");

if ($acao == "Inserir"){

$nomearquivo = $_FILES['nome_arquivo']['name'];
$temporario	 = $_FILES['nome_arquivo']['tmp_name'];

if ($nomearquivo != "")
{

$nomefoto = "venderecomprar";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto = $nomefoto.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada = substr(md5($auxfoto),0,10).".jpg";

$caminho  	 = "imgs/".$fotogerada;

// Pega extensão da imagem

	if (move_uploaded_file($temporario,$caminho)){
		$txt_imganuncio = $fotogerada;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

if($txt_valor==""){
        $txt_valor = "Consulte-nos";
    }
    
if($txt_imganuncio==""){
        $txt_imganuncio = "semfoto.jpg";
    }


	$sql= "INSERT INTO anuncio (id_categoria, id_subcategoria, title_anuncio, img_anuncio, valor_anuncio, desc_anuncio, data_anuncio, id_cliente, link_anuncio) VALUES ('$txt_idcategoria', '$txt_idsubcategoria', '$txt_anuncio', '$txt_imganuncio', '$txt_valor', '$txt_descricao', '$diapro', '$txt_idcliente', '$txt_link')";
	
	mysql_query($sql) or die ("Erro 03 Nao foram inseridos os dados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=8'</script>";
}

if ($acao==Alterar){

$nomearquivo = $_FILES['nome_arquivo']['name'];
$temporario	 = $_FILES['nome_arquivo']['tmp_name'];

$nomefoto = "vendercomprarsochegar";        
// Recebe concatenado o nome da pessoa + o tempo
$auxfoto = $nomefoto.time();
// Ele faz um md5 da variavel $aux e captura os 6 primeiros caracteres
$fotogerada = substr(md5($auxfoto),0,10).".jpg";

$caminho  	 = "imgs/".$fotogerada;

if ($nomearquivo != "")
{
	if (move_uploaded_file($temporario,$caminho)){
		$txt_foto = $fotogerada;
	}
	else
	{
		echo "erro ao enviar o arquivo";
	}
}

if($txt_valor==""){
        $txt_valor = "Consulte-nos";
    }
    
if($txt_imganuncio==""){
        $txt_imganuncio = "semfoto.jpg";
    }

	$sql = "UPDATE anuncio SET
	id_categoria 	= '$txt_idcategoria'		,
	id_subcategoria = '$txt_idsubcategoria'	,
	title_anuncio	= '$txt_anuncio'		,
	img_anuncio		= '$txt_imganuncio'			,
	valor_anuncio	= '$txt_valor'			,
	desc_anuncio	= '$txt_descricao'		,
	id_cliente 		= '$txt_idcliente'		,
	link_anuncio	= '$txt_link'		
	WHERE id_anuncio = '$id' ";
	mysql_query($sql) or die ("Erro:005 - Os dados não foram alterados");
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=8'</script>";
		
}

if ($acao == Excluir){

	$sql = "DELETE FROM produto WHERE id_anuncio = '$id' ";
	mysql_query($sql);
	
	echo "<script type = 'text/javascript'> location.href = 'principal.php?link=8'</script>";

}

?>

<?php
// include da classe m2brimagem
include('funcao/m2brimagem.class.php');
// instancia objeto m2brimagem
$oImg = new m2brimagem();
// define diretórios
$diretorio = 'fotos/';
$dir_thumbs = $diretorio;
// varre diretório com as imagens originais
$arquivos = scandir($diretorio);
// lista arquivos do diretório
// e pega somente os de extensão jpg ou jpeg
foreach($arquivos as $arquivo) {
	if(eregi(".", $arquivo)) {
		// "carrega" arquivo
		$oImg->carrega($diretorio.$arquivo);
		$valida = $oImg->valida();
		if ($valida == 'OK') {
			// redimensiona
			$oImg->redimensiona(500,375);
			// salva no diretório das miniaturas
			$oImg->grava($dir_thumbs.$arquivo,100);			
		} 
	}
}
exit;

?>
@