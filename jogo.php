<?php

$largura = 25;
$altura = 15;
$posX_inicial = 1;
$posY_inicial = 1;
$chao = ".";
$jogador = "P";

function limpar_tela(){
	echo "\033[2J\033[H";
}

function desenhaMapa($largura, $altura, $posX, $posY, $chao, $jogador){
	
    limpar_tela();
	
	for($y = 1; $y <= $altura; $y++){

		for ($x = 1; $x <= $largura; $x++){
			if ($x == $posX and $y == $posY){
				echo $jogador;
			}
			else{
				echo $chao;
			}
		}
		echo "\n";
	}
    echo "\n";
    echo "Controles: W = cima | S = baixo | A = esquerda | D = direita | Q = sair\n";
}

$posX = $posX_inicial;
$posY = $posY_inicial;

while(true){

    desenhaMapa($largura, $altura, $posX, $posY, $chao, $jogador);

    $mov = strtolower(trim(readline("Digite o comando desejado: ")));
    $novoX = $posX;
    $novoY = $posY;

    if($mov == "q"){
        echo "Você decidiu encerrar o programa...\n";
        break;
    }
    
    switch($mov){

        case "w":
            $novoY = $posY - 1;
            break;
        
        case "s":
            $novoY = $posY + 1;
            break;
        
        case "a":
            $novoX = $posX - 1;
            break;
        
        case "d":
            $novoX = $posX + 1;
            break;

        default:
            echo "Por favor, digite um comando válido...\n";
            continue;
    }
    
     if ($novoX < 1 or $novoX > $largura or $novoY < 1 or $novoY > $altura){
        
        limpar_tela();

        echo "VOCÊ PERDEU!\n";

        $jogar_novamente = strtolower(trim(readline("Deseja jogar novamente? s/n: ")));
        
        if ($jogar_novamente == "s"){

            echo "Você escolheu jogar novamente!\n";

             $posX = $posX_inicial;
             $posY = $posY_inicial;
            
            continue;
        }
        elseif($jogar_novamente == "n"){
            echo "encerrando...";
            break;
        }
    }

    $posX = $novoX;
    $posY = $novoY;
    
}
?>