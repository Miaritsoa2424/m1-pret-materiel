<?php
require __DIR__ . '/inc/db.php';

$pdo = connecter();
$equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
$currentPage = "Équipements";
function badgeClass(string $etat): string
{
  if ($etat === 'Disponible') {
    return 'table-success';
  } elseif ($etat === 'Prêté') {
    return 'table-warning';
  } elseif ($etat === 'En panne') {
    return 'table-danger';
  }
  return '';
}

?>


<?php include("inc/header.php"); ?>

<main>

  <h2>Équipements</h2>
  <table class="table table-striped mb-0">
    <thead>
      <tr>
        <th scope="col">Référence</th>
        <th scope="col">Désignation</th>
        <th scope="col">État</th>
        <th scope="col">Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      if (empty($equipements)) {
        echo '<tr><td colspan="4" class="text-center">Aucun équipement </td></tr>';
      } else {
      ?>
        <?php
        foreach ($equipements as $eq): ?>
          <tr>
            <td><?= e($eq['reference']) ?></td>
            <td><?= e($eq['designation']) ?></td>
            <td class="<?= badgeClass($eq['etat']) ?>"><?= e($eq['etat']) ?></td>
            <td><a href="detail.php?id=<?= (int) $eq['id'] ?>" class="btn btn-primary btn-sm">Voir</a></td>
          </tr>
      <?php endforeach;
      } ?>
    </tbody>
  </table>

</main>

</div>
<?php include("inc/footer.php"); ?>