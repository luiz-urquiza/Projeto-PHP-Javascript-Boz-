<h2>Jogadores</h2>

<?php 
    require "classes/database/jogadorRepositorio.php"; 
?>

<table class="table table-hover">
    <thead>
        <tr>
            <th>Id</th>
            <th>Nome</th>
            <th>Idade</th>
            <th>Posição</th>
            <th>Seleção</th>
            <th>Jogos</th>
            <th>Clube</th>
        </tr>
    </thead>

    <tbody>
        <?php foreach (JogadorRepositorio::listar_todos() as $j): ?>
            <tr>
                <td><?php echo $j->id ?></td>
                <td><?php echo $j->nome ?></td>
                <td><?php echo $j->idade ?></td>
                <td><?php echo $j->posicao ?></td>
                <td><?php echo $j->selecao_id ?></td>
                <td><?php echo $j->jogos ?></td>
                <td><?php echo $j->clube_id ?></td>
            </tr>
        <?php endforeach ?>
    </tbody>
</table>

<div class="border m-3 p-2">
  <pre><?php print_r (JogadorRepositorio::buscar(10)) ?></pre>
</div>
    