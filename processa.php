<?php
/*Descarrega o arquivo Calculadora.php e
TrataeMostra.php que, respectivamente,
contém as classes Calculadora  e TrataeMostra
neste Script. 
*/
/*- require_once 'config.php'; para acessar o arquivo calculadora.php em outra pasta
- include - executa o arquivo mesmo que haja erro e executa o arquivo mais de uma vez
- require - interrompe a execução do script em caso de erro e só executa o arquivo uma vez
- once - impede que o arquivo seja incluído mais de uma vez
*/ 


require_once 'Operacoes.php';
require_once 'Soma.php';
require_once 'Subtracao.php';
require_once 'Multiplicacao.php';
require_once 'Divisao.php';
require_once 'TrataeMostra.php';


if ($_SERVER['REQUEST_METHOD'] === 'POST'){

        // Recebendo os valores e a operação

        $valor1 = $_POST['valor1'] ?? '';
        $valor2 = $_POST['valor2'] ?? '';
        $operacao = $_POST['operacao'] ?? '';
        // Validação dos dados

        /*Converte e valida os números recebidos a partir da chamada do método estático parse_num()
        que encontra-se na classe Calculadora.*/

        $val1 = TrataeMostra::parse_num($valor1);
        $val2 = TrataeMostra::parse_num($valor2);

        $result = null;
        $error = null;

        /* Cria o objeto 'oper' e inicializa com null pois
        este, dependendo da operação escolhida, assumirá
        como valor esta operação.
        */
        $oper = null;

        
        if ($val1 === null || $val2 === null){

            $error = 'Entrada inválida. Certifique-se de informar números válidos.';


        }else{


            /*
            De acordo com a operação escolhida, criará a instância da
            classe correspondente a operação escolhida, e a partir dai, 
            por intermédio do objeto da classe, vai acessar os métodos
            da classe instanciada para efetuar o cálculo da operação.
            */

            switch ($operacao){
                case 'somar':
                            $oper = new Soma();
                            
                    break;
                case 'subtrair':
                              $oper = new Subtracao();
                            
                    break;
                case 'multiplicar':
                               $oper = new Multiplicacao();
                           
                    break;
                case 'dividir':

                    if ($val2 == 0){
                        $error = 'Erro: Divisão por zero não é permitida.';
                    
               }else{
                        $oper = new Divisao();
                       
                    }
                    break;
                    default:
                    $error = 'Operação inválida.';
                    break;

        }//finaliza switch
        if ($error === null && $oper !== null){
        $oper->setNum1($val1);
        $oper->setNum2($val2);
        $result = $oper->calcula();
        }//finaliza else
    }
        /*Exibir resultado chamando o método estático exibirResultado()
        que encontra-se na classe estática Calculadora.
       */

       TrataeMostra::exibirResultado($error,$operacao,$val1,$val2,$result);



    }








?>