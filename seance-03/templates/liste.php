
<main>

  <h2>Équipements</h2>
  <form action="<?php echo url('/equipements'); ?>" method="GET">
    <div class="input-group mb-3">
      <input type="text" name="q" class="form-control" placeholder="Rechercher par designation" aria-label="Rechercher par designation" aria-describedby="button-addon2">
      <button class="btn btn-outline-secondary" type="submit" id="button-addon2">Rechercher</button>
    </div>
  </form>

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
            <td class="<?= classe_etat($eq['etat']) ?>"><?= e($eq['etat']) ?></td>
            <td><a href="<?php echo url('/equipements/' . $eq['id']); ?>" class="btn btn-primary btn-sm">Voir</a></td>
          </tr>
      <?php endforeach;
      } ?>
    </tbody>
  </table>

</main>

</div>
