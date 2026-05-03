<?php

//Cadastro de Nomes Dinâmico

$nomes = [];

while(true){

    $entrada = trim(readline("Digite um nome (Ou fim para encerrar): "));

    if (strtolower($entrada) == "fim") {break;}

    $nomes[] = $entrada;

}

echo "Nomes Cadastrados:\n";

foreach($nomes as $n){

    echo strtoupper($n);
    echo "\n";

}

echo "\n";
echo "\n";

//Soma de Valores Dinâmica

$valores = [];
$total = 0;

while(true){

    $entrada = readline("Digite um valor (Ou 0 para encerrar.): ");

    if ($entrada == 0){break;}

    $valores[] = $entrada;

}

foreach($valores as $v){

    $total += $v;

}

echo "O total de depósitos acumulados é de: " . number_format($total, 2);
echo "\n";
echo "\n";

//Cadastro de Notas e Média

$notas = [];
$cont = 0;
$total = 0;

while (true){

    $nota = readline("Digite a nota (Ou -1 para encerrar.): ");
    if ($nota == -1){break;}
    $notas[] = $nota;
    $cont++;
    
}

foreach($notas as $nota){

    $total += $nota;

}

$media = $total/$cont;

echo "A média final da turma com $cont alunos  é de " . round($media);
echo "\n";
echo "\n";

//Cadastro de Produtos

$produtos = [];

while (true){

    $produto = readline("Digite o nome de um produto (Ou 'sair' para encerrar): ");
    if ($produto == "sair"){break;}
    $produtos[] = $produto;

}

echo "PRODUTOS CADASTRADOS";
echo "\n";

foreach($produtos as $produto){

    echo ucfirst($produto);
    echo "\n";
}

echo "\n";

//Registro de Tarefas

$tarefas = [];

while(true){

    $tarefa = readline("Digite a tarefa (Ou 'fim' para encerrar.): ");
    if (strtolower($tarefa) == "fim"){break;}
    $tarefas[] = $tarefa;

}

$cont = 1;

foreach($tarefas as $tarefa){

        echo "$cont.$tarefa";
        echo "\n";
        $cont++;

    }

echo "\n";
echo "\n";

//Procurar Nome

$convidados = [];

while(true){

    $convidado = readline("Digite o nome do convidado (Ou 'ok' para encerrar): ");
    if ($convidado == "ok"){break;}
    $convidados[] = $convidado;

}

$busca = readline("Digite o nome que deseja buscar: ");

if (in_array($busca, $convidados)){

    echo "O nome ".strtoupper($busca)." está na lista de convidados!";

}

else {

    echo "NOME NÃO ENCONTRADO.";

}

echo "\n";

//Cálculo de Estatísticas

$numeros = [];

while (true){

    $numero = readline("Digite um número (Ou '0' para encerrar.): ");
    if ($numero == 0){break;}
    $numeros[] = $numero;

}

$maior = max($numeros);
$menor = min($numeros);
$media = array_sum($numeros) / count($numeros);

echo "O maior número digitado foi: ".number_format($maior, 2);

echo "\n";

echo "O menor número digitado foi: ".number_format($menor, 2);

echo "\n";

echo "A média entre os números digitados é de ".number_format($media, 2);

echo "\n";

//Contagem de palavras

$palavras = [];

while (true){

$palavra = readline("Digite uma palavra (Ou 'fim' para encerrar.): ");
if ($palavra == "fim"){break;}
$palavras[] = $palavra;

}

$contador = count($palavras);

echo "O número de palavras que o aluno escreveu foi de $contador";
echo "\n";
echo "Texto completo: " . implode(" ", $palavras);
echo "\n";

//Cálculo de Descontos Dinâmicos

$valores = [];

while(true){

    $valor = readline("Adicione um valor (Ou digite '0' para encerrar.): ");
    if ($valor == 0){break;}
    $valores[] = $valor;

}

foreach($valores as $valor){

    $valorD = $valor - ($valor*0.10);

    echo "O valor original é ".number_format($valor, 2)." e o preço com desconto de 10% é de ".number_format($valorD, 2);
    echo "\n"; 
}

echo "\n";
echo "\n";

//Situação dos Alunos

$notas = [];

while(true){

    $nota = readline("Digite uma nota (Ou -1 para encerrar.): ");
    if ($nota == -1){break;}
    $notas[] = $nota;

}

$contador = 1;
$aprovado = "aprovado";
$reprovado = "reprovado";

foreach($notas as $nota){

    if ($nota >= 6){
        echo "O aluno da $contador nota foi ".ucwords($aprovado);
        echo "\n";
    }

    else{
        echo "O aluno da $contador nota foi ".ucwords($reprovado);
        echo "\n";
    }

    $contador++;

}

?>