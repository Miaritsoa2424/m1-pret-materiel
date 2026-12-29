<?php
function chemin_courant(): string
{
    $chemin = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    return $chemin === '/' ? '/' : rtrim($chemin, '/');
}

function erreur(int $code, string $message): void
{
    http_response_code($code);
    vue('erreur', ['code' => $code, 'message' => $message], "Erreur $code");
}

function e(?string $texte): string
{
    return htmlspecialchars($texte ?? '', ENT_QUOTES, 'UTF-8');
}

function classe_etat(string $etat): string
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

function rediriger(string $url): void
{
    header('Location: ' . $url);
    exit;
}

function vue(string $gabarit, array $variables, string $titre): void
{
   extract($variables, EXTR_SKIP);

   ob_start();
   require __DIR__ . '/../templates/' . $gabarit . '.php';
    $content = ob_get_clean();
   require __DIR__ . '/../templates/layout.php';
}

function url(?string $chemin): string
{
    return $chemin === null ? '' : '/' . ltrim($chemin, '/');
}

function ecrire_requete_log(string $requete, string $methode, string $response_code): void
{
    $log_entry = date('Y-m-d H:i:s') . ' - Requête: ' . $requete . ' - Méthode: ' . $methode . ' - Code de réponse: ' . $response_code . PHP_EOL;
    file_put_contents(__DIR__ . '/../data/acces.log', $log_entry, FILE_APPEND);
}
