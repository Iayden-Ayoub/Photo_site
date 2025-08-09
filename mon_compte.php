<?php
session_start();
require_once 'my_basse.php';

// Redirection si l'utilisateur n'est pas connecté
if (!isset($_SESSION['user'])) {
  header('Location: connexion.php');
  exit;
}

// SUPPRESSION D'UNE IMAGE
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
  $id = intval($_GET['delete']);
  $stmt = $conn->prepare("SELECT image FROM images WHERE id_image = ? AND id_user = ?");
  $stmt->execute([$id, $_SESSION['user']['id_user']]);
  $image = $stmt->fetchColumn();

  if ($image && file_exists($image)) {
    unlink($image);
  }

  $stmt = $conn->prepare("DELETE FROM images WHERE id_image = ? AND id_user = ?");
  $stmt->execute([$id, $_SESSION['user']['id_user']]);

  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// SUPPRESSION D'UN GROUPE COMPLET PAR TITRE
if (isset($_GET['delete_group'])) {
  $titre = $_GET['delete_group'];
  $stmt = $conn->prepare("SELECT image FROM images WHERE titre = ? AND id_user = ?");
  $stmt->execute([$titre, $_SESSION['user']['id_user']]);
  $images = $stmt->fetchAll(PDO::FETCH_COLUMN);

  foreach ($images as $imgPath) {
    if ($imgPath && file_exists($imgPath)) {
      unlink($imgPath);
    }
  }

  $stmt = $conn->prepare("DELETE FROM images WHERE titre = ? AND id_user = ?");
  $stmt->execute([$titre, $_SESSION['user']['id_user']]);

  header("Location: " . $_SERVER['PHP_SELF']);
  exit;
}

// Récupération des images de l'utilisateur connecté
$qu = $conn->prepare("SELECT * FROM images WHERE id_user = ?");
$qu->execute([$_SESSION['user']['id_user']]);
$res = $qu->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8">
  <title>Mon Compte - BOTOLAPRO</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Font Awesome + Bootstrap -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    :root {
      --primary: #91268E;
      --dark: rgb(55, 12, 76);
      --light: #f8f9fa;
    }

    body {
      font-family: 'Montserrat', sans-serif;
      background-color: var(--light);
      color: var(--dark);
    }

    .navbar {
      background-color: white;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
    }

    .navbar-brand {
      color: var(--primary) !important;
      font-weight: bold;
    }

    .btn-behance {
      background-color: var(--primary);
      color: white;
      border-radius: 50px;
      padding: 8px 20px;
    }

    .btn-behance:hover {
      background-color: white;
      color: var(--primary);
      border: 1px solid var(--primary);
    }

    header {
      padding: 50px 20px;
      background: var(--light);
      text-align: center;
    }

    .accordion-button {
      font-weight: bold;
      background-color: #f1f1f1;
    }

    .accordion-button:not(.collapsed) {
      background-color: var(--primary);
      color: white;
    }

    .accordion-body {
      background: white;
    }

    .card img {
      height: 180px;
      object-fit: cover;
    }

    .card {
      width: 18rem;
    }

    footer {
      padding: 30px 10px;
      background: var(--dark);
      color: white;
      font-size: 0.9rem;
    }

    .group-header {
      display: flex;
      justify-content: space-between;
      align-items: center;
      background-color: #f1f1f1;
      padding: 10px 15px;
      border-radius: 4px;
    }

    .delete-group-btn {
      background: none;
      border: none;
      color: #dc3545;
      font-size: 1.2rem;
    }

    .delete-group-btn:hover {
      color: #a71d2a;
    }

    .accordion-header .accordion-button {
      flex-grow: 1;
    }
  </style>
</head>

<body>
  <!-- NAVBAR -->
  <nav class="navbar navbar-expand-lg sticky-top">
    <div class="container">
      <a class="navbar-brand" href="#">
        <img src="logo_1.webp" alt="Logo" height="40"> BOTOLAPRO
      </a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link" href="home.php">Accueil</a></li>
          <li class="nav-item"><a class="nav-link" href="projects.php">Projets</a></li>
        </ul>
        <div class="d-flex gap-2">
          <a href="https://www.behance.net/" target="_blank" class="btn btn-behance">Partager</a>
          <a href="mon compte.php" class="btn btn-behance active">Mon compte</a>
          <a onclick="return confirm('Tu es vraiment déconnecter mon compte ?')" href="deconnexion.php" class="btn btn-danger">Déconnexion</a>
        </div>
      </div>
    </div>
  </nav>

  <!-- HEADER -->
  <header>
    <h1><?= htmlspecialchars($_SESSION['user']['nom_user'] . ' ' . $_SESSION['user']['prenom_user']) ?></h1>
    <p>Illustration • Casablanca, Morocco</p>
  </header>

  <!-- PROJETS GROUPÉS -->
  <section class="container my-5">
    <div class="accordion" id="accordionProjects">
      <?php
      $grouped = [];
      foreach ($res as $row) {
        $grouped[$row['titre']][] = $row;
      }

      $index = 0;
      foreach ($grouped as $titre => $images) {
        $collapseId = "collapse$index";
      ?>
        <div class="accordion-item mb-3">
          <div class="group-header">
            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#<?= $collapseId ?>" aria-expanded="false" aria-controls="<?= $collapseId ?>">
              <?= htmlspecialchars($titre) ?>
            </button>
            <form method="get" action="" onsubmit="return confirm('Supprimer tout ce groupe ?')">
              <input type="hidden" name="delete_group" value="<?= htmlspecialchars($titre) ?>">
              <button type="submit" class="delete-group-btn" title="Supprimer ce groupe">
                <i class="fas fa-trash-alt"></i>
              </button>
            </form>
          </div>
          <div id="<?= $collapseId ?>" class="accordion-collapse collapse" aria-labelledby="heading<?= $index ?>" data-bs-parent="#accordionProjects">
            <div class="accordion-body d-flex flex-wrap gap-3">
              <?php foreach ($images as $img) { ?>
                <div class="card">
                  <img src="<?= htmlspecialchars($img['image']) ?>" class="card-img-top" alt="<?= htmlspecialchars($img['titre']) ?>">
                  <div class="card-body text-center">
                    <form method="get" action="" onsubmit="return confirm('Supprimer cette image ?')">
                      <input type="hidden" name="delete" value="<?= $img['id_image'] ?>">
                      <button type="submit" class="btn btn-sm btn-danger">Supprimer</button>
                    </form>
                  </div>
                </div>
              <?php } ?>
            </div>
          </div>
        </div>
      <?php $index++;
      } ?>
    </div>
  </section>

  <!-- FOOTER -->
  <footer>
    <p>&copy; 2023 BOTOLAPRO. Tous droits réservés.</p>
    <div>
      <a href="https://www.facebook.com/thebotolapro" class="text-white me-3"><i class="fab fa-facebook"></i></a>
      <a href="https://www.instagram.com/thebotolapro/" class="text-white me-3"><i class="fab fa-instagram"></i></a>
      <a href="https://x.com/thebotolapro" class="text-white"><i class="fab fa-twitter"></i></a>
    </div>
  </footer>

  <!-- Bootstrap JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
