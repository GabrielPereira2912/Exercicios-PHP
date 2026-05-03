<?php

$palavras = ["Banana", "Uva", "Abacaxi", "Morango", "Kiwi"];
$indice = array_rand($palavras);
$palavra = strtoupper($palavras[$indice]);
$caracteres = str_split(strtolower($palavra));
$linhas = array_fill(0, count($caracteres), "_");
$tentativas = 0;
$limite_erro = 5;
$letras_usadas = [];

echo "----- JOGO DA FORCA -----\n\n";

while (true) {

    echo implode(" ", $linhas) . "\n";

    echo "Letras usadas: " . implode(", ", $letras_usadas) . "\n";

    echo "Tentativas: $tentativas de $limite_erro\n\n";

    if ($tentativas == $limite_erro) {

        echo "Você perdeu! A palavra era: $palavra\n";

        $jogar_novamente = strtolower(readline("Deseja jogar novamente? s/n: "));
        
        if ($jogar_novamente == "s"){

            echo "Você escolheu jogar novamente...";
            $indice = array_rand($palavras);
            $palavra = strtoupper($palavras[$indice]);
            $caracteres = str_split(strtolower($palavra));
            $linhas = array_fill(0, count($caracteres), "_");
            $tentativas = 0;
            $letras_usadas = [];

            continue;
        }

        elseif($jogar_novamente == "n") {

            echo "Você escolheu não jogar novamente.";

            break;

        }

        else{
            echo "Por favor, digite s ou n.";
        }

    }

    if (!in_array("_", $linhas)) {

        echo "Você venceu! A palavra era: $palavra\n";

        $jogar_novamente = strtolower(readline("Deseja jogar novamente? s/n: "));
        
        if ($jogar_novamente == "s"){

            echo "Você escolheu jogar novamente...";
            $indice = array_rand($palavras);
            $palavra = strtoupper($palavras[$indice]);
            $caracteres = str_split(strtolower($palavra));
            $linhas = array_fill(0, count($caracteres), "_");
            $tentativas = 0;
            $letras_usadas = [];
            
            continue;

        }

        elseif($jogar_novamente == "n") {

            echo "Você escolheu não jogar novamente.";

            break;

        }

        else{
            echo "Por favor, digite s ou n.";
        }

    }

    $letra = strtolower(readline("Digite uma letra: "));

    if (in_array($letra, $letras_usadas)) {
        echo "A letra $letra já foi usada!\n\n";
        continue;
    }

    $letras_usadas[] = $letra;

    if (in_array($letra, $caracteres)) {

        echo "A letra $letra existe na palavra!\n\n";

        foreach ($caracteres as $i => $c) {
            if ($c == $letra) {
                $linhas[$i] = $letra;
            }
        }

    } 
    else {
        echo "A letra $letra não existe na palavra.\n\n";
        $tentativas++;
    }

}

?>
