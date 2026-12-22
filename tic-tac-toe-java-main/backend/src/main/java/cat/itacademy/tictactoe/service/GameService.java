package cat.itacademy.tictactoe.service;

import cat.itacademy.tictactoe.model.GameResponse;
import cat.itacademy.tictactoe.model.MoveRequest;
import org.springframework.stereotype.Service;

import java.util.ArrayList;
import java.util.List;
import java.util.Random;

@Service
public class GameService {

    // Board constants.
    // The frontend expects these numeric values:
    // 0 = empty cell, 1 = player, 2 = machine.
    private static final int EMPTY = 0;
    private static final int PLAYER = 1;
    private static final int MACHINE = 2;

    // Game status constants.
    // These strings are returned to the frontend inside the response.
    private static final String IN_PROGRESS = "IN_PROGRESS";
    private static final String PLAYER_WON = "PLAYER_WON";
    private static final String MACHINE_WON = "MACHINE_WON";
    private static final String DRAW = "DRAW";
    private static final String INVALID_MOVE = "INVALID_MOVE";

    // TODO: describe what these attributes represent and what it means for them to be "private"
    private int[][] board = createEmptyBoard(); // empty board initialization. the [][] is a double array (for the grid).
    // it's basically an array of arrays. 3 arrays with 3 positions each is a 3x3 grid.
    private String actualStatus = IN_PROGRESS; // used as a 'while in progress do this/dont do this'. intialized as 'in progress' as the game starts there
    private final Random random = new Random(); // random generator use to make the computer's first move
    //them being private means they are not able to be accessed outside of the class itself

    // TODO: describe what this method does line by line and what it means for it to be "public"
    public GameResponse startGame() { //name of method, it's public so it can be accessed outside of the class, via the object call
        System.out.println("Service: starting a new game"); //print message to let user know game is starting
        board = createEmptyBoard(); //call empty board generating method and save it in the board variable
        actualStatus = IN_PROGRESS; //set the game status to in progress

        return new GameResponse(board, actualStatus, "Game started"); //create new gameresponse object, pass parameters, return that when startgame is called
    }

    // TODO: describe what this method does, why it is public and where it is used from
    public GameResponse playMove(MoveRequest moveRequest) { // public so that it can be used outside of this class, via an object. receives a moverequest object
        System.out.println("Service: processing player move row=" + moveRequest.getRow() + ", col=" + moveRequest.getCol());
        //move request object has it's row and column getter called to display those.

        // TODO: describe what this block of code does line by line
        if (!actualStatus.equals(IN_PROGRESS) || !isValidMove(moveRequest)) { //check in case game is NOT in progress OR move is NOT valid
            System.out.println("Service: invalid move"); // if so, print this
            return new GameResponse(board, INVALID_MOVE, "Invalid move"); //create new gameresponse object to progress the game
        }

        // TODO: what does this line do?
        board[moveRequest.getRow()][moveRequest.getCol()] = PLAYER; //get the position for the move, and set that cell to the player constant (1)

        // TODO: What does this block of code check, how, and what happens?
        if (hasWinner(PLAYER)) { // haswinner is a method to check if the move leads to a win
            actualStatus = PLAYER_WON; //if so the status is set to player wont and that part is triggered

            return new GameResponse(board, actualStatus, "Player won"); // a new object to end the game as player victory is triggered
        }

        // TODO: What does this block of code check, how, and what happens?
        if (isDraw()) { //checks that the game is a draw as above but for a draw instead of a win
            actualStatus = DRAW;

            return new GameResponse(board, actualStatus, "Draw");
        }

        // TODO: What is this and what does it do?
        this.playMachineMove(); //calls the playmachinemove method on this GameResponse class object

        // TODO: What does this block of code check, how, and what happens?
        if (hasWinner(MACHINE)) { //checks if the machine won, as above
            actualStatus = MACHINE_WON;

            return new GameResponse(board, actualStatus, "Machine won");
        }

        // TODO: What does this block of code check, how, and what happens?
        if (isDraw()) { //this code is redundant as the machine can never cause a draw
            actualStatus = DRAW;

            return new GameResponse(board, actualStatus, "Draw");
        }


        return new GameResponse(board, actualStatus, "Turn processed"); //lets the player know the turn has been processed
    }

    // TODO: Describe what this method does and what type of data it returns
    private boolean isValidMove(MoveRequest moveRequest) { //checks if the move is valid, returns false by default. NO LOGIC - this is a bug !!!
// FILL IN CODE HERE
        return isInsideBoard(moveRequest.getRow(), moveRequest.getCol());
    }

    // TODO: Describe what this method does and what type of data it returns
    private boolean isInsideBoard(int row, int col) {
        return row >= 0 && row <= 2 && col >= 0 && col <= 2;
    }
    //checks if the move is inside the board. return statement checks 3 conditions above. not really sure how a move can be outside the board tho

    // TODO: Try to understand what this method does in general and, if you can, line by line
    private void playMachineMove() { //private, void so no return
        List<MoveRequest> availableMoves = new ArrayList<>(); //creates a new array

        for (int row = 0; row < board.length; row++) { // loops over all rows
            for (int col = 0; col < board[row].length; col++) { //loops over all columns
                if (board[row][col] == EMPTY) { //that cell is EMPTY
                    availableMoves.add(new MoveRequest(row, col)); //add a new moverequest to that cell
                }
            }
        }

        MoveRequest machineMove = availableMoves.get(random.nextInt(availableMoves.size()));
        // new MoveRequest object called machineMove, then we get a random position on the board from the available moves list
        System.out.println("Service: machine plays row=" + machineMove.getRow() + ", col=" + machineMove.getCol()); // we print out the position of that move
        board[machineMove.getRow()][machineMove.getCol()] = MACHINE; // we assign that cell as MACHINE (2)
    }

    // TODO: What does this method do and what does its parameter represent?
    // TODO: Is it reused? If so, where from?
    private boolean hasWinner(int mark) { //mark is what we name the number we pass in the position of the latest move, which is checked to see if it wins
        if (hasWinningRow(mark)) return true; //checking row, column and diagonal for the 3 winning configuration directions
        if (hasWinningColumn(mark)) return true;
        if (hasWinningDiagonal(mark)) return true;

        return false;
    }

    private boolean hasWinningRow(int mark) {
        for (int[] ints : board) { //loop over integers in the board
            if (ints[0] == mark && ints[1] == mark && ints[2] == mark) { //if the mark matches 3 positions on the baord its a winner
                return true;
            }
        }

        return false;
    }

    private boolean hasWinningColumn(int mark) {
        for (int col = 0; col < board.length; col++) {
            if (board[0][col] == mark && board[1][col] == mark && board[2][col] == mark) {
                return true;
            }
        }

        return false;
    }

    private boolean hasWinningDiagonal(int mark) {
        return board[0][0] == mark && board[1][1] == mark && board[2][2] == mark
                || board[0][2] == mark && board[1][1] == mark && board[2][0] == mark;
    }

    // TODO: what does this method do?
    private boolean isDraw() { //checks if ANY cell is still empty by looping over all cells
        for (int[] row : board) {
            for (int cell : row) {
                if (cell == EMPTY) {
                    return false;
                }
            }
        }

        return true;
    }

    // TODO: what does this method do and where is it used from?
    private int[][] createEmptyBoard() { //called on line 30 to create the empty board
        return new int[][]{
                {EMPTY, EMPTY, EMPTY},
                {EMPTY, EMPTY, EMPTY},
                {EMPTY, EMPTY, EMPTY}
        };
    }

}