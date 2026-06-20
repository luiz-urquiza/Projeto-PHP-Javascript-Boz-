<?php
require_once "dados/jogadores.php";
require_once "classes/database/jogador.php";

class JogadorRepositorio{
    public static Array $dados;

    public static function listar_todos(): array{
        $lista = array();
        foreach (self::$dados as $jogador){
            $lista[] = new Jogador($jogador);
        }
        return $lista;
    }

    public static function buscar($id): Jogador{
        foreach(self::$dados as $jogador){
            if ($jogador["id"] == $id){
                return new Jogador ($jogador);
            }
        }
        return null;
    }

}

JogadorRepositorio::$dados = $jogadores;