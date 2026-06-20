<?php
/**
 *      Esta classe carrega uma seção no container da página principal (index.php). A informação
 *  sobre qual é a seção que deve ser carregada vai estar disponível na barra de endereço
 *  e pode ser acessada pela superglobal $_GET
 *      Atributos
 *          - secao: (String) nome da seção a ser carregada na página
 * 
 *      Métodos
 *          - construtor: preenche o atributo secao
 *          - carregar: verifica se a seção existe para poder carregá-la
 *                  - se não existir: gera uma mensagem de erro do sistema
 */
class Secao{
    private String $secao;

    /**
     *  Construtor da Classe
     *      Método que instancia um objeto e preenche o nome da seção
     *  a ser carregada. O nome da seção vai estar preenchido na superglobal
     *  $_GET["secao"]. Caso haja nenhuma seção informada, então o método
     *  carrega a seção "home"
     *      Parâmetros:
     *          - nenhum
     */
    public function __construct(){
        if (isset($_GET["secao"]) == false){
            // Não existe informação sobre qual seção carregar
            $this->secao = "home";
        }
        else{
            // A seção foi informada na barra de endereços
            $this->secao = $_GET["secao"];
        }
    }

    /**
     *  carregar
     *      Método que carrega a seção no container da página caso ela
     *  tenha sido implementada na pasta "secoes". Caso contrário, gera
     *  uma mensagem de erro
     *      Parâmetros:
     *          - nenhum
     *      Tipo de retorno
     *          - void
     */
    public function carregar(): void{
        // Variável que indica o caminho do arquivo de seção
        $caminho = "secoes/{$this->secao}.php";

        echo "<div class='container mt-5'>";
        echo "<section class='p-2'>";

        // Verificar se o arquivo de seção existe
        if (file_exists($caminho) == false){
            // O arquivo não existe na pasta de seções
            echo "<div class='alert alert-danger'>";
            echo "<div><strong>Ops!</strong> A seção <strong>{$this->secao}</strong> ainda não foi implementada!</div>";
            echo "</div>";
        }
        else{
            // Carrega a seção
            require $caminho;
        }

        echo "</section>";
        echo "</div>";
    }
}