<?php
require __DIR__ . '/inc/db.php';

function check_equipement_dispo(PDO $pdo, int $equipement_id): bool
{
    $etat = $pdo->query('SELECT etat FROM equipements WHERE id = ' . $equipement_id)->fetchColumn();
    return $etat === 'Disponible';
}

function validate_data($values_form)
{
    $messages = [
        'messages' => [],
        'state' => 'success'
    ];

    if (filter_var($values_form['email'], FILTER_VALIDATE_EMAIL) === false) {
        $messages['messages'][] = "Email invalide : " . $values_form['email'] . "\n";
        $messages['state'] = 'error';
    }
    if (filter_var($values_form['equipement_id'], FILTER_VALIDATE_INT) === false) {
        $messages['messages'][] = "Équipement invalide : " . $values_form['equipement_id'] . "\n";
        $messages['state'] = 'error';
    }
    if (empty($values_form['name'])) {
        $messages['messages'][] = "Veuillez saisir un nom.";
        $messages['state'] = 'error';
    }
    if (empty($values_form['date_sortie'])) {
        $messages['messages'][] = "Veuillez saisir une date de sortie.";
        $messages['state'] = 'error';
    }
    if (empty($values_form['date_retour'])) {
        $messages['messages'][] = "Veuillez saisir une date de retour.";
        $messages['state'] = 'error';
    }
    if ($values_form['date_retour'] < $values_form['date_sortie']) {
        $messages['messages'][] = "La date de retour doit être postérieure à la date de sortie.";
        $messages['state'] = 'error';
    }
    return $messages;
}

function save_pret(PDO $pdo, $values_form)
{
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (:emprunteur, :email, :equipement_id, :date_sortie, :date_retour_prevue, :remarques)');
        $stmt->execute([
            ':emprunteur' => $values_form['name'],
            ':email' => $values_form['email'],
            ':equipement_id' => $values_form['equipement_id'],
            ':date_sortie' => $values_form['date_sortie'],
            ':date_retour_prevue' => $values_form['date_retour'],
            ':remarques' => $values_form['remarques']
        ]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = "Prêté" WHERE id = :equipement_id');
        $stmt->execute([':equipement_id' => $values_form['equipement_id']]);

        $pdo->commit();
        return ['success' => true];
    } catch (\Throwable $th) {
        $pdo->rollBack();
        return ['success' => false, 'error' => "Erreur lors de l'enregistrement du prêt: " . $th->getMessage()];
    }
}

$equipement_id = $_GET['equipement'];

$form_values = json_decode($_GET['valeurs'], true);

$errors = json_decode($_GET['messages'], true);

$pdo = connecter();

if ($equipement_id) {
    $equipements_dispo = $pdo->query('SELECT * FROM equipements WHERE id = ' . (int) $equipement_id)->fetch();
} else {
    $equipements_dispo = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $errors = [];

    $name = $_POST['emprunteur'];
    $email = $_POST['email'];
    $equipement_id = $_POST['equipement'];
    $date_sortie = $_POST['date_sortie'];
    $date_retour = $_POST['date_retour'];
    $remarques = $_POST['remarques'];

    $values = [
        'name' => $name,
        'email' => $email,
        'equipement_id' => $equipement_id,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques
    ];

    $validation_results = validate_data($values);
    $disponobility_check = check_equipement_dispo($pdo, (int) $values['equipement_id']);

    if ($disponobility_check && $validation_results['state'] === 'success') {
        $save_result = save_pret($pdo, $values);
        if ($save_result['success']) {
            header('Location: liste.php');
            exit;
        } else {
            $errors[] = $save_result['error'];
            header('Location: formulaire.php?valeurs=' . urlencode(json_encode($values)) . '&messages=' . urlencode(json_encode($errors)));
            exit;
        }
    } else {
        if (!$disponobility_check) {
            $errors[] = "L'équipement n'est pas disponible.";
        }
        if ($validation_results['state'] === 'error') {
            $errors = array_merge($errors, $validation_results['messages']);
        }
        header('Location: formulaire.php?valeurs=' . urlencode(json_encode($values)) . '&messages=' . urlencode(json_encode($errors)));
        exit;
    }
}

?>

<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Équipements | Prêt de matériel</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <div class="container-md">
        <header>
            <nav class="navbar navbar-expand-lg bg-body-tertiary">
                <div class="container-fluid">
                    <a class="navbar-brand" href="#">Prêt de matériel</a>
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
                        aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link" href="liste.html">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link active" href="formulaire.html">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                    <button class="btn btn-outline-success" id="theme-button" type="submit">Dark</button>

                </div>
            </nav>

        </header>

        <main>

            <h2>Nouveau prêt</h2>
            <form action="formulaire.php" method="post">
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
    <footer>
        <div class="text-center text-muted">
            <p>© 2026 ITUniversity</p>

        </div>
    </footer>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        const themeButton = document.getElementById('theme-button');

        themeButton.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-bs-theme');
            let newTheme = 'dark'
            if (currentTheme === 'dark') {
                newTheme = 'light';
            } else {
                newTheme = 'dark';
            }
            document.documentElement.setAttribute('data-bs-theme', newTheme);
            themeButton.textContent = currentTheme;
        });
    </script>
</body>

</html>