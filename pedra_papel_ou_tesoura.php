<?php

$comandos_computador = ["pedra", "papel", "tesoura"];

function jogar_novamente(){

    while (true){

        $jogar_novamente = strtolower(trim(readline("Deseja jogar novamente? s/n: ")));

        if ($jogar_novamente == "s" or $jogar_novamente == "n"){
            return $jogar_novamente;
        }

        echo "Por favor, digite (s/n).\n";

    }

}

while (true) {

    $escolha_indice = array_rand($comandos_computador);
    $comando_escolhido = strtoupper(trim(($comandos_computador[$escolha_indice])));
    $jogador = strtoupper(trim(readline("Pedra, papel ou tesoura? ")));

//                  ======VERIFICA SE JOGADOR EMPATOU======

    if ($jogador == $comando_escolhido){

        echo "O computador escolheu $comando_escolhido. Vocês empataram!\n";

       $jogar_novamente = jogar_novamente();

       if ($jogar_novamente == "s"){
           echo "Você escolheu jogar novamente!\n";
           continue;
        }

       elseif($jogar_novamente == "n"){
           echo "Você escolheu não jogar novamente.";
           break;
       }
    }
//                  ======VERIFICA SE JOGADOR GANHOU======

    if ($jogador == "PEDRA" and $comando_escolhido == "TESOURA"){

        echo "O computador escolheu $comando_escolhido! Você venceu!\n";

       $jogar_novamente = jogar_novamente();

       if ($jogar_novamente == "s"){
           echo "Você escolheu jogar novamente!\n";
           continue;
        }

       elseif($jogar_novamente == "n"){
           echo "Você escolheu não jogar novamente.";
           break;
        }
    }

    elseif ($jogador == "PAPEL" and $comando_escolhido == "PEDRA"){

        echo "O computador escolheu $comando_escolhido! Você venceu!\n";

       $jogar_novamente = jogar_novamente();

       if ($jogar_novamente == "s"){
           echo "Você escolheu jogar novamente!\n";
           continue;
        }

       elseif($jogar_novamente == "n"){
           echo "Você escolheu não jogar novamente.";
           break;
        }
    }

    elseif ($jogador == "TESOURA" and $comando_escolhido == "PAPEL"){

        echo "O computador escolheu $comando_escolhido! Você venceu!\n";

       $jogar_novamente = jogar_novamente();

       if ($jogar_novamente == "s"){
           echo "Você escolheu jogar novamente!\n";
           continue;
        }

       elseif($jogar_novamente == "n"){
           echo "Você escolheu não jogar novamente.";
           break;
        }
    }

//                  ======VERIFICA SE JOGADOR PERDEU======

    elseif ($jogador == "PEDRA" and $comando_escolhido == "PAPEL"){

        echo "O computador escolheu $comando_escolhido. Você perdeu!\n";

       $jogar_novamente = jogar_novamente();

       if ($jogar_novamente == "s"){
           echo "Você escolheu jogar novamente!\n";
           continue;
        }

       elseif($jogar_novamente == "n"){
           echo "Você escolheu não jogar novamente.";
           break;
        }
    }

    elseif ($jogador == "PAPEL" and $comando_escolhido == "TESOURA"){

        echo "O computador escolheu $comando_escolhido. Você perdeu!\n";

        $jogar_novamente = jogar_novamente();

       if ($jogar_novamente == "s"){
           echo "Você escolheu jogar novamente!\n";
           continue;
        }

       elseif($jogar_novamente == "n"){
           echo "Você escolheu não jogar novamente.";
           break;
        }
    }

    elseif ($jogador == "TESOURA" and $comando_escolhido == "PEDRA"){

        echo "O computador escolheu $comando_escolhido. Você perdeu!\n";

        $jogar_novamente = jogar_novamente();

       if ($jogar_novamente == "s"){
           echo "Você escolheu jogar novamente!\n";
           continue;
        }

       elseif($jogar_novamente == "n"){
           echo "Você escolheu não jogar novamente.";
           break;
        }
        
    }

}

?>