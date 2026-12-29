<?php
$items = [
    ['name' => 'Équipements', 'Title' => 'Liste des équipements', 'url' => url('/equipements')],
    ['name' => 'Nouveau prêt', 'Title' => 'Nouveaux Prêt', 'url' => url('/prets/nouveau')]
];

?>
<!DOCTYPE html>
<html lang="fr" data-bs-theme="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($currentPage) ?></title>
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
                            <?php foreach ($items as $item): ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $currentPage === $item['name'] ? 'active' : '' ?>" href="<?= e($item['url']) ?>"><?= e($item['name']) ?></a>
                                </li>
                            <?php endforeach; ?>


                        </ul>
                    </div>
                    <button class="btn btn-outline-success" id="theme-button" type="submit">Dark</button>

                </div>
            </nav>

        </header>

        <?php
        if (!empty($content)) {
            echo $content;
        }
        ?>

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