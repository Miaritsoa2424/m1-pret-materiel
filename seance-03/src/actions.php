<?php

function action_liste(): void
{
    $pdo = connecter();
    if (isset($_GET['q'])) {
        $q = $_GET['q'];
        $sql = 'SELECT * FROM equipements WHERE designation LIKE :q ORDER BY reference';
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':q' => $q]);
        $equipements = $stmt->fetchAll();
    } else {
        $equipements = $pdo->query('SELECT * FROM equipements ORDER BY reference')->fetchAll();
    }

    $currentPage = "Équipements";
    vue('liste', ['equipements' => $equipements, 'currentPage' => $currentPage], $currentPage);
}

function action_detail(int $id): void
{
    function getEquipement($pdo, $equipement_id)
    {
        try {
            $stmt = $pdo->prepare("SELECT * FROM equipements LEFT JOIN prets ON equipements.id = prets.equipement_id WHERE equipements.id = :id ORDER BY prets.date_sortie DESC LIMIT 1;");
            $stmt->execute(
                [':id' => (int) $equipement_id]
            );
            $result = $stmt->fetch(PDO::FETCH_ASSOC);
            if (empty($result)) {
                erreur(404, "Erreur 404 : Cet equipement n'est pas disponible dans le systeme");
                exit;
            }
            return $result;
        } catch (PDOException $e) {
            erreur(500, "Erreur lors de la récupération de l'équipement : " . $e->getMessage());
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
            erreur(500, "Erreur de recuperation de l'historique : " . $th->getMessage());
            exit;
        }
    }

    if (!empty($id)) {
        $pdo = connecter();
        $equipement = getEquipement($pdo, $id);
        $history = getHistory($pdo, $id);
    } else {
        throw new Exception("Id invalide");
    }

    $currentPage = "Équipements";
    vue('detail', ['equipement' => $equipement, 'history' => $history, 'currentPage' => $currentPage], $currentPage);
}

function action_formulaire(): void
{
    $currentPage = "Nouveau prêt";

    $equipement_id = $_GET['equipement'];

    $form_values = json_decode($_GET['valeurs'], true);

    $errors = json_decode($_GET['messages'], true);

    $pdo = connecter();

    if (!empty($equipement_id)) {
        $equipements_dispo = $pdo->query('SELECT * FROM equipements WHERE id = ' . (int) $equipement_id)->fetch();
    } else {
        $equipements_dispo = $pdo->query('SELECT * FROM equipements WHERE etat = "Disponible" ORDER BY reference')->fetchAll();
    }

    vue('formulaire', ['equipements_dispo' => $equipements_dispo, 'form_values' => $form_values, 'errors' => $errors, 'currentPage' => $currentPage], $currentPage);
}

function action_enregistrer(): void
{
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

    $pdo = connecter();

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
            rediriger(url('/equipements/' . $values['equipement_id']));
            exit;
        } else {
            $errors[] = $save_result['error'];
            rediriger(url('/emprunter') . '?valeurs=' . urlencode(json_encode($values)) . '&messages=' . urlencode(json_encode($errors)));
            exit;
        }
    } else {
        if (!$disponobility_check) {
            $errors[] = "L'équipement n'est pas disponible.";
        }
        if ($validation_results['state'] === 'error') {
            $errors = array_merge($errors, $validation_results['messages']);
        }
        rediriger(url('/emprunter') . '?valeurs=' . urlencode(json_encode($values)) . '&messages=' . urlencode(json_encode($errors)));
        exit;
    }
}

function action_accueil(): void
{
    $pdo = connecter();
    $sql = "SELECT etat, COUNT(id) AS count FROM equipements GROUP BY etat;";
    $result = $pdo->query($sql)->fetchAll();

    $currentPage = "Accueil";
    vue('accueil', ['result' => $result, 'currentPage' => $currentPage], $currentPage);
}
