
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
                    <td><?= e($row['count']) ?></td>
                </tr>
            <?php } ?>
        </tbody>
    </table>
</main>
