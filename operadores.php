<?php 

	echo("pse pse <br/>");
	echo ("operadores de soma <br />");
	echo ("operadores de subtração <br />");
	echo ("operadores de multiplicação <br />");
	echo ("operadores de divisão <br />");

	echo ("Insira a operação desejada <br/>");
	$num1 = 10;
	$num2 = 2;

	//soma
	$resp = $num1 + $num2;
	echo ("A soma de $num1 e $num2 é: $resp <br />");

	//subtração
	$resp2 = $num1 - $num2;
	echo ("A subtração de $num1 e $num2 é: $resp2 <br />");

	//multiplicação
	$resp3 = $num1 * $num2;
	echo ("A multiplicação de $num1 e $num2 é: $resp3 <br />");

	//divisão
	$resp4 = $num1 / $num2;
	echo ("A divisão de $num1 e $num2 é: $resp4 <br />");

	//resto
	$resp5 = $num1 % $num2;
	echo ("O resto de $num1 e $num2 é: $resp5 <br />"); 
 ?>