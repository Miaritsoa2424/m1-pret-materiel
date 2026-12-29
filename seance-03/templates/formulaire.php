
        <main>

            <h2>Nouveau prêt</h2>
            <form action="<?= url('/prets/nouveau') ?>" method="post">
                <div class="mb-3">
                    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                    <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?php
                                                                                                        if (isset($form_values['name'])) {
                                                                                                            echo e($form_values['name']);
                                                                                                        }
                                                                                                        ?>">
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">E-mail</label>
                    <input class="form-control" type="email" id="email" name="email" value="<?php
                                                                                            if (isset($form_values['email'])) {
                                                                                                echo e($form_values['email']);
                                                                                            }
                                                                                            ?>" required>
                </div>

                <div class="mb-3">
                    <label for="equipement" class="form-label">Équipement</label>
                    <select class="form-select" id="equipement" name="equipement">
                        <?php foreach ($equipements_dispo as $eq): ?>
                            <option value="<?= e($eq['id']) ?>"><?= e($eq['designation']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row">

                    <div class="col-md-6 mb-3">
                        <label for="date_sortie" class="form-label">Date de sortie</label>
                        <input class="form-control" type="date" id="date_sortie" name="date_sortie" value="<?php
                                                                                                            if (isset($form_values['date_sortie'])) {
                                                                                                                echo e($form_values['date_sortie']);
                                                                                                            }
                                                                                                            ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="date_retour" class="form-label">Retour prévu</label>
                        <input class="form-control" type="date" id="date_retour" name="date_retour" value="<?php
                                                                                                            if (isset($form_values['date_retour'])) {
                                                                                                                echo e($form_values['date_retour']);
                                                                                                            }
                                                                                                            ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="remarques" class="form-label">Remarques</label>
                    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?php
                                                                                            if (isset($form_values['remarques'])) {
                                                                                                echo e($form_values['remarques']);
                                                                                            }
                                                                                            ?></textarea>
                </div>

                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
                </div>

                <?php if (!empty($errors)) : ?>
                    <div class="alert alert-danger mt-3" role="alert">
                        <?php foreach ($errors as $error) : ?>
                            <p><?= e($error) ?></p>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </form>


        </main>

    </div>
    