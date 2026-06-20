<h1>Bozó</h1>
<p>
    Você tem até três batidas por rodada. Coloque os dados no copo e tente 
    a sorte. Faça suas combinações e pontue. Ganha quem pontuar mais.
</p>

<div class="border p-3 text-center">
    <h4 id="batidas">Vamos jogar!!</h4>
    <div class="alert alert-info">Clique no dado para colocá-lo no copo.</div>
    <div class="row m-4 bg-light">
    <?php for ($j = 0; $j < 5; $j++): ?>
        <div class="col-md-6 col-lg-4 m-2">
            <div style="width: 100px; height: 100px" class="mx-auto d-block">
                <img class="img-fluid" id ="dado_<?php echo $j ?>"src="imagens/<?php echo $dados[$j]["arquivo"] ?>" alt="Dadinho" onclick="bozo.colocarNoCopo(<?php echo $j ?>)">
            </div>
        </div>
    <?php endfor; ?>
    </div>
    <div class="p-3">
        <button class="btn btn-primary btn-lg" onclick="bozo.baterCopo()">Bolear e Bater</button>
    </div>

    <div class="p-2 bg-light">
        <h3>Pontuação</h3>
        <table class="table table-bordered m-auto" style="max-width: 400px">
            <?php for ($i = 0; $i < 3; $i++): ?>
                <tr>
                <?php for ($j = 1; $j <= 3; $j++): ?>
                    <td><button class="btn" id="casa_<?php echo 3* $i + $j ?>" onclick="bozo.marcar(<?php echo 3 * $i + $j?>)">casa_<?php echo 3* $i + $j ?></button></td>
                <?php endfor; ?>
                </tr>
            <?php endfor; ?>
            <tr><td colspan="3"><button class="btn" id="casa_0" onclick="bozo.marcar(0)">General</button></td></tr>
        </table>
    </div>
    
</div>