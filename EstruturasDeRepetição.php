<?php

//Contagem Crescente

for ($i = 0; $i<=10; $i++){
	
	echo $i;
	echo "<br>";
	
}

echo "<br>";

//Contagem Decrescente

$i = 10;

while ($i>=1){
	
	echo $i--;
	echo "<br>";
	
}

echo "<br>";

//Números Pares de 1 a 20

for ($j = 1; $j <= 20; $j++){
	
	if ($j%2==0){
		
		$t = "O número $j é par.";
		$tM = $t;
		echo $tM;
		echo "<br>";
		
	}
}

echo "<br>";

//Números Ímpares de 1 a 15

$k = 1;

while ($k<=15){
	
	if ($k % 2 != 0){
		
		echo "O número $k é ímpar.";
		echo "<br>";
		
	}
	
	$k++;
	
}

echo "<br>";

//Soma dos 50 primeiros Números

$soma = 0;

for ($l = 1; $l <=50; $l++){
	
	$soma += $l;
	
}

echo "A soma dos 50 primeiros números é $soma";

echo "<br>";
echo "<br>";

//Tabuada de Multiplicação

$num = $_GET['num'];

for ($m = 1; $m <= 10; $m++){
	
	echo "$num * $m = " . ($num * $m);
	echo "<br>";
	
}

echo "<br>";

//Contagem com do-while

$num = $_GET['num'];
$n = 1;

do{
	
	echo $n++ . "-";
	
}while($n<=$num);

echo "<br>";
echo "<br>";

//Múltiplos de 3 até 30

for ($o = 1; $o <= 30; $o++){
	
	if ($o % 3 == 0){
	
		echo "$o é múltiplo de 3";
		echo "<br>";
		
	}
	
}

echo "<br>";

//Contagem Até Número Informado

$num = $_GET['num'];
$p = 1;

while($p <= $num){
	
	echo "Estamos no número $p";
	echo "<br>";
	$p++;
	
}

echo "<br>";
	
//Soma e Pares até n

$num = $_GET['num'];
$soma = 0;

for ($q = 1; $q <= $num; $q++){
	
	if ($q % 2 == 0){
		
		$soma += $q;
		
	}

}

echo "A soma de todos os números pares até $num é $soma";

echo "<br>";

//Exibição de Letras de uma Palavra

$palavra = $_GET['palavra'];
$contador = strlen($palavra);

for ($r = 0; $r <= $contador; $r++){

    $letra = substr($palavra, $r, 1);
    $letraMaiuscula = strtoupper($letra);
    echo $letraMaiuscula;
    echo "<br>";
    
}

echo "<br>";

//Inverter uma Palavra

$palavra = $_GET['palavra'];
$palavraI = strrev($palavra);
$contador = strlen($palavraI);

for ($s = 0; $s < $contador; $s++){

    $letra = substr($palavraI, $s, 1);
	echo "$letra". "<br>";

}

//Números Divisíveis por 2 e 3

for ($t = 1; $t<=50; $t++){
	if ($t % 2 == 0 and $t % 3 == 0){
		echo "$t é divisível por 2 e 3. ";
		echo "<br>";
	}
}

echo "<br>";

//Padrão de Asteriscos Crescente

for ($u = 1; $u <=5; $u++){
	
	echo str_repeat("*", $u);
	echo "<br>";
	
}

//Tabuada Completa de 1 a 5

for($v = 1; $v<=5; $v++){
	for($w = 1; $w <= 10; $w++){
		$resultado = $v*$w;
		echo "$v*$w = $resultado ";
		echo "<br>";
	}
}

//Contagem de Vogais

$palavra = $_GET['palavra'];
$palavra = strtolower($palavra);
$contador = 0;

for ($x = 0; $x<strlen($palavra); $x++){
	
	$letra = substr($palavra, $x, 1);
	
	if ($letra == "a" or $letra == "e" or 	$letra == "i" or $letra == "o" or   $letra == "u"){
		$contador++;
	}
}

echo "Número de Vogais: $contador";
echo "<br>";

//Soma de Números Aleatórios

$soma = 0;

while ($soma<=50){
	
	$num = rand(1, 10);
	$soma += $num;
	
	echo "Número : $num, soma acumulada: $soma";
	echo "<br>";
	
}

//Sequência de Fibonacci

$n = $_GET['n'];
$a = 0;
$b = 1;

for ($y = 1; $y <= $n; $y++){
	
	 echo number_format($a, 0, ',', '.') . "<br>";

	$proximo = $a+$b;
	$a = $b;
	$b = $proximo;
	
}

echo "<br>";

//Contagem de Dígitos

$num = $_GET['num'];
$digitos = strlen($num);
$contador = 0;

while ($contador<$digitos){
	
	$contador++;
	
}

echo "O número $num contém $contador digitos.<br>";

//Quadrado Númerico

$num = $_GET['num'];

for ($z = 1; $z <= $num; $z++){
	for($a = 1; $a <= $num; $a++){
		
		echo str_pad($a, 3, " ", STR_PAD_LEFT);
		
	}
	
	echo "<br>";
	
}

?>

