<?php
session_start();
require_once 'my_basse.php';

if (!isset($_SESSION['user'])) {
    header('Location: connexion.php');
    exit;
}

// Récupérer les projets
$stmt = $conn->query("SELECT * FROM images ORDER BY id_image DESC");
$rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

$projects = [];
foreach ($rows as $row) {
    $key = md5($row['titre'] . '||' . $row['description']);
    if (!isset($projects[$key])) {
        $projects[$key] = [
            'title' => $row['titre'],
            'description' => $row['description'],
            'images' => []
        ];
    }
    $projects[$key]['images'][] = ['image' => $row['image'], 'id_image' => $row['id_image']];
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Galerie de projets</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="csss.css" />
  <style>
    .image-slider {
      display: flex;
      overflow-x: auto;
      gap: 15px; /* espace entre les images */
      scroll-snap-type: x mandatory;
      padding-bottom: 10px;
    }
    .image-slider::-webkit-scrollbar {
      height: 6px;
    }
    .image-slider::-webkit-scrollbar-thumb {
      background: #888;
      border-radius: 4px;
    }
    .image-slider img {
      max-height: 180px;
      border-radius: 6px;
      scroll-snap-align: start;
      display: block;
    }
    .image-container {
      position: relative;
      display: inline-block;
      text-align: center;
      max-width: 180px;
    }
    .download-btn {
      margin-top: 6px;
      font-size: 1.2rem;
      color: white;
      background-color: #0d6efd;
      border-radius: 4px;
      padding: 4px 10px;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
      transition: background-color 0.3s ease;
    }
    .download-btn:hover {
      background-color: #0b5ed7;
      color: white;
      text-decoration: none;
    }
    /* Bouton télécharger groupe */
    .download-group-btn {
      font-size: 1.1rem;
      color: #0d6efd;
      cursor: pointer;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      gap: 6px;
      transition: color 0.3s ease;
    }
    .download-group-btn:hover {
      color: #0b5ed7;
      text-decoration: none;
    }
    
  </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-light sticky-top">
  <div class="container">
    <a class="navbar-brand" href="#"><img src="logo_1.webp" alt="Logo" height="40" /> BOTOLAPRO</a>
    <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav"><span class="navbar-toggler-icon"></span></button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav me-auto">
        <li class="nav-item"><a class="nav-link" href="home.php">Accueil</a></li>
        <li class="nav-item"><a class="nav-link active" href="projects.php">Projets</a></li>
      </ul>
      <div class="d-flex gap-2">
        <a href="partage_de_travail.php" class="btn btn-behance">Partager votre travail</a>
        <a href="mon_compte.php" class="btn btn-behance">Mon compte</a>
      </div>
    </div>
  </div>
</nav>

<div class="container py-5">
  <h2 class="mb-4">Galerie</h2>

  <?php if (empty($projects)): ?>
    <p class="text-muted">Aucun projet pour l’instant.</p>
  <?php else: ?>
    <div class="row g-4">
      <?php foreach ($projects as $key => $project): ?>
        <div class="col-12">
          <div class="card shadow-sm p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                <h5 class="mb-0"><?= htmlspecialchars($project['title']) ?></h5>
                <small class="text-muted"><?= htmlspecialchars($project['description']) ?></small>
              </div>
              <!-- Bouton Télécharger groupe -->
              <a href="download_group.php?titre=<?= urlencode($project['title']) ?>" class="download-group-btn" title="Télécharger tout le groupe">
                <i class="fa-solid fa-download"></i> Télécharger le groupe
              </a>
            </div>
            <div class="image-slider">
              <?php foreach ($project['images'] as $img): ?>
                <div class="image-container">
                  <img src="<?= htmlspecialchars($img['image']) ?>" alt="Image projet" />
                  <a href="<?= htmlspecialchars($img['image']) ?>" download class="download-btn" title="Télécharger">
                    <i class="fa-solid fa-download"></i>
                  </a>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>