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
    
    <h2>Équipements</h2>
    <table class="table table-striped mb-0">
      <thead>
        <tr>
          <th scope="col">Référence</th>
          <th scope="col">Désignation</th>
          <th scope="col">État</th>
          <th scope="col">Action</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>VP-001</td>
          <td>Vidéoprojecteur</td>
          <td class="table-success">Disponible</td>
          <td><a href="detail.html" class="btn btn-primary btn-sm">Voir</a></td>
        </tr>
        <tr>
          <td>VP-002</td>
          <td>Ordinateur portable</td>
          <td class="table-danger">En panne</td>
          <td><a href="detail.html" class="btn btn-primary btn-sm">Voir</a></td>
        </tr>
        <tr>
          <td>VP-003</td>
          <td>Tablette</td>
          <td class="table-warning">Prêté</td>
          <td><a href="detail.html" class="btn btn-primary btn-sm">Voir</a></td>
        </tr>
        <tr>
          <td>VP-004</td>
          <td>Imprimante</td>
          <td class="table-success">Disponible</td>
          <td><a href="detail.html" class="btn btn-primary btn-sm">Voir</a></td>
        </tr>
      </tbody>
    </table>
    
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