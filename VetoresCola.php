<?php

// =====================================================
// 1. Cadastro de Nomes Dinâmico
// =====================================================
$nomes = [];
while (true) {
    $entrada = trim(readline("Digite um nome (ou 'fim' para encerrar): "));
    if (strtolower($entrada) == "fim") break;
    $nomes[] = $entrada;
}

echo "\nNomes cadastrados:\n";
foreach ($nomes as $n) {
    echo strtoupper($n) . "\n";
}


// =====================================================
// 2. Soma de Valores Dinâmica
// =====================================================
$valores = [];
while (true) {
    $v = readline("Digite um valor (ou 0 para encerrar): ");
    if ($v == 0) break;
    $valores[] = (float)$v;
}

$total = array_sum($valores);
echo "\nTotal acumulado: R$ " . number_format($total, 2, ',', '.') . "\n";


// =====================================================
// 3. Cadastro de Notas e Média
// =====================================================
$notas = [];
while (true) {
    $nota = readline("Digite uma nota (ou -1 para encerrar): ");
    if ($nota == -1) break;
    $notas[] = (float)$nota;
}

if (count($notas) > 0) {
    $media = round(array_sum($notas) / count($notas), 2);
    echo "\nForam cadastradas " . count($notas) . " notas.\n";
    echo "Média final: $media\n";
}


// =====================================================
// 4. Cadastro de Produtos
// =====================================================
$produtos = [];
while (true) {
    $p = trim(readline("Digite o nome do produto (ou 'sair'): "));
    if (strtolower($p) == 'sair') break;
    $produtos[] = $p;
}

echo "\nProdutos cadastrados:\n";
foreach ($produtos as $p) {
    echo ucfirst($p) . "\n";
}


// =====================================================
// 5. Registro de Tarefas
// =====================================================
$tarefas = [];
while (true) {
    $t = trim(readline("Digite uma tarefa (ou 'fim'): "));
    if (strtolower($t) == "fim") break;
    $tarefas[] = $t;
}

echo "\nTarefas cadastradas:\n";
for ($i = 0; $i < count($tarefas); $i++) {
    echo ($i + 1) . ". " . ucwords($tarefas[$i]) . "\n";
}


// =====================================================
// 6. Procurar Nome
// =====================================================
$convidados = [];
while (true) {
    $nome = trim(readline("Digite o nome do convidado (ou 'ok' para encerrar): "));
    if (strtolower($nome) == "ok") break;
    $convidados[] = $nome;
}

$busca = trim(readline("Digite o nome que deseja procurar: "));
if (in_array($busca, $convidados)) {
    echo strtoupper($busca) . " está na lista!\n";
} else {
    echo "NOME NÃO ENCONTRADO\n";
}


// =====================================================
// 7. Cálculo de Estatísticas
// =====================================================
$numeros = [];
while (true) {
    $n = readline("Digite um número (ou 0 para encerrar): ");
    if ($n == 0) break;
    $numeros[] = (float)$n;
}

if (count($numeros) > 0) {
    $maior = max($numeros);
    $menor = min($numeros);
    $media = array_sum($numeros) / count($numeros);

    echo "\nMaior: " . number_format($maior, 2, ',', '.');
    echo "\nMenor: " . number_format($menor, 2, ',', '.');
    echo "\nMédia: " . number_format($media, 2, ',', '.') . "\n";
}


// =====================================================
// 8. Contagem de Palavras
// =====================================================
$palavras = [];
while (true) {
    $p = trim(readline("Digite uma palavra (ou 'fim'): "));
    if (strtolower($p) == 'fim') break;
    $palavras[] = $p;
}

echo "\nTotal de palavras: " . count($palavras) . "\n";
echo "Texto completo: " . implode(" ", $palavras) . "\n";


// =====================================================
// 9. Cálculo de Descontos Dinâmicos
// =====================================================
$precos = [];
while (true) {
    $p = readline("Digite o preço (ou 0 para encerrar): ");
    if ($p == 0) break;
    $precos[] = (float)$p;
}

echo "\nPreços com desconto:\n";
foreach ($precos as $p) {
    $novo = $p * 0.9;
    echo "De R$ " . number_format($p, 2, ',', '.') . " por R$ " . number_format($novo, 2, ',', '.') . "\n";
}


// =====================================================
// 10. Situação dos Alunos
// =====================================================
$notas = [];
while (true) {
    $nota = readline("Digite a nota (ou -1 para encerrar): ");
    if ($nota == -1) break;
    $notas[] = (float)$nota;
}

echo "\nSituação dos alunos:\n";
foreach ($notas as $n) {
    if ($n >= 6) {
        echo number_format($n, 1, ',', '.') . " - " . ucwords("aprovado") . "\n";
    } else {
        echo number_format($n, 1, ',', '.') . " - " . ucwords("reprovado") . "\n";
    }
}

echo "</pre>";
?>
