<?php 
		echo ("<br/> 1 - soma <br/> 2 - subtração <br/> 3 - multiplicação <br/> 4 - divisão <br/>");
	

	$op = 1;
	$valor1 = 10; $valor2 = 20;

	function soma($num1,$num2){  
		return ($num1+$num2);
	}

	function sub($num1,$num2){  
		return ($num1-$num2);
	}

	function mult($num1,$num2){  
		return ($num1*$num2);
	}

	function div($num1,$num2){  
		return ($num1/$num2);

	}

	if ($op == 1 ) {
		echo ("<br/> numeros digitados foram $valor1 e $valor2 <br/>");
		echo ("o calculo escolhido foi soma <br/>");
		echo ("o resultado é: " ), $valor1 + $valor2;
	}

	if ($op == 2 ) {
		echo ("<br/> numeros digitados foram $valor1 e $valor2 <br/>");
		echo ("o calculo escolhido foi subtração <br/>");
		echo ("o resultado é: "), $valor1 - $valor2;
	}

	if ($op == 3 ) {
		echo ("<br/> numeros digitados foram $valor1 e $valor2 <br/>");
		echo ("o calculo escolhido foi multiplicação <br/>");
		echo ("o resultado é: "), $valor1 * $valor2;
	}

	if ($op == 4 ) {
		echo ("<br/> numeros digitados foram $valor1 e $valor2 <br/>");
		echo ("o calculo escolhido foi divisão <br/>");
		echo ("o resultado é: "), $valor1 / $valor2;
	}

	

	
 ?>