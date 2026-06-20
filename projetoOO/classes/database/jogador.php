<?php
class Jogador{
    public $id;
    public $nome;
    public $idade;
    public $posicao;
    public $jogos;
    public $selecao_id;
    public $clube_id;

    public function __construct(Array $j){
        foreach ($j as $campo => $valor){
            $this->$campo = $valor;
        }
    }

    public function selecao(){
        return null;
    }

    public function clube(){
        return null;
    }
}