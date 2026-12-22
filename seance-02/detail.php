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
                                <a class="nav-link active" href="liste.html">Équipements</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="formulaire.html">Nouveau prêt</a>
                            </li>
                        </ul>
                    </div>
                              <button class="btn btn-outline-success" id="theme-button" type="submit">Dark</button>

                </div>
            </nav>

        </header>

        <main>
            <a type="button" class="btn btn-outline-primary btn-sm" href="liste.html">Retour à la liste</a>
            <br>
            <br>
            <div class="card">
                <div class="card-body">
                    <span class="badge text-bg-success  ">Disponible</span>
                    <h5 class="card-title">VP-001 · Vidéoprojecteur</h5>
                    <p class="card-text">Salle B12 · acheté en 2023 </p>
                    <a href="formulaire.html" class="btn btn-primary">Emprunter</a>
                </div>
            </div>
            <br>
            <h5>Historique des emprunts</h5>
            <ul class="list-group list-group-flush">
                <li class="list-group-item">Rakoto · 12/11 → 14/11 </li>
                <li class="list-group-item">Rasolofo · 15/11 → 17/11 </li>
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