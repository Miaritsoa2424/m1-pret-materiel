<?php 

    require __DIR__ . '/inc/db.php';
    $pdo = connecter();

    $sql = "select etat,count(id) from equipements group by etat;";
    $result = $pdo->query($sql)->fetchAll();



include("inc/header.php"); ?>
<main>
    <table class="table">
        <thead>
            <tr>
                <th>État</th>
                <th>Nombre d'équipements</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($result as $row) { ?>
                <tr>
                    <td><?= e($row['etat']) ?></td>
                    <td><?= e($row['count(id)']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>
<?php include("inc/footer.php"); ?>