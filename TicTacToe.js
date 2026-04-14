class Logic{
    constructor(){
        this.board = ['-','-','-','-','-','-','-','-','-'];
        this.wins = [[0,1,2], [3,4,5], [6,7,8],[0,3,6], [1,4,7], [2,5,8], [0,4,8], [2,4,6]];
    }

    checkWin(){
        for (let win of this.wins){
            if (this.board[win[0]] != "-" && 
                this.board[win[1]] === this.board[win[0]] &&
                this.board[win[2]] === this.board[win[0]]){
                return true;
            }
        }
        return false;
    }

    checkDraw(){
        let counter = 0;
        for (let box of this.board){
            if (box != '-') counter++;
        }
        return !(counter < 9);   
    }

    makeMove(index, turn){
        if (this.board[index] == '-'){
            this.board[index] = turn;
        }
    }
}

const container = document.querySelector('.contenedor');
const casillas = document.querySelectorAll('.casilla');
const logic = new Logic();

let button;
let rebootButtonCreated = false;
let turn = 'x';
let score = { 'x':0, 'o':0 };

//const history = document.querySelector('.marcador');

function resetGame(){
    if (rebootButtonCreated){
        button.remove();
    }
    for (let box in logic.board){
        logic.board[box] = '-';
    }
    
    casillas.forEach(casilla => {
        casilla.textContent = '';
    });
    
    turn = 'x';
}

function rebootButton(){
    button = document.createElement('button');
    button.className = 'reboot-button';
    button.textContent = "Reiniciar";
    button.addEventListener('click', resetGame);

    /*document.body.appendChild(button);*/
    container.appendChild(button);
    rebootButtonCreated = true;
}

function updateScore(){
    for (let player in score){
        score[player] = (sessionStorage.getItem(player)) ? parseInt(sessionStorage.getItem(player)) : 0;
        document.getElementById(player).textContent = "Jugador " + player + " : " + score[player];
    }
}

function runGame(index, casilla){
    if (!logic.checkWin()) {
        if (casilla.textContent !== '') return; 
        
        logic.makeMove(index, turn);
        casilla.style.color = (turn == 'x') ? 'red' : 'blue';
        casilla.textContent = turn;
        if (logic.checkWin())  {
            setTimeout(() => alert("¡"+turn+" gana!"), 10);
            score[turn]++;
            document.getElementById(turn).textContent = "Jugador " + turn + " : " + score[turn];
            sessionStorage.setItem(turn, score[turn]);
            rebootButton();
            return;
        } else if (logic.checkDraw()) {
            setTimeout(() => alert("¡Empate!"), 10);
            rebootButton();
            return;
        } else {
            //history.innerHTML += turn + " ha jugado en la casilla " + (index + 1) + "<br>";
            turn = (turn == 'x') ? 'o' : 'x';
        }
    } else {
        alert("¡Juego terminado! Presiona el botón de reiniciar o recarga la página para jugar de nuevo.");
    }
}

updateScore();
casillas.forEach((casilla, index) => {
    casilla.addEventListener('click', () => {
        runGame(index,casilla);
    });
});
