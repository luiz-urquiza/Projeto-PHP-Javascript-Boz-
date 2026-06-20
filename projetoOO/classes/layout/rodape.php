<?php
/** 
 *      Classe que representa o rodapé da aplicação. Possui os seguintes atributos
 *  - autor: (String) nome da pessoa (física ou jurídica) que elaborou a aplicação
 *  - ano: (int) ano em que a aplicação foi elaborada
 *  - email: (String) email para contato
 * 
*/
class Rodape{
    private String $autor;
    private int $ano;
    private String $email;    

    /**
     *      Construtor da classe
     *  Preenche automaticamente os atributos autor, ano e email com os valores padrão
     * 
     */
    public function __construct(String $autor = AUTOR, int $ano = ANO, String $email = EMAIL){
        $this->autor = $autor;
        $this->ano = $ano;
        $this->email = $email;
    }

    /**
     *      Método que gera uma estrutura HTML para o rodapé, exibindo seu dados
     *  Parâmetros:
     *      - não possui
     *  Tipo de retorno:
     *      - void
     *  
     */
    public function exibir(){
        echo "<footer class='mt-5 p-3 bg-dark text-white text-center'>";
        echo "<p>Desenvolvido por <a href='mailto:{$this->email}'>{$this->autor}</a> &copy;{$this->ano}</p>";
        echo "</footer>";
    }
}