<?php

//Sistema de Aprovação de Alunos

$mediaFinal = $_GET['media'];

if ($mediaFinal>=7){
	echo "O aluno está aprovado.";
}elseif ($mediaFinal>=5 && $mediaFinal<7){
	echo "O aluno está em recuperação.";
}else{
	echo "O aluno está reprovado.";
}

echo "<br>";

//Identificação de Maioridade

$idade = $_GET['idade'];

if ($idade>=18){
	echo "Permitido.";
}else{
	echo "Negado.";
}

echo "<br>";

//Comparação de Dois Números

$n1 = $_GET['n1'];
$n2 = $_GET['n2'];

if ($n1>$n2){
	echo "O número $n1 é maior que o número $n2.";
}elseif ($n2>$n1){
	echo "O número $n2 é maior que o número $n1.";
}else{
	echo "Os dois números são iguais.";
}

echo "<br>";

//Verificação de Número Par ou Ímpar

$numero = $_GET['numero'];

if ($numero%2==0){
	echo "O número $numero é PAR.";
}else{
	echo "O número $numero é ÍMPAR";
}

echo "<br>";

//Desconto de Produto

$valorProduto = $_GET['valor'];
$cupom = $_GET['cupom'];
$desconto = 0;
$valorTotal = 0;

if ($cupom == "PROMO10"){
	$desconto = ($valorProduto/100)*10;
	$valorTotal = $valorProduto-$desconto;
	echo "O preço final do produto é ". number_format($valorTotal,2 );
}elseif ($cupom == "PROMO20"){
	$desconto = ($valorProduto/100)*20;
	$valorTotal = $valorProduto-$desconto;
	echo "O preço final do produto é ". number_format($valorTotal, 2);
}else{
	echo "Cupom indisponivel.";
}

echo "<br>";

//Classificação de Notas

$nota = $_GET['nota'];

if ($nota >=9 and $nota<=10){
	
	$frase1 =  "Desempenho Excelente.";
	echo strtoupper($frase1);
	
}elseif ($nota>=7 and $nota<=8.9){
	
	$frase2 = "Desempenho Bom.";
	echo strtoupper($frase2);
	
}elseif ($nota>=5 and $nota<=6.9){
	
	$frase3 = "Desempenho Regular.";
	echo strtoupper($frase3);
	
}else{
	
	$frase4 = "Desempenho Insuficiente.";
	echo strtoupper($frase4);
}
	
echo "<br>";

//Conversão de Temperatura

$tC = $_GET['tC'];
$tF = ($tC*9/5)+32;
echo "A temperatura $tC convertida em fahrenheit é " . round($tF);

echo "<br>";

//Identificação de Dia da Semana

$dia = $_GET['dia'];

switch($dia){

	case 1;
		$frase = "DOMINGO";
		echo strtolower($frase);
		break;
	
	case 2;
		$frase = "SEGUNDA FEIRA";
		echo strtolower($frase);
		break;
	
	case 3;
		$frase = "TERÇA FEIRA";
		echo strtolower($frase);
		break;
	
	case 4;
		$frase = "QUARTA FEIRA";
		echo strtolower($frase);
		break;

	case 5;
		$frase = "QUINTA FEIRA";
		echo strtolower($frase);
		break;
	
	case 6;
		$frase = "SEXTA FEIRA";
		echo strtolower($frase);
		break;
	
	case 7;
		$frase = "SÁBADO";
		echo strtolower($frase);
		break;
		
	default:
		echo "Dia da semana inválido.";
}

echo "<br>";

//Sistema de Login

$user = $_GET['user'];
$senha = $_GET['senha'];

if ($user == "admin" and $senha == 1234){
	echo "Acesso Concedido.";
}
else{
	echo "Acesso negado.";
}

echo "<br>";

//Verificação de Letra Inicial

$nome = $_GET['nome'];
$inicial = substr($nome, 0, 1);

if ($inicial == "A"){
	
	echo "O nome começa com a letra 'A'.";
	
}else{
	
	echo "O nome não começa com a letra 'A'.";
	
}

echo "<br>";

//Cálculo de IMC

$peso = $_GET['peso'];
$altura = $_GET['altura'];
$imc = $peso/($altura*$altura);
$imcArre= round($imc);

if ($imc<18.5){
	
	echo "Seu imc é de $imcArre e você está abaixo do peso.";

}elseif ($imc>=18.5 and $imc<=24.9){
	
	echo "Seu imc é de $imcArre e você está com o peso normal.";
	
}elseif ($imc>=25 and $imc<=29.9){
	
	echo "Seu imc é de $imcArre e você está com sobrepeso.";
	
}elseif ($imc>=30 and $imc<=39.9){
	
	echo "Seu imc é de $imcArre e você está obeso.";
	
}

echo "<br>";

//Verificação de Vogal ou Consoante

$letra = $_GET['letra'];

switch($letra){

	case "a":
	case "e":
	case "i":
	case "o":
	case "u":

		echo "a letra $letra é vogal.";
		break;
		
	default:

		echo "A letra $letra é consoante.";

}
	
echo "<br>";

//Validação de CPF Simples

$cpf = $_GET['cpf'];
$contar = strlen($cpf);
$inicio = substr($cpf, 0, 3);
$fim = substr($cpf,-2);

if ($contar==11){
	
	echo "O cpf com inicio $inicio e fim $fim digitado contém 11 digitos.";
	
}else{
	
	echo "O cpf digitado não contém 11 digitos";
}

echo "<br>";

//Calculadora Simples

$n1 = $_GET['n1'];
$n2 = $_GET['n2'];
$ope = $_GET['ope'];

switch($ope){
	
	case "+":
	
		echo "A soma entre $n1 e $n2 é ". ($n1+$n2);
		break;
		
	case "-":
	
		echo "A subtração entre $n1 e $n2 é ". ($n1-$n2);
		break;
		
	case "*":
	
		echo "A multiplicação entre $n1 e $n2 é ". ($n1*$n2);
		break;
		
	case "/":
	
		echo "A divisão entre $n1 e $n2 é ". ($n1/$n2);
		break;
	
	default:
	
		echo "Digite uma operação válida.";

}

echo "<br>";

//Classificação de idade

$idade = $_GET['idade'];

if ($idade>=0 and $idade<=12){
	
	$classificacao = "Você é uma criança.";
	echo strtoupper($classificacao);
	
}elseif ($idade>=13 and $idade<=17){
	
	$classificacao = "Você é um adolescente.";
	echo strtoupper($classificacao);
	
}elseif ($idade>=18 and $idade<=59){

	$classificacao =  "Você é um adulto.";
	echo strtoupper($classificacao);
	
}else{
	
	echo "Você é um idoso.";
	
}

echo "<br>";

//Classificação de produto

$categoria = $_GET['categoria'];

switch($categoria){

case 1:

	echo "Categoria Eletrônicos.";
	break;

case 2:
	
	echo "Categoria Móveis e Decoração.";
	break;

case 3:
	
	echo "Categoria Vestuário e Acessórios.";
	break;

case 4:

	echo "Categoria Alimentos e Bebidas.";
	break;

case 5:

	echo "Categoria Limpeza.";
	break;

default:
	
	echo "Opçao invalida.";

}
	
//Cálculo de Frete

$estado = $_GET['estado'];

switch($estado){

	case "SP":
	
		$frete = 15.00;
		break;
		
	case "RJ":
	
		$frete = 20.00;
		break;
		
	case "MG":
	
		$frete = 18.00;
		break;
		
	case "ES":
	
		$frete = 22.00;
		break;
		
	case "PR":
	
		$frete = 25.00;
		break;
		
	case "SC":
	
		$frete = 28.00;
		break;
		
	case "RS":
	
		$frete = 30.00;
		break;
		
	case "BA":
	
		$frete = 35.00;
		break;
		
	case "PE":
	
		$frete = 38.00;
		break;
		
	case "CE":
	
		$frete = 40.00;
		break;
		
	case "DF":
	
		$frete = 27.00;
		break;
		
	case "GO":
	
		$frete = 26.00;
		break;
		
	case "AM":
	
		$frete = 55.00;
		break;
		
	case "PA":
	
		$frete = 48.00;
		break;
		
	case "MT":
	
		$frete = 33.00;
		break;
		
	case "MS":
	
		$frete = 31.00;
		break;
		
	default:
	
		echo "Frete indisponível.";
		
}

echo "O frete para o Estado $estado é de R$ ".$frete;

echo "<br>";

//Validação de senha

$senha = $_GET['senha'];
$cL = strlen($senha);

if ($cL>=8){

	$texto = "senha forte";
	$maiuscula = strtoupper($texto);
	echo $maiuscula;

}else{

	echo "Senha Fraca.";

}

//Identificação de Mês

$mes = $_GET['mes'];

switch($mes){
	
	case 1:
		
		$m = "janeiro";
		break;

	case 2:
	
		$m = "fevereiro";	
		break;

	case 3:
	
		$m = "março";
		break;

	case 4:
	
		$m = "abril";
		break;

	case 5:
	
		$m = "maio";
		break;

	case 6:
	
		$m = "junho";
		break;

	case 7:
	
		$m = "julho";
		break;

	case 8:
	
		$m = "agosto";
		break;

	case 9:
	
		$m = "setembro";
		break;

	case 10:
	
		$m = "outubro";
		break;

	case 11:
	
		$m = "novembro";
		break;

	case 12:
	
		$m = "dezembro";
		break;

	default:
		
	echo "Opção inválida.";

}

$mL = ucfirst($m);

echo $mL;

echo "<br>";

//Verificação de Palíndromo

$palavra = $_GET['palavra'];
$palavraM = strtolower($palavra);
$inverso = strrev($palavraM);

if ($palavraM == $inverso){
	
	echo "A palavra é um palíndromo.";
	
}else{
	
	echo "A palavra não é um palíndromo.";
	
}

?>