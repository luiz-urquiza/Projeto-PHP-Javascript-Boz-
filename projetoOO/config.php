<?php
/**
 * Definindo as constantes utilizadas pela classe Layout
 *      TITLE
 *      ESTILOS
 *      SCRIPTS
 */
define ("TITLE", "Copa do Mundo 2026");
define ("ESTILOS", array(
    "bootstrap.min.css"
));
define ("SCRIPTS", array(
    "bootstrap.bundle.min.js",
    "bozo.js"
));

/**
 * Definindo as constantes utilizadas pela classe Cabecalho
 *      TITULO
 *      SUBTITULO
 */
define("TITULO", "Copa 2026");
define("SUBTITULO", "Dados e estatísticas das seleções da Copa do Mundo");

/**
 * Definindo as constantes utilizadas pela classe Rodape
 *      AUTOR
 *      ANO
 *      EMAIL
 */
define ("AUTOR", "Luiz");
define ("ANO", 2026);
define ("EMAIL", "mail@ifms.edu.br");

/**
 * Definindo a lista de hyperlinks que aparecem na barra
 *      de navegação da alicação
 *      LINKS
 */
define("LINKS", array(
    array("secao" => "bozo", "rotulo" => "Bozó"),
    array("secao" => "starfucker", "rotulo" => "Starfucker"),
    array("secao" => "jogadores", "rotulo" => "Jogadores")
));