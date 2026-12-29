<main>
    <a type="button" class="btn btn-outline-primary btn-sm" href="<?php echo url('/equipements'); ?>">Retour à la liste</a>
    <br>
    <br>
    <div class="card">
        <div class="card-body">
            <span class="badge text-bg-success  "><?= e($equipement['etat']) ?></span>
            <h5 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h5>
            <p class="card-text"> Emprunter par : <?= e($equipement['emprunteur']) ?> </p>
            <?php if ($equipement['etat'] === "Disponible") { ?>
                <a href="<?php echo url('/prets/nouveau'); ?>?equipement_id=<?= e($equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
            <?php } ?>
        </div>
    </div>
    <br>
    <h5>Historique des emprunts</h5>
    <ul class="list-group list-group-flush">
        <?php foreach ($history as $h) { ?>
            <li class="list-group-item"><?= e($h['emprunteur']) ?> · <?= e($h['date_sortie']) ?> → <?php if (!is_null($h['date_retour_effective'])) {
                                                                                                        echo $h['date_retour_effective'];
                                                                                                    }  ?> </li>
        <?php } ?>
    </ul>

</main>

</div>