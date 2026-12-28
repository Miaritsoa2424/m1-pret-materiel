<?php

use Uri\UriException;

require __DIR__ . '/inc/db.php';
$equipement_id = $_GET['id'];

function getEquipement($pdo, $equipement_id)
{
    try {
        $stmt = $pdo->prepare("SELECT * FROM equipements LEFT JOIN prets ON equipements.id = prets.equipement_id WHERE equipements.id = :id ORDER BY prets.date_sortie DESC LIMIT 1;");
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
    } catch (PDOException $e) {
        http_response_code(500);
        echo "Erreur lors de la récupération de l'équipement : " . $e->getMessage();
        exit;
    }
}


function getHistory($pdo, $equipement_id)
{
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

if (!empty($equipement_id)) {
    $pdo = connecter();
    $equipement = getEquipement($pdo, $equipement_id);
    $history = getHistory($pdo, $equipement_id);
} else {
    throw new Exception("Id invalide");
}

$currentPage = "Équipements"



?>


<?php include("inc/header.php"); ?>

<main>
    <a type="button" class="btn btn-outline-primary btn-sm" href="liste.php">Retour à la liste</a>
    <br>
    <br>
    <div class="card">
        <div class="card-body">
            <span class="badge text-bg-success  "><?= e($equipement['etat']) ?></span>
            <h5 class="card-title"><?= e($equipement['reference']) ?> · <?= e($equipement['designation']) ?></h5>
            <p class="card-text"> Emprunter par : <?= e($equipement['emprunteur']) ?> </p>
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
<?php include("inc/footer.php"); ?>