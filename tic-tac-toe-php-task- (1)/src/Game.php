<?php
include_once('Board.php');

class Game {

    const WINNER_PLAYS = 
        [
            [[0,0], [0,1], [0,2]],
            [[1,0], [1,1], [1,2]],
            [[2,0], [2,1], [2,2]],
        
            [[0,0], [1,0], [2,0]],
            [[0,1], [1,1], [2,1]],
            [[0,2], [1,2], [2,2]],
        
            [[0,0], [1,1], [2,2]],
            [[0,2], [1,1], [2,0]]
        ];
    
    const PLAYER_TOKEN = "0"; //same as 1 and 2 in the java task
    const CPU_TOKEN = "1";

    private Board $board; //define game class as having board and winner
    private string $winner;

    public function __construct() { //constructor, new board object, empty winner string
        $this->board = new Board();
        $this->winner = "";
    }

    public function print(): void { //renders the board in the frontend (i assume)
        $this->board->render();
    }

    public function playerMove(int $row, int $column): void { //receives the position to play
        if($this->board->isEmptyCell($row,$column)) { //if the cell played is empty
            $this->board->setCell($row,$column,self::PLAYER_TOKEN); //call board method to set that cell to player token
            //BUG: Cpu always move. Even when human has winner play done. How can we fix that?
            if (!$this->hasWinner()) { //if theres no winner
                if (!$this->hasDraw()) {
                    $this->cpuMove();
                }
            }
        } 
    }

    public function isFinished(): bool {
        //TODO: How can we make game finish and show result message?
        if ($this->hasDraw() || $this->hasWinner()) {
            return true;
        }
        return false;
    }

    public function showResult(): string {
        $output = match($this->winner) {
            self::PLAYER_TOKEN => "Player won!",
            self::CPU_TOKEN => "CPU won!",
            '' => "Draw!"
        };
        return $output;
    }

    private function hasWinner(): bool {
        $gameOver = false;
        for($i = 0; $i < count(self::WINNER_PLAYS) && !$gameOver; ++$i) {
            $gameOver = $this->checkWinnerPlayResult(self::WINNER_PLAYS[$i]);
        }
        return $gameOver;
    }

    private function hasDraw(): bool {
        return $this->board->isFull();
    }

    private function cpuMove() {
        $emptyPositions = $this->board->getEmptyPositions();
        if(count($emptyPositions) > 0) {
            $emptyPosition = $emptyPositions[array_rand($emptyPositions)];
            $this->board->setCell($emptyPosition[0],$emptyPosition[1],self::CPU_TOKEN);
        }
    }

    private function checkWinnerPlayResult(array $winnerPlay): bool {
        [$a, $b, $c] = $winnerPlay;
        if (
            $_SESSION['board'][$a[0]][$a[1]] !== '' &&
            $_SESSION['board'][$a[0]][$a[1]] === $_SESSION['board'][$b[0]][$b[1]] &&
            $_SESSION['board'][$b[0]][$b[1]] === $_SESSION['board'][$c[0]][$c[1]]
        ) {
            $this->winner = $_SESSION['board'][$a[0]][$a[1]];
            return true;
        }
        return false;
    }
}