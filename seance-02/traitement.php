<?php
    require __DIR__ . '/inc/db.php';

     function check_equipement_dispo(PDO $pdo, int $equipement_id): bool
    {
        $etat = $pdo->query('SELECT etat FROM equipements WHERE id = ' . $equipement_id)->fetchColumn();
        return $etat === 'Disponible';
    }

    $pdo = connecter();

    $name = $_POST['emprunteur'];
    $email = $_POST['email'];
    $equipement_id = $_POST['equipement'];
    $date_sortie = $_POST['date_sortie'];
    $date_retour = $_POST['date_retour'];
    $remarques = $_POST['remarques'];

    $messages = [];

    $values = [
        'name' => $name,
        'email' => $email,
        'equipement_id' => $equipement_id,
        'date_sortie' => $date_sortie,
        'date_retour' => $date_retour,
        'remarques' => $remarques
    ];

    if(filter_var($email, FILTER_VALIDATE_EMAIL) === false){
        $messages[] = "Email invalide : $email\n";
    }

    if(filter_var($equipement_id, FILTER_VALIDATE_INT) === false){
        $messages[] = "Équipement invalide : $equipement_id\n";
    }

    if(empty($name)){
        $messages[] = "Veuillez saisir un nom.";
    }

    if(empty($date_sortie)){
        $messages[] = "Veuillez saisir une date de sortie.";
    }

    if(empty($date_retour)){
        $messages[] = "Veuillez saisir une date de retour.";
    }

    if($date_retour < $date_sortie){
        $messages[] = "La date de retour doit être postérieure à la date de sortie.";
    }

    if(!check_equipement_dispo($pdo, (int) $values['equipement_id'])){
        $messages[] = "L'équipement n'est pas disponible.";
    }

    if(!empty($messages)){
        header('Location: formulaire.php?valeurs=' . urlencode(json_encode($values)) . '&messages=' . urlencode(json_encode($messages)));
        exit;
    }
    try {
        $pdo->beginTransaction();
        $stmt = $pdo->prepare('INSERT INTO prets (emprunteur, email, equipement_id, date_sortie, date_retour_prevue, remarques) VALUES (:emprunteur, :email, :equipement_id, :date_sortie, :date_retour_prevue, :remarques)');
        $stmt->execute([
            ':emprunteur' => $name,
            ':email' => $email,
            ':equipement_id' => $equipement_id,
            ':date_sortie' => $date_sortie,
            ':date_retour_prevue' => $date_retour,
            ':remarques' => $remarques
        ]);

        $stmt = $pdo->prepare('UPDATE equipements SET etat = "Prêté" WHERE id = :equipement_id');
        $stmt->execute([':equipement_id' => $equipement_id]);

        $pdo->commit();
        header('Location: liste.php');

    } catch (\Throwable $th) {
        $pdo->rollBack();
        $messages = ["Erreur lors de l'enregistrement du prêt". $th->getMessage()];
        header('Location: formulaire.php?valeurs=' . urlencode(json_encode($values)) . '&messages=' . urlencode(json_encode($messages)));
    }

   







    