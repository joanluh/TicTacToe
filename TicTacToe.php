<?php

class Players{
    public $player = array();
    private $globalCounter = array(0,0);

    public function selectAvatar() : void {
        echo "\e[H\e[J";
        $index = array(0,0);
        for ($i = 0; $i < 2; $i++){
            echo "Selecciona tu avatar jugador ".($i+1).": \n    1 - X \n    2 - O \n    3 - # \n    4 - @ \n    5 - 1 \n    6 - 2 \n    7 - 3 \n    8 - 4 \n    :    ";
            $index[$i] = readline();
            $this->player[$i] = match($index[$i]){
                "1" => 'X',
                "2" => 'O',
                "3" => '#',
                "4" => '@',
                "5" => '1',
                "6" => '2',
                "7" => '3',
                "8" => '4',
                default => '-',
            };
            
            echo "\e[H\e[J";
            if ($this->player[$i] == '-'){
                echo("Opción no válida, selecciona un número del 1 al 8 \n");
                $i--;
            } elseif ($i == 1 && $this->player[0] == $this->player[1]){
                echo("Opción no válida, el avatar ya ha sido seleccionado por el jugador 1 \n");
                $this->player[$i] = '-';
                $i--;
            }
        }
    }

    public function counter(int $turn) : void {
        $this->globalCounter[$turn]++;
    }

    public function displayGlobalCounter() : void {
        echo "Marcador global: \n";
        echo "Jugador 1 (".$this->player[0].") : ".$this->globalCounter[0]."\n";
        echo "Jugador 2 (".$this->player[1].") : ".$this->globalCounter[1]."\n";
        echo "--------------------------\n\n";
    }
}

class Game{
    private $board = array(
        '-','-','-',
        '-','-','-',
        '-','-','-'
    );
    private $turn;
    private $players;

    public function __construct(Players $players){
        $this->turn = 0;
        $this->players = $players;
    }

    public function runningGame() : void {
        while ($this->checkBoxes()){
            echo "\e[H\e[J";
            $this->players->displayGlobalCounter();
            $this->displayBoard();
            $this->makeMove();
            if ($this->checkWinner()){
                $this->message("¡Felicidades jugador ".($this->turn == 0 ? 2 : 1)." : ".$this->players->player[($this->turn == 0 ? 1 : 0)]." has ganado! \n");
                $this->players->counter(($this->turn == 0) ? 1 : 0);
                return;
            }
        }
        $this->message("¡Empate! No hay más movimientos posibles. \n");
    }

    public function message(string $str) : void {
        echo "\e[H\e[J";
        $this->displayBoard();
        echo $str;
    }

    public function displayBoard() : void {
        echo "\t ".$this->board[0]." | ".$this->board[1]." | ".$this->board[2]."\n";
        echo "\t-----------\n";
        echo "\t ".$this->board[3]." | ".$this->board[4]." | ".$this->board[5]."\n";
        echo "\t-----------\n";
        echo "\t ".$this->board[6]." | ".$this->board[7]." | ".$this->board[8]."\n\n";
        echo "--------------------------\n";
    }

    public function makeMove() : void {
        while (true){
            try{
                echo "Turno jugador ".($this->players->player[$this->turn])."\n   :   ";
                $position = readline();
                if ($position < 1 || $position > 9){
                    echo " - Posición no válida, selecciona un número del 1 al 9 \n";
                } elseif ($this->board[$position-1] != '-'){
                    echo " - Posición no válida, ya hay una ficha en esa posición \n";
                }elseif (!is_numeric($position)){
                    echo " - Entrada no válida, por favor ingresa un número del 1 al 9 \n";
                } else {
                    $this->board[$position-1] = $this->players->player[$this->turn];
                    $this->turn = ($this->turn == 0) ? 1 : 0;
                    break;
                }
            } catch (Exception $e){
                echo " - ".$e->getMessage().", por favor ingresa un número del 1 al 9 \n";
            }
        }
    }

    public function checkBoxes() : bool {
        $counter = 0;
        foreach($this->board as $box){
            if ($box != '-'){
                $counter++;
            }
        }
        return ($counter < 9);
    }

    public function checkWinner() : bool {
        $winningCombinations = array(
            array(0,1,2),
            array(3,4,5),
            array(6,7,8),
            array(0,3,6),
            array(1,4,7),
            array(2,5,8),
            array(0,4,8),
            array(2,4,6)
        );

        foreach ($winningCombinations as $combination){
            if ($this->board[$combination[0]] != '-' && 
                $this->board[$combination[0]] == $this->board[$combination[1]] && 
                $this->board[$combination[1]] == $this->board[$combination[2]]){
                    return true;
                }
        }
        return false;
    }
}

function MyFunc(Players $players) : void {
    echo "\e[H\e[J";
    $game = new Game($players);
    $game->runningGame();
}

echo "\e[H\e[J";
$players = new Players();
$players->selectAvatar();
while (true){
    MyFunc($players);
    if (readline("¿Quieres jugar de nuevo? (si/no) : ") != "si"){
        echo "\e[H\e[J";
        $players->displayGlobalCounter();
        echo "¡Gracias por jugar! \n";
        break;
    }
}
