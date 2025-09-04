<?php  include "conexao.php";

$acao 			= $_POST["acao"];
$id				= $_POST["id"];
$id_categoria	= $_POST["id_categoria"];

$txt_subcategoria = $_POST["txt_subcategoria"];


if ( $acao=="Inserir" ) 
{
	
	$sql = "INSERT INTO subcategoria (id_categoria, subcategoria) VALUES ('$id_categoria','$txt_subcategoria')";
	mysql_query($sql) or die ("não foi possível inserir dados");
	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=4'</script>";
}

if ($acao==Alterar ) 
{
	$sql= "UPDATE subcategoria SET subcategoria='$txt_subcategoria' WHERE id_subcategoria = $id";
	mysql_query ($sql);	
	print "<script type = 'text/javascript'> location.href = 'principal.php?link=4'</script>";
}

if ($acao==Excluir) 

{
	$sql = "DELETE FROM subcategoria WHERE id_subcategoria = $id"; 	

   mysql_query($sql);   
   print "<script type = 'text/javascript'> location.href = 'principal.php?link=4'</script>";
  
}

?>
