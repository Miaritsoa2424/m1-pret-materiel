<?php

use Uri\UriException;

    require __DIR__ . '/inc/db.php';
    $equipement_id = $_GET['id'];

    function getEquipement ($pdo, $equipement_id){
        try{
            $stmt = $pdo->prepare("SELECT * FROM equipements WHERE id = :id");
            $stmt->execute(
                [':id' => (int) $equipement_id]
            );
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if (empty($result)) {
                http_response_code(404);
                echo "Erreur 404 : Cet equipement n'est pas disponible dans le systeme";
                exit;
            }
            return $result;
        }catch (PDOException $e) {
            http_response_code(500);
            echo "Erreur lors de la récupération de l'équipement : " . $e->getMessage();
            exit;
        }
     
    }

    function getHistory ($pdo, $equipement_id){
        try {
            $sql = "SELECT emprunteur,date_sortie,date_retour_effective FROM prets WHERE equipement_id = :equipement_id order by date_sortie desc";
            $stmt = $pdo->prepare($sql);
            $stmt->execute(
                [":equipement_id" => (int) $equipement_id]
            );
            return $stmt->fetchAll();
        } catch (\Throwable $th) {
            http_response_code(500);
            echo "Erreur de recuperation de l'historique : " . $th->getMessage();
            exit;
        }
    }

    if(!empty($equipement_id)){
        $pdo = connecter();
        $equipement = getEquipement($pdo, $equipement_id);
        $history = getHistory($pdo, $equipement_id);
    }else{
        throw new Exception("Id invalide");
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
                                <a class="nav-link active" href="liste.php">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="formulaire.php">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                              <button class="btn btn-outline-success" id="theme-button" type="submit">Dark</button>

                </div>
            </nav>

        </header>

        <main>
            <a type="button" class="btn btn-outline-primary btn-sm" href="liste.php">Retour à la liste</a>
            <br>
            <br>
            <div class="card">
                <div class="card-body">
                    <span class="badge text-bg-success  "><?= e($equipement['etat']) ?></span>
                    <h5 class="card-title"><?= e($equipement['reference']) ?> · <?= e( $equipement['designation']) ?></h5>
                    <?php if ($equipement['etat'] === "Disponible") { ?>
                    <a href="formulaire.php?equipement_id=<?= e($equipement['id']) ?>" class="btn btn-primary">Emprunter</a>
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