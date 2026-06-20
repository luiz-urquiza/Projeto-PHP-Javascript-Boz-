<?php
/**
 *      Classe que gerencia a barra de navegação da aplicação.
 *      Um objeto da classe Navbar controla uma lista de hyperlinks
 *  onde cada hyperlink contém uma url e um rótulo. Os hyperlinks
 *  são mantidos em um array.
 *      Atributos:
 *          - links: (Array) conjunto de hyperlinks da barra de navegação
 *      Métodos:
 *          - construtor: Instancia um objeto Navbar e cria um conjunto vazio
 *              de hyperlinks
 *          - addLink: adiciona um hyperlink na barra de navegação
 *          - exibir: gera a estrutura HTML da barra de navegação 
 */
class Navbar{
    private Array $links;

    /**
     *  Construtor da Classe
     *  Instancia um objeto Navbar com uma lista vazia de hyperlinks
     *  Parâmetros:
     *      - nenhum
     *  Tipo de retorno:
     *      - void
     */
    public function __construct(){
        $this->links = array();
    }

    /**
     *  Método addLink
     *  Adiciona um hyperlink na lista de hyperlinks do Nabar
     *  Parâmetros:
     *      - secao: (String) nome da seção que será acessada pelo hyperlink
     *      - rótulo: (String) rótulo do hyperlink que fica visível para o usuário
     *  Tipo de retorno:
     *      - void
     */
    public function addLink(String $secao, String $rotulo): void{
        // A variável local $link representa um novo hyperlink a ser adicionado
        $link = new stdClass();
        $link->secao = $secao;
        $link->rotulo = $rotulo;
    
        // Adiciona o objeto $link na lista
        $this->links[] = $link;
    }

    /**
     *  Método exibir
     *      Cria a estrutura HTML da barra de navegação da aplicação exibindo todos
     *  os hyperlinks adicionados na lista
     *  Parâmetros:
     *      - nenhum
     *  Tipo de retorno:
     *      - void
     */
    public function exibir(): void{
        // Abrindo o navbar com o elemento nav
        echo "<nav class='navbar navbar-expand-sm bg-dark navbar-dark sticky-top'>";

        // Abrindo a div dos hyperlinks
        echo "<div class='container-fluid'>";
            // Botão sanduiche
            echo "<button class='navbar-toggler' type='button' data-bs-toggle='collapse' data-bs-target='#collapsibleNavbar'>";
            echo "<span class='navbar-toggler-icon'></span>";
            echo "</button>";

            // Criando a div collapsibleNavbar
            echo "<div class='collapse navbar-collapse' id='collapsibleNavbar'>";

                // Organizando os links em uma lista UL
                echo "<ul class='navbar-nav'>";
                echo "<li class='nav-item'>";
                echo "<a class='nav-link' href='index.php'>Home</a>";
                echo "</li>";

                // Percorrer a lista de hyperlinks
                foreach ($this->links as $link){
                    echo "<li class='nav-item'>";
                    echo "<a class='nav-link' href='index.php?secao={$link->secao}'>{$link->rotulo}</a>";
                    echo "</li>";
                }
                
                // Fechando a lista UL
                echo "</ul>";
            
            // Fechando a div collapsibleNavbar
            echo "</div>";

        // Fechando a div container fluid  
        echo "</div>";

        // Fechando a barra de navegação
        echo "</nav>";
    }
}

?>