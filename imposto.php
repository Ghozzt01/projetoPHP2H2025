<?php 

	//salario bruto: R$1600
	//IR:
	//INSS:


	$salario = 1000;

	//if dos malditos INSS

	if ($salario <= 1518) {
			$inss1 = $salario * 0.075;
			$tot1 = $salario - $inss1;
		}elseif ($salario >= 1518.01 && $salario <= 2793.88) {
				$inss2 = $salario * 0.09;
				$tot2 = $salario - $inss2;
		}elseif ($salario >= 2793.89 && $salario <= 4190.83) {
				$inss3 = $salario * 0.12;
				$tot3 = $salario - $inss3;
		}elseif ($salario >= 4190.83 && $salario <= 8157.41) {
				$inss4 = $salario * 0.14;
				$tot4 = $salario - $inss4; 
		}


		//talvez os malditos IR

	if ($salario <= 2259.21 ) {
				$IR1 = $salario - 0.075;
				$total1 = $salario - $IR1;
				echo("10 graça: $IR1"); 
			}		
 ?>