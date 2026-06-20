<?php
/**
 *      Classe que descreve o cabeçalho de uma aplicação PHP. Possui os seguintes
 *  atributos:
 *  - titulo: (String) título principal da aplicação
 *  - subtitulo: (String) subtítulo opcional da aplicação
 * 
 *  Métodos:
 *      - construtor: preencher os atributos titulo e subtítulo
 *      - exibir: método que produz a estrutura HTML do cabeçalho * 
 */
class Cabecalho{
    private String $titulo;
    private String $subtitulo;

    /**
     *      Construtor da classe
     *      Atributos:
     *          - $titulo: String com valor padrão definido
     *          - $subtitulo: String com valor padrão definido
     */
    public function __construct(String $titulo = TITULO, String $subtitulo = SUBTITULO){
        // Atributo $titulo recebe o parâmetro $titulo
        $this->titulo = $titulo;
        $this->subtitulo = $subtitulo;
    }

    /**
     *      Método que gera a estrutura HTML do Cabeçalho com o título e o subtítulo
     *      Parâmetros:
     *          - não possui 
     *      Tipo de Retorno
     *          - void
     */
    public function exibir(): void{
        echo "<div class='p-5 bg-primary text-white text-center'>";
        
        // Título da aplicação
        echo "<h1>{$this->titulo}</h1>";

        // Subtítulo da aplicação
        echo "<p>{$this->subtitulo}</p>";

        echo "</div>";
    }
}