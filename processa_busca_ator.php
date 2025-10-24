
<?php

	require_once ("conn.php");

    $cod = $_POST['txtCod'];

	$resultado = mysqli_query($conn,"select * from tbator where codAtor='".$cod."'");

    echo"<br><br>";
    echo"<table border=1>";
    echo"<tr>";
    	echo"<td>Código</td><td>Nome</td>";
    echo"</tr>";

    while($linha = mysqli_fetch_array($resultado)) 
    { 
    		echo"<tr>";
	    		echo"<td>";
	            	echo $linha['codAtor'];
	            echo"</td>";
	            echo"<td>";	
	            	echo $linha['ator'];    
	            echo"</td>";
            echo"</tr>";	
    }
    echo"</table>";
?>