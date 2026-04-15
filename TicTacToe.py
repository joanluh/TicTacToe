import os
import tkinter as tk

class Game:
    turn = 1
    avatar = None
    board = None

    def __init__(self,avatar,board):
        self.avatar = avatar
        self.board = board

    def SelectPlayer(self) -> None:
        os.system("cls")
        print("==================== Seleccion de Avatares ===================\n=== Jugador 1 y Jugador 2 deben elegir avatares diferentes ===\n")
        while self.avatar[0] == self.avatar[1]:
            for i in range(len(self.avatar)):
                self.avatar[i] = input(f"Jugador {i+1}\n - Elige tu avatar: ")

    def PrintBoard(self) -> None:
        os.system("cls")
        for i in range(len(self.board)):
            if i%3 == 0 and i != 0:
                print("\n")
            print(f" {self.board[i]} ", end=" ")

    def turnPlayer(self) -> None:
        print(f"\n===== Turno del jugador {self.turn} : {self.avatar[self.turn-1]} =====")
        while True:
            try:
                index = int(input(" - Elige una posicion : "))-1
                if index < 0 or index > 8:
                    print("Posicion invalida, elige otra.")
                elif self.board[index] != "-":
                    print("Posicion ocupada, elige otra.")
                else:
                    self.board[index] = self.avatar[self.turn-1]
                    self.turn = 2 if self.turn == 1 else 1
                    os.system("cls")
                    break
            except ValueError:
                print("Entrada invalida, por favor ingresa un numero entre 1 y 9")

    def BoardFull(self) -> bool:
        for i in range(len(self.board)):
            if self.board[i] == "-":
                return True
        return False
    
    def CheckWinner(self) -> bool:
        counter = 0
        WinnerConditions = [[0,1,2], [3,4,5], 
                            [6,7,8], [0,3,6], 
                            [1,4,7], [2,5,8], 
                            [0,4,8], [2,4,6]]
        for avatar in self.avatar:
            for condition in WinnerConditions:
                if all(self.board[box] == avatar for box in condition):
                        return True
        return False  

def Running() -> str:
    Obj = Game(["-","-"],
            ["-","-","-","-","-","-","-","-","-"])
    Obj.SelectPlayer()
    while (Obj.BoardFull()):
        Obj.PrintBoard()
        Obj.turnPlayer()
        if Obj.CheckWinner():
            player = 1 if Obj.turn == 1 else 0
            return f"Felicidades! El jugador {Obj.avatar[player]} : {player+1} ha ganado!"
    return "Empate! No hay ganadores."

def Main() -> None:
    opcion = ""
    while opcion.lower() != "no":
        print(Running())
        opcion = input(" - Quieres jugar otra vez? (SI/NO): ")
    print("Ejecucion finalizada. Gracias por jugar!\n\n\n")

if __name__ == "__main__":
    os.system("cls")
    Main()
