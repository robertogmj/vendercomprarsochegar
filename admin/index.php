<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Vender e Comprar e so Chegar - Painel de Controle</title>
<style type="text/css">
<!--
.style1 {
	font-family: Arial, Helvetica, sans-serif;
	font-size: 11px;
	font-weight: bold;
}
-->
</style>
<?php
if (!isset($_SESSION[cliente][NOME]))
{
	echo "
			<META HTTP-EQUIV=REFRESH CONTENT= '0;URL=form_login.php'>
			<script type \"text/JavaScript\">
				alert(\"Você deve estar logado para ter acesso ao painel de controle, digite seu login e senha cadastrados.\");
			</script>";
	print "<script type = 'text/javascript'> location.href = 'form_login.php'</script>";
}
?>

<script type="text/javascript">

  var _gaq = _gaq || [];
  _gaq.push(['_setAccount', 'UA-7944492-10']);
  _gaq.push(['_trackPageview']);

  (function() {
    var ga = document.createElement('script'); ga.type = 'text/javascript'; ga.async = true;
    ga.src = ('https:' == document.location.protocol ? 'https://ssl' : 'http://www') + '.google-analytics.com/ga.js';
    var s = document.getElementsByTagName('script')[0]; s.parentNode.insertBefore(ga, s);
  })();

</script>

</head>

<body background="imagens/fundo2.jpg">
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<p>&nbsp;</p>
<table width="100%" height="100%" border="0" align="left" cellpadding="0" cellspacing="0">
  <tr>
    <td align="center" valign="middle"><table width="261" height="239" border="0" align="center" cellpadding="0" cellspacing="0" id="Table_01">
      <tr>
        <td width="261" height="22"><img src="imagens/login_01.gif" /></td>
      </tr>
      <tr>
        <td width="261" height="56" background="imagens/login_02.gif">&nbsp;</td>
      </tr>
      <tr>
        <td height="78" background="imagens/login_04.gif"><table width="100%" height="100%" border="0" cellpadding="0" cellspacing="0">
          <tr>
            <td width="2%">&nbsp;</td>
            <td width="78%">
			
			<script language="javascript">
			 function critica()
			 {
			   if (document.frmlogin.txt_login.value == "")
			   {
			     alert("O campo login é obrigatório");
				 document.frmlogin.txt_login.focus();
				 return(false);
			   
			   }
			   
			   if (document.frmlogin.txt_senha.value == "")
			   {
			     alert("O campo senha é obrigatório");
				 document.frmlogin.txt_senha.focus();
				 return(false);
			   
			   }
			   
			   return(true);			 
			 
			 }
			 
			 </script>
                    <form action="logar.php" method="post" name="frmlogin" id="login" onsubmit="return critica()">
                      <table width="163" border="0" align="center" cellpadding="2" cellspacing="0">
                        <caption>
                        <b>Administra&ccedil;&atilde;o:</b>
                        </caption>
                        <tr>
                          <td width="35"><span class="style1">Login:</span></td>
                          <td width="120"><input name="txt_login" type="text" /></td>
                        </tr>
                        <tr>
                          <td class="style1">Senha:</td>
                          <td><input name="txt_senha" type="password" /></td>
                        </tr>
                        <tr>
                          <td colspan="2" align="center"><input type="submit" name="Submit" value="Entrar" /></td>
                        </tr>
                      </table>

                  </form>	  


				  </td>
            <td width="20%">&nbsp;</td>
          </tr>
        </table></td>
      </tr>
      <tr>
        <td width="261" height="83" background="imagens/login_05.gif">&nbsp;</td>
      </tr>
    </table></td>
  </tr>
</table>
</body>
</html>
