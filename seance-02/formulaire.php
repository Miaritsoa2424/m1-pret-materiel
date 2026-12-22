<?php
  require __DIR__ . '/inc/db.php';

  $equipement_id = $_GET['equipement'];

  $form_values = json_decode($_GET['valeurs'], true);

  $errors = json_decode($_GET['messages'], true);

  $pdo = connecter();

  if ($equipement_id) {
    $equipements_dispo = $pdo->query('SELECT * FROM equipements WHERE id = ' . (int) $equipement_id)->fetch();
  } else {
    $equipements_dispo = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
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
            <form action="traitement.php" method="post">
                <div class="mb-3">
                    <label for="emprunteur" class="form-label">Nom de l'emprunteur</label>
                    <input class="form-control" type="text" id="emprunteur" name="emprunteur" value="<?php 
                        if (isset($form_values['name'])) {
                            echo e($form_values['name']);
                        }
                    ?>" required>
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
                    <label for="remarques"  class="form-label">Remarques</label>
                    <textarea class="form-control" id="remarques" name="remarques" rows="3"><?php 
                        if (isset($form_values['remarques'])) {
                            echo e($form_values['remarques']);
                        }
                    ?></textarea>
                </div>
                <div class="error">
                    <?php
                        if (!empty($errors)) {
                            foreach ($errors as $error) {
                                echo '<div class="alert alert-danger" role="alert">' . e($error) . '</div>';
                            }
                        }
                    ?>
                </div>
                <div class="d-grid gap-2">
                    <button class="btn btn-primary" type="submit">Enregistrer le prêt</button>
                </div>
            </form>


        </main>

    </div>
    <footer >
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