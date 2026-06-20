imagens = ["copo", "as", "duque", "terno", "quadra", "quina", "sena"];
aliases = ["General", "Ás", "Duque", "Terno", "Quadra", "Quina", "Sena", "Full Hand", "Seguida", "Quadrada"];

class Dado{
    constructor(idElemento){
        this.idElemento = "dado_" + idElemento;
        this.valor = 0;
        this.atualizarImagem();
    }

    sortear(){
        // Valor == 0 significa que o dado está no copo
        if (this.valor == 0){
            this.valor = Math.floor(Math.random() * 2) + 1;
            this.atualizarImagem();
        }
    }

    colocarNoCopo(){
        this.valor = 0;
        this.atualizarImagem();
    }

    atualizarImagem(){
        document.getElementById(this.idElemento).src = "imagens/" + imagens[this.valor] + ".png";
    }
};

class Copo{
    constructor(){
        this.dados = [
            new Dado(0), new Dado(1), new Dado(2), new Dado(3), new Dado(4)
        ];
        this.inicializar();
    }

    inicializar(){
        // Controla quantas batidas o jogador já fez na rodada
        this.batidas = 0;
        // Lista de dados do jogo
        for (let i = 0; i < 5; i++){
            this.dados[i].colocarNoCopo();
        }
    }

    bater(){
        if (this.batidas < 3 && !this.vazio){
            for (let i = 0; i < 5; i++){
                this.dados[i].sortear();
            }
            this.ordenarDados();
            this.batidas++;
            document.getElementById("batidas").innerHTML = "Batida " + this.batidas;
        }
        this.vazio = true;
    }

    colocarNoCopo(i){
        if (this.batidas < 3){
            this.dados[i].colocarNoCopo();
            this.vazio = false;
        }
    }

    ordenarDados(){

        for (let i = 4; i > 0; i--){
            for (let j = 0; j < i; j++){
                if (this.dados[j].valor > this.dados[j+1].valor){
                    let aux = this.dados[j].valor;
                    this.dados[j].valor = this.dados[j+1].valor;
                    this.dados[j+1].valor = aux;
                }
            }
            this.dados[i].atualizarImagem();
        }
        this.dados[0].atualizarImagem();
    }
}

class Bozo{
    constructor(){
        this.copo = new Copo ();

        /**
         *  Marcação de pontos do jogo 
         *  general, ás, duque, terno, quadra
         *  quina, sena, fuland, seguida e quadrada 
         *      -1: significa que não foi marcado
         *       0: significa que foi riscado
         *  */
        this.inicializar();
    }

    inicializar(){
        this.copo.inicializar();
        this.marcador = [-1, -1, -1, -1, -1, -1, -1, -1, -1, -1];
        for (let i = 0; i < 10; i++){
            document.getElementById("casa_" + i).innerHTML = aliases[i];
        }
    }

    baterCopo(){
        this.copo.bater();
        this.sugerirMarcacao();
    }

    colocarNoCopo(i){
        this.copo.colocarNoCopo(i);
    }

    iniciarNovaRodada(){
        this.copo.inicializar();
    }

    sugerirMarcacao(){
        for (let i = 0; i < 10; i++){
            if (this.marcador[i] == -1){
                this.verificar(i);
            }
        }        
    }

    verificar(i){
        let d;
        switch(i){
            case 0:
                // Verifica possibilidade do General
                d = 0;
                while (d < 4 && this.copo.dados[d].valor == this.copo.dados[d+1].valor){
                    d++;
                }
                if (d == 4){
                    document.getElementById("casa_0").innerHTML = "40 de General";
                }
                else{
                    if (this.copo.batidas == 3){
                        document.getElementById("casa_0").innerHTML = "Riscar General";
                    }
                    else {
                        document.getElementById("casa_0").innerHTML = aliases[0];
                    }
                }
            break;

            case 1:
            case 2:
            case 3:
            case 4:
            case 5:
            case 6:
                let somaPontos = 0;
                for (d = 0; d < 5; d++){
                    if (this.copo.dados[d].valor == i){
                        somaPontos += i;
                    }
                }
                if (this.copo.batidas == 3 || somaPontos > 0){
                    if (somaPontos > 0){
                        document.getElementById("casa_" + i).innerHTML = somaPontos + " de " + aliases[i];
                    }
                    else {
                        document.getElementById("casa_" + i).innerHTML = "Riscar " + aliases[i];
                    }
                }
                else {
                    document.getElementById("casa_" + i).innerHTML = aliases[i];
                }
            break;

            case 7: 
                // Verifica Full Hand
                if (
                    this.copo.dados[0].valor == this.copo.dados[1].valor && 
                    this.copo.dados[3].valor == this.copo.dados[4].valor &&
                        (
                            this.copo.dados[2].valor == this.copo.dados[1].valor ||
                            this.copo.dados[2].valor == this.copo.dados[3].valor
                        )
                    ){
                        // Temos um Full Hand
                        if (this.copo.batidas == 1){
                            document.getElementById("casa_7").innerHTML = "15 de Full Hand";
                        }
                        else{
                            document.getElementById("casa_7").innerHTML = "10 de Full Hand";
                        }
                    }
            break;

            case 8: 
                // Verificar seguida
            break;

            case 9:
                // Verificar quadrada
            break;
        }
    }
}

var bozo = new Bozo();