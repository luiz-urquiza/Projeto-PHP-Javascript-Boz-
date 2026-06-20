<?php
    // Classes que compoem o layout da aplicação
    require_once "classes/layout/cabecalho.php";
    require_once "classes/layout/navbar.php";
    require_once "classes/layout/secao.php";
    require_once "classes/layout/rodape.php";

/** 
 *      Esta classe gera toda a estrutura HTML da aplicação e engloba
 *  todos os objetos de layout (cabecalho, navbar, secao, rodape).
 *  Além disso, podemos configurar metadados da aplicação (title,
 *  arquivos CSS, arquivos JS, etc)
 *      Atributos:
 *          - title: (String) o title da aplicação
 *          - estilos: (Array) lista de arquivos CSS da aplicação
 *          - scripts: (Array) lista de arquivos JS da aplicação
 *          - cabecalho: (Cabecalho) o cabeçalho da aplicação
 *          - navbar: (Navbar) representa a barra de navegação da aplicação
 *          - secao: (Secao) carrega a seção solicitada pelo usuário
 *          - rodape: (Rodape) representa o rodapé da aplicacao
 *      Métodos
 *          - construtor: instancia os objetos de layout
 *          - exibir: gerar todo o HTML da página
*/
class Layout{
    private String $title;
    private Array $estilos;
    private Array $scripts;    

    private Cabecalho $cabecalho;
    private Navbar $navbar;
    private Secao $secao;
    private Rodape $rodape;

    /**
     *   Construtor da Classe
     *      Instancia todos os objetos internos com os valores padrão
     *      Parâmetros:
     *          - nenhum
     */
    public function __construct(String $title = TITLE, Array $estilos = ESTILOS, Array $scripts = SCRIPTS){
        $this->title = $title;
        $this->estilos = $estilos;
        $this->scripts = $scripts;

        $this->cabecalho = new Cabecalho();
        $this->navbar = new Navbar();
        $this->secao = new Secao();
        $this->rodape = new Rodape();

        // Adicionar os links no Navbar
        foreach (LINKS as $link){
            $this->navbar->addLink($link["secao"], $link["rotulo"]);
        }
    }

    /**
     *   exibir
     *      Método que gera a estrutura HTML de toda a aplicação, gerando
     *  seu layout com cabeçalho, barra de navegação, seção e rodapé
     *      Parâmetros
     *          - nenhum
     *      Tipo de retorno
     *          - void
     */
    public function exibir(){
        echo "<!DOCTYPE html>";
        echo "<html lang='pt-br'>";
        echo "<head>";
            echo "<title>{$this->title}</title>";
            echo "<meta charset='utf-8'>";
            echo "<meta name='viewport' content='width=device-width, initial-scale=1'>";

            foreach ($this->estilos as $estilo){
                echo "<link href='css/{$estilo}' rel='stylesheet'>";
            }            
        echo "</head>";
        echo "<body>";

            // Gerar o cabeçalho
            $this->cabecalho->exibir();
            // Gerar o navbar
            $this->navbar->exibir();
            // Carregar a seção
            $this->secao->carregar();
            // Gerar o rodape
            $this->rodape->exibir();

             
        foreach ($this->scripts as $script){
            echo "<script src='javascript/{$script}'></script>";
        }
        echo "</body>";
        echo "</html>";
    }
}